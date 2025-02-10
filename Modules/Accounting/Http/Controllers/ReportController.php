<?php

namespace Modules\Accounting\Http\Controllers;

use App\Business;
use App\BusinessEntities;
use App\BusinessUnits;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Facades\Excel;
use Modules\Accounting\Entities\AccountSubtype;
use Modules\Accounting\Entities\BusinessLocation;
use Modules\Accounting\Entities\ChartOfAccount;
use Modules\Accounting\Entities\JournalEntry;
use Modules\Accounting\Entities\Transaction;
use Modules\Accounting\Exports\AccountingExport;
use Modules\Accounting\Services\AccountingReportService;
use Modules\Accounting\Services\BudgetService;
use PDF;

class ReportController extends Controller
{
	private $default_start_date;
	private $default_end_date;

	public function __construct()
	{
		$this->default_start_date = date('Y') . '-' . '01-01';
		$this->default_end_date   = date('Y-m-d');
	}

	public function index()
	{
		$reports = (new AccountingReportService())->getReports();

		return view('accounting::report.index', compact('reports'));
	}

	public function trial_balance(Request $request)
	{
		$start_date         = $request->start_date ?: $this->default_start_date;
		$end_date           = $request->end_date ?: $this->default_end_date;
		$location_id        = $request->tb_list_filter_location_id;
		$business_sites_id  = $request->tb_list_filter_site_id;
		$business_units_id  = $request->tb_list_filter_unit_id;
		$entity_type        = $request->entity_type;
		$data               = [];
		$currency_code      = currency_code();
		// $business_locations = BusinessLocation::getDropdownCollection ( session ( 'business.id' ) );
		$business_locations = BusinessLocation::forDropdown(session('business.id'), false);
		$businessSites 		= BusinessEntities::forDropdown(session('business.id'), false);
		$businessUnits 		= BusinessUnits::forDropdown(session('business.id'), false);
		$account_types      = ChartOfAccount::getAccountTypes();
		$data               = ChartOfAccount::join("journal_entries", "journal_entries.chart_of_account_id", "chart_of_accounts.id")
			->join("business_locations", "journal_entries.location_id", "business_locations.id")
			->when($start_date, function ($query) use ($start_date, $end_date) {
				$query->whereBetween('journal_entries.date', [$start_date, $end_date]);
			})->when($location_id, function ($query) use ($location_id) {
				$query->where('journal_entries.location_id', $location_id);
			})->where('chart_of_accounts.active', 1)
			->when($entity_type, function ($query) use ($entity_type) {
				$query->whereHas('coaHasLocations', function ($query) use ($entity_type) {
					$query->whereHas('businessLocation', function ($query) use ($entity_type) {
						$query->where('entity_type', $entity_type);
					});
				});
			})
			->where('chart_of_accounts.business_id', session('business.id'))
			->selectRaw("chart_of_accounts.name,chart_of_accounts.gl_code,chart_of_accounts.account_type,business_locations.name business_location,SUM(journal_entries.debit) debit,SUM(journal_entries.credit) credit")
			->groupBy("chart_of_accounts.id")
			->when($business_sites_id, function ($query) use ($business_sites_id) {
				$query->where('journal_entries.business_sites_id', $business_sites_id);
			})
			->when($business_units_id, function ($query) use ($business_units_id) {
				$query->where('journal_entries.business_units_id', $business_units_id);
			})
			->get();

		$compact_data = compact(
			'start_date',
			'end_date',
			'location_id',
			'data',
			'business_locations',
			'businessSites',
			'businessUnits',
			'currency_code',
			'account_types'
		);

		if (!empty($start_date)) {
			//check if we should download
			if ($request->download) {
				$view      = view('accounting::report.trial_balance_pdf', $compact_data);
				$file_name = trans_choice('accounting::general.trial_balance', 1) . '(' . $start_date . ' to ' . $end_date . ')';

				if ($request->type == 'pdf') {
					$pdf = PDF::loadView(theme_view_file('accounting::report.trial_balance_pdf'), $compact_data);
					return $pdf->download("$file_name.pdf");
				} elseif ($request->type == 'excel_2007') {
					return Excel::download(new AccountingExport($view), "$file_name.xlsx");
				} elseif ($request->type == 'excel') {
					return Excel::download(new AccountingExport($view), "$file_name.xls");
				} elseif ($request->type == 'csv') {
					return Excel::download(new AccountingExport($view), "$file_name.csv");
				}
			}
		}

		return view('accounting::report.trial_balance', $compact_data);
	}

	//cash flow statement
	public function cash_flow(Request $request)
	{
		$start_date         = $request->start_date ?: $this->default_start_date;
		$end_date           = $request->end_date ?: $this->default_end_date;
		$location_id        = $request->cf_list_filter_location_id;
		$business_sites_id  = $request->cf_list_filter_site_id;
		$business_units_id  = $request->cf_list_filter_unit_id;
		$entity_type        = $request->entity_type;
		$data               = [];
		// $business_locations = BusinessLocation::getDropdownCollection ( session ( 'business.id' ) );
		$business_locations = BusinessLocation::forDropdown(session('business.id'), false);
		$businessSites = BusinessEntities::forDropdown(session('business.id'), false);
		$businessUnits = BusinessUnits::forDropdown(session('business.id'), false);
		$currency_code      = currency_code();
		$account_types      = ChartOfACcount::getAccountTypes();

		$data = ChartOfAccount::leftJoin('journal_entries', function ($join) use ($end_date) {
			$join->on('journal_entries.chart_of_account_id', '=', 'chart_of_accounts.id')
				->when($end_date, function ($query) use ($end_date) {
					$query->where('journal_entries.date', '<=', $end_date);
				});
		})
			->leftJoin('business_locations', function ($join) use ($location_id) {
				$join->on('journal_entries.location_id', '=', 'business_locations.id')
					->when($location_id, function ($query) use ($location_id) {
						$query->where('journal_entries.location_id', $location_id);
					})
				;
			})
			->where('chart_of_accounts.active', 1)
			->when($entity_type, function ($query) use ($entity_type) {
				$query->whereHas('coaHasLocations', function ($query) use ($entity_type) {
					$query->whereHas('businessLocation', function ($query) use ($entity_type) {
						$query->where('entity_type', $entity_type);
					});
				});
			})
			->where('chart_of_accounts.business_id', session('business.id'))
			->selectRaw("chart_of_accounts.name,chart_of_accounts.gl_code,chart_of_accounts.account_type,business_locations.name business_location,SUM(journal_entries.debit) debit,SUM(journal_entries.credit) credit")
			->groupBy("chart_of_accounts.id")
			->orderBy('account_type')
			->when($business_sites_id, function ($query) use ($business_sites_id) {
				$query->where('journal_entries.business_sites_id', $business_sites_id);
			})
			->when($business_units_id, function ($query) use ($business_units_id) {
				$query->where('journal_entries.business_units_id', $business_units_id);
			})
			->get();

		$compact_data = compact(
			'start_date',
			'end_date',
			'location_id',
			'data',
			'business_locations',
			'currency_code',
			'account_types',
			'businessSites',
			'businessUnits'
		);

		//check if we should download
		if ($request->download) {
			$view = view(
				'accounting::report.cash_flow_pdf',
				$compact_data
			);

			if ($request->type == 'pdf') {
				$pdf = PDF::loadView(theme_view_file('accounting::report.cash_flow_pdf'), $compact_data);
				return $pdf->download(trans_choice('accounting::general.cash_flow', 1) . '.pdf');
			} elseif ($request->type == 'excel_2007') {
				return Excel::download(new AccountingExport($view), trans_choice('accounting::general.cash_flow', 1) . '.xlsx');
			} elseif ($request->type == 'excel') {
				return Excel::download(new AccountingExport($view), trans_choice('accounting::general.cash_flow', 1) . '.xls');
			} elseif ($request->type == 'csv') {
				return Excel::download(new AccountingExport($view), trans_choice('accounting::general.cash_flow', 1) . '.csv');
			}
		}

		return view(
			'accounting::report.cash_flow',
			$compact_data
		);
	}

	//income statement
	public function profit_and_loss(Request $request)
	{
		$start_date         = $request->start_date ?: $this->default_start_date;
		$end_date           = $request->end_date ?: $this->default_end_date;
		$location_id        = $request->pal_list_filter_location_id;
		$business_sites_id  = $request->pal_list_filter_site_id;
		$business_units_id  = $request->pal_list_filter_unit_id;
		$entity_type        = $request->entity_type;
		$account_types      = ['income', 'expense'];
		$data               = ChartOfAccount::join("journal_entries", "journal_entries.chart_of_account_id", "chart_of_accounts.id")->join("business_locations", "journal_entries.location_id", "business_locations.id")->when($start_date, function ($query) use ($start_date, $end_date) {
			$query->whereBetween('journal_entries.date', [$start_date, $end_date]);
		})->when($location_id, function ($query) use ($location_id) {
			$query->where('journal_entries.location_id', $location_id);
		})->where('chart_of_accounts.active', 1)->whereIn('chart_of_accounts.account_type', $account_types)
			->where('chart_of_accounts.business_id', session('business.id'))
			->when($entity_type, function ($query) use ($entity_type) {
				$query->where('business_locations.entity_type', $entity_type);
				// $query->whereHas('coaHasLocations', function ($query) use ($entity_type) {
				// 	$query->whereHas('businessLocation', function ($query) use ($entity_type) {
				// 		$query->where('entity_type', $entity_type);
				// 	});
				// });
			})
			->selectRaw("chart_of_accounts.name,chart_of_accounts.gl_code,chart_of_accounts.account_type,business_locations.name business_location,SUM(journal_entries.debit) debit,SUM(journal_entries.credit) credit")
			->groupBy("chart_of_accounts.id")->orderBy('account_type')
			->when($business_sites_id, function ($query) use ($business_sites_id) {
				$query->where('journal_entries.business_sites_id', $business_sites_id);
			})
			->when($business_units_id, function ($query) use ($business_units_id) {
				$query->where('journal_entries.business_units_id', $business_units_id);
			})
			->get();

		// $business_locations = BusinessLocation::getDropdownCollection ( session ( 'business.id' ) );
		$business_locations = BusinessLocation::forDropdown(session('business.id'), false);
		$businessSites = BusinessEntities::forDropdown(session('business.id'), false);
		$businessUnits = BusinessUnits::forDropdown(session('business.id'), false);
		$currency_code      = currency_code();
		$compact_data       = compact(
			'start_date',
			'end_date',
			'location_id',
			'data',
			'business_locations',
			'businessSites',
			'businessUnits',
			'currency_code',
			'account_types'
		);

		if (!empty($start_date)) {
			//check if we should download
			if ($request->download) {
				$view = view('accounting::report.profit_and_loss_pdf', $compact_data);
				if ($request->type == 'pdf') {
					$pdf = PDF::loadView(theme_view_file('accounting::report.profit_and_loss_pdf'), $compact_data);
					return $pdf->download(trans_choice('accounting::report.profit_and_loss', 1) . '(' . $start_date . ' to ' . $end_date . ').pdf');
				} elseif ($request->type == 'excel_2007') {
					return Excel::download(new AccountingExport($view), trans_choice('accounting::report.profit_and_loss', 1) . '(' . $start_date . ' to ' . $end_date . ').xlsx');
				} elseif ($request->type == 'excel') {
					return Excel::download(new AccountingExport($view), trans_choice('accounting::report.profit_and_loss', 1) . '(' . $start_date . ' to ' . $end_date . ').xls');
				} elseif ($request->type == 'csv') {
					return Excel::download(new AccountingExport($view), trans_choice('accounting::report.profit_and_loss', 1) . '(' . $start_date . ' to ' . $end_date . ').csv');
				}
			}
		}
		return view('accounting::report.profit_and_loss', $compact_data);
	}

	//balance sheet
	public function balance_sheet(Request $request)
	{
		$start_date         = $request->start_date ?: $this->default_start_date;
		$end_date           = $request->end_date ?: $this->default_end_date;
		$location_id        = $request->bs_list_filter_location_id;
		$business_sites_id  = $request->bs_list_filter_site_id;
		$business_units_id  = $request->bs_list_filter_unit_id;
		$entity_type        = $request->entity_type;
		$data               = [];
		// $business_locations = BusinessLocation::getDropdownCollection ( session ( 'business.id' ) );
		$business_locations = BusinessLocation::forDropdown(session('business.id'), false);
		$businessSites      = BusinessEntities::forDropdown(session('business.id'), false);
		$businessUnits      = BusinessUnits::forDropdown(session('business.id'), false);
		$currency_code      = currency_code();
		$account_types      = ['asset', 'liability', 'equity'];
		if (!empty($start_date) && !empty($end_date)) {
			$data = ChartOfAccount::leftJoin('journal_entries', function ($join) use ($business_sites_id, $business_units_id, $start_date, $end_date) {
				$join->on('journal_entries.chart_of_account_id', '=', 'chart_of_accounts.id')
					->when($start_date, function ($query) use ($start_date, $end_date) {
						$query->whereBetween('journal_entries.date', [$start_date, date('Y-m-d', strtotime("$end_date + 1day"))]);
					});
			})
				->leftJoin('business_locations', function ($join) use ($location_id) {
					$join->on('journal_entries.location_id', '=', 'business_locations.id')
						->when($location_id, function ($query) use ($location_id) {
							$query->where('journal_entries.location_id', $location_id);
						})
					;
				})
				->leftJoin('account_subtypes', 'account_subtypes.account_type', '=', 'chart_of_accounts.account_type')
				->where('chart_of_accounts.active', 1)
				->when($entity_type, function ($query) use ($entity_type) {
					$query->whereHas('coaHasLocations', function ($query) use ($entity_type) {
						$query->whereHas('businessLocation', function ($query) use ($entity_type) {
							$query->where('entity_type', $entity_type);
						});
					});
				})
				->whereIn('chart_of_accounts.account_type', ['asset', 'equity', 'liability'])
				->selectRaw("chart_of_accounts.name,
                            chart_of_accounts.gl_code,
                            chart_of_accounts.account_type,
                            account_subtypes.id as account_subtype_id,
                            account_subtypes.name as account_subtype,
                            business_locations.name as business_location,
                            journal_entries.debit,journal_entries.credit")
				->where('chart_of_accounts.business_id', session('business.id'))
				->groupBy("chart_of_accounts.id")
                ->orderByRaw("FIELD(chart_of_accounts.account_type, 'asset', 'liability', 'equity')") //sort by asset, liability, equity

				->when($business_sites_id, function ($query) use ($business_sites_id) {
					$query->where('journal_entries.business_sites_id', $business_sites_id);
				})
				->when($business_units_id, function ($query) use ($business_units_id) {
					$query->where('journal_entries.business_units_id', $business_units_id);
				})
				->get();
			$compact_data = compact('start_date', 'end_date', 'location_id', 'data', 'business_locations', 'businessSites', 'businessUnits', 'currency_code', 'account_types');

			//check if we should download
			if ($request->download) {
				$view = view('accounting::report.balance_sheet_pdf', $compact_data);
				if ($request->type == 'pdf') {
					$pdf = PDF::loadView(theme_view_file('accounting::report.balance_sheet_pdf'), $compact_data);
					return $pdf->download(trans_choice('accounting::general.balance_sheet', 1) . '(' . $end_date . ').pdf');
				} elseif ($request->type == 'excel_2007') {
					return Excel::download(new AccountingExport($view), trans_choice('accounting::general.balance_sheet', 1) . '(' . $end_date . ').xlsx');
				} elseif ($request->type == 'excel') {
					return Excel::download(new AccountingExport($view), trans_choice('accounting::general.balance_sheet', 1) . '(' . $end_date . ').xls');
				} elseif ($request->type == 'csv') {
					return Excel::download(new AccountingExport($view), trans_choice('accounting::general.balance_sheet', 1) . '(' . $end_date . ').csv');
				}
			}
		}

		return view('accounting::report.balance_sheet', $compact_data);
	}

	public function ledger(Request $request)
	{
		$start_date         = $request->start_date ?: $this->default_start_date;
		$end_date           = $request->end_date ?: $this->default_end_date;
		$location_id        = $request->ledger_list_filter_location_id;
		$business_sites_id  = $request->ledger_list_filter_site_id;
		$business_units_id  = $request->ledger_list_filter_unit_id;
		$entity_type        = $request->entity_type;
		$data               = [];

		// $business_locations = BusinessLocation::getDropdownCollection ( session ( 'business.id' ) );
		$business_locations = BusinessLocation::forDropdown(session('business.id'), false);
		$businessSites      = BusinessEntities::forDropdown(session('business.id'), false);
		$businessUnits      = BusinessUnits::forDropdown(session('business.id'), false);
		$currency_code      = currency_code();
		$account_types      = ChartOfAccount::getAccountTypes();

		$data = ChartOfAccount::leftJoin('journal_entries', function ($join) use ($end_date) {
			$join->on('journal_entries.chart_of_account_id', '=', 'chart_of_accounts.id')
				->when($end_date, function ($query) use ($end_date) {
					$query->where('journal_entries.date', '<=', $end_date);
				});
		})
			->leftJoin('business_locations', function ($join) use ($location_id) {
				$join->on('journal_entries.location_id', '=', 'business_locations.id')
					->when($location_id, function ($query) use ($location_id) {
						$query->where('journal_entries.location_id', $location_id);
					})
				;
			})
			->leftJoin('account_subtypes', 'account_subtypes.id', '=', 'chart_of_accounts.account_subtype_id')
			->where('chart_of_accounts.active', 1)
			->when($entity_type, function ($query) use ($entity_type) {
				$query->whereHas('coaHasLocations', function ($query) use ($entity_type) {
					$query->whereHas('businessLocation', function ($query) use ($entity_type) {
						$query->where('entity_type', $entity_type);
					});
				});
			})
			->where('chart_of_accounts.business_id', session('business.id'))
			->selectRaw("
				chart_of_accounts.name,
				chart_of_accounts.gl_code,
				chart_of_accounts.account_type,
				business_locations.name as business_location,
				SUM(journal_entries.debit) as debit,
				SUM(journal_entries.credit) as credit,
				account_subtypes.name as account_subtype,
				account_subtypes.id as account_subtype_id
			")
			->groupBy("chart_of_accounts.id")
			->orderBy('account_type')
			->when($business_sites_id, function ($query) use ($business_sites_id) {
				$query->where('journal_entries.business_sites_id', $business_sites_id);
			})
			->when($business_units_id, function ($query) use ($business_units_id) {
				$query->where('journal_entries.business_units_id', $business_units_id);
			})
			->get();

		$account_subtype_ids = $data->pluck('account_subtype_id')->unique();
		$account_subtypes    = AccountSubtype::forBusiness()->whereIn('id', $account_subtype_ids)->active()->get();

		$compact_data = compact('start_date', 'end_date', 'location_id', 'data', 'business_locations', 'currency_code', 'account_types', 'account_subtypes', 'businessSites', 'businessUnits');

		//check if we should download
		if ($request->download) {
			$view = view('accounting::report.ledger_pdf', $compact_data);

			if ($request->type == 'pdf') {
				$pdf = PDF::loadView(theme_view_file('accounting::report.ledger_pdf'), $compact_data);
				return $pdf->download(trans_choice('accounting::general.ledger', 1) . '.pdf');
			} elseif ($request->type == 'excel_2007') {
				return Excel::download(new AccountingExport($view), trans_choice('accounting::general.ledger', 1) . '.xlsx');
			} elseif ($request->type == 'excel') {
				return Excel::download(new AccountingExport($view), trans_choice('accounting::general.ledger', 1) . '.xls');
			} elseif ($request->type == 'csv') {
				return Excel::download(new AccountingExport($view), trans_choice('accounting::general.ledger', 1) . '.csv');
			}
		}
		return view('accounting::report.ledger', $compact_data);
	}

	public function accounts_receivable_ageing_summary(Request $request)
	{
		$start_date = $request->start_date ?: $this->default_start_date;
		$end_date = $request->end_date ?: $this->default_end_date;
		$location_id = $request->aras_list_filter_location_id;
		$business_sites_id = $request->aras_list_filter_site_id;
		$business_units_id = $request->aras_list_filter_unit_id;
		$entity_type = $request->entity_type;

		$data = Transaction::where('transactions.type', 'sell')
			->where('payment_status', '!=', 'paid')
			->join('journal_entries', 'journal_entries.id', '=', 'transactions.journal_entry_id')
			->join('chart_of_accounts', 'chart_of_accounts.id', '=', 'journal_entries.chart_of_account_id')
			->when($start_date, function ($query) use ($start_date, $end_date) {
				$query->whereBetween('transactions.transaction_date', [$start_date, date('Y-m-d', strtotime("$end_date + 1day"))]);
			})
			->when($location_id, function ($query) use ($location_id) {
				$query->where('transactions.location_id', $location_id);
			})
			->when($business_sites_id, function ($query) use ($business_sites_id) {
				$query->where('journal_entries.business_sites_id', $business_sites_id);
			})
			->when($business_units_id, function ($query) use ($business_units_id) {
				$query->where('journal_entries.business_units_id', $business_units_id);
			})
			->select(
				'transactions.payment_status',
				'transactions.ref_no',
				'transactions.transaction_date',
				'transactions.total_before_tax',
				'transactions.tax_amount',
				'journal_entries.transaction_type',
				'chart_of_accounts.name as chart_of_account',
				//   'chart_of_accounts.entity_type as entity_type',
				'chart_of_accounts.id as chart_of_account_id',
			)
			->get();

		$chart_of_accounts   = $data->pluck('chart_of_account_id', 'chart_of_account')->unique();
		// $business_locations  = BusinessLocation::getDropdownCollection ( session ( 'business.id' ) );
		$business_locations = BusinessLocation::forDropdown(session('business.id'), false);
		$businessSites      = BusinessEntities::forDropdown(session('business.id'), false);
		$businessUnits      = BusinessUnits::forDropdown(session('business.id'), false);
		$account_subtype_ids = $data->pluck('account_subtype_id')->unique();
		$days_past           = get_days_past();
		$compact_data        = compact('start_date', 'end_date', 'location_id', 'data', 'business_locations', 'chart_of_accounts', 'days_past', 'businessSites', 'businessUnits');

		//check if we should download
		if ($request->download) {
			$view = view('accounting::report.accounts_receivable_ageing_summary_pdf', $compact_data);
			if ($request->type == 'pdf') {
				$pdf = PDF::loadView(theme_view_file('accounting::report.accounts_receivable_ageing_summary_pdf'), $compact_data);
				return $pdf->download(trans_choice('accounting::report.accounts_receivable_ageing_summary', 1) . '.pdf');
			} elseif ($request->type == 'excel_2007') {
				return Excel::download(new AccountingExport($view), trans_choice('accounting::report.accounts_receivable_ageing_summary', 1) . '.xlsx');
			} elseif ($request->type == 'excel') {
				return Excel::download(new AccountingExport($view), trans_choice('accounting::report.accounts_receivable_ageing_summary', 1) . '.xls');
			} elseif ($request->type == 'csv') {
				return Excel::download(new AccountingExport($view), trans_choice('accounting::report.accounts_receivable_ageing_summary', 1) . '.csv');
			}
		}

		return view('accounting::report.accounts_receivable_ageing_summary')->with($compact_data);
	}

	public function accounts_receivable_ageing_detail(Request $request)
	{
		$start_date = $request->start_date ?: $this->default_start_date;
		$end_date = $request->end_date ?: $this->default_end_date;
		$location_id = $request->arad_list_filter_location_id;
		$business_sites_id = $request->arad_list_filter_site_id;
		$business_units_id = $request->arad_list_filter_unit_id;
        $data = Transaction::where('transactions.type', 'sell')  // Tambahkan prefix transactions.
        ->where('transactions.payment_status', '!=', 'paid')  // Tambahkan prefix transactions.
			->join('journal_entries', 'journal_entries.id', '=', 'transactions.journal_entry_id')
			->join('chart_of_accounts', 'chart_of_accounts.id', '=', 'journal_entries.chart_of_account_id')
			->join('account_subtypes', 'account_subtypes.id', '=', 'chart_of_accounts.account_subtype_id')
			->join('account_detail_types', 'account_detail_types.id', '=', 'chart_of_accounts.account_detail_type_id')
            ->join('contacts', 'contacts.id', '=', 'transactions.contact_id')
            ->when($start_date, function ($query) use ($start_date, $end_date) {
				$query->whereBetween('transactions.transaction_date', [$start_date, $end_date]);
			})
			->when($location_id, function ($query) use ($location_id) {
				$query->where('transactions.location_id', $location_id);
			})
			->when($business_sites_id, function ($query) use ($business_sites_id) {
				$query->where('journal_entries.business_sites_id', $business_sites_id);
			})
			->when($business_units_id, function ($query) use ($business_units_id) {
				$query->where('journal_entries.business_units_id', $business_units_id);
			})
			->select(
				'transactions.transaction_date',
				'transactions.invoice_no',
				'transactions.total_before_tax',
				'transactions.tax_amount',
				'journal_entries.transaction_type',
				'chart_of_accounts.id as chart_of_account_id',
				'chart_of_accounts.name as chart_of_account',
				'account_subtypes.id as account_subtype_id',
				'account_subtypes.name as account_subtype',
				'account_detail_types.name as account_detail_type',
                'contacts.name as customer_name'
			)
			->get();

		$days_passed_options = Transaction::getDaysPassedOptions();
		// $business_locations  = BusinessLocation::getDropdownCollection ( session ( 'business.id' ) );
		$business_locations = BusinessLocation::forDropdown(session('business.id'), false);
		$businessSites      = BusinessEntities::forDropdown(session('business.id'), false);
		$businessUnits      = BusinessUnits::forDropdown(session('business.id'), false);
		$currency_code       = currency_code();
		$chart_of_accounts   = ChartOfAccount::forBusiness()->where('active', 1)->orderBy('gl_code')->get();
		$account_subtype_ids = $data->pluck('account_subtype_id')->unique();
		$account_subtypes    = AccountSubtype::forBusiness()->whereIn('id', $account_subtype_ids)->active()->get();
		$compact_data        = compact('start_date', 'end_date', 'location_id', 'data', 'business_locations', 'currency_code', 'chart_of_accounts', 'account_subtypes', 'days_passed_options', 'businessSites', 'businessUnits');

		//check if we should download
		if ($request->download) {
			$view = view('accounting::report.accounts_receivable_ageing_detail_pdf', $compact_data);

			if ($request->type == 'pdf') {
				$pdf = PDF::loadView(theme_view_file('accounting::report.accounts_receivable_ageing_detail_pdf'), $compact_data);
				return $pdf->download(trans_choice('accounting::report.accounts_receivable_ageing_detail', 1) . '.pdf');
			} elseif ($request->type == 'excel_2007') {
				return Excel::download(new AccountingExport($view), trans_choice('accounting::report.accounts_receivable_ageing_detail', 1) . '.xlsx');
			} elseif ($request->type == 'excel') {
				return Excel::download(new AccountingExport($view), trans_choice('accounting::report.accounts_receivable_ageing_detail', 1) . '.xls');
			} elseif ($request->type == 'csv') {
				return Excel::download(new AccountingExport($view), trans_choice('accounting::report.accounts_receivable_ageing_detail', 1) . '.csv');
			}
		}

		return view('accounting::report.accounts_receivable_ageing_detail')->with($compact_data);
	}

	public function accounts_payable_ageing_summary(Request $request)
	{
		$start_date         = $request->start_date ?: $this->default_start_date;
		$end_date           = $request->end_date ?: $this->default_end_date;
		$location_id        = $request->apas_list_filter_location_id;
		$business_sites_id  = $request->apas_list_filter_site_id;
		$business_units_id  = $request->apas_list_filter_unit_id;
		$data        = Transaction::where('transactions.type', 'purchase')
			->where('payment_status', '!=', 'paid')
			->join('journal_entries', 'journal_entries.id', '=', 'transactions.journal_entry_id')
			->join('chart_of_accounts', 'chart_of_accounts.id', '=', 'journal_entries.chart_of_account_id')
			->when($start_date, function ($query) use ($start_date, $end_date) {
				$query->whereBetween('transactions.transaction_date', [$start_date, date('Y-m-d', strtotime("$end_date + 1day"))]);
			})
			->when($location_id, function ($query) use ($location_id) {
				$query->where('transactions.location_id', $location_id);
			})
			->when($business_sites_id, function ($query) use ($business_sites_id) {
				$query->where('journal_entries.business_sites_id', $business_sites_id);
			})
			->when($business_units_id, function ($query) use ($business_units_id) {
				$query->where('journal_entries.business_units_id', $business_units_id);
			})

			->select(
				'transactions.payment_status',
				'transactions.ref_no',
				'transactions.transaction_date',
				'transactions.total_before_tax',
				'transactions.tax_amount',
				'journal_entries.transaction_type',
				'chart_of_accounts.name as chart_of_account',
				'chart_of_accounts.id as chart_of_account_id',
			)
			->get();

		$chart_of_accounts   = $data->pluck('chart_of_account_id', 'chart_of_account')->unique();
		// $business_locations  = BusinessLocation::getDropdownCollection ( session ( 'business.id' ) );
		$business_locations = BusinessLocation::forDropdown(session('business.id'), false);
		$businessSites     = BusinessEntities::forDropdown(session('business.id'), false);
		$businessUnits      = BusinessUnits::forDropdown(session('business.id'), false);
		$account_subtype_ids = $data->pluck('account_subtype_id')->unique();
		$days_past           = get_days_past();
		$compact_data        = compact('start_date', 'end_date', 'location_id', 'data', 'business_locations', 'chart_of_accounts', 'days_past', 'businessSites', 'businessUnits');

		//check if we should download
		if ($request->download) {
			$view = view('accounting::report.accounts_payable_ageing_summary_pdf', $compact_data);
			if ($request->type == 'pdf') {
				$pdf = PDF::loadView(theme_view_file('accounting::report.accounts_payable_ageing_summary_pdf'), $compact_data);
				return $pdf->download(trans_choice('accounting::report.accounts_payable_ageing_summary', 1) . '.pdf');
			} elseif ($request->type == 'excel_2007') {
				return Excel::download(new AccountingExport($view), trans_choice('accounting::report.accounts_payable_ageing_summary', 1) . '.xlsx');
			} elseif ($request->type == 'excel') {
				return Excel::download(new AccountingExport($view), trans_choice('accounting::report.accounts_payable_ageing_summary', 1) . '.xls');
			} elseif ($request->type == 'csv') {
				return Excel::download(new AccountingExport($view), trans_choice('accounting::report.accounts_payable_ageing_summary', 1) . '.csv');
			}
		}

		return view('accounting::report.accounts_payable_ageing_summary')->with($compact_data);
	}

    public function accounts_payable_ageing_detail(Request $request)
    {
        try {
            $start_date = $request->start_date ?: $this->default_start_date;
            $end_date = $request->end_date ?: $this->default_end_date;
            $location_id = $request->apad_list_filter_location_id;
            $business_sites_id = $request->apad_list_filter_site_id;
            $business_units_id = $request->apad_list_filter_unit_id;

            // Base query with LEFT JOIN
            $query = Transaction::where('transactions.type', 'purchase')
                ->where('transactions.payment_status', '!=', 'paid')
                ->join('journal_entries', 'journal_entries.id', '=', 'transactions.journal_entry_id')
                ->join('chart_of_accounts', 'chart_of_accounts.id', '=', 'journal_entries.chart_of_account_id')
                ->leftJoin('account_subtypes', 'account_subtypes.id', '=', 'chart_of_accounts.account_subtype_id')
                ->leftJoin('account_detail_types', 'account_detail_types.id', '=', 'chart_of_accounts.account_detail_type_id')
                ->where('transactions.business_id', session('business.id'))
                ->when($start_date, function ($query) use ($start_date, $end_date) {
                    $query->whereBetween('transactions.transaction_date', [$start_date, $end_date]);
                })
                ->when($location_id, function ($query) use ($location_id) {
                    $query->where('transactions.location_id', $location_id);
                })
                ->when($business_sites_id, function ($query) use ($business_sites_id) {
                    $query->where('journal_entries.business_sites_id', $business_sites_id);
                })
                ->when($business_units_id, function ($query) use ($business_units_id) {
                    $query->where('journal_entries.business_units_id', $business_units_id);
                });

            // Select data with all needed fields
            $data = $query->select(
                'transactions.id',
                'transactions.transaction_date',
                'transactions.payment_status',
                'transactions.ref_no',
                'transactions.total_before_tax',
                'transactions.tax_amount',
                'journal_entries.transaction_type',
                'chart_of_accounts.id as chart_of_account_id',
                'chart_of_accounts.name as chart_of_account',
                'account_subtypes.id as account_subtype_id',
                'account_subtypes.name as account_subtype',
                'account_detail_types.name as account_detail_type'
            )->get();

            // Calculate amount_due and days_passed
            $data = $data->map(function($item) {
                $amount_due = $item->total_before_tax + $item->tax_amount;
                $transaction_date = Carbon::parse($item->transaction_date);
                $days = $transaction_date->diffInDays(now(), false);

                \Log::info("Days calculation for {$item->transaction_date}:", [
                    'days' => $days,
                    'transaction_date' => $transaction_date->format('Y-m-d'),
                    'now' => now()->format('Y-m-d')
                ]);

                $item->amount_due = $amount_due;

                if($days <= 30) {
                    $item->days_passed = 'one_to_thirty_past_due';
                } elseif($days <= 60) {
                    $item->days_passed = 'thirty_one_to_sixty_past_due';
                } elseif($days <= 90) {
                    $item->days_passed = 'sixty_one_to_ninety_past_due';
                } elseif($days <= 180) {
                    $item->days_passed = 'ninety_one_to_one_hundred_and_eighty_past_due';
                } elseif($days <= 360) {
                    $item->days_passed = 'one_hundred_and_eighty_one_to_three_hundred_and_sixty_past_due';
                } else {
                    $item->days_passed = 'three_hundred_and_sixty_one_and_over_past_due';
                }

                // Handle null values for subtypes
                if (empty($item->account_subtype)) {
                    $item->account_subtype = 'Uncategorized';
                    $item->account_subtype_id = 0;
                }
                if (empty($item->account_detail_type)) {
                    $item->account_detail_type = 'Uncategorized';
                }

                return $item;
            });

            // Get days passed options from Transaction model
            $days_passed_options = Transaction::getDaysPassedOptions();

            // Group and sort data by days_passed order in options
            $data = $data->sortBy(function($item) use ($days_passed_options) {
                return array_search($item->days_passed, array_keys($days_passed_options));
            });

            // Get all required dropdown data
            $business_locations = BusinessLocation::forDropdown(session('business.id'), false);
            $businessSites = BusinessEntities::forDropdown(session('business.id'), false);
            $businessUnits = BusinessUnits::forDropdown(session('business.id'), false);
            $currency_code = currency_code();

            $account_subtype_ids = $data->pluck('account_subtype_id')->unique()->filter();
            $account_subtypes = AccountSubtype::forBusiness()
                ->whereIn('id', $account_subtype_ids)
                ->active()
                ->get();

            $compact_data = compact(
                'start_date', 'end_date', 'location_id', 'business_sites_id', 'business_units_id',
                'data', 'business_locations', 'currency_code', 'account_subtypes',
                'days_passed_options', 'businessSites', 'businessUnits'
            );

            if ($request->download) {
                $view = view('accounting::report.accounts_payable_ageing_detail_pdf', $compact_data);

                if ($request->type == 'pdf') {
                    $pdf = PDF::loadView(theme_view_file('accounting::report.accounts_payable_ageing_detail_pdf'), $compact_data);
                    return $pdf->download(trans_choice('accounting::report.accounts_payable_ageing_detail', 1) . '.pdf');
                } elseif ($request->type == 'excel_2007') {
                    return Excel::download(new AccountingExport($view), trans_choice('accounting::report.accounts_payable_ageing_detail', 1) . '.xlsx');
                } elseif ($request->type == 'excel') {
                    return Excel::download(new AccountingExport($view), trans_choice('accounting::report.accounts_payable_ageing_detail', 1) . '.xls');
                } elseif ($request->type == 'csv') {
                    return Excel::download(new AccountingExport($view), trans_choice('accounting::report.accounts_payable_ageing_detail', 1) . '.csv');
                }
            }

            // Setelah base query
            $query_log = DB::getQueryLog();
            \Log::info('Base Query:', ['query' => $query_log]);

// Setelah get data
            \Log::info('Raw Data:', ['data' => $data->toArray()]);

// Setelah map dan calculate
            \Log::info('After Calculate:', [
                'sample_data' => $data->take(3)->toArray(),
                'total_records' => $data->count()
            ]);

// Setelah sort
            \Log::info('Sort Result:', [
                'days_passed_options' => $days_passed_options,
                'sorted_days' => $data->pluck('days_passed')->toArray()
            ]);

// Sebelum return view
            \Log::info('Final Data:', [
                'account_subtypes' => $account_subtypes->toArray(),
                'totals' => [
                    'records' => $data->count(),
                    'amount' => $data->sum('amount_due')
                ]
            ]);

            return view('accounting::report.accounts_payable_ageing_detail')->with($compact_data);

        } catch (\Exception $e) {
            \Log::error('Error in accounts_payable_ageing_detail:', [
                'message' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            throw $e;
        }
    }

	public function budget_overview(Request $request)
	{
		$location_id          = $request->bo_list_filter_location_id;
		$business_sites_id    = $request->bo_list_filter_site_id;
		$business_units_id    = $request->bo_list_filter_unit_id;
		$entity_type          = $request->entity_type;
		$financial_year_start = Business::findOrFail(session('business.id'))->fy_start_month;
		$account_types        = ChartOfAccount::forBusiness()
			->where('active', 1)
			->distinct('account_type')
			->when($location_id, function ($query) use ($location_id) {
				$query->where('business_entities_id', $location_id);
			})
			->when($business_sites_id, function ($query) use ($business_sites_id) {
				$query->where('business_sites_id', $business_sites_id);
			})
			->when($business_units_id, function ($query) use ($business_units_id) {
				$query->where('business_units_id', $business_units_id);
			})
			->whereNotNull('account_type')
			->get(['account_type'])
			->pluck('account_type');

		$financial_year       = !empty(request()->year) ? request()->year : BudgetService::getCurrentFinancialYear($financial_year_start);
		$months               = (new BudgetService($financial_year_start, $financial_year))->getMonths();
		$calendar_year        = get_calendar_year();
		$param = [];

		if (isset($location_id)) {
			$param[] = "bo_list_filter_location_id=$location_id";
		}

		if (isset($business_sites_id)) {
			$param[] = "bo_list_filter_site_id=$business_sites_id";
		}

		if (isset($business_units_id)) {
			$param[] = "bo_list_filter_unit_id=$business_units_id";
		}

		$url                  = (object)[
			'monthly'   => url("report/accounting/budget_overview?view=monthly&" . implode("&", $param) . "&year=$financial_year"),
			'quarterly' => url("report/accounting/budget_overview?view=quarterly&" . implode("&", $param) . "&year=$financial_year"),
		];

		$filters              = [
			'view' => $request->view,
			'year' => $request->year,
		];

		$page_title = ucfirst($request->view) . ' ' . trans_choice('accounting::general.budget', 1) . ' - ' . $financial_year . ' ' . trans_choice('accounting::general.financial_year', 1);

		$chart_of_accounts_by_type = collect([]);

		foreach ($account_types as $account_type) {
			$chart_of_account = ChartOfAccount::with('budget')
				->where('active', 1)
				->where('account_type', $account_type)
				->when($entity_type, function ($query) use ($entity_type) {
					$query->whereHas('coaHasLocations', function ($query) use ($entity_type) {
						$query->whereHas('businessLocation', function ($query) use ($entity_type) {
							$query->where('entity_type', $entity_type);
						});
					});
				})
				->when($location_id, function ($query) use ($location_id) {
					$query->where('business_entities_id', $location_id);
				})
				->when($business_sites_id, function ($query) use ($business_sites_id) {
					$query->where('business_sites_id', $business_sites_id);
				})
				->when($business_units_id, function ($query) use ($business_units_id) {
					$query->where('business_units_id', $business_units_id);
				})
				->get();

			$chart_of_account->yearly_total = $chart_of_account->pluck('budget.yearly')->sum();
			$chart_of_accounts_by_type->put($account_type, $chart_of_account);
		}

		$chart_of_accounts = ChartOfAccount::forBusiness()->with('budget')->where('active', 1)->get();
		$business_locations = BusinessLocation::forDropdown(session('business.id'), false);
		$businessSites = BusinessEntities::forDropdown(session('business.id'), false);
		$businessUnits = BusinessUnits::forDropdown(session('business.id'), false);
		$chart_of_accounts->yearly_total = $chart_of_accounts->pluck('budget.yearly')->sum();

		$compact_data = compact(
			'chart_of_accounts_by_type',
			'chart_of_accounts',
			'months',
			'calendar_year',
			'financial_year_start',
			'financial_year',
			'url',
			'account_types',
			'filters',
			'page_title',
			'business_locations',
			'businessSites',
			'businessUnits'
		);

		//check if we should download
		if ($request->download) {
			$view = view('accounting::report.budget.budget_overview_pdf', $compact_data);

			if ($request->type == 'pdf') {
				$pdf = PDF::loadView(theme_view_file('accounting::report.budget.budget_overview_pdf'), $compact_data);
				return $pdf->download($page_title . '.pdf');
			} elseif ($request->type == 'excel_2007') {
				return Excel::download(new AccountingExport($view), $page_title . '.xlsx');
			} elseif ($request->type == 'excel') {
				return Excel::download(new AccountingExport($view), $page_title . '.xls');
			} elseif ($request->type == 'csv') {
				return Excel::download(new AccountingExport($view), $page_title . '.csv');
			}
		}

		return view('accounting::report.budget.budget_overview')->with($compact_data);
	}

	public function journal(Request $request)
	{
		$start_date          = $request->start_date ?: $this->default_start_date;
		$end_date            = $request->end_date ?: $this->default_end_date;
		$location_id         = $request->journal_list_filter_location_id;
		$business_sites_id   = $request->journal_list_filter_site_id;
		$business_units_id   = $request->journal_list_filter_unit_id;
		$data                = [];
		// $business_locations  = BusinessLocation::getDropdownCollection ( session ( 'business.id' ) );
		$business_locations = BusinessLocation::forDropdown(session('business.id'), false);
		$businessSites      = BusinessEntities::forDropdown(session('business.id'), false);
		$businessUnits      = BusinessUnits::forDropdown(session('business.id'), false);
		$currency_code       = currency_code();
		$chart_of_account_id = $request->chart_of_account_id;
		$account_types       = ChartOfAccount::getAccountTypes();

		$data = JournalEntry::leftJoin("business_locations", "business_locations.id", "journal_entries.location_id")
			->leftJoin("chart_of_accounts", "chart_of_accounts.id", "journal_entries.chart_of_account_id")
			->leftJoin("users", "users.id", "journal_entries.created_by_id")
			->leftJoin("account_subtypes", "account_subtypes.id", "chart_of_accounts.account_subtype_id")
			->leftJoin("account_detail_types", "account_detail_types.id", "chart_of_accounts.account_detail_type_id")
			->when($end_date, function ($query) use ($start_date, $end_date) {
				$query->whereBetween("journal_entries.date", [$start_date, $end_date]);
			})
			->when($location_id, function ($query) use ($location_id) {
				$query->where("journal_entries.location_id", $location_id);
			})
			->when($chart_of_account_id, function ($query) use ($chart_of_account_id) {
				$query->where("journal_entries.chart_of_account_id", $chart_of_account_id);
			})
			->when($business_sites_id, function ($query) use ($business_sites_id) {
				$query->where('journal_entries.business_sites_id', $business_sites_id);
			})
			->when($business_units_id, function ($query) use ($business_units_id) {
				$query->where('journal_entries.business_units_id', $business_units_id);
			})
			->where('business_locations.business_id', session('business.id'))
			->selectRaw("
				journal_entries.id,
				journal_entries.created_by_id,
				journal_entries.location_id,
				journal_entries.date,
				journal_entries.transaction_number,
				SUM(journal_entries.debit) as debit,
				SUM(journal_entries.credit) as credit,
				(SUM(journal_entries.debit) - SUM(journal_entries.credit)) as balance,
				business_locations.name as business_location,
				chart_of_accounts.account_type,
				chart_of_accounts.name as account_name,
				concat(users.first_name,' ',users.last_name) as created_by,
				account_subtypes.name as account_subtype,
				account_detail_types.name as account_detail_type
			")
			->groupBy('chart_of_accounts.account_type')
			->get();

		$compact_data = compact('start_date', 'end_date', 'location_id', 'data', 'business_locations', 'currency_code', 'account_types', 'businessSites', 'businessUnits');

		//check if we should download
		if ($request->download) {
			$view = view('accounting::report.journal_pdf', $compact_data);

			if ($request->type == 'pdf') {
				$pdf = PDF::loadView(theme_view_file('accounting::report.journal_pdf'), $compact_data);
				return $pdf->download(trans_choice('accounting::report.journal', 1) . '.pdf');
			} elseif ($request->type == 'excel_2007') {
				return Excel::download(new AccountingExport($view), trans_choice('accounting::report.journal', 1) . '.xlsx');
			} elseif ($request->type == 'excel') {
				return Excel::download(new AccountingExport($view), trans_choice('accounting::report.journal', 1) . '.xls');
			} elseif ($request->type == 'csv') {
				return Excel::download(new AccountingExport($view), trans_choice('accounting::report.journal', 1) . '.csv');
			}
		}

		return view('accounting::report.journal', $compact_data);
	}

    private function calculateDaysPassed($days) {
        if ($days <= 30) return 'current';
        if ($days <= 60) return '31_60';
        if ($days <= 90) return '61_90';
        if ($days <= 180) return '91_180';
        if ($days <= 360) return '181_360';
        return 'over_360';
    }
}
