<?php

namespace Modules\Accounting\Http\Controllers;

use Exception;
use Illuminate\Contracts\Foundation\Application;
use Illuminate\Contracts\View\Factory;
use Illuminate\Contracts\View\View;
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
		$business_id              = request ()->session ()->get ( 'user.business_id' );

		$perPage             = $request->per_page ?: 20;
		$orderBy             = $request->order_by;
		$orderByDir          = $request->order_by_dir;
		$search              = $request->s;
		$start_date          = $request->start_date;
		$end_date            = $request->end_date;
		$location_id         = $request->location_id;
		$chart_of_account_id = $request->chart_of_account_id;

		$chart_of_account = ChartOfAccount::all ( [ 'id', 'name' ] );

        if ($request->ajax()) {
            $query = $this->journalEntryService->journalEntryData(request());
            return $this->journalDataTablesService->dataTableJournal($query);
        }

		
		$chart_of_accounts = ChartOfAccount::forDropdown ( $business_id, false );
		$business_locations = BusinessLocation::forDropdown ( $business_id, false );
		$businessSites = BusinessEntities::forDropdown($business_id, false);
        $businessUnits = BusinessUnits::forDropdown($business_id, false);

		return view ( 'accounting::journal_entry.index', compact ( 'business_locations', 'businessSites', 'businessUnits', 'chart_of_accounts' ) );
	}

	public function get_journal_entries(Request $request)
	{
		$start_date          = $request->start_date;
		$end_date            = $request->end_date;
		$location_id         = $request->location_id;
		$chart_of_account_id = $request->chart_of_account_id;

		$query = DB::table ( "journal_entries" )
		           ->leftJoin ( "business_locations", "business_locations.id", "journal_entries.location_id" )
		           ->leftJoin ( "chart_of_accounts", "chart_of_accounts.id", "journal_entries.chart_of_account_id" )
		           ->leftJoin ( "users", "users.id", "journal_entries.created_by_id" )
		           ->when ( $end_date, function ($query) use ($start_date, $end_date) {
			           $query->whereBetween ( "journal_entries.date", [ $start_date, $end_date ] );
		           } )
		           ->when ( $location_id, function ($query) use ($location_id) {
			           $query->where ( "journal_entries.location_id", $location_id );
		           } )
		           ->when ( $chart_of_account_id, function ($query) use ($chart_of_account_id) {
			           $query->where ( "journal_entries.chart_of_account_id", $chart_of_account_id );
		           } )
		           ->where ( 'business_locations.business_id', session ( 'business.id' ) )
		           ->selectRaw ( "journal_entries.id,journal_entries.date,journal_entries.debit,journal_entries.credit,journal_entries.transaction_number,business_locations.name business_location,chart_of_accounts.account_type,chart_of_accounts.name account_name,concat(users.first_name,' ',users.last_name) created_by" )
		;
		return DataTables::of ( $query )->editColumn ( 'debit', function ($data) {
			if (!empty( $data->debit )) {
				return number_format ( $data->debit, 2 );
			}
		} )->editColumn ( 'credit', function ($data) {
			if (!empty( $data->credit )) {
				return number_format ( $data->credit, 2 );
			}
		} )->editColumn ( 'account_type', function ($data) {
			if ($data->account_type == 'asset') {
				return trans_choice ( 'accounting::general.asset', 1 );
			}
			if ($data->account_type == 'expense') {
				return trans_choice ( 'accounting::general.expense', 1 );
			}
			if ($data->account_type == 'equity') {
				return trans_choice ( 'accounting::general.equity', 1 );
			}
			if ($data->account_type == 'liability') {
				return trans_choice ( 'accounting::general.liability', 1 );
			}
			if ($data->account_type == 'income') {
				return trans_choice ( 'accounting::general.income', 1 );
			}
		} )->editColumn ( 'action', function ($data) {
			$action = '<div class="btn-group"><button type="button" class="btn btn-info btn-xs dropdown-toggle" data-toggle="dropdown" aria-expanded="true"><i class="fa fa-navicon"></i></button> <ul class="dropdown-menu dropdown-menu-right" role="menu">';
			$action .= '<li><a href="' . url ( 'accounting/journal_entry/' . $data->transaction_number . '/show' ) . '" class="">' . trans_choice ( 'accounting::lang.detail', 2 ) . '</a></li>';
			$action .= "</ul></li></div>";
			return $action;
		} )->editColumn ( 'id', function ($data) {
			return '<a href="' . url ( 'accounting/journal_entry/' . $data->transaction_number . '/show' ) . '">' . $data->id . '</a>';
		} )->rawColumns ( [ 'id', 'action' ] )->make ( true );
	}

	/**
	 * Show the form for creating a new resource.
	 * @return Response
	 */
	public function create()
	{
		$chart_of_accounts  = ChartOfAccount::forBusiness ()->where ( 'active', 1 )->orderBy ( 'gl_code' )->get ();
		$payment_types      = PaymentType::getTypesCollection ();
		// $business_locations = BusinessLocation::getDropdownCollection ( session ( 'business.id' ) );
		$business_locations = BusinessLocation::forDropdown ( session ( 'business.id' ), false );
		$businessSites = BusinessEntities::forDropdown(session ( 'business.id' ), false);
        $businessUnits = BusinessUnits::forDropdown(session ( 'business.id' ), false);
		
		$currencies         = Currency::all ();

		return view ( 'accounting::journal_entry.create', compact ( 'chart_of_accounts', 'payment_types', 'business_locations', 'currencies', 'businessSites', 'businessUnits' ) );
	}

	/**
	 * Store a newly created resource in storage.
	 * @param Request $request
	 * @return Response
	 */
	public function store(Request $request)
	{
		$request->validate ( [
			'location_id'        => [ 'required' ],
			'business_sites_id'  => [ 'required' ],
			'business_units_id'  => [ 'required' ],
			'currency_id'        => [ 'required' ],
			'journal_entry_data' => [ 'required', 'array' ], // {'debit', 'credit', 'amount', 'notes'}
			'date'               => [ 'required', 'date' ],
		] );

		foreach ($request->journal_entry_data as $data) {
			try {
				DB::beginTransaction ();

				$payment_detail                   = new PaymentDetail();
				$payment_detail->created_by_id    = Auth::id ();
				$payment_detail->payment_type_id  = $request->payment_type_id;
				$payment_detail->transaction_type = 'journal_manual_entry';
				$payment_detail->save ();

				//debit account
				$transaction_number                 = get_uniqid ();
				$journal_entry                      = new JournalEntry();
				$journal_entry->created_by_id       = Auth::id ();
				$journal_entry->payment_detail_id   = $payment_detail->id;
				$journal_entry->transaction_number  = $transaction_number;
				$journal_entry->location_id         = $request->location_id;
				$journal_entry->business_sites_id               = $request->business_sites_id;
				$journal_entry->business_units_id               = $request->business_units_id;
				$journal_entry->currency_id         = $request->currency_id;
				$journal_entry->chart_of_account_id = $data['debit'];
				$journal_entry->transaction_type    = 'manual_entry';
				$journal_entry->date                = $request->date;
				$date                               = explode ( '-', $request->date );
				$journal_entry->month               = $date[1];
				$journal_entry->year                = $date[0];
				$journal_entry->debit               = $data['amount'];
				$journal_entry->manual_entry        = 1;
				$journal_entry->notes               = $data['notes'];
				$journal_entry->save ();

				//credit account
				$journal_entry                      = new JournalEntry();
				$journal_entry->created_by_id       = Auth::id ();
				$journal_entry->transaction_number  = $transaction_number;
				$journal_entry->payment_detail_id   = $payment_detail->id;
				$journal_entry->location_id         = $request->location_id;
				$journal_entry->business_sites_id   = $request->business_sites_id;
				$journal_entry->business_units_id   = $request->business_units_id;
				$journal_entry->currency_id         = $request->currency_id;
				$journal_entry->chart_of_account_id = $data['credit'];
				$journal_entry->transaction_type    = 'manual_entry';
				$journal_entry->date                = $request->date;
				$date                               = explode ( '-', $request->date );
				$journal_entry->month               = $date[1];
				$journal_entry->year                = $date[0];
				$journal_entry->credit              = $data['amount'];
				$journal_entry->manual_entry        = 1;
				$journal_entry->notes               = $data['notes'];
				$journal_entry->save ();

				activity ()
					->on ( $journal_entry )
					->withProperties ( [ 'id' => $journal_entry->id ] )
					->log ( 'Create Journal Entry' )
				;

				DB::commit ();
			}
			catch ( Exception $e ) {
				DB::rollBack ();
				return (new FlashService())->onException ( $e )->redirectBackWithInput ();
			}
		}

		(new FlashService())->onSave ();
		return redirect ( 'accounting/journal_entry' );
	}

	/**
	 * Show the specified resource.
	 * @param int $id
	 * @return Response
	 */
	public function show($id)
	{
		$data = JournalEntry::where ( 'transaction_number', $id )
		                    ->with ( 'chart_of_account' )
		                    ->with ( 'business_location' ) //Filtered by business_id session
		                    ->with ( 'entities' ) //Filtered by business_id session
		                    ->with ( 'units' ) //Filtered by business_id session
		                    ->with ( 'transactions' ) //Filtered by business_id session
		                    ->get ()
		;
		return view ( 'accounting::journal_entry.show', compact ( 'data' ) );
	}

	/**
	 * Show the form for editing the specified resource.
	 * @param int $id
	 * @return Application|Factory|View
	 */
	public function edit($id)
	{
		return view ( 'accounting::journal_entry.edit' );
	}

	public function reverse($old_transaction_number)
	{
		$journal_entry = JournalEntry::leftJoin ( "business_locations", "business_locations.id", "journal_entries.location_id" )
		                             ->where ( 'transaction_number', $old_transaction_number )
		                             ->where ( 'business_locations.business_id', session ( 'business.id' ) )
		;

		$journal_entry->update ( [ 'reversed' => 1, 'reversible' => 0 ] );
		//create new transactions to reverse these
		$new_transaction_number = uniqid ();

		foreach ($journal_entry->get () as $key) {
			if (empty( $key->debit )) {
				//credit account
				$journal_entry                      = new JournalEntry();
				$journal_entry->created_by_id       = Auth::id ();
				$journal_entry->transaction_number  = $new_transaction_number;
				$journal_entry->payment_detail_id   = $key->payment_detail_id;
				$journal_entry->location_id         = $key->location_id;
				$journal_entry->currency_id         = $key->currency_id;
				$journal_entry->chart_of_account_id = $key->chart_of_account_id;
				$journal_entry->transaction_type    = $key->transaction_type;
				$journal_entry->date                = date ( "Y-m-d" );
				$date                               = explode ( '-', date ( "Y-m-d" ) );
				$journal_entry->month               = $date[1];
				$journal_entry->year                = $date[0];
				$journal_entry->debit               = $key->credit;
				$journal_entry->reference           = $key->reference;
				$journal_entry->manual_entry        = $key->manual_entry;
				$journal_entry->notes               = $key->notes;
				$journal_entry->save ();
			} else {
				//debit account
				$journal_entry                      = new JournalEntry();
				$journal_entry->created_by_id       = Auth::id ();
				$journal_entry->transaction_number  = $new_transaction_number;
				$journal_entry->payment_detail_id   = $key->payment_detail_id;
				$journal_entry->location_id         = $key->location_id;
				$journal_entry->currency_id         = $key->currency_id;
				$journal_entry->chart_of_account_id = $key->chart_of_account_id;
				$journal_entry->transaction_type    = $key->transaction_type;
				$journal_entry->date                = date ( "Y-m-d" );
				$date                               = explode ( '-', date ( "Y-m-d" ) );
				$journal_entry->month               = $date[1];
				$journal_entry->year                = $date[0];
				$journal_entry->credit              = $key->debit;
				$journal_entry->reference           = $key->reference;
				$journal_entry->manual_entry        = $key->manual_entry;
				$journal_entry->notes               = $key->notes;
				$journal_entry->save ();
			}
		}
		activity ()
			->on ( $journal_entry )
			->withProperties ( [ 'id' => $journal_entry->id ] )
			->log ( 'Reverse Journal Entry' )
		;
		(new FlashService())->onSave ();
		return redirect ()->back ()->with ( "transaction_number", $new_transaction_number );
	}
}
