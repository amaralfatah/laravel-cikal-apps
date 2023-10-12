<?php

namespace Modules\Budgeting\Http\Controllers;
use App\Business;
use Illuminate\Contracts\Support\Renderable;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Modules\Accounting\Services\FlashService;
use Exception;
use Modules\Accounting\Entities\Budget;
use Modules\Accounting\Entities\ChartOfAccount;
use Modules\Accounting\Services\BudgetService;

class BudgetingController extends Controller
{
	/**
	 * Display a listing of the resource.
	 * @return Renderable
	 */
	public function index()
	{
		$financial_year_start = Business::findOrFail(session('business.id'))->fy_start_month;
        $chart_of_accounts = ChartOfAccount::forBusiness()->with('budget')->where('active', 1)->get();
        $financial_year = !empty(request()->year) ? request()->year : BudgetService::getCurrentFinancialYear($financial_year_start);
        $months = (new BudgetService($financial_year_start, $financial_year))->getMonths();
        $calendar_year = get_calendar_year();
        $url = (object)[
            'monthly' => url("budgeting?view=monthly&year=$financial_year"),
            'quarterly' => url("budgeting?view=quarterly&year=$financial_year"),
            'semester' => url("budgeting?view=semester&year=$financial_year"),
            'yearly' => url("budgeting?view=yearly&year=$financial_year"),
        ];
		return view( 'budgeting::index',compact('chart_of_accounts', 'months', 'calendar_year', 'financial_year_start', 'financial_year', 'url') );
	}
	public function owner()
	{
		$financial_year_start = Business::findOrFail(session('business.id'))->fy_start_month;
        $chart_of_accounts = ChartOfAccount::forBusiness()->with('budget')->where('active', 1)->get();
        $financial_year = !empty(request()->year) ? request()->year : BudgetService::getCurrentFinancialYear($financial_year_start);
        $months = (new BudgetService($financial_year_start, $financial_year))->getMonths();
        $calendar_year = get_calendar_year();
        $url = (object)[
            'monthly' => url("budgeting/owner?view=monthly&year=$financial_year"),
            'quarterly' => url("budgeting/owner?view=quarterly&year=$financial_year"),
            'semester' => url("budgeting/owner?view=semester&year=$financial_year"),
            'yearly' => url("budgeting/owner?view=yearly&year=$financial_year"),
        ];
		return view( 'budgeting::budget_owner',compact('chart_of_accounts', 'months', 'calendar_year', 'financial_year_start', 'financial_year', 'url') );
	}

	public function create()
	{
		return view( 'budgeting::create' );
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
		return view( 'budgeting::show' );
	}

	/**
	 * Show the form for editing the specified resource.
	 * @param int $id
	 * @return Renderable
	 */
	public function edit($id)
	{
		return view( 'budgeting::edit' );
	}

	/**
	 * Update the specified resource in storage.
	 * @param Request $request
	 * @param int $id
	 * @return Renderable
	 */
	public function update(Request $request, $id)
	{
		//
	}

	/**
	 * Remove the specified resource from storage.
	 * @param int $id
	 * @return Renderable
	 */
	public function destroy($id)
	{
		//
	}
}
