<?php

namespace Modules\Accounting\Http\Controllers;

use App\Charts\CommonChart;
use App\Utils\TransactionUtil;
use Illuminate\Contracts\Foundation\Application;
use Illuminate\Contracts\View\Factory;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Response;
use Illuminate\Routing\Controller;
use Modules\Accounting\Entities\AccountType;
use Modules\Accounting\Entities\ChartOfAccount;
use Modules\Accounting\Entities\JournalEntry;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
	protected $transactionUtil;

	public function __construct(TransactionUtil $transactionUtil)
	{
		$this->transactionUtil = $transactionUtil;
	}

	/**
	 * Display a listing of the resource.
	 * @return Application|Factory|View
	 */
	public function index(Request $request)
	{
		if (!auth()->user()->can('accounting.dashboard')) {
			abort(403);
		}

		$chart_of_accounts = ChartOfAccount::forBusiness()
			->when($request->filled('entity_type'), function ($query) use ($request) {
				// Filter berdasarkan entity_type melalui relasi entities
				$query->whereHas('businessLocation', function ($query) use ($request) {
					$query->where('entity_type', $request->entity_type);
				});
			})
			->when($request->filled('business_entities_id'), function ($query) use ($request) {
                $query->whereHas('businessLocation', function ($query) use ($request) {
					$query->where('id', $request->business_entities_id);
				});
            })
			->with('currency')
			->get();

		$account_types = AccountType::getTypes()->pluck('id');

		$expense_chart                     = $this->expense_chart();
		$current_financial_year_chart      = $this->current_financial_year_chart();
		$last_30_days_financial_year_chart = $this->last_30_days_financial_year_chart();


		$balance_summary_chart = (object)[
			'labels' => json_encode(
				$account_types->map(function ($account_type) {
					$selectedAccountType = AccountType::getTypes()->firstWhere('id', $account_type);
					return $selectedAccountType ? $selectedAccountType->name : trans_choice('accounting::general.' . $account_type, 1);
				}),
			),
			'values' => $account_types->map(function ($account_type) use ($chart_of_accounts) {
				return $chart_of_accounts->where('account_type', $account_type)->sum('current_balance');
			})
		];

		return view('accounting::dashboard.index', compact('account_types', 'chart_of_accounts', 'expense_chart', 'current_financial_year_chart', 'last_30_days_financial_year_chart', 'balance_summary_chart'));
	}


	public function expense_chart()
	{
		$expenses = $this->transactionUtil->getExpenseReport(session('business.id'));

		$values = [];
		$labels = [];
		foreach ($expenses as $expense) {
			$values[] = (float)ChartOfAccount::forBusiness()->where('account_type', 'expense')
			->when(request()->filled('entity_type'), function ($query) {
                $query->whereHas('businessLocation', function ($query) {
                    $query->where('entity_type', request('entity_type'));
                });
            })
			->when(request()->filled('business_entities_id'), function ($query) {
                $query->whereHas('businessLocation', function ($query) {
                    $query->where('id', request('business_entities_id'));
                });
            })->get()->sum('current_balance');
			$labels[] = !empty($expense->category) ? $expense->category : __('report.others');
		}

		$chart = new CommonChart;
		$chart->labels($labels)
			->title(__('report.expense_report'))
			->dataset(__('report.total_expense'), 'column', $values);

		return $chart;
	}

	public function current_financial_year_chart()
	{
		$values = [];
		$labels = [];
		$values[] = (float)JournalEntry::forBusiness()->where('date', '>=', financial_year_start_date())
		->when(request()->filled('entity_type'), function ($query) {
            $query->whereHas('business_location', function ($query) {
                $query->where('entity_type', request('entity_type'));
            });
        })
		->when(request()->filled('business_entities_id'), function ($query) {
			$query->where('location_id', request('business_entities_id'));
		})
		->get()->sum('debit');
		$labels[] = '';

		$title = trans('accounting::lang.current') . ' ' . trans_choice('accounting::general.financial_year', 1);

		$chart = new CommonChart;
		$chart->labels($labels)
			->title($title)
			->dataset($title, 'column', $values);

		return $chart;
	}

	public function last_30_days_financial_year_chart()
	{
		$values = [];
		$labels = [];

		$values[] = (float)JournalEntry::forBusiness()->where('date', '>=', thirty_days_ago())        ->when(request()->filled('entity_type'), function ($query) {
            $query->whereHas('business_location', function ($query) {
                $query->where('entity_type', request('entity_type'));
            });
        })
		->when(request()->filled('business_entities_id'), function ($query) {
			$query->where('location_id', request('business_entities_id'));
		})->get()->sum('debit');
		$labels[] = '';

		$title = trans('accounting::lang.last') . ' 30 ' . trans_choice('accounting::lang.day', 2);

		$chart = new CommonChart;
		$chart->labels($labels)
			->title($title)
			->dataset($title, 'column', $values);

		return $chart;
	}

	/**
	 * Retrieves totals for the main admin dashboard
	 *
	 * @return \Illuminate\Http\Response
	 */
	public function get_totals()
	{
		if (request()->ajax()) {
			$entity_type = request()->entity_type;
			$business_entities_id = request()->business_entities_id;
	
			$output = [];
	
			$journal_entries_query = JournalEntry::forBusiness();
			$charts_of_account_query = ChartOfAccount::forBusiness();
	
			// Apply filters
			if (!empty($entity_type)) {
				$journal_entries_query->whereHas('business_location', function ($query) use ($entity_type) {
					$query->where('entity_type', $entity_type);
				});
	
				$charts_of_account_query->whereHas('businessLocation', function ($query) use ($entity_type) {
					$query->where('entity_type', $entity_type);
				});
			}
	
			if (!empty($business_entities_id)) {
				$journal_entries_query->where('location_id', $business_entities_id);
	
				$charts_of_account_query->whereHas('businessLocation', function ($query) use ($business_entities_id) {
					$query->where('id', $business_entities_id);
				});
			}
	
			// Collect results
			$output['no_journal_entries'] = $journal_entries_query->get()->count('transaction_number');
			$output['no_charts_of_account'] = $charts_of_account_query->get()->count('id');
			$output['all_transactions'] = $charts_of_account_query->get()->sum('current_balance');
	
			return response()->json($output);
		}
	}
}
