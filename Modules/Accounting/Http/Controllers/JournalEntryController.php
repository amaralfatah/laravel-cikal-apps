<?php

namespace Modules\Accounting\Http\Controllers;

use Exception;
use Illuminate\Contracts\Foundation\Application;
use Illuminate\Contracts\View\Factory;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Modules\Accounting\Entities\PaymentType;
use Modules\Accounting\Entities\BusinessLocation as entitiesBusinessLocation;
use App\BusinessLocation;
use App\BusinessEntities;
use App\BusinessUnits;
use Modules\Accounting\Entities\Currency;
use Modules\Accounting\Entities\PaymentDetail;
use Modules\Accounting\Services\FlashService;
use App\Utils\Util;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Modules\Accounting\Entities\ChartOfAccount;
use Modules\Accounting\Entities\JournalEntry;
use Throwable;
use Yajra\DataTables\DataTableAbstract;
use Yajra\DataTables\EloquentDataTable;
use Yajra\DataTables\Facades\DataTables;
use Modules\Accounting\Services\JournalEntryService;
use Modules\Accounting\Services\Datatables\JournalDataTablesService;

class JournalEntryController extends Controller
{
	public Util $commonUtil;
	public JournalEntryService $journalEntryService;
	public JournalDataTablesService $journalDataTablesService;

	public function __construct(Util $commonUtil, JournalEntryService $journalEntryService, JournalDataTablesService $journalDataTablesService)
	{
		$this->commonUtil = $commonUtil;
		$this->journalEntryService = $journalEntryService;
		$this->journalDataTablesService = $journalDataTablesService;
	}

	/**
	 * Display a listing of the resource.
	 * @return Application|Factory|View|DataTableAbstract|EloquentDataTable
	 * @throws Exception
	 */
	public function index(Request $request)
	{
		$business_id = $request->session()->get('user.business_id');

		if ($request->ajax()) {
			$query = $this->journalEntryService->journalEntryData($request);
			return $this->journalDataTablesService->dataTableJournal($query);
		}

		$business_locations = BusinessLocation::forDropdown($business_id, false);
		$businessSites = BusinessEntities::forDropdown($business_id, false);
		$businessUnits = BusinessUnits::forDropdown($business_id, false);

		return view('accounting::journal_entry.index', compact('business_locations', 'businessSites', 'businessUnits'));
	}

	/**
	 * Show the form for creating a new resource.
	 * @return Application|Factory|View
	 */
	public function create()
	{
		$chart_of_accounts  = ChartOfAccount::forBusiness()->where('active', 1)->orderBy('gl_code')->get();
		$payment_types      = PaymentType::getTypesCollection();
		// $business_locations = BusinessLocation::getDropdownCollection ( session ( 'business.id' ) );
		$business_locations = BusinessLocation::forDropdown(session('business.id'), false);
		$businessSites = BusinessEntities::forDropdown(session('business.id'), false);
		$businessUnits = BusinessUnits::forDropdown(session('business.id'), false);

		$currencies         = Currency::all();

        // Modifikasi query untuk journal_entries
        $journal_entries = JournalEntry::select('transaction_number')
            ->groupBy('transaction_number')
            ->orderBy('created_at', 'desc')
            ->get()
            ->pluck('transaction_number', 'transaction_number')
            ->toArray();

		return view('accounting::journal_entry.create', compact(
            'chart_of_accounts',
            'payment_types',
            'business_locations',
            'currencies',
            'businessSites',
            'businessUnits',
            'journal_entries',

        ));
	}

	/**
	 * Store a newly created resource in storage.
	 * @param  Request  $request
	 * @return RedirectResponse|Response
	 * @throws Throwable
	 */
	public function store(Request $request): RedirectResponse|Response
	{
		$request->validate([
			'location_id'        => ['required'],
			'business_sites_id'  => ['required'],
			'business_units_id'  => ['required'],
			'currency_id'        => ['required'],
			'journal_entry_data' => ['required', 'array'], // {'debit', 'credit', 'amount', 'notes'}
			'date'               => ['required', 'date'],
		]);

		foreach ($request->journal_entry_data as $data) {
			try {
				DB::beginTransaction();
				$amount = preg_replace('/[^0-9]/', '', $data['amount']);
				$payment_detail                   = new PaymentDetail();
				$payment_detail->created_by_id    = Auth::id();
				$payment_detail->payment_type_id  = $request->payment_type_id;
				$payment_detail->transaction_type = 'journal_manual_entry';
				$payment_detail->save();

				//debit account
				$transaction_number                 = generateUniqueNumber();
				$journal_entry                      = new JournalEntry();
				$journal_entry->created_by_id       = Auth::id();
				$journal_entry->payment_detail_id   = $payment_detail->id;
				$journal_entry->transaction_number  = $transaction_number;
				$journal_entry->location_id         = $request->location_id;
				$journal_entry->business_sites_id   = $request->business_sites_id;
				$journal_entry->business_units_id   = $request->business_units_id;
				$journal_entry->currency_id         = $request->currency_id;
				$journal_entry->chart_of_account_id = $data['debit'];
				$journal_entry->transaction_type    = 'manual_entry';
				$journal_entry->date                = $request->date;
				$date                               = explode('-', $request->date);
				$journal_entry->month               = $date[1];
				$journal_entry->year                = $date[0];
				$journal_entry->debit               = $amount;
				$journal_entry->manual_entry        = 1;
				$journal_entry->notes               = $data['notes'];
				$journal_entry->save();

				//credit account
				$journal_entry                      = new JournalEntry();
				$journal_entry->created_by_id       = Auth::id();
				$journal_entry->transaction_number  = $transaction_number;
				$journal_entry->payment_detail_id   = $payment_detail->id;
				$journal_entry->location_id         = $request->location_id;
				$journal_entry->business_sites_id   = $request->business_sites_id;
				$journal_entry->business_units_id   = $request->business_units_id;
				$journal_entry->currency_id         = $request->currency_id;
				$journal_entry->chart_of_account_id = $data['credit'];
				$journal_entry->transaction_type    = 'manual_entry';
				$journal_entry->date                = $request->date;
				$date                               = explode('-', $request->date);
				$journal_entry->month               = $date[1];
				$journal_entry->year                = $date[0];
				$journal_entry->credit              = $amount;
				$journal_entry->manual_entry        = 1;
				$journal_entry->notes               = $data['notes'];
				$journal_entry->save();

				activity()
					->on($journal_entry)
					->withProperties(['id' => $journal_entry->id])
					->log('Create Journal Entry');

				DB::commit();
			} catch (Exception $e) {
				DB::rollBack();
				return (new FlashService())->onException($e)->redirectBackWithInput();
			}
		}

		(new FlashService())->onSave();
		return redirect('accounting/journal-entry');
	}

	/**
	 * Show the specified resource.
	 * @param string $id
	 * @return Application|Factory|View
	 */
	public function show(string $id): Application|Factory|View
	{
		$data = JournalEntry::where('transaction_number', $id)
			->with('chart_of_account')
			->with('business_location')
			->with('entities')
			->with('units')
			->with('transactions')
			->with('budget_request')
			->with('enrollment_invoice')
			->get();
		return view('accounting::journal_entry.show', compact('data'));
	}

	/**
	 * Update chart of account for a journal entry
	 * 
	 * @param Request $request
	 * @param int $id
	 * @return \Illuminate\Http\JsonResponse
	 */
	public function updateAccount(Request $request, $id)
	{
		try {
			DB::beginTransaction();
			
			// Validate request
			$request->validate([
				'chart_of_account_id' => 'required|exists:chart_of_accounts,id'
			]);

			// Get journal entry
			$journalEntry = JournalEntry::with(['chart_of_account'])
				->whereHas('business_location', function($query) {
					$query->where('business_id', session('business.id'));
				})
				->findOrFail($id);

			// Check if transaction is reversed
			if ($journalEntry->reversed == 1) {
				return response()->json([
					'success' => false,
					'message' => 'Cannot edit reversed transaction'
				], 422);
			}

			// Store old account for audit
			$oldAccount = $journalEntry->chart_of_account;

			// Get new account
			$newAccount = ChartOfAccount::findOrFail($request->chart_of_account_id);

			// Validate account type compatibility
			if ($oldAccount->account_type != $newAccount->account_type) {
				return response()->json([
					'success' => false,
					'message' => 'Cannot change to different account type'
				], 422);
			}

			// Update account
			$journalEntry->update([
				'chart_of_account_id' => $request->chart_of_account_id
			]);

			// Log activity
			activity()
				->on($journalEntry)
				->withProperties([
					'old_account_id' => $oldAccount->id,
					'old_account_name' => $oldAccount->name,
					'new_account_id' => $newAccount->id, 
					'new_account_name' => $newAccount->name
				])
				->log('Updated journal entry account');

			DB::commit();

			return response()->json([
				'success' => true,
				'message' => 'Account updated successfully'
			]);

		} catch (Exception $e) {
			DB::rollBack();
			return response()->json([
				'success' => false,
				'message' => $e->getMessage()
			], 500);
		}
	}

	/**
	 * Show the form for editing the specified resource.
	 * @param int $id
	 * @return Application|Factory|View
	 */
	public function edit($id)
	{
		return view('accounting::journal_entry.edit');
	}

	public function reverse($old_transaction_number)
	{
		$journal_entry = JournalEntry::leftJoin("business_locations", "business_locations.id", "journal_entries.location_id")
			->where('transaction_number', $old_transaction_number)
			->where('business_locations.business_id', session('business.id'));

		$journal_entry->update(['reversed' => 1, 'reversible' => 0]);
		//create new transactions to reverse these
		$new_transaction_number = generateUniqueNumber();

		foreach ($journal_entry->get() as $key) {
			if (empty($key->debit)) {
				//credit account
				$journal_entry                      = new JournalEntry();
				$journal_entry->created_by_id       = Auth::id();
				$journal_entry->transaction_number  = $new_transaction_number;
				$journal_entry->payment_detail_id   = $key->payment_detail_id;
				$journal_entry->location_id         = $key->location_id;
				$journal_entry->currency_id         = $key->currency_id;
				$journal_entry->chart_of_account_id = $key->chart_of_account_id;
				$journal_entry->transaction_type    = $key->transaction_type;
				$journal_entry->date                = date("Y-m-d");
				$date                               = explode('-', date("Y-m-d"));
				$journal_entry->month               = $date[1];
				$journal_entry->year                = $date[0];
				$journal_entry->debit               = $key->credit;
				$journal_entry->reference           = $key->reference;
				$journal_entry->manual_entry        = $key->manual_entry;
				$journal_entry->notes               = $key->notes;
				$journal_entry->save();
			} else {
				//debit account
				$journal_entry                      = new JournalEntry();
				$journal_entry->created_by_id       = Auth::id();
				$journal_entry->transaction_number  = $new_transaction_number;
				$journal_entry->payment_detail_id   = $key->payment_detail_id;
				$journal_entry->location_id         = $key->location_id;
				$journal_entry->currency_id         = $key->currency_id;
				$journal_entry->chart_of_account_id = $key->chart_of_account_id;
				$journal_entry->transaction_type    = $key->transaction_type;
				$journal_entry->date                = date("Y-m-d");
				$date                               = explode('-', date("Y-m-d"));
				$journal_entry->month               = $date[1];
				$journal_entry->year                = $date[0];
				$journal_entry->credit              = $key->debit;
				$journal_entry->reference           = $key->reference;
				$journal_entry->manual_entry        = $key->manual_entry;
				$journal_entry->notes               = $key->notes;
				$journal_entry->save();
			}
		}
		activity()
			->on($journal_entry)
			->withProperties(['id' => $journal_entry->id])
			->log('Reverse Journal Entry');
		(new FlashService())->onSave();
		return redirect()->back()->with("transaction_number", $new_transaction_number);
	}

	/**
	 * Get paginated list of parent account options.
	 * 
	 * @param  \Illuminate\Http\Request $request
	 * @return \Illuminate\Http\JsonResponse
	 */
	public function getChartOfAccountOptions(Request $request)
	{
		if (!$request->ajax()) {
			abort(404);
		}

		$chartOfAccounts = ChartOfAccount::forBusiness()
			->select(['*', DB::raw('CONCAT(name, " (", gl_code, ")") AS label')])
			->when($request->filled('is_active'), function ($query) use ($request) {
				$query->where('is_active', $request->is_active);
			})
			->when($request->filled('search'), function ($query) use ($request) {
				$query->where(function ($query) use ($request) {
					$query->where('name', 'LIKE', '%' . $request->search . '%')
						->orWhere('gl_code', 'LIKE', '%' . $request->search . '%')
						->orWhere(DB::raw('CONCAT(name, " (", gl_code, ")")'), 'LIKE', '%' . $request->search . '%');
				});
			})
			->when($request->filled('account_type'), function ($query) use ($request) {
				$query->where('account_type', $request->account_type);
			})
			->when($request->filled('entity_type'), function ($query) use ($request) {
				$query->whereHas('coaHasLocations', function ($query) use ($request) {
					$query->whereHas('businessLocation', function ($query) use ($request) {
						$query->where('entity_type', $request->entity_type);
					});
				});
			})
			->orderBy('account_type')
			->orderBy('name')
			->paginate($request->size ?? 15);

		return response()->json(['data' => $chartOfAccounts]);
	}

	/**
	 * Get paginated list of parent account options.
	 * 
	 * @param  \Illuminate\Http\Request $request
	 * @return \Illuminate\Http\JsonResponse
	 */
	public function getJournalEntryIdOptions(Request $request)
	{
		if (!$request->ajax()) {
			abort(404);
		}
		// dd($request->all());
		$journal_entry = JournalEntry::query()
		->leftJoin("business_locations", "business_locations.id", "journal_entries.location_id")
		->leftJoin("business_locations_sites", "business_locations_sites.id", "journal_entries.business_sites_id")
		->leftJoin("business_units", "business_units.id", "journal_entries.business_units_id")
		->where('business_locations.business_id', session('business.id'))
		->leftJoin("chart_of_accounts", "chart_of_accounts.id", "journal_entries.chart_of_account_id")
		->leftJoin("account_subtypes", "account_subtypes.id", "chart_of_accounts.account_subtype_id")
		->leftJoin("account_detail_types", "account_detail_types.id", "chart_of_accounts.account_detail_type_id")
		->leftJoin("users", "users.id", "journal_entries.created_by_id")
		->selectRaw("journal_entries.id,
			journal_entries.created_by_id,
			journal_entries.location_id,
			journal_entries.created_at as date,
			journal_entries.debit,
			journal_entries.credit,
			journal_entries.transaction_number,
			business_locations.name business_location,
			business_locations_sites.name entities_name,
			business_units.name units_name,
			chart_of_accounts.account_type,
			chart_of_accounts.name account_name,
			account_subtypes.name account_subtype,
			account_detail_types.name account_detail_type
		")
		->addSelect(DB::raw("CONCAT(COALESCE(users.surname, ''),' ',COALESCE(users.first_name, ''),' ',COALESCE(users.last_name,'')) as created_by"))
		->groupBy('journal_entries.transaction_number')
		->orderByDesc('journal_entries.created_at');
		if ($request->has(['start', 'end'])) {
			$journal_entry->whereBetween('journal_entries.date', [$request->start, $request->end]);
		}
	
		if ($request->has(['start', 'end'])) {
			$journal_entry->whereBetween('journal_entries.date', [$request->start, $request->end]);
		}
	
		// Filter berdasarkan location_id (entityId)
		if ($request->filled('entityId')) {
			$journal_entry->where('journal_entries.location_id', $request->entityId);
		}
	
		// Filter berdasarkan business_sites_id (siteId)
		if ($request->filled('siteId')) {
			$journal_entry->where('journal_entries.business_sites_id', $request->siteId);
		}
	
		// Filter berdasarkan business_units_id (unitId)
		if ($request->filled('unitId')) {
			$journal_entry->where('journal_entries.business_units_id', $request->unitId);
		}

		// Paginate hasil query
		$journal_entry = $journal_entry->paginate($request->size ?? 15);
		// dd($query->get());
		// $chartOfAccounts = JournalEntry::forBusiness()

		return response()->json(['data' => $journal_entry]);
	}

    public function getJournalEntryDetails($transaction_number)
    {
        $journalEntry = JournalEntry::where('transaction_number', $transaction_number)
            ->select([
                'location_id',
                'business_sites_id',
                'business_units_id',
                'date',
                'transaction_number'
            ])
            ->get();

        return response()->json($journalEntry);
    }
}
