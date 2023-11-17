<?php

namespace Modules\Budgeting\Http\Controllers;

use App\Business;
use App\BusinessEntities;
use App\BusinessUnits;
use App\Services\CoreServices;
use Doctrine\DBAL\Exception;
use Illuminate\Contracts\Support\Renderable;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Modules\Accounting\Entities\BusinessLocation;
use Modules\Accounting\Entities\ChartOfAccount;
use Modules\Budgeting\Entities\BudgetRequests;
use Modules\Budgeting\Entities\BudgetStatus;
use Modules\Budgeting\Services\BudgetService;
use App\Utils\{ContactUtil, ModuleUtil, ProductUtil, TransactionUtil, Util};

class BudgetingController extends Controller
{
    protected CoreServices $coreServices;
    protected BudgetService $budgetService;
    protected array $statusColor;
    protected array $status;
    protected Util $commonUtil;

    public function __construct(coreServices $coreServices, BudgetService $budgetService, Util $commonUtil) {
        $this->coreServices = $coreServices;
        $this->budgetService = $budgetService;
        $this->commonUtil = $commonUtil;
        $this->statusColor = [
            'cancelled' => 'bg-red',
            'pending' => 'bg-red',
            'on_process' => 'bg-info',
            'approved' => 'bg-green',
        ];
        $this->status = [
            'cancelled' => 'Pending',
            'pending' => 'Pending',
            'on_process' => 'Process',
            'approved' => 'Approved',
        ];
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
       // return dd(action([ \Modules\Budgeting\Http\Controllers\BudgetingController::class, 'edit'], ['budget_request' => 9]));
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
        $is_user_admin = $this->commonUtil->is_admin(auth()->user(), $business_id);
        if (request()->ajax()) {
            $query = $this->budgetService->getDetailBudgetRequest();
            if (!$is_user_admin) {
                $user_id = auth()->user()->id;
                $query->where(function ($query) use ($user_id){
                    $query->where('budget_requests.created_by', $user_id);
                });
            }
            return datatables()->eloquent($query)
                 ->addColumn('action', function($row) {
                    $html = '<div class="btn-group">
                                <button class="btn btn-warning dropdown-toggle btn-xs" type="button"  data-toggle="dropdown" aria-expanded="false">
                                    '.__("messages.action").'
                                    <span class="caret"></span>
                                    <span class="sr-only">
                                    '.__("messages.action").'
                                    </span>
                                </button>';

                    $html .= '<ul class="dropdown-menu dropdown-menu-left" role="menu">';

                    if (auth()->user()->can("budgeting.view") || auth()->user()->can("budgeting.create")) {
                            $html .= '<li>
                                <a href="'.action([ \Modules\Budgeting\Http\Controllers\BudgetingController::class, 'show'], ['budget_request' => $row->id]) . '" class="cursor-pointer"><i class="fa fa-light fa-eye"></i> ' . __("messages.view") . '
                                </a>
                                </li>';
                    }


                   /* $html .='<li>
                    <a href="'.action([ \Modules\Budgeting\Http\Controllers\BudgetingController::class, 'edit'], [ 'budget_request' => $row->id]) . '" target="_blank"><i class="fa fa-light fa-edit"></i> ' . __('messages.print') . '
                    </a>
                </li>';*/
                   /* $html .='<li>
                    <a href="'.action([ \Modules\Budgeting\Http\Controllers\BudgetingController::class, 'changeStatus'], [ 'id' => $row->id]) . '" ><i class="fa fa-light fa-edit edit_budget_status"></i> ' . __('Change Status') . '
                    </a>
                </li>';*/
                    return $html;
                })
                 ->editColumn('status', function($row) {
                    return '<a data-href="' . action([BudgetingController::class, 'changeStatus'], ['id' => $row->id]) . '" class="edit_budget_status cursor-pointer" data-orig-value="' . $row->status . '" data-status-name="' . $row->status . '">
                                <span class="label" style="background-color:' . $row->status_color . ';" >
                                    ' . $row->status_name . '
                                </span>
                            </a>
                        ';
                })
               ->editColumn (
                   'amount',
                   '<span class="amount" data-orig-value="{{$amount}}">@format_currency($amount)</span>'
                              )
               ->editColumn (
                   'date',
                   '{{@format_datetime($date)}}'
                              )
               ->rawColumns(['action', 'amount', 'date', 'status'])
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
		//return view ( 'budgeting::show' );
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

    public function changeStatus($id)
    {
        $business_id = auth()->user()->business_id;
        if (request()->ajax()) {
            $query = $this->budgetService->getDetailBudgetRequest()->findOrFail($id);
            $status = BudgetStatus::fordropdown($business_id);
            return view('budgeting::layouts.partials.budgeting.change_status', compact('query', 'status'));
        }
    }

    public function updateStatus($id, Request $request)
    {
         if ($request->ajax()) {
             try {
                 $budgetRequest = BudgetRequests::findOrFail($id);
                 $budgetRequest->status = $request->status_id;
                 $budgetRequest->save();
                 $output = ['success' => true,
                    'msg' => __("lang_v1.success")
                ];
             } catch (Exception $e) {
                  $output = ['success' => false,
                    'msg' => __('messages.something_went_wrong')
                ];
             }
             return $output;
         }


    }

    public function getBusinessUnits($id, Request $request): mixed {
       return $this->coreServices->getBusinessUnits($id, $request);
    }

    public function getBusinessSites($id, $request): mixed
    {
        return $this->coreServices->getBusinessSites($id, $request);
    }
}
