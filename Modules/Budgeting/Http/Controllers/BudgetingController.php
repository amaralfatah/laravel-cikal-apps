<?php

namespace Modules\Budgeting\Http\Controllers;

use App\Business;
use App\BusinessEntities;
use App\BusinessUnits;
use App\Services\CoreServices;
use Illuminate\Contracts\Support\Renderable;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Modules\Accounting\Entities\BusinessLocation;
use Modules\Accounting\Entities\ChartOfAccount;
use Modules\Budgeting\Entities\BudgetRequests;
use Modules\Budgeting\Services\BudgetService;
use DB;

class BudgetingController extends Controller
{
    protected CoreServices $coreServices;

    public function __construct(coreServices $coreServices) {
        $this->coreServices = $coreServices;
    }

	/**
	 * Display a listing of the resource.
	 * @return Renderable
	 */
	public function index()
	{
        $business_id = auth()->user()->business_id;
		$financial_year_start = Business::findOrFail ( session ( 'business.id' ) )->fy_start_month;
		$chart_of_accounts    = ChartOfAccount::forBusiness ()->with ( 'budget' )->where ( 'active', 1 )->get ();
		$financial_year       = !empty( request ()->year ) ? request ()->year : BudgetService::getCurrentFinancialYear ( $financial_year_start );
		$months               = (new BudgetService( $financial_year_start, $financial_year ))->getMonths ();
		$calendar_year        = get_calendar_year ();
		$url                  = (object)[
			'monthly'   => url ( "budget?view=monthly&year=$financial_year" ),
			'quarterly' => url ( "budget?view=quarterly&year=$financial_year" ),
			'semester'  => url ( "budget?view=semester&year=$financial_year" ),
			'yearly'    => url ( "budget?view=yearly&year=$financial_year" ),
		];
        
        if (request()->ajax()) {
            $budgetRequest = BudgetRequests::leftjoin (
				                             'business_locations as bl',
				                             'budget_requests.business_entities_id',
				                             '=',
				                             'bl.id')
                ->leftJoin('business_locations_sites as bls', 'budget_requests.business_sites_id', '=', 'bls.id')
                ->leftJoin('business_units as bu', 'budget_requests.business_units_id', '=', 'bu.id')
            ;
        }
		return view ( 'budgeting::layouts.partials.budgeting.index', compact ( 'chart_of_accounts', 'months', 'calendar_year', 'financial_year_start', 'financial_year', 'url' ) );
	}

	public function owner()
	{
        $business_id = auth()->user()->business_id;
		$financial_year_start = Business::findOrFail ( session ( 'business.id' ) )->fy_start_month;
		$chart_of_accounts    = ChartOfAccount::forBusiness ()->with ( 'budget' )->where ( 'active', 1 )->get ();
		$financial_year       = !empty( request ()->year ) ? request ()->year : BudgetService::getCurrentFinancialYear ( $financial_year_start );
		$months               = (new BudgetService( $financial_year_start, $financial_year ))->getMonths ();
		$calendar_year        = get_calendar_year ();
		$url                  = (object)[
			'monthly'   => url ( "budget/owner?view=monthly&year=$financial_year" ),
			'quarterly' => url ( "budget/owner?view=quarterly&year=$financial_year" ),
			'semester'  => url ( "budget/owner?view=semester&year=$financial_year" ),
			'yearly'    => url ( "budget/owner?view=yearly&year=$financial_year" ),
		];

        if (request()->ajax()) {
            $query = BudgetRequests::query()
                ->select('bl.name as entities_name', 'bls.name as sites_name', 'bu.name as units_name', 'budget_requests.desc',
                'budget_requests.budget_type', 'budget_requests.amount', 'budget_requests.coa', 'budget_requests.created_at as date', 'budget_requests.status', 'budget_requests.invoice_type', 'coas.name as coa_name',
                DB::raw ( "CONCAT(COALESCE(users.surname, ''),' ',COALESCE(users.first_name, ''),' ',COALESCE(users.last_name,'')) as added_by" ))
                ->leftjoin (
				                             'business_locations as bl',
				                             'budget_requests.business_entities_id',
				                             '=',
				                             'bl.id')
                ->leftJoin('business_locations_sites as bls', 'budget_requests.business_sites_id', '=', 'bls.id')
                ->leftJoin('chart_of_accounts as coas', 'budget_requests.coa', '=', 'coas.id')
                ->leftJoin('business_units as bu', 'budget_requests.business_units_id', '=', 'bu.id')
                ->leftJoin('users', 'budget_requests.created_by', '=', 'users.id')
                ->orderBy('budget_requests.id', 'desc');
            return datatables()->eloquent($query)
                               ->editColumn (
				                                  'amount',
				                                  '<span class="amount" data-orig-value="{{$amount}}">@format_currency($amount)</span>'
			                                  )
                               ->editColumn (
				                                  'date',
				                                  '{{@format_datetime($date)}}'
			                                  )
                               ->rawColumns(['amount', 'date'])
                               ->make(true);

        }
        $businessEntities   = BusinessLocation::forDropdown($business_id);
        $businessSites      = BusinessEntities::forDropdown($business_id);
        $businessUnits      = BusinessUnits::forDropdown($business_id);
        $coa                = ChartOfAccount::forDropdown($business_id);
		return view ( 'budgeting::layouts.partials.budgeting.budget_owner', compact ( 'chart_of_accounts',
            'months', 'calendar_year', 'coa', 'businessUnits', 'businessSites', 'businessEntities', 'financial_year_start', 'financial_year', 'url' )
        );
	}

	public function create()
	{
         $business_id = auth()->user()->business_id;
         $businessEntities   = BusinessLocation::forDropdown($business_id);
         $businessSites      = BusinessEntities::forDropdown($business_id);
         $businessUnits      = BusinessUnits::forDropdown($business_id);
         $coa                = ChartOfAccount::forDropdown($business_id);
		return view ('budgeting::budget.create', compact('businessEntities', 'businessSites', 'businessUnits', 'coa'));
	}

	/**
	 * Store a newly created resource in storage.
	 * @param Request $request
	 * @return array
     */
	public function store(Request $request)
	{
		if (!auth()->user()->can('budgeting.save')){
            abort(403, 'Tidak ada akses');
        }

        try {
            $input = $request->only( [
				'business_entities_id', 'business_sites_id', 'business_units_id', 'budget_type',
                'invoice_type', 'amount',
                'coa', 'desc', 'status', 'created_by'
			] );
            $input['status'] = 'pending';
            $input['created_by'] = auth()->user()->id;
            BudgetRequests::create($input);
            $output = [
				'success' => true,
				'msg'     => __ ( 'Successfully added !' ),
			];
        } catch (\Exception $e) {
            \Log::emergency ( 'File:' . $e->getFile () . 'Line:' . $e->getLine () . 'Message:' . $e->getMessage () );

			$output = [
				'success' => false,
				'msg'     => __ ( 'messages.something_went_wrong' ),
			];
        }

        return $output;
	}

	/**
	 * Show the specified resource.
	 * @param int $id
	 * @return Renderable
	 */
	public function show($id)
	{
		return view ( 'budgeting::show' );
	}

	/**
	 * Show the form for editing the specified resource.
	 * @param int $id
	 * @return Renderable
	 */
	public function edit($id)
	{
		return view ( 'budgeting::edit' );
	}

	/**
	 * Update the specified resource in storage.
	 * @param Request $request
	 * @param int $id
	 * @return void
	 */
	public function update(Request $request, $id)
	{
		//
	}

	/**
	 * Remove the specified resource from storage.
	 * @param int $id
	 * @return void
	 */
	public function destroy($id)
	{
		//
	}

    public function getBusinessUnits($id, Request $request): mixed {
       return $this->coreServices->getBusinessUnits($id, $request);
    }

    public function getBusinessSites($id, $request): mixed
    {
        return $this->coreServices->getBusinessSites($id, $request);
    }
}
