<?php

namespace Modules\Budgeting\Http\Controllers;

use App\Business;
use App\Services\CoreServices;
use Illuminate\Contracts\Support\Renderable;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Modules\Accounting\Entities\ChartOfAccount;
use Modules\Budgeting\Services\BudgetService;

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
		return view ( 'budgeting::layouts.partials.budgeting.index', compact ( 'chart_of_accounts', 'months', 'calendar_year', 'financial_year_start', 'financial_year', 'url' ) );
	}

	public function owner()
	{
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
		return view ( 'budgeting::layouts.partials.budgeting.budget_owner', compact ( 'chart_of_accounts', 'months', 'calendar_year', 'financial_year_start', 'financial_year', 'url' ) );
	}

	public function create()
	{
		return view ( 'budgeting::create' );
	}

	/**
	 * Store a newly created resource in storage.
	 * @param Request $request
	 * @return Renderable
	 */
	public function store(Request $request)
	{
		//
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
