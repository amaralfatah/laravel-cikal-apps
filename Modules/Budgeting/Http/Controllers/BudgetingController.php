<?php

namespace Modules\Budgeting\Http\Controllers;

use App\Business;
use App\BusinessEntities;
use App\BusinessUnits;
use App\Services\CoreServices;
use App\User;
use Illuminate\Contracts\Support\Renderable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Notification;
use Modules\Accounting\Entities\BusinessLocation;
use Modules\Accounting\Entities\ChartOfAccount;
use Modules\Budgeting\Entities\BudgetApprovals;
use Modules\Budgeting\Entities\BudgetApprovalStatus;
use Modules\Budgeting\Entities\BudgetRequests;
use Modules\Budgeting\Entities\BudgetStatus;
use Modules\Budgeting\Entities\BudgetUserPermissions;
use Modules\Budgeting\Notifications\NotifyBudgetController;
use Modules\Budgeting\Notifications\NotifyBudgetCreator;
use Modules\Budgeting\Notifications\NotifyBudgetOwner;
use Modules\Budgeting\Notifications\NotifyUserRequests;
use Modules\Budgeting\Services\BudgetService;
use App\Utils\{ContactUtil, ModuleUtil, ProductUtil, TransactionUtil, Util};

class BudgetingController extends Controller
{
    protected CoreServices $coreServices;
    protected BudgetService $budgetService;
    protected array $statusColor;
    protected array $status;
    protected Util $commonUtil;

    public function __construct(coreServices $coreServices, BudgetService $budgetService, Util $commonUtil)
    {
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
        $financial_year_start = Business::findOrFail(session('business.id'))->fy_start_month;
        $chart_of_accounts    = ChartOfAccount::forBusiness()->with('budget')->where('active', 1)->get();
        $financial_year       = !empty(request()->year) ? request()->year : BudgetService::getCurrentFinancialYear($financial_year_start);
        $months               = (new BudgetService($financial_year_start, $financial_year))->getMonths();
        $calendar_year        = get_calendar_year();
        $url                  = (object)[
            'monthly'   => url("budget?view=monthly&year=$financial_year"),
            'quarterly' => url("budget?view=quarterly&year=$financial_year"),
            'semester'  => url("budget?view=semester&year=$financial_year"),
            'yearly'    => url("budget?view=yearly&year=$financial_year"),
        ];

        if (request()->ajax()) {
            $budgetRequest = BudgetRequests::leftjoin(
                'business_locations as bl',
                'budget_requests.business_entities_id',
                '=',
                'bl.id'
            )
                ->leftJoin('business_locations_sites as bls', 'budget_requests.business_sites_id', '=', 'bls.id')
                ->leftJoin('business_units as bu', 'budget_requests.business_units_id', '=', 'bu.id');
        }
        return view('budgeting::layouts.partials.budgeting.index', compact('chart_of_accounts', 'months', 'calendar_year', 'financial_year_start', 'financial_year', 'url'));
    }

    /**
     * @throws \Exception
     */
    public function owner()
    {
       // return $entitiesPermitted = auth()->user()->permitted_locations_entities();
        $business_id = auth()->user()->business_id;
        $financial_year_start = Business::findOrFail(session('business.id'))->fy_start_month;
        $chart_of_accounts    = ChartOfAccount::forBusiness()->with('budget')->where('active', 1)->get();
        $financial_year       = !empty(request()->year) ? request()->year : BudgetService::getCurrentFinancialYear($financial_year_start);
        $months               = (new BudgetService($financial_year_start, $financial_year))->getMonths();
        $calendar_year        = get_calendar_year();
        $url                  = (object)[
            'monthly'   => url("budget/owner?view=monthly&year=$financial_year"),
            'quarterly' => url("budget/owner?view=quarterly&year=$financial_year"),
            'semester'  => url("budget/owner?view=semester&year=$financial_year"),
            'yearly'    => url("budget/owner?view=yearly&year=$financial_year"),
        ];
        $is_user_admin = $this->commonUtil->is_admin(auth()->user(), $business_id);
        if (request()->ajax()) {

            $query = $this->budgetService->getDetailBudgetRequest();
            $entitiesPermitted = auth()->user()->permitted_locations_entities();

            if ( $entitiesPermitted != 'all' && auth()->user()->can('budgeting.approval_as_creator')) {
                $query->where(function (Builder $query) use ($entitiesPermitted) {
                    $query->whereIn('budget_requests.business_sites_id', $entitiesPermitted);
                });
            }

            if (auth()->user()->hasAnyPermission(['budgeting.view_only_self'])) {
                $user_id = auth()->user()->id;
                $query->where(function (Builder $query) use ($user_id) {
                    $query->where('budget_requests.created_by', $user_id);
                });
            }

            return datatables()->eloquent($query)
                /*->addColumn('action', function ($row) {
                    $html = '<div class="btn-group">
                    <button class="btn btn-warning dropdown-toggle btn-xs" type="button" data-toggle="dropdown" aria-expanded="false">
                        ' . __("messages.action") . '
                        <span class="caret"></span>
                        <span class="sr-only">
                            ' . __("messages.action") . '
                        </span>
                    </button>';
        
        $html .= '<ul class="dropdown-menu dropdown-menu-left" role="menu">';
        $html .= '<li><a href="#" class="edit-option">Edit</a></li>';
        $html .= '<li><a href="#" class="delete-option">Delete</a></li>';
        $html .= '<li><a href="#" class="show-option">Show</a></li>';
        $html .= '</ul></div>';*/
        

                // ->editColumn('action', function ($data) {
                //     $action = '<div class="btn-group"><button type="button" class="btn btn-info btn-xs dropdown-toggle" data-toggle="dropdown" aria-expanded="true"><i class="fa fa-navicon"></i></button> <ul class="dropdown-menu dropdown-menu-right" role="menu">';
                   
                //     $action .= '<li><a href="' . url('budget/' . $data->id . '/edit') . '" class="">' . trans_choice('accounting::lang.edit', 2) . '</a></li>';
                    
                    
                //     $action .= "</ul></li></div>";
                //     return $action;
            
                

           

                    // /* if (auth()->user()->can("budgeting.view") || auth()->user()->can("budgeting.create")) {
                    //         $html .= '<li>
                    //             <a href="'.action([ \Modules\Budgeting\Http\Controllers\BudgetingController::class, 'show'], ['budget_request' => $row->id]) . '" class="cursor-pointer"><i class="fa fa-light fa-eye"></i> ' . __("messages.view") . '
                    //             </a>
                    //             </li>';
                    // }*/


                    /* $html .='<li>
                    <a href="'.action([ \Modules\Budgeting\Http\Controllers\BudgetingController::class, 'edit'], [ 'budget_request' => $row->id]) . '" target="_blank"><i class="fa fa-light fa-edit"></i> ' . __('messages.print') . '
                    </a>
                </li>';*/
                    /* $html .='<li>
                    <a href="'.action([ \Modules\Budgeting\Http\Controllers\BudgetingController::class, 'changeStatus'], [ 'id' => $row->id]) . '" ><i class="fa fa-light fa-edit edit_budget_status"></i> ' . __('Change Status') . '
                    </a>
                </li>';*/
                    //return $html;
               // })
                ->editColumn('status', function ($row) {
                    return '<a data-href="' . action([BudgetingController::class, 'changeStatus'], ['id' => $row->id]) . '" class="edit_budget_status cursor-pointer" data-orig-value="' . $row->status . '" data-status-name="' . $row->status . '">
                                <span class="label" style="background-color:' . $row->status_color . ';" >
                                    ' . $row->status_name . '
                                </span>
                            </a>
                        ';
                })
                ->editColumn('approval_creator', function ($row) {
                   if (auth()->user()->can('budgeting.approval_as_creator')) {
                       return '<a data-href="' . action([BudgetingController::class, 'changeStatusApprovalCreator'], ['id' => $row->id]) . '" class="edit_budget_status_creator cursor-pointer" data-orig-value="' . $row->status . '" data-status-name="' . $row->status . '">
                                <span class="label" style="background-color:' . $row->approval_color_creator . ';" >
                                    ' . $row->approval_name_creator . '
                                </span>
                            </a>
                        ';
                   }
                   return  '<span class="label" style="background-color:' . $row->approval_color_creator . ';" >
                                    ' . $row->approval_name_creator . '
                                </span>';
                })
                ->editColumn('approval_owner', function ($row) {
                    if (auth()->user()->can('budgeting.approval_as_owner')){
                        return '<a data-href="' . action([BudgetingController::class, 'changeStatusApprovalOwner'], ['id' => $row->id]) . '" class="edit_budget_status_owner cursor-pointer" data-orig-value="' . $row->status . '" data-status-name="' . $row->status . '">
                                <span class="label" style="background-color:' . $row->approval_color_owner . ';" >
                                    ' . $row->approval_name_owner . '
                                </span>
                            </a>
                        ';
                    }
                    return ' <span class="label" style="background-color:' . $row->approval_color_owner . ';" >
                                    ' . $row->approval_name_owner . '
                                </span>';
                })
                ->editColumn('approval_controller', function ($row) {
                    if (auth()->user()->can('budgeting.approval_as_controller')) {
                         return '<a data-href="' . action([BudgetingController::class, 'changeStatusApprovalController'], ['id' => $row->id]) . '" class="edit_budget_status_controller cursor-pointer" data-orig-value="' . $row->status . '" data-status-name="' . $row->status . '">
                                <span class="label" style="background-color:' . $row->approval_color_controller . ';" >
                                    ' . $row->approval_name_controller . '
                                </span>
                            </a>
                        ';
                    }
                   return '<span class="label" style="background-color:' . $row->approval_color_controller . ';" >
                                    ' . $row->approval_name_controller . '
                                </span>';
                })
                ->editColumn(
                    'amount',
                    '<span class="amount" data-orig-value="{{$amount}}">@format_currency($amount)</span>'
                )
                ->editColumn(
                    'date',
                    '{{@format_datetime($date)}}'
                )
                ->rawColumns(['action', 'amount', 'date', 'status', 'approval_creator', 'approval_owner', 'approval_controller'])
                ->make(true);
        }
        $businessEntities   = BusinessLocation::forDropdown($business_id);
        $businessSites      = BusinessEntities::forDropdown($business_id);
        $businessUnits      = BusinessUnits::forDropdown($business_id);
        $coa                = ChartOfAccount::forDropdown($business_id);
        $budgetOwner        = User::forDropdown($business_id, false);
        return view(
            'budgeting::layouts.partials.budgeting.budget_owner',
            compact(
                'chart_of_accounts',
                'months',
                'calendar_year',
                'coa',
                'businessUnits',
                'businessSites',
                'businessEntities',
                'financial_year_start',
                'financial_year',
                'url',
                'budgetOwner'
            )
        );
    }

    public function create()
    {
        $business_id = auth()->user()->business_id;
        $businessEntities   = BusinessLocation::forDropdown($business_id);
        $businessSites      = BusinessEntities::forDropdown($business_id);
        $businessUnits      = BusinessUnits::forDropdown($business_id);
        $coa                = ChartOfAccount::forDropdown($business_id);
        $budgetOwner        = User::forDropdown($business_id);
        return view(
            'budgeting::budget.create',
            compact(
                'businessEntities',
                'businessSites',
                'businessUnits',
                'coa',
                'budgetOwner'
            )
        );
    }

    public function edit($id)
    {
        $business_id = auth()->user()->business_id;
        $businessEntities   = BusinessLocation::forDropdown($business_id);
        $businessSites      = BusinessEntities::forDropdown($business_id);
        $businessUnits      = BusinessUnits::forDropdown($business_id);
        $coa                = ChartOfAccount::forDropdown($business_id);
        $budgetOwner        = User::forDropdown($business_id);
        return view(
            'budgeting::budget.edit',
            compact(
                'businessEntities',
                'businessSites',
                'businessUnits',
                'coa',
                'budgetOwner'
            )
        );
    }

    /**
     * Store a newly created resource in storage.
     * @param Request $request
     * @return array
     */
    public function store(Request $request)
    {
        if (!auth()->user()->can('budgeting.save')) {
            abort(403, 'Tidak ada akses');
        }

        try {
            $users = auth()->user()->business_id;
            $input = $request->only([
                'business_entities_id', 'split_business_entities_id', 'business_sites_id', 'split_business_sites_id',
                'business_units_id', 'split_business_units_id', 'budget_type', 'is_split',
                'invoice_type', 'amount',
                'coa', 'desc', 'status', 'created_by', 'creator', 'owner', 'controller'
            ]);
            $input['budget_no'] = 'BDT'. rand(1111,9999).date('Y');
            if ($input['invoice_type'] == 'split') {
                $input['is_split'] = 1;
            }
            if ( isset($input['creator']) || isset($input['owner']) || isset($input['controller']) ){
                $input['recipient'] = json_encode($input['creator']);
                $input['recipient_owner'] = json_encode($input['owner']);
                $input['recipient_controller'] = json_encode($input['controller']);
            }
            $input['status'] = 2;
            $input['created_by'] = auth()->user()->id;
            $saveBudgetRequest = BudgetRequests::create($input);
            // -- budgeting multi levels
            $approvals['budget_id'] = $saveBudgetRequest->id;
            $approvals['approval_type'] = 'budget_requests';
            $approvals['approval_by_budget_creator'] = $this->budgetService::DEFAULT_APPROVAL_REQUEST;
            $approvals['approval_by_budget_owner'] = $this->budgetService::DEFAULT_APPROVAL_REQUEST;
            $approvals['approval_by_budget_controller'] = $this->budgetService::DEFAULT_APPROVAL_REQUEST;
            $budgetApproval = BudgetApprovals::create($approvals);
            if ($saveBudgetRequest && $budgetApproval) {

                // -- step 1 if user requester request budget has choose creator
                $creator = User::whereHas('roles', function ($q) {
                            return $q->whereIn('name', ['Budget Creator#'.auth()->user()->business_id.' ']); // If the user has one of the roles
                        })->get();
                 $notification = [
                        'msg' => 'Anda mempunyai Budget Request yang telah diajukan.'
                    ];
                    Notification::send($creator, new NotifyUserRequests($notification));

                    $userPermissions = BudgetUserPermissions::select('owner', 'creator', 'requester')
                    ->where('business_entities_id', $input['business_entities_id'])
                    ->where('business_sites_id', $input['business_sites_id'])
                    ->where('business_units_id', $input['business_units_id'])->first();
                    if ($userPermissions) {
                        // --creator
                        $recipients = User::whereIn('id', json_decode($userPermissions->creator))->get();
                        Notification::send($recipients, new NotifyBudgetCreator($saveBudgetRequest));
                        // -- owner
                        $recipientsOwner = User::whereIn('id', json_decode($userPermissions->owner))->get();
                        Notification::send($recipientsOwner, new NotifyBudgetOwner($saveBudgetRequest));
                        // -- controller
                       // $recipientsController = User::whereIn('id', json_decode($saveBudgetRequest->recipient_controller))->get();
                        //Notification::send($recipientsController, new NotifyBudgetController($saveBudgetRequest));
                    }

            }
            $output = [
                'success' => true,
                'msg'     => __('Successfully added !'),
            ];
        } catch (\Exception $e) {
            \Log::emergency('File:' . $e->getFile() . 'Line:' . $e->getLine() . 'Message:' . $e->getMessage());

            $output = [
                'success' => false,
                'msg'     => $e->getMessage() . $e->getLine() // __ ( 'messages.something_went_wrong' ),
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
    // public function edit($id)
    // {
    //     $budget = BudgetRequests::find($id);
    //     return view('budgeting::edit', compact('budget'));
    // }
    


 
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

    public function changeStatusApprovalCreator($id)
    {
        $business_id = auth()->user()->business_id;
        if (request()->ajax()) {
            $query = $this->budgetService->getDetailBudgetRequest()->findOrFail($id);
            $status = BudgetApprovalStatus::fordropdown($business_id);
            return view('budgeting::layouts.partials.budgeting.change_status_creator', compact('query', 'status'));
        }
    }

    public function changeStatusApprovalOwner($id)
    {
        $business_id = auth()->user()->business_id;
        if (request()->ajax()) {
            $query = $this->budgetService->getDetailBudgetRequest()->findOrFail($id);
            $status = BudgetApprovalStatus::fordropdown($business_id);
            return view('budgeting::layouts.partials.budgeting.change_status_owner', compact('query', 'status'));
        }
    }

    public function changeStatusApprovalController($id)
    {
        $business_id = auth()->user()->business_id;
        if (request()->ajax()) {
            $query = $this->budgetService->getDetailBudgetRequest()->findOrFail($id);
            $status = BudgetApprovalStatus::fordropdown($business_id);
            return view('budgeting::layouts.partials.budgeting.change_status_controller', compact('query', 'status'));
        }
    }

    public function updateStatus($id, Request $request)
    {
        if ($request->ajax()) {
            try {
                $budgetRequest = BudgetRequests::findOrFail($id);
                $budgetRequest->status = $request->status_id;
                $budgetRequest->save();
                $output = [
                    'success' => true,
                    'msg' => __("lang_v1.success")
                ];
            } catch (\Exception $e) {
                $output = [
                    'success' => false,
                    'msg' => __('messages.something_went_wrong')
                ];
            }
            return $output;
        }
    }

    public function updateStatusCreator($id, Request $request)
    {
         if ($request->ajax()) {
             try {
                 $budgetRequest = BudgetApprovals::where('budget_id', $id)->first();
                 $budgetRequest->approval_by_budget_creator = $request->status_id;
                 if ($budgetRequest->save()) {
                     if (auth()->user()->can('budgeting.approval_as_creator')){
                         $budgetDetail = $this->budgetService->getDetailBudgetRequest()->findOrFail($id);
                         $notification = [
                             'msg' => 'Perubahan status approval pengajuan budget ('.$budgetDetail->desc.') dan status terkini adalah '.$budgetDetail->approval_name_creator.'.'
                         ];
                          $sendUserNotification = User::where('id', $budgetDetail->created_by)->get();
                          Notification::send( $sendUserNotification, new NotifyUserRequests($notification) );
                     }
                 }
                 $output = ['success' => true,
                    'msg' => __("lang_v1.success")
                ];
             } catch (\Exception $e) {
                  $output = ['success' => false,
                    'msg' => $e->getMessage()  //__('messages.something_went_wrong')
                ];
             }
             return $output;
         }
    }

    public function updateStatusOwner($id, Request $request)
    {
         if ($request->ajax()) {
             try {
                 $budgetRequest = BudgetApprovals::where('budget_id', $id)->first();
                 $budgetRequest->approval_by_budget_owner = $request->status_id;
                 if ($budgetRequest->save()) {
                     if (auth()->user()->can('budgeting.approval_as_owner')){
                         $budgetDetail = $this->budgetService->getDetailBudgetRequest()->findOrFail($id);
                         $notification = [
                             'msg' => 'Perubahan status approval pengajuan budget ('.$budgetDetail->desc.') dan status terkini adalah '.$budgetDetail->approval_name_owner.'.'
                         ];
                          $sendUserNotification = User::where('id', $budgetDetail->created_by)->get();
                          Notification::send( $sendUserNotification, new NotifyUserRequests($notification) );
                     }
                 }
                 $output = ['success' => true,
                    'msg' => __("lang_v1.success")
                ];
             } catch (\Exception $e) {
                  $output = ['success' => false,
                    'msg' => __('messages.something_went_wrong')
                ];
             }
             return $output;
         }
    }

    public function updateStatusController($id, Request $request)
    {
         if ($request->ajax()) {
             try {
                 $budgetRequest = BudgetApprovals::where('budget_id', $id)->first();
                 $budgetRequest->approval_by_budget_controller = $request->status_id;
                 if ($budgetRequest->save()) {
                     if (auth()->user()->can('budgeting.approval_as_controller')){
                         $budgetDetail = $this->budgetService->getDetailBudgetRequest()->findOrFail($id);
                         $notification = [
                             'msg' => 'Perubahan status approval pengajuan budget ('.$budgetDetail->desc.') dan status terkini adalah '.$budgetDetail->approval_name_controller.'.'
                         ];
                          $sendUserNotification = User::where('id', $budgetDetail->created_by)->get();
                          Notification::send( $sendUserNotification, new NotifyUserRequests($notification) );
                     }
                 }
                 $output = ['success' => true,
                    'msg' => __("lang_v1.success")
                ];
             } catch (\Exception $e) {
                  $output = ['success' => false,
                    'msg' => __('messages.something_went_wrong')
                ];
             }
             return $output;
         }
    }

    public function settings()
    {
        $business_id = auth()->user()->business_id;
        $businessEntities   = BusinessLocation::forDropdown($business_id);
        $businessSites      = BusinessEntities::forDropdown($business_id);
        $businessUnits      = BusinessUnits::forDropdown($business_id);
        $coa                = ChartOfAccount::forDropdown($business_id);
        $budgetOwner        = User::forDropdown($business_id);
        return view('budgeting::settings.index', compact('businessUnits', 'businessEntities', 'businessSites', 'budgetOwner'));
    }

    public function storeSettings(Request $request)
    {
        try {
            $input = $request->only([
                'business_entities_id', 'business_units_id', 'business_sites_id',
                'creator', 'owner', 'requester'
            ]);

            if ( isset($input['creator']) || isset($input['owner']) || isset($input['requester']) ){
                $input['creator'] = json_encode($input['creator']);
                $input['owner'] = json_encode($input['owner']);
                $input['requester'] = json_encode($input['requester']);
            }
            BudgetUserPermissions::create($input);
            $output = [
				'success' => 1,
				'msg'     => __ ( 'business.settings_updated_success' ),
			];
        } catch (\Exception $e) {
            \Log::emergency ( 'File:' . $e->getFile () . 'Line:' . $e->getLine () . 'Message:' . $e->getMessage () );

			$output = [
				'success' => 0,
				'msg'     => __ ( 'messages.something_went_wrong' ),
			];
        }
        return redirect ( 'budget/settings' )->with ( 'status', $output );
    }

    public function getBusinessUnits($id, Request $request): string
    {
        return $this->coreServices->getBusinessUnits($id, $request);
    }

    public function getBusinessSites($id, $request): mixed
    {
        return $this->coreServices->getBusinessSites($id, $request);
    }
}
