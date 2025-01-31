<?php

namespace Modules\Budgeting\Http\Controllers;

use App\Attachment;
use App\BudgetApprovalHistory;
use App\BudgetType;
use App\Business;
use App\BusinessEntities;
use App\BusinessUnits;
use App\Category as AppCategory;
use App\Enums\ApprovalStatusEnum;
use App\Enums\PaymentTypeEnum;
use App\Enums\RoleEnum;
use App\FtaStatus;
use App\Services\AttachmentService;
use App\Services\CoreServices;
use App\Services\EmailService;
use App\Services\Services\FTAService;
use App\User;
use Carbon\Carbon;
use Exception;
use Illuminate\Contracts\Foundation\Application;
use Illuminate\Contracts\Support\Renderable;
use Illuminate\Contracts\View\Factory;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Str;
use Log;
use Modules\Accounting\Entities\Budget;
use Modules\Accounting\Entities\BusinessLocation;
use Modules\Accounting\Entities\Category;
use Modules\Accounting\Entities\ChartOfAccount;
use Modules\Accounting\Entities\ExpenseCategory;
use Modules\Accounting\Entities\TaxRate;
use Modules\Accounting\Entities\Transaction;
use Modules\Budgeting\Entities\BudgetApprovals;
use Modules\Budgeting\Entities\BudgetApprovalStatus;
use Modules\Budgeting\Entities\BudgetDetail;
use Modules\Budgeting\Entities\BudgetRequestDetail;
use Modules\Budgeting\Entities\BudgetRequests;
use Modules\Budgeting\Entities\BudgetStatus;
use Modules\Budgeting\Entities\BudgetUserPermissions;
use Modules\Budgeting\Entities\ShareBillRate;
use Modules\Budgeting\Notifications\NotifyBudgetController;
use Modules\Budgeting\Notifications\NotifyBudgetCreator;
use Modules\Budgeting\Notifications\NotifyBudgetOwner;
use Modules\Budgeting\Notifications\NotifyUserRequests;
use Modules\Budgeting\Services\BudgetingServices\Services\BudgetDropdownService;
use Modules\Budgeting\Services\BudgetService;
use App\Utils\{ContactUtil, ModuleUtil, ProductUtil, TransactionUtil, Util};
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Js;
use Modules\Accounting\Entities\CoaSub;
use Modules\Accounting\Entities\Contact;
use Symfony\Component\HttpKernel\Event\ViewEvent;
use Throwable;

class BudgetingController extends Controller
{
    protected CoreServices $coreServices;
    protected BudgetService $budgetService;
    protected array $statusColor;
    protected array $status;
    protected Util $commonUtil;
    public BudgetDropdownService $dropdown;
    public FTAService    $ftaService;

    public function __construct(coreServices $coreServices, BudgetService $budgetService, Util $commonUtil, FTAService $ftaService)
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
        $this->dropdown = (new BudgetDropdownService());
        $this->ftaService    = $ftaService;
    }

    /**
     * Display a listing of the resource.
     * @return Application|Factory|View|JsonResponse
     */
    public function index()
    {
        if (!auth()->user()->can('budgeting.view_dashboard')) {
            abort(404);
        }

        $business_id = auth()->user()->business_id;
        if (request()->ajax()) {
            $query = $this->budgetService->dashboardAnalyticsWithChartOfAccounts(request());

            /* if (request()->is_filter == 1) {
                // $query = $this->budgetService->dashboardAnalytics('yes');
                // $query = $this->budgetService->dashboardAnalyticsRevise('yes');
                $query = $this->budgetService->dashboardAnalyticsWithExpense('yes');
                // $query = $this->budgetService->dashboardAnalyticsWithExpenseDetail('yes');
            } else {
                // $query = $this->budgetService->dashboardAnalytics('no');
                // $query = $this->budgetService->dashboardAnalyticsRevise('no');
                $query = $this->budgetService->dashboardAnalyticsWithExpense('no');
                // $query = $this->budgetService->dashboardAnalyticsWithExpenseDetail('no');
            } */

            return $this->budgetService->viewData->table->dashboardDatatable($query);
        }

        $categories = $this->dropdown->categories($business_id);
        $expense = ExpenseCategory::forDropDownBudget($business_id);
        $businessEntities = $this->dropdown->businessEntities($business_id);
        $businessSites = $this->dropdown->businessSites($business_id);
        $businessUnits = $this->dropdown->businessUnits($business_id);

        $businessIdentityDefault = (new CoreServices())->getIdentityDefault(session('business.id'), $businessEntities, $businessSites, $businessUnits);
        $defaultEntity = $businessIdentityDefault?->id;
        $defaultSite = collect($businessIdentityDefault->businessEntities ?? [])->first()->id ?? null;
        // $businessUnits = BusinessUnits::where('business_sites_id', $defaultSite)->pluck('name', 'id');
        // $businessSites = BusinessEntities::where('business_sites_id', $defaultEntity)->pluck('name', 'id');
        $BusinessSites = BusinessEntities::siteByEntities($defaultEntity);
        $BusinessUnits = BusinessUnits::unitBysites($defaultSite);

        return view(
            'budgeting::layouts.partials.budgeting.index',
            compact('categories', 'expense', 'businessEntities', 'businessSites', 'businessUnits', 'businessUnits', 'businessIdentityDefault')
        );
    }

    /**
     * @throws Exception
     */
    public function owner(Request $request)
    {
        $role_id = auth()->user()->roles->first()->id;
        $user_id     = request()->session()->get('user.id');
        $businessId = auth()->user()->business_id;
        $props = $request->all();
        $isAjax = request()->ajax();
        $is_user_admin = $this->commonUtil->is_admin(auth()->user(), $businessId);

        $viewData = $this->budgetService->viewData->owner($businessId);
        if ($isAjax) {
            $query = $this->budgetService->getDetailBudgetRequest()
                ->when(!empty($props['entities']), function ($q) use ($props) {
                    $q->where('budget_requests.business_entities_id', $props['entities']);
                })
                ->when(!empty($props['sites']), function ($q) use ($props) {
                    $q->where('budget_requests.business_sites_id', $props['sites']);
                })
                ->when(!empty($props['units']), function ($q) use ($props) {
                    $q->where('budget_requests.business_units_id', $props['units']);
                })
                ->when(!empty($props['category']), function ($q) use ($props) {
                    $q->where('budget_requests.category_id', $props['category']);
                })
                ->when(!empty($props['expense']), function ($q) use ($props) {
                    $q->where('budget_requests.expense_id', $props['expense']);
                })
                ->when(!empty($props['coa']), function ($q) use ($props) {
                    $q->where('budget_requests.coa', $props['coa']);
                })
                ->when(!empty($props['creator_approval_status']), function ($q) use ($props) {
                    $q->where('budget_approval_statuses.status_id', $props['creator_approval_status']);
                })
                ->when(!empty($props['owner_approval_status']), function ($q) use ($props) {
                    $q->where('bo.status_id', $props['owner_approval_status']);
                })
                ->when(!empty($props['controller_approval_status']), function ($q) use ($props) {
                    $q->where('bc.status_id', $props['controller_approval_status']);
                })
                ->whereBetween('budget_requests.created_at', [request()->start_date, request()->end_date])
                ->with(['transactions:id,ref_no,payment_status', 'ftaStatuses', 'attachments', 'invoiceTypes', 'budgetTypes'])
                ->when($request->has('order'), function($query) use ($request) {
                    $order = $request->order[0];
                    $columnIndex = $order['column'];
                    $columnName = $request->columns[$columnIndex]['name'];
                    $direction = $order['dir'];

                    if ($columnName) {
                        $query->orderBy($columnName, $direction);
                    } else {
                        // Default sorting jika tidak ada kolom yang dipilih
                        $query->orderBy('budget_requests.created_at', 'desc');
                    }
                });

            if ($request->has('search') && !empty($request->search['value'])) {
                $searchValue = $request->search['value'];
                $query->where(function ($query) use ($searchValue) {
                    $query->where('bl.name', 'LIKE', "%{$searchValue}%")
                        ->orWhere('budget_requests.budget_no', 'LIKE', "%{$searchValue}%")
                        ->orWhere('cat.name', 'LIKE', "%{$searchValue}%")
                        ->orWhere('coas.name', 'LIKE', "%{$searchValue}%")
                        ->orWhere('bls.name', 'LIKE', "%{$searchValue}%")
                        ->orWhere('bu.name', 'LIKE', "%{$searchValue}%")
                        ->orWhere('bt.name', 'LIKE', "%{$searchValue}%")
                        ->orWhere('it.name', 'LIKE', "%{$searchValue}%");
                });
            }
            // jika role nya adalah budget owner maka dia hanya bisa melihat budget request yang dia buat
            if ($role_id == 10) {
                $query->where('budget_requests.created_by', $user_id);
                $query->where('budget_approvals.approval_by_budget_owner', '!=', 4);
            }
            return $this->budgetService->viewData->table->owner($query);
        }
        return view(
            'budgeting::layouts.partials.budgeting.budget_owner',
            $viewData
        );
    }

    public function listBudgetPlan(Request $request)
    {
        $businessId = auth()->user()->business_id;
        $props = $request->all();
        $isAjax = request()->ajax();
        $is_user_admin = $this->commonUtil->is_admin(auth()->user(), $businessId);

        $viewData = $this->budgetService->viewData->owner($businessId);
        Log::info('Default sorting');
        if ($isAjax) {
            Log::info('Default sorting');
            $query = $this->budgetService->getListBudgetPlan()
                ->when(!empty($props['entities']), function ($q) use ($props) {
                    $q->where('budget.business_entities_id', $props['entities']);
                })
                ->when(!empty($props['sites']), function ($q) use ($props) {
                    $q->where('budget.business_sites_id', $props['sites']);
                })
                ->when(!empty($props['units']), function ($q) use ($props) {
                    $q->where('budget.business_units_id', $props['units']);
                })
                ->when(!empty($props['category']), function ($q) use ($props) {
                    $q->where('budget.category_id', $props['category']);
                })
                ->when(!empty($props['expense']), function ($q) use ($props) {
                    $q->where('budget.expense_id', $props['expense']);
                })
                ->when(!empty($props['coa']), function ($q) use ($props) {
                    $q->where('budget.chart_of_account_id', $props['coa']);
                })
                ->when($request->has('order') && !empty($request->order), function($query) use ($request) {
                    $order = $request->order[0];
                    $columnIndex = $order['column'];
                    $columnName = $request->columns[$columnIndex]['name'];
                    $direction = $order['dir'];

                    if ($columnName) {
                        $query->orderBy($columnName, $direction);
                    }
                }, function($query) {
                    // Default sorting jika tidak ada order yang diberikan
                    Log::info('Default sorting');
                    $query->orderBy('budget_details.created_at', 'desc');
                });

            if ($request->has('search') && !empty($request->search['value'])) {
                $searchValue = $request->search['value'];
                $query->where(function ($query) use ($searchValue) {
                    $query->where('bl.name', 'LIKE', "%{$searchValue}%")
                        ->orWhere('cat.name', 'LIKE', "%{$searchValue}%")
                        ->orWhere('coa.name', 'LIKE', "%{$searchValue}%")
                        ->orWhere('bls.name', 'LIKE', "%{$searchValue}%")
                        ->orWhere('bu.name', 'LIKE', "%{$searchValue}%")
                        ->orWhere('budget_details.note', 'LIKE', "%{$searchValue}%")
                        ->orWhere('bah.amount', 'LIKE', "%{$searchValue}%")
                        ->orWhere('budget_details.total', 'LIKE', "%{$searchValue}%");
                });
            }
            return $this->budgetService->viewData->table->ownerBudgetPlan($query);
        }

        return view(
            'budgeting::layouts.partials.budgeting.list_budget_plan',
            $viewData
        );
    }

    public function dataVerification(Request $request)
    {
        $businessId = auth()->user()->business_id;
        $isAjax = request()->ajax();
        $is_user_admin = $this->commonUtil->is_admin(auth()->user(), $businessId);

        $id               = auth()->user()->business_id;
        $businessEntities = BusinessLocation::forDropdown($id);
        $businessSites    = BusinessEntities::forDropdown($id);
        $businessUnits    = BusinessUnits::forDropdown($id);
        $ftaStatus1        = $this->ftaService->statusForDropdown('data_verification');
        $ftaStatus2        = $this->ftaService->statusForDropdown('tax_system');
        $ftaStatus         = $ftaStatus1->merge($ftaStatus2);
        $budgetType       = $this->budgetService->getBudgetType();

        if (request()->ajax()) {
            $query          = $this->ftaService->getDataFta();
            if ($request->has('search') && !empty($request->search['value'])) {
                $searchValue = $request->search['value'];
                $query->where(function ($query) use ($searchValue) {
                    $query->where('bl.name', 'LIKE', "%{$searchValue}%")
                        ->orWhere('budget_requests.budget_no', 'LIKE', "%{$searchValue}%")
                        ->orWhere('cat.name', 'LIKE', "%{$searchValue}%")
                        ->orWhere('coas.name', 'LIKE', "%{$searchValue}%")
                        ->orWhere('bls.name', 'LIKE', "%{$searchValue}%")
                        ->orWhere('bt.name', 'LIKE', "%{$searchValue}%")
                        ->orWhere('it.name', 'LIKE', "%{$searchValue}%")
                        ->orWhere('bu.name', 'LIKE', "%{$searchValue}%");
                });
            }

            $this->ftaService->filteredData($query);
            return $this->ftaService->datatablesList($query);
        }

        return view('budgeting::layouts.partials.budgeting.data_verification', compact(
            'businessEntities',
            'businessSites',
            'businessUnits',
            'ftaStatus',
            'budgetType'
        ));
    }


    /**
     * @param Request $request
     * @return array{success: bool, errors: null|\Throwable, msg: mixed|string}
     * @throws Throwable
     */
    public function createPlan(Request $request)
    {

        $rules = [
            "budget_details" => 'required|array',
            "budget_details.*.business_entities_id" => "required|string",
            "budget_details.*.business_sites_id" => "required|string",
            "budget_details.*.business_units_id" => "nullable|string",
            "budget_details.*.coa" => "required|string",
            // "budget_details.*.coa_sub" => "required|string",
            "budget_details.*.coa_sub" => "nullable|string", // this to  be revised because coa could be doesnt have sub coa 20240601
            "budget_details.*.amount" => "required|string",
            "budget_details.*.quantity" => "required|string",
            "budget_details.*.financial_year" => "required|string",
            "budget_details.*.financial_month" => "required|string",
            "budget_details.*.note" => 'nullable|string',

            "budget_details.*.coa_name" => 'nullable|string',
            "budget_details.*.coa_sub_name" => 'nullable|string',
            "budget_details.*.site_name" => 'nullable|string',
            "budget_details.*.unit_name" => 'nullable|string',
            "budget_details.*.gl_code" => 'nullable|string',
            "budget_details.*.id" => 'nullable|string',
        ];
        $payloadRequest = \Validator::make($request->only('budget_details'), $rules)->validate();

        $payloadGroups = collect($payloadRequest['budget_details'])->map(function ($data) {
            $data['chart_of_account_id'] = $data['coa'];
            $data['coa_sub_id'] = $data['coa_sub'];
            $data['business_id'] = auth()->user()->business_id;
            return $data;
        })
            ->groupBy(
                [
                    "business_entities_id",
                    "business_sites_id",
                    "business_units_id",
                    "financial_year",
                    "chart_of_account_id"
                ]
            )->flatten(4)
            ->toArray();
        $payloads = [];
        //        dd($payloadGroups);
        foreach ($payloadGroups as $group) {
            $yearly = 0;
            $budgetData = collect(collect($group)->first())->only([
                'business_units_id',
                'business_sites_id',
                'chart_of_account_id',
                'business_entities_id',
                'financial_year',
                'business_id'
            ])->toArray();

            foreach ([1, 2, 3, 4, 5, 6, 7, 8, 9, 10, 11, 12] as $index) {
                $budgetData['month_' . $index] = collect($group)->where('financial_month', $index)
                    ->sum(function ($d) {
                        return $d['quantity'] * $d['amount'];
                    });
                $yearly = $yearly + $budgetData['month_' . $index];
            }
            $budgetData['yearly'] = $yearly;

            $budgetDetailData = collect($group)->map(function ($item) {
                return collect($item)
                    ->put('budget_date', $item['financial_year'] . '-' . $item['financial_month'] . '-01')
                    ->put('is_approve', 0);
            })->toArray();

            $payloads[] = ['budget' => $budgetData, 'budget_details' => $budgetDetailData];
        }

        $coaIds = collect($payloadRequest['budget_details'])->unique('coa')->pluck('coa')->toArray();
        $financialYears = collect($payloadRequest['budget_details'])->unique('financial_year')->pluck('financial_year')->toArray();
        $businessEntities = collect($payloadRequest['budget_details'])->first();
        $budgets = Budget::query()
            ->whereIn('chart_of_account_id', $coaIds)
            ->where('financial_year', $financialYears)
            ->where('business_entities_id', $businessEntities['business_entities_id'] ?? null)
            ->with('budgetDetails')
            ->get();

        DB::beginTransaction();
        try {
            $budgetDetails = [];
            $budgetDetailHistories = [];

            foreach ($payloads as $item) {
                $payload = $item['budget'];
                $budget = collect($budgets)
                    ->where('financial_year', $payload['financial_year'])
                    ->where('business_entities_id', $payload['business_entities_id'])
                    ->where('business_units_id', $payload['business_units_id'])
                    ->where('business_sites_id', $payload['business_sites_id'])
                    ->where('chart_of_account_id', $payload['chart_of_account_id'] ?? null)
                    ->first();

                if (blank($budget)) {
                    $default = collect($payload)->only([
                        "business_units_id",
                        "business_entities_id",
                        "business_sites_id",
                        "financial_year",
                        "chart_of_account_id",
                        "business_id"
                    ])->toArray();
                    $budget = Budget::create($default);

                    foreach ($item['budget_details'] as $budgetDetail) {
                        $id = Str::uuid()->toString();
                        $budgetDetail['budget_id'] = $budget->id;
                        $budgetDetail['budget_date'] = $budgetDetail['financial_year'] . '-' . $budgetDetail['financial_month'] . '-01';
                        $budgetDetail['id'] = $budgetDetail['id'] ?? $id;
                        $budgetDetailHistories[] = $budgetDetail;
                        $budgetDetails[] = collect($budgetDetail)->only([
                            'business_entities_id',
                            'budget_id',
                            'id',
                            'business_sites_id',
                            'business_units_id',
                            'chart_of_account_id',
                            'coa_sub_id',
                            'financial_year',
                            'financial_month',
                            'budget_date',
                            'business_id',
                            'amount',
                            'quantity',
                            'note'
                        ])->toArray();
                    }
                } else {
                    foreach ($item['budget_details'] as $budgetDetail) {
                        $id = Str::uuid()->toString();
                        $budgetDetailId = collect($budget->budgetDetails)
                            ->where('financial_year', $budgetDetail['financial_year'])
                            ->where('financial_month', $budgetDetail['financial_month'])
                            ->where('coa_sub_id', $budgetDetail['coa_sub_id'])
                            ->where('chart_of_account_id', $budgetDetail['chart_of_account_id'])
                            ->where('business_entities_id', $budgetDetail['business_entities_id'])
                            ->where('business_units_id', $budgetDetail['business_units_id'])
                            ->where('business_sites_id', $budgetDetail['business_sites_id'])
                            ->first();
                        $budgetDetailId = $budgetDetailId ? $budgetDetailId->id : null;
                        $budgetDetail['budget_id'] = $budget->id;
                        $budgetDetail['budget_date'] = $budgetDetail['financial_year'] . '-' . $budgetDetail['financial_month'] . '-01';
                        $budgetDetail['id'] = $budgetDetail['id'] ?? $budgetDetailId ?? $id;

                        //conclusion to add severaal field in approval histories coa_id,coa_sub_id,year,month,amount to perform query approval history for approval list budget plan
                        // $data = json_decode($json->data, true);

                        $isHistoryExist =  BudgetApprovalHistory::withTrashed()
                            ->where('budget_detail_id', $budgetDetail['id'])
                            ->where('year', $budgetDetail['financial_year'])
                            ->where('month', $budgetDetail['financial_month'])
                            ->where('coa_sub_id', $budgetDetail['coa_sub_id'])
                            ->where('coa_id', $budgetDetail['chart_of_account_id'])
                            ->where('business_entities_id', $budgetDetail['business_entities_id'])
                            ->where('business_units_id', $budgetDetail['business_units_id'])
                            ->where('business_sites_id', $budgetDetail['business_sites_id'])
                            ->where('approval_by_budget_controller', ApprovalStatusEnum::APPROVED)
                            // ->where(function ($query) {
                            //     $query->where('approval_by_budget_controller', ApprovalStatusEnum::APPROVED)
                            //         ->orWhere('approval_by_budget_controller', ApprovalStatusEnum::REJECTED);
                            // })
                            ->orderBy('created_at', 'desc')
                            ->exists();
                        if (!$isHistoryExist) {
                            $budgetDetailHistories[] = $budgetDetail;
                            $data = collect($budgetDetail)->only([
                                'business_entities_id',
                                'budget_id',
                                'id',
                                'business_sites_id',
                                'business_units_id',
                                'chart_of_account_id',
                                'coa_sub_id',
                                'financial_year',
                                'financial_month',
                                'business_id',
                                'amount',
                                'quantity',
                                'quantity',
                                'note',
                                'budget_date'
                            ])->toArray();
                            $budgetDetails[] = $data;
                        }
                    }
                }
            }

            if (count($budgetDetails) > 0) {
                $this->budgetService->createBudgetDetailApprovalHistory($budgetDetailHistories, ApprovalStatusEnum::WAITING);
                BudgetDetail::query()->upsert($budgetDetails, ['id'], ['note', 'quantity', 'amount']);

                $output = [
                    'success' => true,
                    'msg' => __('Successfully added !'),
                ];
            } else {
                $output = [
                    'success' => false,
                    'msg' => __('already Approved for these budget'),
                ];
            }

            DB::commit();
        } catch (Exception $e) {
            DB::rollBack();
            Log::emergency('File:' . $e->getFile() . 'Line:' . $e->getLine() . 'Message:' . $e->getMessage());
            $output = [
                'success' => false,
                'errors' => $e->getPrevious(),
                'msg' => $e->getMessage() // __ ( 'messages.something_went_wrong' ),
            ];
        }

        return $output;
    }

    public function viewPlan(Request $request) {}

    public function approvePlan(Request $request) {}

    public function editPlan()
    {
        $businessId = auth()->user()->business_id;
        $viewData = $this->budgetService->viewData->owner($businessId);
        // $result = ['success' => true, 'view' => view('budgeting::budget.modals.plan_edit_modal', compact('coa', 'group', 'account_types', 'payment_types', 'account_subtypes', 'account_detail_types', 'currencies'))->render()];
        return ['success' => true, 'view' => view('budgeting::budget.modals.plan_edit_modal', $viewData)->render()];
    }

    /* public function plan(Request $request)
    {
        $businessId = auth()->user()->business_id;
        $financial_year_start = Business::findOrFail(session('business.id'))->fy_start_month;
        $financial_year = !empty(request()->year) ? request()->year : BudgetService::getCurrentFinancialYear($financial_year_start);

        $isAjax = request()->ajax();
        $isAdmin = auth()->user()->hasRole('Admin#' . $businessId) ? true : false;
        $isCanApproveBudget = auth()->user()->hasAnyPermission('budgeting.approval_budget_plan');
        $isCanCreateBudget = auth()->user()->hasAnyPermission('budgeting.create_budget_plan');

        // $categories = $this->dropdown->categories($businessId);
        $categoryId = auth()->user()->essentials_department_id;
        // if (!in_array($roleId, [1, 4, 6]) && array_key_exists($categoryId, collect($categories)->toArray())) {
        //     $categories = [$categoryId => $categories[$categoryId]];
        // }

        if ($isAjax) {
            $viewData = [];
            $isBudgetApprove = Budget::query()
                ->where('financial_year', $request->financial_year)
                ->where('business_entities_id', $request->business_entities_id)
                ->where('business_sites_id', $request->business_sites_id)
                ->where('business_units_id', $request->business_units_id)
                ->whereHas('budgetDetails.budgetApprovalHistory')
                //                ->whereHas('budgetDetails.budgetApprovalHistory', function ($query) {
                //                    $query->where('status_id', null);
                //                })
                ->orderBy('financial_year')
                ->exists();

            $budgetPlans = Budget::query()
                ->where('business_entities_id', $request->business_entities_id)
                ->where('business_sites_id', $request->business_sites_id)
                ->where('business_units_id', $request->business_units_id)
                ->with([
                    'budgetDetails',
                    'budgetDetails.chartOfAccount:id,name,gl_code',
                    'budgetDetails.chartOfAccountSub:id,name',
                    'budgetDetails.businessLocation:id,name',
                    'budgetDetails.businessSite:id,name',
                    'budgetDetails.businessUnit:id,name',
                    'budgetDetails.budgetApprovalHistory'
                ])
                ->orderBy('financial_year')
                ->get();
            $viewData['isBudgetApprove'] = $isBudgetApprove;
            $viewData['budgetPlans'] = $budgetPlans;
            $viewData['showButton'] = !blank($request->business_entities_id ?? null) && !blank($request->business_sites_id ?? null) && !blank($request->business_units_id ?? null);
            $viewData['isAdmin'] = $isAdmin;
            $viewData['isCanApproveBudget'] = $isCanApproveBudget || $isAdmin;
            $viewData['isCanCreateBudget'] = $isCanCreateBudget || $isAdmin;
            return $viewData;
        } else {
            $viewData = $this->budgetService->viewData->plan($businessId);
            $viewData['userId'] = auth()->user()->id;
            $viewData['isAdmin'] = $isAdmin;
            $viewData['categoryId'] = $categoryId;
            $viewData['isCanApproveBudget'] = $isCanApproveBudget || $isAdmin;
            $viewData['isCanCreateBudget'] = $isCanCreateBudget || $isAdmin;
            $viewData['showButton'] = false;
        }

        return view(
            'budgeting::layouts.partials.budgeting.create_new_budget_plan',
            $viewData
        );
    } */

    public function plan(Request $request)
    {
        $user = User::findOrFail(auth()->user()->id);
        $businessId = $user->business_id;
        $isAdmin = $user->hasRole('Admin#' . $businessId) ? true : false;
        $isCanApproveBudget = $user->hasAnyPermission('budgeting.approval_budget_plan');
        $isCanCreateBudget = $user->hasAnyPermission('budgeting.create_budget_plan');

        if ($request->ajax()) {
            $viewData = [];
            $isBudgetApprove = Budget::query()
                ->where('financial_year', $request->financial_year)
                ->where('business_entities_id', $request->business_entities_id)
                ->where('business_sites_id', $request->business_sites_id)
                ->where('business_units_id', $request->business_units_id)
                ->whereHas('budgetDetails.budgetApprovalHistory')
                ->orderBy('financial_year')
                ->exists();

            $budgetPlans = Budget::query()
                ->where('business_entities_id', $request->business_entities_id)
                ->where('business_sites_id', $request->business_sites_id)
                ->where('business_units_id', $request->business_units_id)
                ->with([
                    'budgetDetails',
                    'budgetDetails.chartOfAccount:id,name,gl_code',
                    'budgetDetails.chartOfAccountSub:id,name',
                    'budgetDetails.businessLocation:id,name',
                    'budgetDetails.businessSite:id,name',
                    'budgetDetails.businessUnit:id,name',
                    'budgetDetails.budgetApprovalHistory'
                ])
                ->orderBy('financial_year')
                ->get();

            $viewData['isBudgetApprove'] = $isBudgetApprove;
            $viewData['budgetPlans'] = $budgetPlans;
            $viewData['showButton'] = !blank($request->business_entities_id ?? null) && !blank($request->business_sites_id ?? null) && !blank($request->business_units_id ?? null);
            $viewData['isAdmin'] = $isAdmin;
            $viewData['isCanApproveBudget'] = $isCanApproveBudget || $isAdmin;
            $viewData['isCanCreateBudget'] = $isCanCreateBudget || $isAdmin;

            return $viewData;
        }

        $viewData = $this->budgetService->viewData->plan($businessId);
        $viewData['categories'] = $this->dropdown->categories($businessId);
        $viewData['expanseCategories'] = $this->dropdown->expanseCategories($businessId);
        $viewData['calendar_year'] = get_calendar_year();
        $viewData['userId'] = auth()->user()->id;

        return view(
            'budgeting::layouts.partials.budgeting.create_new_budget_plan',
            $viewData
        );
    }

    public function getBudgetPlanDetailId(Request $request)
    {
        $props = $request->all();
        $params = [
            ['business_entities_id', '=', $props['business_entities_id']],
            ['business_sites_id', '=', $props['business_sites_id']],
            // ['business_units_id', '=', $props['business_units_id']],
            ['chart_of_account_id', '=', $props['chart_of_account_id']],
            // ['coa_sub_id', '=', $props['coa_sub_id']],
            ['financial_year', '=', $props['financial_year']],
            // ['financial_month', '=', $props['financial_month']],
        ];

        $budgetPlanDetailId = BudgetDetail::query()
            ->where($params)
            ->when($props['business_units_id'], function ($query) use ($props) {
                $query->where('business_units_id', $props['business_units_id']);
            })
            ->when($props['coa_sub_id'], function ($query) use ($props) {
                $query->where('coa_sub_id', $props['coa_sub_id']);
            })
            ->pluck('id');

        return response()->json([
            'status' => 'success',
            'message' => 'Data processed successfully',
            'data' => $budgetPlanDetailId
        ]);
    }

    public function updateReSubmit($payloads)
    {
        $dataRejected = $this->checkBudgetRejected($payloads);
        $dataRejectedLength = count($dataRejected);
        $perform = false;
        if ($dataRejectedLength > 0) {
            collect($dataRejected)->each(function ($item) use (&$perform, &$payloads) {
                BudgetDetail::withTrashed()
                    ->where('created_by', $item['created_by'])
                    ->where('business_entities_id', (int) $item['business_entities_id'])
                    ->where('business_sites_id', (int) $item['business_sites_id'])
                    // ->where('business_units_id', (int) $item['business_units_id'])
                    ->when(!blank($item['business_units_id']), function ($query) use ($item) {
                        $query->where('business_units_id', $item['business_units_id']);
                    })
                    // ->where('chart_of_account_id',  $item['coa_id'])
                    ->where('coa_sub_id', $item['coa_sub_id'])
                    ->where('financial_year', $item['year'])
                    ->where('financial_month', $item['month'])
                    ->whereIn('chart_of_account_id', $payloads['coaAll'])
                    ->where('status_id', (int) ApprovalStatusEnum::REJECTED)
                    ->update(['is_re_submit' => 1]);

                BudgetApprovalHistory::query()
                    ->where('created_by', $item['created_by'])
                    ->where('business_entities_id', (int) $item['business_entities_id'])
                    ->where('business_sites_id', (int) $item['business_sites_id'])
                    // ->where('business_units_id', (int) $item['business_units_id'])
                    ->when(!blank($item['business_units_id']), function ($query) use ($item) {
                        $query->where('business_units_id', $item['business_units_id']);
                    })
                    // ->where('coa_id',  $item['coa_id'])
                    ->where('coa_sub_id', $item['coa_sub_id'])
                    ->where('year',  $item['year'])
                    ->where('month',  $item['month'])
                    ->whereIn('coa_id', $payloads['coaAll'])
                    ->where('approval_by_budget_controller', ApprovalStatusEnum::REJECTED)
                    ->update(['is_re_submit' => 1]);
                $perform = $item;
            });
            return ['isUpdate' => true, 'payloads' => $payloads, 'perform' => $perform];
        }
        return ['isUpdate' => false, 'payloads' => $payloads, 'perform' => $perform];
    }

    public function checkBudgetRejected($params)
    {
        return BudgetApprovalHistory::query()
            ->select([
                'budget_approval_histories.business_entities_id',
                'budget_approval_histories.business_sites_id',
                'budget_approval_histories.business_units_id',
                'coa.id as coa_id',
                'coa.accounting_code as gl_code',
                'budget_approval_histories.category_id',
                'budget_approval_histories.expense_id',
                'coa_sub.id as coa_sub_id',
                'month',
                'year',
                'qty',
                'amount',
                'coa.name as coa_name',
                'coa_sub.name as coa_sub_name',
                'bl.name as entities_name',
                'bls.name as sites_name',
                'bu.name as units_name',
                'budget_approval_histories.note',
                'budget_approval_histories.created_by'
            ])
            ->leftjoin('chart_of_accounts as coa', 'budget_approval_histories.coa_id', '=', 'coa.id')
            ->leftjoin('coa_subs as coa_sub', 'budget_approval_histories.coa_sub_id', '=', 'coa_sub.id')
            ->leftjoin('business_locations as bl', 'budget_approval_histories.business_entities_id', '=', 'bl.id')
            ->leftjoin('business_locations_sites as bls', 'budget_approval_histories.business_sites_id', '=', 'bls.id')
            ->leftjoin('business_units as bu', 'budget_approval_histories.business_units_id', '=', 'bu.id')
            ->where('budget_approval_histories.created_by', $params['created_by'])
            ->where('budget_approval_histories.business_entities_id', $params['business_entities_id'])
            ->where('budget_approval_histories.business_sites_id', $params['business_sites_id'])
            // ->where('budget_approval_histories.business_units_id', $params['business_units_id'])
            ->when(!blank($params['business_units_id']), function ($query) use ($params) {
                $query->where('budget_approval_histories.business_units_id', $params['business_units_id']);
            })
            ->where('budget_approval_histories.approval_by_budget_controller', ApprovalStatusEnum::REJECTED)
            ->where('budget_approval_histories.is_re_submit', 0)
            ->get();
    }

    public function getBudgetPlanRejected(Request $request)
    {
        $props = $request->all();
        $param = [
            'created_by' => $props['created_by'],
            'business_entities_id' => $props['business_entities_id'],
            'business_sites_id' => $props['business_sites_id'],
            'business_units_id' => $props['business_units_id']
        ];

        $budgetRejected = $this->checkBudgetRejected($param);
        return  response()->json(['data' => $budgetRejected]);
    }

    public function getBudgetPlanDetailAlreadyInsert(Request $request)
    {
        $props = $request->all();

        $isExist = Budget::query()
            ->where('category_id', $props['category_id'])
            ->when(!empty($props['expense_id']), function ($query) use ($props) {
                $query->where('expense_id', $props['expense_id']);
            })
            ->whereHas('budgetDetails', function ($query) use ($props) {
                $query->where('business_entities_id', $props['business_entities_id'])
                    ->where('business_sites_id', $props['business_sites_id'])
                    ->when(!empty($props['business_units_id']), function ($query) use ($props) {
                        $query->where('business_units_id', $props['business_units_id']);
                    })
                    ->where('financial_year', $props['financial_year'])
                    ->where('financial_month', $props['financial_month'])
                    ->where('chart_of_account_id', $props['chart_of_account_id'])
                    ->when(!empty($props['coa_sub_id']), function ($query) use ($props) {
                        $query->where('coa_sub_id', $props['coa_sub_id']);
                    });
            })->exists();

        return response()->json([
            'status' => 'success',
            'message' => 'Data processed successfully',
            'data' => $isExist,
        ]);
    }

    public function insertOne(Request $request)
    {
        $rule = [
            "business_entities_id" => "required",
            "business_sites_id" => "required",
            "business_units_id" => "nullable",
            // "expense_id" => "required|integer",
            "category_id" => "required|integer",
            "chart_of_account_id" => "required",
            "coa_sub_id" => "nullable",
            "amount" => "required|numeric",
            "quantity" => "required|numeric",
            "financial_year" => "required",
            "financial_month" => "required",
            "note" => 'nullable',
        ];

        $payloadRequest = $request->validate($rule);

        // for alternaative validator
        // $validator = \Validator::make($props, $rule)->validate();
        // if ($validator->fails()) {
        //     return response()->json(['errors' => $validator->errors()], 422);
        // }
        // $validatedData = $validator->validated();
        // $props = $request->all();

        // Check if Chart of Account exists
        $chartOfAccount = ChartOfAccount::forBusiness()
            ->where('id', $request->chart_of_account_id)
            ->first();

        if (!$chartOfAccount) {
            return [
                'success' => false,
                'errors' => [],
                'msg' => __('Chart Of Account not found'),
            ];
        }

        $coaHasSub = CoaSub::forBusiness()
            ->where('coa_id', $request->chart_of_account_id)
            ->exists();

        // If the COA has sub COA, then it must be selected
        if ($coaHasSub && empty($request->coa_sub_id)) {
            return [
                'success' => false,
                'errors' => [],
                'msg' => __('Sub COA must be selected'),
            ];
        }

        DB::beginTransaction();
        try {
            $budgetDetails = [];
            $budgetDetailHistories = [];
            $userId = auth()->user()->id;
            // $categoryId = auth()->user()->essentials_department_id;
            $categoryId = $payloadRequest['category_id'];
            $expenseId = !empty($payloadRequest['expense_id']) ? $payloadRequest['expense_id'] : null;

            $payload[] = $payloadRequest;
            $payload[0]['created_by'] = $userId;
            $payload[0]['category_id'] = $categoryId;
            $payload[0]['business_id'] = auth()->user()->business_id;
            // $payload[0]['chart_of_account_id'] = $payload[0]['coa'];
            // $payload[0]['coa_sub_id'] = isset($payload[0]['coa_sub']) ? $payload[0]['coa_sub'] :  null;

            $payloadBudgetHeader = [
                "business_id",
                "business_units_id",
                "business_entities_id",
                "business_sites_id",
                'category_id',
                // 'expense_id',
                "chart_of_account_id",
                "financial_year",
                "month_1",
                "month_2",
                "month_3",
                "month_4",
                "month_5",
                "month_6",
                "month_7",
                "month_8",
                "month_9",
                "month_10",
                "month_11",
                "month_12",
                "yearly",
                'created_by',
                'created_at',
                'updated_at',
            ];

            $payloadHistory = [
                'id',
                'budget_id',
                'category_id',
                // 'expense_id',
                'business_entities_id',
                'business_sites_id',
                'business_units_id',
                'chart_of_account_id',
                'coa_sub_id',
                'financial_month',
                'financial_year',
                'quantity',
                'amount',
                'note',
                'created_by',
                'created_at',
                'updated_at',
            ];

            $payloadBudgetDetail = [
                'id',
                'business_id',
                'business_entities_id',
                'business_sites_id',
                'business_units_id',
                'budget_id',
                'chart_of_account_id',
                'coa_sub_id',
                'financial_month',
                'financial_year',
                'quantity',
                'amount',
                'total',
                'is_approve',
                'status_id',
                'budget_date',
                'note',
                'created_by',
                'created_at',
                'updated_at',
            ];

            $budgetPlan = Budget::query()
                // ->where('created_by', $userId)
                ->where('category_id', $categoryId)
                ->when(!empty($expenseId), function ($query) use ($expenseId) {
                    $query->where('expense_id', $expenseId);
                })
                ->where('business_entities_id', $request->business_entities_id)
                ->where('business_sites_id', $request->business_sites_id)
                ->when($request->business_units_id, function ($query) use ($request) {
                    $query->where('business_units_id', $request->business_units_id);
                })
                ->where('financial_year', $request->financial_year)
                ->where('chart_of_account_id', $request->chart_of_account_id)
                ->first();

            if (!blank($budgetPlan)) {
                $payload[0]['id'] = $budgetPlan->id;
                $payload[0]['business_id'] = $budgetPlan->business_id;

                $totalSetahun = 0;
                collect(range(1, 12))->each(function ($range) use (&$payload, &$budgetPlan,  &$totalSetahun) {
                    $bulanData = (int) $payload[0]['financial_month'];
                    $bulanUpdate = 'month_' . $range;
                    // $bulanValue = $payload[0]['amount'];
                    $bulanValue = $payload[0]['amount'] * $payload[0]['quantity'];
                    if ($range == $bulanData) {
                        $budgetPlan->$bulanUpdate = $bulanValue;
                        $payload[0][$bulanUpdate] = $bulanValue;
                    } else {
                        $payload[0][$bulanUpdate] = $budgetPlan->$bulanUpdate;
                    }
                    $totalSetahun = $totalSetahun + $budgetPlan->$bulanUpdate;
                });

                $budgetPlan->yearly = $totalSetahun;
                $budgetPlan->created_by = $userId;
                $budgetPlan->category_id = $categoryId;
                $budgetPlan->expense_id = $expenseId;
                $budgetPlan->save();
                $payload[0]['yearly'] = $totalSetahun;

                collect($payload)->map(function ($item) use ($userId, $payloadHistory, $payloadBudgetDetail, &$budgetPlan, &$budgetDetailHistories, &$budgetDetails) {
                    $id = Str::uuid()->toString();
                    $item['budget_id'] = $budgetPlan['id'];
                    $item['budget_date'] = $item['financial_year'] . '-' . $item['financial_month'] . '-01';
                    $item['id'] = $id;
                    $item['is_approve'] = 0;
                    $item['total'] = $item['amount'] * $item['quantity'];
                    $item['status_id'] = ApprovalStatusEnum::WAITING;
                    $iteem['created_by'] = $userId;
                    $item['created_at'] = Carbon::now()->toDateTimeString();
                    $item['updated_at'] = Carbon::now()->toDateTimeString();
                    $budgetDetailHistories[] = collect($item)->only($payloadHistory);
                    $budgetDetails[] = collect($item)->only($payloadBudgetDetail)->toArray();
                });
            } else {
                collect(range(1, 12))->each(function ($item) use (&$payload) {
                    $bulanData = (int) $payload[0]['financial_month'];
                    $bulanUpdate = 'month_' . $item;
                    // $bulanValue = $payload[0]['amount'];
                    $bulanValue = $payload[0]['amount'] * $payload[0]['quantity'];
                    if ($item == $bulanData) {
                        $payload[0][$bulanUpdate] = $bulanValue;
                        $payload[0]['yearly'] = $bulanValue;
                    } else {
                        $payload[0][$bulanUpdate] = 0;
                    }
                });

                $default = collect($payload[0])->only($payloadBudgetHeader)->toArray();
                $budget = Budget::create($default);

                collect($payload)->each(function ($item) use (&$userId, &$budget, &$budgetDetailHistories, &$budgetDetails, &$payloadHistory, &$payloadBudgetDetail) {
                    $id = Str::uuid()->toString();
                    $item['budget_id'] = $budget->id;
                    $item['budget_date'] = $item['financial_year'] . '-' . $item['financial_month'] . '-01';
                    $item['id'] = $id;
                    $item['is_approve'] = 0;
                    $item['total'] = $item['amount'] * $item['quantity'];
                    $item['status_id'] = ApprovalStatusEnum::WAITING;
                    $item['created_by'] = $userId;
                    $item['created_at'] = Carbon::now()->toDateTimeString();
                    $item['updated_at'] = Carbon::now()->toDateTimeString();
                    $budgetDetailHistories[] = collect($item)->only($payloadHistory);
                    $budgetDetails[] = collect($item)->only($payloadBudgetDetail)->toArray();
                });
            }

            if (count($budgetDetails) > 0) {
                $this->budgetService->createBudgetDetailApprovalHistory($budgetDetailHistories, ApprovalStatusEnum::WAITING);
                BudgetDetail::insert($budgetDetails);
                // BudgetDetail::query()->upsert($budgetDetails, ['id'], ['note', 'quantity', 'amount']); // if update its based on id and on update note , qty, amounts
            }

            DB::commit();

            /** perform check rejected to update is_re_submit */
            $coaAll[] = $payload[0]['chart_of_account_id'];
            $params = [
                'coaAll' => $coaAll,
                'created_by' => $userId,
                'business_entities_id' => (int) $request['business_entities_id'],
                'business_sites_id' => (int) $request['business_sites_id'],
                'business_units_id' => (int) $request['business_units_id']
            ];
            $isReSubmit = $this->updateReSubmit($params);

            $output = [
                'success' => true,
                'msg' => __('Successfully added !'),
                'reSubmit' => $isReSubmit,
            ];
        } catch (\Throwable $th) {
            DB::rollBack();
            Log::emergency('File:' . $th->getFile() . 'Line:' . $th->getLine() . 'Message:' . $th->getMessage());
            $output = [
                'success' => false,
                'errors' => $th->getPrevious(),
                'msg' => $th->getMessage(), // __ ( 'messages.something_went_wrong' ),
                'trace' => $th->getTrace()
            ];
        }

        return $output;
    }

    public function insertBulk(Request $request)
    {
        $rules = [
            "budget_details" => 'required|array',
            "budget_details.*.business_entities_id" => "required",
            "budget_details.*.business_sites_id" => "required",
            "budget_details.*.business_units_id" => "nullable",
            "budget_details.*.coa" => "required",
            // "budget_details.*.expense_id" => "required",
            "budget_details.*.category_id" => "required",

            "budget_details.*.coa_sub" => "nullable",
            "budget_details.*.amount" => "required|numeric",
            "budget_details.*.quantity" => "required|numeric",
            "budget_details.*.financial_year" => "required",
            "budget_details.*.financial_month" => "required",
            "budget_details.*.note" => 'nullable',

            "budget_details.*.coa_name" => 'nullable',
            "budget_details.*.coa_sub_name" => 'nullable',
            "budget_details.*.site_name" => 'nullable',
            "budget_details.*.unit_name" => 'nullable',
            "budget_details.*.gl_code" => 'nullable',
            "budget_details.*.id" => 'nullable',
        ];

        $payloadRequest = \Validator::make($request->only('budget_details'), $rules)->validate();
        $userId = auth()->user()->id;
        // $categoryId = auth()->user()->essentials_department_id;

        // @note: TBC, why the category ID is following the first record
        $categoryId = $payloadRequest['budget_details'][0]['category_id'];

        $payloadGroups = collect($payloadRequest['budget_details'])
            ->map(function ($data) use ($userId) {
                $data['chart_of_account_id'] = $data['coa'];
                $data['coa_sub_id'] = $data['coa_sub'] ?? null;
                $data['created_by'] = $userId;
                $data['category_id'] = $data['category_id'];
                $data['business_id'] = auth()->user()->business_id;
                return $data;
            })
            ->groupBy(
                [
                    "business_entities_id",
                    "business_sites_id",
                    "business_units_id",
                    // "category_id",
                    "financial_year",
                    "chart_of_account_id"
                ]
            )->flatten(4)
            ->toArray();

        $payloads = [];
        foreach ($payloadGroups as $group) {
            $yearly = 0;
            $budgetData = collect(collect($group)->first())->only([
                'business_units_id',
                'business_sites_id',
                'chart_of_account_id',
                'business_entities_id',
                'financial_year',
                'business_id',
                'category_id',
                // 'expense_id',
                'created_by'
            ])->toArray();

            foreach (range(1, 12) as $index) {
                $budgetData['month_' . $index] = collect($group)->where('financial_month', $index)
                    ->sum(function ($d) {
                        return $d['quantity'] * $d['amount'];
                    });
                $yearly = $yearly + $budgetData['month_' . $index];
            }
            $budgetData['yearly'] = $yearly;
            $budgetDetailData = collect($group)->map(function ($item) use ($userId) {
                return collect($item)
                    ->put('budget_date', $item['financial_year'] . '-' . $item['financial_month'] . '-01')
                    ->put('created_by', $userId)
                    ->put('is_approve', 0);
            })->toArray();

            $payloads[] = ['budget' => $budgetData, 'budget_details' => $budgetDetailData];
        }

        DB::beginTransaction();
        try {
            $coaAll = [];
            $budgetDetails = [];
            $budgetDetailHistories = [];
            $entities = $payloads[0]['budget']['business_entities_id'];
            $sites = $payloads[0]['budget']['business_sites_id'];
            $units = $payloads[0]['budget']['business_units_id'];
            $payloadHistory = [
                'id',
                'budget_id',
                'category_id',
                // 'expense_id',
                'business_entities_id',
                'business_sites_id',
                'business_units_id',
                'chart_of_account_id',
                'coa_sub_id',
                'financial_month',
                'financial_year',
                'quantity',
                'amount',
                'note',
                'created_by',
                'created_at',
                'updated_at',
            ];
            $payloadBudgetdetail = [
                'id',
                'business_id',
                'business_entities_id',
                'business_sites_id',
                'business_units_id',
                'budget_id',
                'chart_of_account_id',
                'coa_sub_id',
                'financial_month',
                'financial_year',
                'quantity',
                'amount',
                'total',
                'is_approve',
                'status_id',
                'budget_date',
                'note',
                'created_by',
                'created_at',
                'updated_at',
            ];

            collect($payloads)->map(function ($item) use (&$userId, &$categoryId, &$coaAll, &$budgetDetails, &$budgetDetailHistories, &$payloadHistory, &$payloadBudgetdetail) {
                $budgetHeader = $item['budget'];
                $payloadBudgetDetails = $item['budget_details'];
                $businessId = $budgetHeader['business_id'];
                $entities = $budgetHeader['business_entities_id'];
                $sites = $budgetHeader['business_sites_id'];
                $units = $budgetHeader['business_units_id'];
                $year = $budgetHeader['financial_year'];
                $coa = $budgetHeader['chart_of_account_id'];
                $coaAll[] = $budgetHeader['chart_of_account_id'];

                $budgetPlan = Budget::query()
                    // ->where('created_by', $userId)
                    ->where('category_id', $categoryId)
                    ->where('business_id', $businessId)
                    ->where('business_entities_id', $entities)
                    ->where('business_sites_id', $sites)
                    // ->where('business_units_id', $units)
                    ->when($units, function ($query) use ($units) {
                        $query->where('business_units_id', $units);
                    })
                    ->where('financial_year', $year)
                    ->where('chart_of_account_id', $coa)
                    ->first();

                if (!blank($budgetPlan)) {
                    $totalSetahun = 0;
                    $payloadBulanData = collect($payloadBudgetDetails)->unique('financial_month')->pluck('financial_month')->toArray();
                    collect(range(1, 12))->each(function ($range) use (&$budgetHeader, &$payloadBulanData, &$budgetPlan, &$totalSetahun) {
                        $bulanData = 0;
                        $rangeStr = str_pad($range, 2, '0', STR_PAD_LEFT);
                        if (in_array($rangeStr, $payloadBulanData)) {
                            $bulanData = (int) $rangeStr;
                        }
                        $bulanUpdate = 'month_' . $range;
                        $bulanValue = $budgetHeader['month_' . $range];
                        if ($range == $bulanData) {
                            $budgetPlan->$bulanUpdate = $bulanValue;
                        }
                        $totalSetahun = $totalSetahun + $budgetPlan->$bulanUpdate;
                    });
                    $budgetPlan->yearly = $totalSetahun;
                    $budgetPlan->save();

                    collect($payloadBudgetDetails)->map(function ($itemBudgetDetail) use (&$userId, &$budgetDetails, &$budgetDetailHistories, &$budgetPlan, &$payloadHistory, &$payloadBudgetdetail) {
                        $id = Str::uuid()->toString();
                        $itemBudgetDetail['budget_id'] = $budgetPlan['id'];
                        $itemBudgetDetail['budget_date'] = $itemBudgetDetail['financial_year'] . '-' . $itemBudgetDetail['financial_month'] . '-01';
                        $itemBudgetDetail['id'] = $id;
                        $itemBudgetDetail['is_approve'] = 0;
                        $itemBudgetDetail['total'] = $itemBudgetDetail['amount'] * $itemBudgetDetail['quantity'];
                        $itemBudgetDetail['status_id'] = ApprovalStatusEnum::WAITING;
                        $itemBudgetDetail['created_by'] = $userId;
                        $itemBudgetDetail['created_at'] = Carbon::now()->toDateTimeString();
                        $itemBudgetDetail['updated_at'] = Carbon::now()->toDateTimeString();
                        $budgetDetailHistories[] = collect($itemBudgetDetail)->only($payloadHistory);
                        $budgetDetails[] = collect($itemBudgetDetail)->only($payloadBudgetdetail)->toArray();
                    });
                } else {
                    $newBudgetPlan = Budget::create(collect($budgetHeader)->toArray());
                    collect($payloadBudgetDetails)->map(function ($itemBudgetDetail) use (&$userId, &$budgetDetails, &$budgetDetailHistories, &$newBudgetPlan, &$payloadHistory, &$payloadBudgetdetail) {
                        $id = Str::uuid()->toString();
                        $itemBudgetDetail['budget_id'] = $newBudgetPlan->id;
                        $itemBudgetDetail['budget_date'] = $itemBudgetDetail['financial_year'] . '-' . $itemBudgetDetail['financial_month'] . '-01';
                        $itemBudgetDetail['id'] = $id;
                        $itemBudgetDetail['is_approve'] = 0;
                        $itemBudgetDetail['total'] = $itemBudgetDetail['amount'] * $itemBudgetDetail['quantity'];
                        $itemBudgetDetail['status_id'] = ApprovalStatusEnum::WAITING;
                        $itemBudgetDetail['created_by'] = $userId;
                        $itemBudgetDetail['created_at'] = Carbon::now()->toDateTimeString();
                        $itemBudgetDetail['updated_at'] = Carbon::now()->toDateTimeString();
                        $budgetDetailHistories[] = collect($itemBudgetDetail)->only($payloadHistory);
                        $budgetDetails[] = collect($itemBudgetDetail)->only($payloadBudgetdetail)->toArray();
                    });
                }
                if (count($budgetDetails) > 0) {
                    $this->budgetService->createBudgetDetailApprovalHistory($budgetDetailHistories, ApprovalStatusEnum::WAITING);
                    BudgetDetail::insert($budgetDetails);
                    // BudgetDetail::query()->upsert($budgetDetails, ['id'], ['note', 'quantity', 'amount']); // if update its based on id and on update note , qty, amounts
                }

                $budgetDetails = [];
                $budgetDetailHistories = [];
            });

            DB::commit();
            /** perform check rejected to update is_re_submit */
            $params = [
                'coaAll' => $coaAll,
                'created_by' => $userId,
                'business_entities_id' => $entities,
                'business_sites_id' => $sites,
                'business_units_id' => $units,
            ];
            $isReSubmit = $this->updateReSubmit($params);

            $output = [
                'success' => true,
                'msg' => __('Successfully added !'),
                'reSubmit' => $isReSubmit,
            ];
        } catch (\Throwable $th) {
            DB::rollBack();
            Log::emergency('File:' . $th->getFile() . 'Line:' . $th->getLine() . 'Message:' . $th->getMessage());
            $output = [
                'success' => false,
                'errors' => $th->getPrevious(),
                'msg' => $th->getMessage() // __ ( 'messages.something_went_wrong' ),
            ];
        }
        return $output;
    }

    public function updateGridRow(Request $request)
    {
        $rules = [
            'business_entities_id' => 'required',
            'business_sites_id' => 'required',
            'business_units_id' => 'nullable',
            'category_id' => 'required',
            // 'expense_id' => 'required',
            'financial_year' => 'required',
            'financial_month' => 'required',
            'chart_of_account_id' => 'required',
            'coa_sub_id' => 'nullable',
            'amount' => 'required|numeric',
        ];

        $messages = [
            'business_entities_id.required' => __('validation.required', ['attribute' => 'Business Entity']),
            'business_sites_id.required' => __('validation.required', ['attribute' => 'Business Site']),
            'category_id.required' => __('validation.required', ['attribute' => 'Category']),
            // 'expense_id.required' => __('validation.required', ['attribute' => 'Expense']),
            'financial_year.required' => __('validation.required', ['attribute' => 'Financial Year']),
            'financial_month.required' => __('validation.required', ['attribute' => 'Financial Month']),
            'chart_of_account_id.required' => __('validation.required', ['attribute' => 'Chart Of Account']),
        ];

        $validator = Validator::make($request->all(), $rules, $messages);

        if ($validator->fails()) {
            return [
                'success' => false,
                'errors' => $validator->errors(),
                'msg' => $validator->messages()->first(),
            ];
        }

        // Check if Chart of Account exists
        $chartOfAccount = ChartOfAccount::forBusiness()
            ->where('id', $request->chart_of_account_id)
            ->first();

        if (!$chartOfAccount) {
            return [
                'success' => false,
                'errors' => [],
                'msg' => __('Chart Of Account not found'),
            ];
        }

        $coaHasSub = CoaSub::forBusiness()
            ->where('coa_id', $request->chart_of_account_id)
            ->exists();

        // If the COA has sub COA, then it must be selected
        if ($coaHasSub && empty($request->coa_sub_id)) {
            return [
                'success' => false,
                'errors' => [],
                'msg' => __('Sub COA must be selected'),
            ];
        }

        $props = $request->all();
        $userId = auth()->user()->id;
        $businessId = auth()->user()->business_id;

        $props['created_by'] = $userId;
        $props['business_id'] = $businessId;

        $budgetDetail = BudgetDetail::query()
            ->where('id', $props['id'])
            ->first();

        $budget = Budget::query()
            ->where('created_by', $userId)
            ->where('business_id', $businessId)
            ->where('business_entities_id', $props['business_entities_id'])
            ->where('business_sites_id', $props['business_sites_id'])
            ->where('business_units_id', $props['business_units_id'] ?? null)
            ->where('category_id', $props['category_id'])
            ->when(!empty($props['expense_id']), function ($query) use ($props) {
                $query->where('expense_id', $props['expense_id']);
            })
            ->where('financial_year', $props['financial_year'])
            ->where('chart_of_account_id', $props['chart_of_account_id'])
            ->first();

        try {
            DB::beginTransaction();

            if (!blank($budget)) {
                $totalSetahun = 0;
                collect(range(1, 12))->each(function ($range) use (&$budget, &$totalSetahun, &$props) {
                    $month = (int) $props['financial_month'];
                    $bulanUpdate = 'month_' . $range;
                    if ($range == $month) {
                        // $budget->$bulanUpdate = $props['amount'];
                        $budget->$bulanUpdate = $props['amount'] * $props['quantity'];
                    }
                    $totalSetahun = $totalSetahun + $budget->$bulanUpdate;
                });
                $budget->yearly = $totalSetahun;
                $budget->save();

                $budgetDetail->business_id = $budget['business_id'];
                $budgetDetail->business_entities_id = $budget['business_entities_id'];
                $budgetDetail->business_sites_id = $budget['business_sites_id'];
                $budgetDetail->business_units_id = $budget['business_units_id'] ?? null;
                $budgetDetail->budget_id = $budget['id'];
                $budgetDetail->chart_of_account_id = $budget['chart_of_account_id'];
                $budgetDetail->coa_sub_id = $props['coa_sub_id'] ?? null;
                $budgetDetail->financial_month = $props['financial_month'];
                $budgetDetail->financial_year = $props['financial_year'];
                $budgetDetail->quantity = $props['quantity'];
                $budgetDetail->amount = $props['amount'];
                $budgetDetail->total = $props['amount'] * $props['quantity'];
                $budgetDetail->note = $props['note'];
                $budgetDetail->save();

                $budgetApprovalHistory = BudgetApprovalHistory::query()
                    // ->where('budget_id', $budget['id'])
                    ->where('budget_detail_id', $budgetDetail['id'])
                    ->first();

                $budgetApprovalHistory->budget_id = $budget['id'];
                $budgetApprovalHistory->business_entities_id = $budget['business_entities_id'];
                $budgetApprovalHistory->business_sites_id = $budget['business_sites_id'];
                $budgetApprovalHistory->business_units_id = $budget['business_units_id'];
                $budgetApprovalHistory->category_id = $props['category_id'];
                $budgetApprovalHistory->expense_id = $props['expense_id'] ?? null;
                $budgetApprovalHistory->coa_id = $budget['chart_of_account_id'];
                $budgetApprovalHistory->coa_sub_id = $props['coa_sub_id'] ?? null;
                $budgetApprovalHistory->month = $props['financial_month'];
                $budgetApprovalHistory->year = $props['financial_year'];
                $budgetApprovalHistory->qty = $props['quantity'];
                $budgetApprovalHistory->amount = $props['amount'];
                $budgetApprovalHistory->save();
            } else {
                $payloadBudgetHeader = [
                    "business_id",
                    "business_units_id",
                    "business_entities_id",
                    "business_sites_id",
                    "category_id",
                    // "expense_id",
                    "chart_of_account_id",
                    "financial_year",
                    "month_1",
                    "month_2",
                    "month_3",
                    "month_4",
                    "month_5",
                    "month_6",
                    "month_7",
                    "month_8",
                    "month_9",
                    "month_10",
                    "month_11",
                    "month_12",
                    "yearly",
                    'created_by',
                    'created_at',
                    'updated_at',
                ];

                collect(range(1, 12))->each(function ($range) use (&$props) {
                    $bulanData = (int) $props['financial_month'];
                    $bulanUpdate = 'month_' . $range;
                    $bulanValue = $props['amount'] * $props['quantity'];
                    if ($range == $bulanData) {
                        $props[$bulanUpdate] = $bulanValue;
                        $props['yearly'] = $bulanValue;
                    } else {
                        $props[$bulanUpdate] = 0;
                    }
                });

                $budgetHeader = collect($props)->only($payloadBudgetHeader)->toArray();
                $budget = Budget::create($budgetHeader);

                $budgetDetail->budget_id = $budget->id;
                $budgetDetail->created_by = $userId;
                $budgetDetail->business_id = $props['business_id'];
                $budgetDetail->business_entities_id = $props['business_entities_id'];
                $budgetDetail->business_sites_id = $props['business_sites_id'];
                $budgetDetail->business_units_id = $props['business_units_id'] ?? null;
                $budgetDetail->chart_of_account_id = $props['chart_of_account_id'];
                $budgetDetail->coa_sub_id = $props['coa_sub_id'] ?? null;
                $budgetDetail->financial_month = $props['financial_month'];
                $budgetDetail->financial_year = $props['financial_year'];
                $budgetDetail->quantity = $props['quantity'];
                $budgetDetail->amount = $props['amount'];
                $budgetDetail->total = $props['amount'] * $props['quantity'];
                $budgetDetail->note = $props['note'];
                $budgetDetail->save();

                $budgetApprovalHistory = BudgetApprovalHistory::query()
                    ->where('budget_detail_id', $budgetDetail['id'])
                    ->first();

                $budgetApprovalHistory->budget_id = $budget->id;
                $budgetApprovalHistory->created_by = $userId;
                $budgetApprovalHistory->budget_detail_id = $budgetDetail->id;
                $budgetApprovalHistory->business_entities_id = $props['business_entities_id'];
                $budgetApprovalHistory->business_sites_id = $props['business_sites_id'];
                $budgetApprovalHistory->business_units_id = $props['business_units_id'] ?? null;
                $budgetApprovalHistory->category_id = $props['category_id'];
                $budgetApprovalHistory->expense_id = $props['expense_id'] ?? null;
                $budgetApprovalHistory->coa_id = $props['chart_of_account_id'];
                $budgetApprovalHistory->coa_sub_id = $props['coa_sub_id'] ?? null;
                $budgetApprovalHistory->month = $props['financial_month'];
                $budgetApprovalHistory->year = $props['financial_year'];
                $budgetApprovalHistory->qty = $props['quantity'];
                $budgetApprovalHistory->amount = $props['amount'];
                $budgetApprovalHistory->note = $props['note'];
                $budgetApprovalHistory->save();
            }

            DB::commit();
            $output = [
                'success' => true,
                'msg' => __('Successfully updated !'),
            ];
        } catch (\Throwable $th) {
            DB::rollBack();
            Log::emergency('File:' . $th->getFile() . 'Line:' . $th->getLine() . 'Message:' . $th->getMessage());
            $output = [
                'success' => false,
                'errors' => $th->getPrevious(),
                'msg' => $th->getMessage() // __ ( 'messages.something_went_wrong' ),
            ];
        }
        return $output;
    }

    public function create()
    {
        $business_id = auth()->user()->business_id;
        $businessEntities = BusinessLocation::forDropdown($business_id, false);
        $businessSites = BusinessEntities::forDropdown($business_id, false);
        $businessUnits = BusinessUnits::forDropdown($business_id, false);
        $coa = ChartOfAccount::forDropdown($business_id);
        $budgetOwner = User::forDropdown($business_id);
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
        $businessEntities = BusinessLocation::forDropdown($business_id);
        $businessSites = BusinessEntities::forDropdown($business_id);
        $businessUnits = BusinessUnits::forDropdown($business_id);
        $coa = ChartOfAccount::forDropdown($business_id);
        $budgetOwner = User::forDropdown($business_id);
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
     * @throws Throwable
     */

    public function setting(Request $request)
    {

        if (!auth()->user()->can('budgeting.save')) {
            abort(403, 'Tidak ada akses');
        }
        DB::beginTransaction();
        try {

            // create budget
            $input = $this->budgetService->verifySettingInput(inputs: $request->all(), userId: auth()->user()->id, withValidation: true);
            $output = $this->budgetService->createOrUpdateSetting(input: $input);

            DB::commit();
        } catch (Exception $e) {
            DB::rollBack();
            Log::emergency('File:' . $e->getFile() . 'Line:' . $e->getLine() . 'Message:' . $e->getMessage());
            $output = [
                'success' => false,
                // 'errors' => $e->getPrevious(),
                'errors' => $e->getMessage(),
                'msg' => __('messages.something_went_wrong')
            ];
        }

        return $output;
    }

    /* public function createBudgetRequest(Request $request)
    {
        $businessId = auth()->user()->business_id;
        $isAjax = request()->ajax();
        $is_user_admin = $this->commonUtil->is_admin(auth()->user(), $businessId);
        $viewData = $this->budgetService->viewData->createBudget($businessId);

        return view(
            'budgeting::layouts.partials.budgeting.create_budget_request',
            $viewData
        );
    } */

    public function createBudgetRequest()
    {
        $businessId = auth()->user()->business_id;
        $viewData = $this->budgetService->viewData->createBudget($businessId);

        return view(
            'budgeting::layouts.partials.budgeting.create_new_budget_request',
            $viewData
        );
    }

    public function getAmountAndQty(Request $request)
    {
        $props = $request->all();
        $payload = [
            'entities' => $props['business_entities_id'],
            'sites' => $props['business_sites_id'],
            'units' => $props['business_units_id'],
            'year' => $props['financial_year'],
            'month' =>  $props['financial_month'],
            'coa_id' => $props['coa_id'],
            'type' => $props['type'],
        ];
        return $this->budgetService->getAmountAndQty($payload);
    }

    public function getExpenseByCategory(Request $request)
    {
        $props = $request->all();
        return $this->budgetService->viewData->getExpenseByCategory($props['category_id']);
    }

    public function getExpenseBudget(Request $request)
    {
        $props = $request->all();
        $payload = [
            'entities_id' => $props['entities_id'],
            'sites_id' => $props['sites_id'],
            'units_id' => $props['units_id'],
            'financial_year' => $props['financial_year'],
            'category_id' =>  $props['category_id'],
            'chart_of_account_id' => $props['coa_id'],
        ];
        return $this->budgetService->getExpenseBudget($payload);
    }

    /**
     * @throws Throwable
     */
    public function store(Request $request)
    {
        if (!auth()->user()->can('budgeting.save')) {
            abort(403, 'Tidak ada akses');
        }

        // return response()->json(['payload' => $request->all()]);

        DB::beginTransaction();

        try {
            $validation = \Validator::make($request->all(), [
                'budget_requests' => 'required|array',
                'budget_requests.*.business_entities_id' => 'string|required',
                'budget_requests.*.business_sites_id' => 'string|required',
                // 'budget_requests.*.business_units_from_id' => 'required|nullable',
                'budget_requests.*.business_units_from_id' => 'string|nullable',
                'budget_requests.*.business_units_id' => 'string|nullable',
                'budget_requests.*.amount' => 'required|numeric',
                'budget_requests.*.quantity' => 'required|numeric',
                'budget_requests.*.coa' => 'string|required',
                // 'budget_requests.*.coa_sub' => 'string|required',
                'budget_requests.*.coa_sub' => 'string|nullable', // this revised because not all coa have sub coa
                'budget_requests.*.financial_year' => 'numeric|nullable',
                'budget_requests.*.financial_month' => 'numeric|nullable',
                'budget_requests.*.budget_detail_id' => 'string|nullable',
                'budget_requests.*.request_coa' => 'string|nullable',
                'budget_requests.*.is_unplan' => 'boolean|nullable',
                // 'budget_requests.*.request_coa_sub' => 'string|required',
                'budget_requests.*.request_coa_sub' => 'string|nullable', // to be revised to cover coa doessnt have ssub coa
                'budget_requests.*.category_id' => 'string|required',
                // 'budget_requests.*.expense_id' => 'string|required', // @update: it's not needed anymore, since 28/10/2024
                'budget_requests.*.invoice_type' => 'string|required',
                'budget_requests.*.payment_type' => 'string|required',
                'budget_requests.*.payment_type2' => 'string|required',
                'budget_requests.*.budget_type' => 'string|required',
                'budget_requests.*.desc' => 'string|nullable',
                'budget_requests.*.note' => 'string|nullable',
                'budget_requests.*.vendor_id' => 'integer|nullable',
                'budget_requests.*.employee_id' => 'integer|nullable',
                'budget_requests.*.employee_name' => 'string|nullable',
                'budget_requests.*.invoice_number' => 'string|nullable',
                'budget_requests.*.invoice_date' => 'string|nullable',
                'budget_requests.*.split_units' => 'nullable|array|required_if:invoice_type,split',
                'budget_requests.*.split_units.*.business_entities_id' => 'string|required',
                'budget_requests.*.split_units.*.business_sites_id' => 'string|required',
                'budget_requests.*.split_units.*.business_units_from_id' => 'string|nullable',
                'budget_requests.*.split_units.*.business_units_id' => 'string|nullable',
                'budget_requests.*.split_units.*.amount' => 'nullable|numeric|required_if:budget_requests.*.invoice_type,split_by_amount',
                'budget_requests.*.split_units.*.quantity' => 'required|numeric',
                'budget_requests.*.split_units.*.coa' => 'string|required',
                'budget_requests.*.split_units.*.coa_sub' => 'string|nullable',
                'budget_requests.*.split_units.*.request_coa' => 'string|nullable',
                'budget_requests.*.split_units.*.request_coa_sub' => 'string|nullable',
                'budget_requests.*.split_units.*.category_id' => 'string|required',
                // 'budget_requests.*.split_units.*.expense_id' => 'string|required', // @update: it's not needed anymore, since 28/10/2024
                'budget_requests.*.split_units.*.invoice_type' => 'string|required',
                'budget_requests.*.split_units.*.payment_type' => 'string|required',
                'budget_requests.*.split_units.*.budget_type' => 'string|required',
                'budget_requests.*.split_units.*.desc' => 'string|nullable',
            ]);

            $payloads = $validation->validate();
            $vendorId = $payloads['budget_requests'][0]['vendor_id'];
            $employee_vendor_id = $payloads['budget_requests'][0]['employee_id'];
            $payloads['budget_requests'][0]['employee_vendor_id'] = $payloads['budget_requests'][0]['employee_id'];
            $amount  = $payloads['budget_requests'][0]['amount'] * $payloads['budget_requests'][0]['quantity'];
            if (!empty($vendorId)) {
                // get tax rate from contact via vendor id
                $supplierAndTaxRate = json_decode(Contact::where('id', $vendorId)->with(['taxRate'])->firstorFail());
                Log::info('Supplier Tax Rate Data:', ['supplier' => $supplierAndTaxRate]);
                $amountTaxRateVendor =  $supplierAndTaxRate->is_npwp == 1 ? optional($supplierAndTaxRate->tax_rate)->amount : optional($supplierAndTaxRate->tax_rate)->amount_non_npwp;
                $amountTaxRateVendor = $supplierAndTaxRate->tax_rates_id ? $amountTaxRateVendor : 0;
                $tax_rate_id = $supplierAndTaxRate->tax_rates_id  ?? 1; // default tax rate id is 1 but if budget request no have tax rate id then use null : code by @aldi 24/01/2025
            } else {
                $supplierAndTaxRate = User::where('id', $employee_vendor_id)
                    ->select(
                        DB::raw("JSON_UNQUOTE(JSON_EXTRACT(bank_details, '$.account_holder_name')) as account_holder_name"),
                        DB::raw("JSON_UNQUOTE(JSON_EXTRACT(bank_details, '$.account_number')) as account_number"),
                        DB::raw("JSON_UNQUOTE(JSON_EXTRACT(bank_details, '$.bank_name')) as bank_name"),
                        DB::raw("JSON_UNQUOTE(JSON_EXTRACT(bank_details, '$.bank_code')) as bank_code"),
                        DB::raw("JSON_UNQUOTE(JSON_EXTRACT(bank_details, '$.branch')) as branch"),
                        DB::raw("JSON_UNQUOTE(JSON_EXTRACT(bank_details, '$.tax_payer_id')) as tax_payer_id"),
                        DB::raw("JSON_UNQUOTE(JSON_EXTRACT(bank_details, '$.coa_id')) as coa_id"),
                        DB::raw("JSON_UNQUOTE(JSON_EXTRACT(bank_details, '$.tax_rate_id')) as tax_rate")
                    )->first();
                Log::info('Employee Tax Rate Data:', ['employee' => $supplierAndTaxRate]);
                $supplierAndTaxRate['is_npwp'] = 1;
                $amountTaxRateVendor = TaxRate::where('id', $supplierAndTaxRate->tax_rate)->first() ?? null;
                $amountTaxRateVendor = $amountTaxRateVendor->amount ?? 0;
                $tax_rate_id = $supplierAndTaxRate->tax_rate ?? 1; // default tax rate id is 1 but if budget request no have tax rate id then use null : code by @aldi 24/01/2025
            }
            
            Log::info('Budget Request Tax Rate:', ['tax_rate_id' => $tax_rate_id]);
            // if vendor or userVendor doesnt have coa orr tax rate then budget requeest cannot be created
            if (empty($supplierAndTaxRate->coa_id) || empty($supplierAndTaxRate->tax_rate)) {
                $msg = empty($supplierAndTaxRate->coa_id) ? 'Vendor Coa ID cannot be empty' : 'Vendor Tax Rate cannot be empty';
                return ['success' => false, 'msg' => $msg];
            }

            // create budget
            $budgetRequestData = $this->budgetService->createBudgetRequestData(
                payloads: $payloads,
                userId: auth()->user()->id,
                withValidation: true
            );
            $this->budgetService->validateHasUploadedDocument($budgetRequestData);
            $budgetRequestData['tax_rate_id'] = $tax_rate_id;

            //            $this->budgetService->validateBudgetAmount($payload);
            Log::info('Final Budget Request Data:', ['data' => $budgetRequestData]);
            $saveBudgetRequest = BudgetRequests::create($budgetRequestData);
            Log::info('Saved Budget Request:', ['saved' => $saveBudgetRequest]);
            // $this->budgetService->createApproval(budgetId: $saveBudgetRequest->id, type: 'budget_requests');
            $this->budgetService->createApproval(budgetRequest: $saveBudgetRequest, type: 'budget_requests');

            //            $saveBudgetRequest = $this->budgetService->create(
            //                input: $budgetRequestData,
            //                businessId: auth()->user()->business_id,
            //                userId: auth()->user()->id
            //            );


            $budgetRequestDetails = [];
            $transactions = [];

            foreach ($payloads['budget_requests'] ?? [] as $budgetRequest) {
                $note = $budgetRequest['desc'];
                $finalAmount = $budgetRequest['amount'] * $budgetRequest['quantity'];
                $data = collect($budgetRequest)->except([
                    'desc',
                    'coa',
                    'coa_sub',
                    'payment_type',
                    'payment_type2',
                    'employee_id',
                    'employee_vendor_id',
                    'request_coa',
                    'request_coa_sub',
                    'vendor_type',
                    'budget_type',
                    'business_units_from_id',
                    'split_units',
                    'vendor_id',
                    'employee_name',
                    'invoice_number',
                    'invoice_date',
                    'is_unplan'
                ])
                    ->toArray();
                $parentId = Str::uuid()->toString();
                $data['note'] = $note;
                $data['coa_id'] = $budgetRequest['coa'];
                $data['coa_sub_id'] = $budgetRequest['coa_sub'];
                if ($budgetRequest['is_unplan']) {
                    $data['request_coa_id'] = $budgetRequest['request_coa'];
                    $data['request_coa_sub_id'] = $budgetRequest['request_coa_sub'];
                }
                $data['budget_request_id'] = $saveBudgetRequest->id;
                $data['final_amount'] = $finalAmount;
                $data['id'] = $parentId;
                $data['parent_id'] = null;
                $budgetRequestData = $data;
                $budgetRequestDetails[] = $budgetRequestData;

                // $budgetRequestData['amount'] = $amount;
                $budgetRequestData['is_npwp'] = optional($supplierAndTaxRate)->is_npwp == 1 ? 1 : 0;
                $budgetRequestData['wht_tax_amount'] = $amount * $amountTaxRateVendor;
                $budgetRequestData['wht_percentage'] = $amountTaxRateVendor;
                $budgetRequestData['total_before_tax'] = $amount;
                $budgetRequestData['contact_id'] = $vendorId;
                $budgetRequestData['employee_vendor_id'] = $employee_vendor_id;
                $budgetRequestData['final_total'] = $amount - ($amount * $amountTaxRateVendor);

                if ($budgetRequest['invoice_type'] == 'split_by_amount') {
                    $splitTotalAmount = collect($budgetRequest['split_units'] ?? [])->sum(function ($split) {
                        return $split['quantity'] * $split['amount'];
                    });

                    if ($splitTotalAmount != $finalAmount) {
                        throw new Exception('Split bill amount not equal to request amount');
                    }
                }

                // if (($budgetRequest['invoice_type'] ?? 'all') == 'split_by_percent') {
                if (($budgetRequest['invoice_type'] ?? '1') == '3') {
                    $splitUnitIds = collect($budgetRequest['split_units'])->pluck('business_units_id')->toArray();
                    $businessUnits = BusinessUnits::query()->whereIn('id', $splitUnitIds)->get();
                    $shareRates = collect($businessUnits)->pluck('share_rate')->toArray();
                    $shareBillAmount = $this->budgetService->viewData->calculateShares($shareRates, $finalAmount);
                }

                // filter blank to be  commmeeented becausse berpengaruh kepadaa proses jurnal jadi yg masuk ke  transaksi hanya satu row (to be confirm to stackholdeerr)
                // if (blank($budgetRequest['split_units'] ?? [])) {
                $transactions[] = $this->budgetService->createTransactionData(
                    userId: auth()->user()->id,
                    budgetSplitBills: $budgetRequestData,
                    businessId: auth()->user()->business_id,
                    budgetRequest: $saveBudgetRequest
                );
                // }

                foreach ($budgetRequest['split_units'] ?? [] as $index => $split) {
                    $note = $split['desc'];
                    $finalAmount = $split['amount'] * $split['quantity'];
                    $data = collect($split)->except([
                        'desc',
                        'coa',
                        'coa_sub',
                        'payment_type',
                        'request_coa',
                        'request_coa_sub',
                        'vendor_type',
                        'budget_type',
                        'business_units_from_id',
                        'is_unplan'
                    ])
                        ->toArray();
                    $data['note'] = $note;
                    $data['financial_month'] = $budgetRequest['financial_month'];
                    $data['financial_year'] = $budgetRequest['financial_year'];
                    $data['coa_id'] = $split['coa'];
                    $data['coa_sub_id'] = $split['coa_sub'];
                    if ($budgetRequest['is_unplan']) {
                        $data['request_coa_id'] = $split['request_coa'];
                        $data['request_coa_sub_id'] = $split['request_coa_sub'];
                    }
                    $data['budget_request_id'] = $saveBudgetRequest->id;
                    $data['id'] = Str::uuid()->toString();
                    $data['parent_id'] = $parentId;
                    $data['budget_detail_id'] = $budgetRequest['budget_detail_id'];
                    $data['final_amount'] = $finalAmount;

                    // commented becausse already calculate in frontend so just grab actual data from frontend
                    // if ($budgetRequest['invoice_type'] == 'split_by_percent') {
                    //     $data['amount'] = $shareBillAmount[$index] / $split['quantity'];
                    //     $data['final_amount'] = $shareBillAmount[$index] ?? 0;
                    // }
                    // utk totaal beforree taxnyaa mmengacu kee masng2 unit jika dissplit (solved)
                    $budgetRequestDetails[] = $data;

                    $data['contact_id'] = $vendorId;
                    $data['is_npwp'] = optional($supplierAndTaxRate)->is_npwp == 1 ? 1 : 0;
                    $data['wht_tax_amount'] = $data['amount'] * $amountTaxRateVendor;
                    $data['wht_percentage'] = $amountTaxRateVendor;
                    $data['total_before_tax'] = $data['amount'];
                    $data['final_total'] = $data['amount'] - ($data['amount'] * $amountTaxRateVendor);
                }
            }
            // return response()->json(['ddaata' => $transactions]);

            // blank($budgetRequest['split_units'] ?? []) ? BudgetRequestDetail::upsert($budgetRequestDetails, ['id']) : BudgetRequestDetail::upsert($splitBudgetRequestDetails, ['id']);
            BudgetRequestDetail::upsert($budgetRequestDetails, ['id']);
            Transaction::insert($transactions);

            // Send notification
            try {
                // -- step 1 if user requester request budget has choose creator
                $creator = User::whereHas('roles', function ($q) {
                    return $q->whereIn('name', ['Budget Owner#' . auth()->user()->business_id . ' ']); // If the user has one of the roles
                })->get();

                $taxUser = User::whereHas('roles', function ($q) {
                    return $q->whereIn('name', [RoleEnum::Taxing . auth()->user()->business_id . ' ']); // If the user has one of the roles
                })->get();

                $notification = [
                    'msg' => 'Anda mempunyai Budget Request yang telah diajukan.'
                ];

                $notificationMail = (new EmailService())
                    ->title('New Budget Request Approval')
                    ->text('There is a new budget request, please approve this:')
                    ->data([
                        ['name' => 'Attention', 'value' => $saveBudgetRequest->payment_type],
                        ['name' => 'Budget number', 'value' => $saveBudgetRequest->budget_no],
                        ['name' => 'DateTime', 'value' => \Illuminate\Support\Carbon::parse($saveBudgetRequest->created_at)->format('d-m-Y / H:i:s')]
                    ]);

                $notificationMail->subject('Budget Request Taxing (Controller)')
                    ->title('New Budget Request')
                    ->text('There is a new budget request, please setting the tax')
                    ->to($taxUser)->send();

                Notification::send($creator, new NotifyUserRequests($notification));

                if ($saveBudgetRequest) {
                    $notificationMail->title('New Budget Request Approval')
                        ->text('There is a new budget request, please approve this:');

                    // --creator // apakah properties recipieent diamil ddari payload atau budgetRequestData
                    // sementara dari payload bukan payloads juga itu tidak ada properties  recipieent mungkin bissa ambil dari saveBudgetRequest
                    // $recipients = User::whereIn('id', json_decode($payload['recipient'] ?? '[]'))->get();
                    $recipients = User::whereIn('id', json_decode($saveBudgetRequest->recipient ?? '[]'))->get();
                    Notification::send($recipients, new NotifyBudgetCreator($saveBudgetRequest));
                    $notificationMail->subject('Budget Request Approval (Creator)')->to($recipients)->send();

                    // -- owner
                    // $recipientsOwner = User::whereIn('id', json_decode($payload['recipient_owner'] ?? '[]'))->get();
                    $recipientsOwner = User::whereIn('id', json_decode($saveBudgetRequest->recipient_owner ?? '[]'))->get();
                    //                Notification::send($recipientsOwner, new NotifyBudgetOwner($saveBudgetRequest));
                    $notificationMail->subject('Budget Request Approval (Owner)')->to($recipientsOwner)->send();

                    // -- controller
                    $recipientsController = User::whereIn('id', json_decode($saveBudgetRequest->recipient_controller))->get();
                    Notification::send($recipientsController, new NotifyBudgetController($saveBudgetRequest));
                    $notificationMail->subject('Budget Request Approval (Controller)')->to($recipientsController)->send();
                }
            } catch (Exception $e) {
                Log::emergency('File:' . $e->getFile() . 'Line:' . $e->getLine() . 'Message:' . $e->getMessage());
            }

            $output = [
                'success' => true,
                'msg' => __('Successfully added !'),
            ];


            DB::commit();
        } catch (Exception $e) {
            DB::rollBack();
            Log::emergency('File:' . $e->getFile() . 'Line:' . $e->getLine() . 'Message:' . $e->getMessage());
            $output = [
                'success' => false,
                'errors' => $e->getPrevious(),
                'msg' => $e->getMessage() //. $e->getLine() . $e->getFile() // __ ( 'messages.something_went_wrong' ),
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

    public function showDetails($id)
    {
        $business_id = auth()->user()->business_id;
        if (request()->ajax()) {
            $business_id = auth()->user()->business_id;
            $data = $this->budgetService->viewData->showDetails($id);
            $data['budgetTypes'] = BudgetType::dropdown();
            $units = collect(BusinessUnits::forDropdown($business_id))->toArray();
            $data['units'] = [null => 'Multiple Units'] + $units;
            $data['categories'] = Category::forDropdown($business_id, 'hrm_department');
            $data['vendor'] = $data['query']->budget_type == '2' ? User::forDropdown($business_id, true, false, false, false, true) : Contact::suppliersDropdown($business_id);

            return view('budgeting::layouts.partials.budgeting.show_details', $data);
        }
    }

    public function showDetailsTreasury($id)
    {
        $business_id = auth()->user()->business_id;
        if (request()->ajax()) {
            $data = $this->budgetService->viewData->showDetails($id);
            $data['budget_types'] = BudgetType::dropdown();
            $units = collect(BusinessUnits::forDropdown($business_id))->toArray();
            $data['units'] = ['' => 'Multiple Units'] + $units;
            $data['categories'] = Category::forDropdown($business_id, 'hrm_department');
            $data['taxRates'] = TaxRate::forDropdown($business_id);
            $data['vendor'] = $data['query']->budget_type == '2' ? User::forDropdown($business_id, true, false, false, false, true) : Contact::suppliersDropdown($business_id);

            return view('budgeting::layouts.partials.budgeting.show_detail_treasury', $data);
        }
    }

    public function showDetailsDataVerification($id)
    {
        $business_id = auth()->user()->business_id;
        if (request()->ajax()) {
            $data = $this->budgetService->viewData->showDetails($id, $business_id);
            if (($data['query']->budget_type == '2')) {
                $data['query']->contact = $data['userContact'];
            }
            // return response()->json(['data' => $data]);
            $data['budgetTypes'] = BudgetType::dropdown();
            $data['coa']    = ChartOfAccount::forDropdown($business_id);
            $data['entities']    = BusinessEntities::forDropdown($business_id);
            $data['sites'] = BusinessLocation::forDropdown($business_id);
            $units = collect(BusinessUnits::forDropdown($business_id))->toArray();
            $data['units'] = ['' => 'Multiple Units'] + $units;
            $data['categories'] = Category::forDropdown($business_id, 'hrm_department');
            $data['expenseCategories'] = ExpenseCategory::forDropDownBudget($business_id);
            $data['vendor'] = $data['query']->budget_type == '2' ? User::forDropdown($business_id, true, false, false, false, true) : Contact::suppliersDropdown($business_id);
            $data['budget_type'] = [
                'vendor_payment' => 'Vendor Payment',
                'advance' => 'Advance',
                'reimbursement' => 'Reimbursement',
                'runds_receipt' => 'Funds Receipt',
                'lpj' => 'LPJ',
            ];
            $data['subCoa'] = CoaSub::query()->where('name', '!=', '')->get()->pluck('name', 'id');
            // return response()->json(['query' => $data['taxRateUser']]);
            // return response()->json(['subCoa' => $data['subCoa'], 'coa' => $data['coa'], 'units' => $data['units'], 'sites' => $data['sites'], 'entitiess' => $data['entities']]);
            return view('budgeting::layouts.partials.budgeting.show_detail_data_verification', $data);
        }
    }

    public function changeStatusApprovalCreator($id)
    {
        $business_id = auth()->user()->business_id;
        if (request()->ajax()) {
            $query = $this->budgetService->getDetailBudgetRequest()
                ->with(['attachments'])
                ->getBudgetReject('approval_by_budget_creator')
                ->findOrFail($id);
            $attachment = count($query->attachments);
            if ($attachment == 0) {
                $view = view('budgeting::layouts.partials.budgeting.upload_attachment_blank');
            } else {
                $status = $this->budgetService->viewData->dropdown->budgetApprovalStatus($business_id);
                $rejectedStatus = $this->budgetService->getRejectedStatus();
                $view =  view('budgeting::layouts.partials.budgeting.change_status_creator', compact('query', 'status', 'rejectedStatus'));
            }
            return  $view;
        }
    }

    public function changeStatusApprovalOwner($id)
    {
        $business_id = auth()->user()->business_id;
        if (request()->ajax()) {
            $query = $this->budgetService->getDetailBudgetRequest()
                ->with(['attachments'])
                ->getBudgetReject('approval_by_budget_owner')
                ->findOrFail($id);
            $attachment = count($query->attachments);
            if ($attachment == 0) {
                $view = view('budgeting::layouts.partials.budgeting.upload_attachment_blank');
            } else {
                $status = $this->budgetService->viewData->dropdown->budgetApprovalStatus($business_id);
                $rejectedStatus = $this->budgetService->getRejectedStatus();
                $view = view('budgeting::layouts.partials.budgeting.change_status_owner', compact('query', 'status', 'rejectedStatus'));
            }
            return $view;
        }
    }

    public function changeStatusApprovalController($id)
    {
        $business_id = auth()->user()->business_id;
        if (request()->ajax()) {
            $query = $this->budgetService->getDetailBudgetRequest()
                ->with(['transactions', 'attachments'])
                ->getBudgetReject('approval_by_budget_controller')
                ->findOrFail($id);
            $attachment = count($query->attachments);
            if ($attachment == 0) {
                $view = view('budgeting::layouts.partials.budgeting.upload_attachment_blank');
            } else {
                $status = $this->budgetService->viewData->dropdown->budgetApprovalStatus($business_id);
                $rejectedStatus = $this->budgetService->getRejectedStatus();
                $view = view('budgeting::layouts.partials.budgeting.change_status_controller', compact('query', 'status', 'rejectedStatus'));
            }
            return $view;
        }
    }

    public function changeTaxRate($id)
    {
        $business_id = auth()->user()->business_id;
        if (request()->ajax()) {
            $budgetRequest = $this->budgetService->getDetailBudgetRequest()->findOrFail($id);
            $budgetRequestId = $budgetRequest->id;

            $query = $this->budgetService->findTaxRate($budgetRequest->tax_rate_id ?? null) ?? null;
            $status = $this->budgetService->viewData->dropdown->taxRates($business_id);
            return view('budgeting::layouts.partials.budgeting.change_tax_rate', compact('query', 'status', 'budgetRequestId'));
        }
    }

    public function uploadAttachments($id)
    {
        $business_id = auth()->user()->business_id;
        if (request()->ajax()) {
            $budgetRequest = $this->budgetService->getDetailBudgetRequest()->findOrFail($id);
            $budgetRequestId = $budgetRequest->id;
            $noteIncomplete = $budgetRequest->note_incomplete;

            $query = $this->budgetService->findTaxRate($budgetRequest->tax_rate_id ?? null) ?? null;
            $status = $this->budgetService->viewData->dropdown->taxRates($business_id);
            // return response()->json(['res' => $noteIncomplete]);
            return view('budgeting::layouts.partials.budgeting.upload_attachments', compact('query', 'status', 'budgetRequestId', 'noteIncomplete'));
        }
    }

    public function saveAttachments($id, Request $request)
    {
        $budgetRequest = $this->budgetService->getDetailBudgetRequest()->findOrFail($id);

        try {
            DB::beginTransaction();
            $ftaStatus = FtaStatus::where('name', 'Uploaded')->first();
            $budgetRequest = BudgetRequests::findOrFail($id);

            $budgetRequest->status_fta_id = optional($ftaStatus)->status_id;
            $budgetRequest->save();

            (new AttachmentService())->storeMultiple(
                files: $request->attachments,
                path: '/uploads/documents/',
                disk: 'public-normal',
                transactional: $budgetRequest,
                type: 'lpj'
            );

            $output = [
                'success' => true,
                'msg' => __("lang_v1.success")
            ];

            DB::commit();
        } catch (Exception $e) {
            DB::rollBack();
            $output = [
                'success' => false,
                'error' => $e->getMessage(),
                'msg' => __('messages.something_went_wrong')
            ];
        }

        return $output;
    }


    public function updateStatus($id, Request $request)
    {
        if ($request->ajax()) {
            try {
                $user_id = request()->session()->get('user.id');
                $budgetRequest = BudgetRequests::findOrFail($id);
                $budgetRequest->status = $request->status_id;
                $budgetRequest->updated_by = $user_id;
                $budgetRequest->save();
                $output = [
                    'success' => true,
                    'msg' => __("lang_v1.success")
                ];
            } catch (Exception $e) {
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
                $budgetApproval = BudgetApprovals::where('budget_id', $id)->first();
                $budgetApproval->approval_by_budget_creator = $request->status_id;
                if ($budgetApproval->save()) {
                    if (auth()->user()->can('budgeting.approval_as_creator')) {
                        $this->budgetService->createBudgetApprovalHistory(
                            budgetApproval: $budgetApproval,
                            changeBy: 'creator',
                            note: $request->note
                        );
                        $budgetDetail = $this->budgetService->getDetailBudgetRequest()->findOrFail($id);
                        $msg1 = 'Perubahan status approval pengajuan budget (' . $budgetDetail->desc . ') dan status terkini adalah ' . $budgetDetail->approval_name_creator . '.';
                        $msg2 = 'Perubahan status approval pengajuan budget dan status terkini adalah ' . $budgetDetail->approval_name_creator . '.';
                        $msg = $budgetDetail->desc ? $msg1 : $msg2;
                        $notification = [
                            // 'msg' => 'Perubahan status approval pengajuan budget (' . $budgetDetail->desc . ') dan status terkini adalah ' . $budgetDetail->approval_name_creator . '.'
                            'msg' => $msg
                        ];
                        $sendUserNotification = User::where('id', $budgetDetail->created_by)->get();
                        Notification::send($sendUserNotification, new NotifyUserRequests($notification));
                    }
                }
                $output = [
                    'success' => true,
                    'msg' => __("lang_v1.success")
                ];
            } catch (Exception $e) {
                $output = [
                    'success' => false,
                    'msg' => $e->getMessage()  //__('messages.something_went_wrong')
                ];
            }
            return $output;
        }
    }

    public function approveRejectBulkCreator(Request $request)
    {
        try {
            $props = $request->json()->all();
            $budgetApprovals = BudgetApprovals::whereIn('budget_id', $props['checkAll'])->get();

            $budgetApprovals->map(function ($approval) use ($props) {
                if ($approval->approval_by_budget_creator === 1) {
                    $approval->approval_by_budget_creator = $props['type'] === 'reject' ? ApprovalStatusEnum::REJECTED  : ApprovalStatusEnum::APPROVED;
                    if ($approval->save()) {
                        if (auth()->user()->can('budgeting.approval_as_creator')) {
                            $this->budgetService->createBudgetApprovalHistory(
                                budgetApproval: $approval,
                                changeBy: 'creator',
                                note: $props['type'] === 'reject' ? 'Reject Bulk' : 'Approve Bulk'
                            );
                            $budgetDetail = $this->budgetService->getDetailBudgetRequest()->findOrFail($approval->id);
                            $msg1 = 'Perubahan status approval pengajuan budget (' . $budgetDetail->desc . ') dan status terkini adalah ' . $budgetDetail->approval_name_creator . '.';
                            $msg2 = 'Perubahan status approval pengajuan budget dan status terkini adalah ' . $budgetDetail->approval_name_creator . '.';
                            $msg = $budgetDetail->desc ? $msg1 : $msg2;
                            $notification = [
                                // 'msg' => 'Perubahan status approval pengajuan budget (' . $budgetDetail->desc . ') dan status terkini adalah ' . $budgetDetail->approval_name_creator . '.'
                                'msg' => $msg
                            ];
                            $sendUserNotification = User::where('id', $budgetDetail->created_by)->get();
                            Notification::send($sendUserNotification, new NotifyUserRequests($notification));
                        }
                    }
                }
            });

            return response()->json([
                'status' => 'success',
                'message' => 'Data processed successfully',
                'data' => collect($budgetApprovals)
            ]);
        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'msg' => $e->getMessage()
            ]);
        }
    }

    public function updateStatusOwner($id, Request $request)
    {
        if ($request->ajax()) {
            try {
                $budgetApproval = BudgetApprovals::where('budget_id', $id)->first();
                $budgetApproval->approval_by_budget_owner = $request->status_id;
                if ($budgetApproval->save()) {
                    if (auth()->user()->can('budgeting.approval_as_owner')) {
                        $this->budgetService->createBudgetApprovalHistory(
                            budgetApproval: $budgetApproval,
                            changeBy: 'owner',
                            note: $request->note
                        );
                        $budgetDetail = $this->budgetService->getDetailBudgetRequest()->findOrFail($id);
                        $msg1 = 'Perubahan status approval pengajuan budget (' . $budgetDetail->desc . ') dan status terkini adalah ' . $budgetDetail->approval_name_creator . '.';
                        $msg2 = 'Perubahan status approval pengajuan budget dan status terkini adalah ' . $budgetDetail->approval_name_creator . '.';
                        $msg = $budgetDetail->desc ? $msg1 : $msg2;
                        $notification = [
                            // 'msg' => 'Perubahan status approval pengajuan budget (' . $budgetDetail->desc . ') dan status terkini adalah ' . $budgetDetail->approval_name_owner . '.'
                            'msg' => $msg
                        ];
                        $sendUserNotification = User::where('id', $budgetDetail->created_by)->get();
                        Notification::send($sendUserNotification, new NotifyUserRequests($notification));
                    }
                }
                $output = [
                    'success' => true,
                    'msg' => __("lang_v1.success")
                ];
            } catch (Exception $e) {
                Log::error($e->getMessage());
                $output = [
                    'success' => false,
                    'msg' => __('messages.something_went_wrong')
                ];
            }
            return $output;
        }
    }

    public function approveRejectBulkOwner(Request $request)
    {
        try {
            $props = $request->json()->all();
            $budgetApprovals = BudgetApprovals::whereIn('budget_id', $props['checkAll'])->get();

            $budgetApprovals->map(function ($approval) use ($props) {
                if ($approval->approval_by_budget_owner === 1) {
                    $approval->approval_by_budget_owner =  $props['type'] === 'reject' ? ApprovalStatusEnum::REJECTED : ApprovalStatusEnum::APPROVED;
                    if ($approval->save()) {
                        if (auth()->user()->can('budgeting.approval_as_creator')) {
                            $this->budgetService->createBudgetApprovalHistory(
                                budgetApproval: $approval,
                                changeBy: 'creator',
                                note: $props['type'] === 'reject' ? 'Reject Bulk' : 'Approve Bulk'
                            );
                            $budgetDetail = $this->budgetService->getDetailBudgetRequest()->findOrFail($approval->id);
                            $msg1 = 'Perubahan status approval pengajuan budget (' . $budgetDetail->desc . ') dan status terkini adalah ' . $budgetDetail->approval_name_creator . '.';
                            $msg2 = 'Perubahan status approval pengajuan budget dan status terkini adalah ' . $budgetDetail->approval_name_creator . '.';
                            $msg = $budgetDetail->desc ? $msg1 : $msg2;
                            $notification = [
                                // 'msg' => 'Perubahan status approval pengajuan budget (' . $budgetDetail->desc . ') dan status terkini adalah ' . $budgetDetail->approval_name_creator . '.'
                                'msg' => $msg
                            ];
                            $sendUserNotification = User::where('id', $budgetDetail->created_by)->get();
                            Notification::send($sendUserNotification, new NotifyUserRequests($notification));
                        }
                    }
                }
            });

            return response()->json([
                'status' => 'success',
                'message' => 'Data processed successfully',
                'data' => collect($budgetApprovals)
            ]);
        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'msg' => $e->getMessage()
            ]);
        }
    }

    public function updateStatusController($id, Request $request)
    {
        if ($request->ajax()) {
            try {
                $budgetApproval = BudgetApprovals::where('budget_id', $id)->first();
                $budgetApproval->approval_by_budget_controller = $request->status_id;
                if ($budgetApproval->save()) {
                    if (auth()->user()->can('budgeting.approval_as_controller')) {
                        $this->budgetService->createBudgetApprovalHistory(
                            budgetApproval: $budgetApproval,
                            changeBy: 'controller',
                            note: $request->note
                        );

                        $budgetDetail = $this->budgetService
                            ->getDetailBudgetRequest()
                            ->addSelect(
                                'budget_requests.business_units_id',
                                'budget_requests.business_entities_id',
                                'budget_requests.vendor_id',
                                'tc.journal_entry_id as journal_id'
                            )
                            ->findOrFail($id);
                        // -- save journal entry to accounting

                        // this part going to change with new flow  start journal when tax change status to veerify to payment june 12, 2024
                        // $this->budgetService->mappingToAccounting($budgetDetail);

                        $msg1 = 'Perubahan status approval pengajuan budget (' . $budgetDetail->desc . ') dan status terkini adalah ' . $budgetDetail->approval_name_creator . '.';
                        $msg2 = 'Perubahan status approval pengajuan budget dan status terkini adalah ' . $budgetDetail->approval_name_creator . '.';
                        $msg = $budgetDetail->desc ? $msg1 : $msg2;
                        $notification = [
                            // 'msg' => 'Perubahan status approval pengajuan budget (' . $budgetDetail->desc . ') dan status terkini adalah ' . $budgetDetail->approval_name_controller . '.'
                            'msg' => $msg
                        ];
                        $sendUserNotification = User::where('id', $budgetDetail->created_by)->get();
                        Notification::send($sendUserNotification, new NotifyUserRequests($notification));
                    }
                }
                $output = [
                    'success' => true,
                    'msg' => __("lang_v1.success")
                ];
            } catch (Exception $e) {
                $output = [
                    'success' => false,
                    'msg' => $e->getMessage() . $e->getFile() . $e->getLine() //__('messages.something_went_wrong')
                ];
            }
            return $output;
        }
    }

    public function approveRejectBulkController(Request $request)
    {
        try {
            $props = $request->json()->all();
            $budgetApprovals = BudgetApprovals::whereIn('budget_id', $props['checkAll'])->get();

            $budgetApprovals->map(function ($approval) use ($props) {
                if ($approval->approval_by_budget_controller === 1) {
                    $approval->approval_by_budget_controller = $props['type'] === 'reject' ? ApprovalStatusEnum::REJECTED : ApprovalStatusEnum::APPROVED;
                    if ($approval->save()) {
                        if (auth()->user()->can('budgeting.approval_as_creator')) {
                            $this->budgetService->createBudgetApprovalHistory(
                                budgetApproval: $approval,
                                changeBy: 'controller',
                                note: $props['type'] === 'reject' ?  'Reject Bulk' : 'Approval Bulk'
                            );
                            // $budgetDetail = $this->budgetService->getDetailBudgetRequest()->findOrFail($approval->id);
                            $budgetDetail = $this->budgetService
                                ->getDetailBudgetRequest()
                                ->addSelect(
                                    'budget_requests.business_units_id',
                                    'budget_requests.business_entities_id',
                                    'budget_requests.vendor_id',
                                    'tc.journal_entry_id as journal_id'
                                )
                                ->findOrFail($approval->id);
                            // -- save journal entry to accounting

                            // this part going to change with new flow  start journal when tax change status to veerify to payment june 12, 2024
                            // $this->budgetService->mappingToAccounting($budgetDetail);

                            $msg1 = 'Perubahan status approval pengajuan budget (' . $budgetDetail->desc . ') dan status terkini adalah ' . $budgetDetail->approval_name_creator . '.';
                            $msg2 = 'Perubahan status approval pengajuan budget dan status terkini adalah ' . $budgetDetail->approval_name_creator . '.';
                            $msg = $budgetDetail->desc ? $msg1 : $msg2;
                            $notification = [
                                // 'msg' => 'Perubahan status approval pengajuan budget (' . $budgetDetail->desc . ') dan status terkini adalah ' . $budgetDetail->approval_name_creator . '.'
                                'msg' => $msg
                            ];
                            $sendUserNotification = User::where('id', $budgetDetail->created_by)->get();
                            Notification::send($sendUserNotification, new NotifyUserRequests($notification));
                        }
                    }
                }
            });

            return response()->json([
                'status' => 'success',
                'message' => 'Data processed successfully',
                'data' => collect($budgetApprovals)
            ]);
        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'msg' => $e->getMessage()
            ]);
        }
    }

    public function deleteBulk(Request $request)
    {
        try {
            // Parsing JSON input
            $props = $request->json()->all();

            // Validasi data input
            if (!isset($props['checkAll']) || !is_array($props['checkAll']) || empty($props['checkAll'])) {
                return response()->json(['error' => 'No records selected.'], 400);
            }

            DB::beginTransaction();
            $budgets = BudgetRequests::whereIn('id', $props['checkAll'])->get();
            $budgets->each(function ($budget) {
                // Soft delete budget approvals
                $budget->budgetApprovals()->delete();

                // Soft delete approval histories
                BudgetApprovalHistory::where('budget_id', $budget->id)->delete();

                // Soft delete budget details
                $budget->budgetRequestDetails()->delete();

                // Soft delete transactions
                $budget->transactions()->delete();

                // Soft delete attachments
                Attachment::where('transactional_id', $budget->id)
                    ->where('transactional_type', BudgetRequests::class)
                    ->delete();

                // Soft delete budget itself
                $budget->delete();
            });


            DB::commit();

            return response()->json([
                'status' => 'success',
                'message' => 'Selected budgets deleted successfully.'
            ]);
        } catch (\Exception $e) {
            DB::rollBack();

            return response()->json([
                'success' => false,
                'msg' => $e->getMessage(),
            ], 500);
        }
    }

    // Restore data yang di-soft delete
    public function restore(Request $request)
    {
        try {
            // Ambil ID dari request
            $id = $request->id;

            // Validasi apakah ID diberikan
            if (!$id) {
                return response()->json(['error' => 'ID is required.'], 400);
            }

            // Cari data yang di-soft delete
            $budget = BudgetRequests::onlyTrashed()->find($id);

            // Jika data tidak ditemukan
            if (!$budget) {
                return response()->json(['error' => 'Data not found or not soft deleted.'], 404);
            }

            DB::beginTransaction();

            // Restore data utama
            $budget->restore();

            // Restore relasi yang terkait, jika diperlukan
            $budget->budgetApprovals()->restore();
            $budget->budgetRequestDetails()->restore();
            $budget->transactions()->restore();
            Attachment::where('transactional_id', $budget->id)
                ->where('transactional_type', BudgetRequests::class)
                ->restore();

            DB::commit();

            return response()->json([
                'status' => 'success',
                'message' => 'Data successfully restored.',
                'data' => $budget,
            ]);
        } catch (\Exception $e) {
            DB::rollBack();

            return response()->json([
                'success' => false,
                'msg' => $e->getMessage(),
            ], 500);
        }
    }


    public function updateTaxRate($id, Request $request)
    {
        if ($request->ajax()) {
            try {

                $output = $this->budgetService->updateBudgetTaxRate(budgetId: $id, taxRateId: $request->status_id, isHasAccess: true);
                DB::commit();
            } catch (Exception $e) {
                DB::rollBack();
                $output = [
                    'success' => false,
                    'msg' => $e->getMessage() // __('messages.something_went_wrong')
                ];
            }
            return $output;
        }
    }

    public function updateBudget($id, Request $request)
    {
        if ($request->ajax()) {

            DB::beginTransaction();
            try {
                $output = $this->budgetService->updateBudgetShareAmount(budgetId: $id, finalTotal: $request->final_total ?? [], isHasAccess: true);
                //                $output = $this->budgetService->updateBudgetTaxRate(budgetId: $id, taxRateId: $request->status_id, isHasAccess: true);
                DB::commit();
            } catch (Exception $e) {
                DB::rollBack();
                $output = [
                    'success' => false,
                    'msg' => $e->getMessage() // __('messages.something_went_wrong')
                ];
            }
            return $output;
        }
    }

    public function upddateBudgetBillDetailTreasury($id, Request $request)
    {
        if ($request->ajax()) {
            DB::beginTransaction();
            try {
                $payload = $request->all() ?? null;
                if ($payload) {
                    $result =  $this->budgetService->updateBudgetRequestTreasury(budgetId: $id, data: $payload, isHasAccess: true);
                    // return response()->json(['data' => $result]);
                    DB::commit();

                    $output = [
                        'success' => true,
                        'msg' => __("lang_v1.success")
                    ];
                } else {
                    $output = [
                        'success' => false,
                        'msg' => __("payload not defined")
                    ];
                }
            } catch (\Throwable $th) {
                DB::rollBack();
                $output = [
                    'success' => false,
                    'msg' => $th->getMessage(),
                ];
            }

            return $output;
        }
    }

    public function updateBudgetDataVerification($id, Request $request)
    {
        // return response()->json(['id' => $id, 'data' => $request->all()]);
        if ($request->ajax()) {
            DB::beginTransaction();
            try {
                $payload = $request->all() ?? null;

                $isPPN = $payload['isPPN'] == 'true' || $payload['isPPN'] == 1;
                if ($isPPN && empty($payload['vatInvoiceNumber'])) {
                    return [
                        'success' => false,
                        'msg' => "Vat invoice no. is required when VAT is checked"
                    ];
                }

                if ($payload) {
                    $res = $this->budgetService->updateBudgetRequestDataVerification(budgetId: $id, data: $payload, isHasAccess: true);
                    // return response()->json(['ddata' => $res]);
                    $output = [
                        'success' => true,
                        'msg' => __("lang_v1.success")
                    ];
                    DB::commit();
                } else {
                    $output = [
                        'success' => false,
                        'msg' => __("payload not defined")
                    ];
                }
            } catch (\Throwable $th) {
                DB::rollBack();
                $output = [
                    'success' => false,
                    'msg' => $th->getMessage(),
                ];
            }

            return $output;
        }
    }


    public function getBusinessUnits($id, Request $request): string
    {
        return $this->coreServices->getBusinessUnits($id, $request);
    }

    public function getBusinessSites($id, $request): mixed
    {
        return $this->coreServices->getBusinessSites($id, $request);
    }

    public function getApproveBy(Request $request)
    {
        return $this->coreServices->getApproveBy($request);
    }

    public function changeStatusApprovalBudgetController(Request $request)
    {
        $budgetApprovalHistories = collect($request->budget_details)->map(function ($item) {
            return $item['budget_approval_history'];
        })->toArray();

        $budgetApprovalHistoryIds = collect($budgetApprovalHistories)->pluck('id')->toArray();
        $budgetApprovalHistories = BudgetApprovalHistory::query()
            ->whereIn('id', $budgetApprovalHistoryIds)
            ->with('status')
            ->get();
        $status = $this->budgetService->viewData->dropdown->budgetApprovalStatus($request->user()->business_id);
        return view('budgeting::layouts.partials.budgeting.change_status_budget', compact('budgetApprovalHistories', 'status'));
    }

    public function changeStatusApprovalBudgetControllerPlanList(Request $request)
    {
        $props = $request->all();
        // $budgetDetail = BudgetDetail::query()->where('id', $props['id'])->get();
        // $budgetDetail = BudgetDetail::query()->where('id', $props['id'])->with('budgetApprovalHistory');
        $budgetApprovalHistories = BudgetApprovalHistory::withTrashed()
            // ->where('budget_detail_id', $props['id'])
            ->where('id', $props['id'])
            ->whereNotNull('business_entities_id')
            ->get();
        $budgetApprovalHistoryIds = collect($budgetApprovalHistories)->pluck('id')->toArray();
        $budgetApprovalHistories = BudgetApprovalHistory::withTrashed()
            ->whereIn('id', $budgetApprovalHistoryIds)
            ->whereNotNull(('business_entities_id'))
            ->with('status')
            ->get();
        // $budgetApprovalHistories['budget_details'] = $budgetDetail;
        $status = $this->budgetService->viewData->dropdown->budgetApprovalStatus($request->user()->business_id);

        return view('budgeting::layouts.partials.budgeting.change_status_budget', compact('budgetApprovalHistories', 'status'));
    }

    public function updateStatusPlan(Request $request)
    {
        if ($request->ajax()) {
            $props = $request->all();
            // return response()->json(['data' => $request->all()]);
            $rules = [
                "budget_details" => 'required|array',
                "status_id" => "required|string",
                "note" => "nullable|string",
                "budget_details.*.id" => "required|string",
                "budget_details.*.budget_id" => "required|string",
                "budget_details.*.budget_detail_id" => "required|string",
                //                "budget_details.*.business_entities_id" => "required|string",
                //                "budget_details.*.budget_id" => "nullable|string",
                //                "budget_details.*.id" => "nullable|string",
                //
                //                "budget_details.*.business_sites_id" => "required|string",
                //                "budget_details.*.business_units_id" => "nullable|string",
                //                "budget_details.*.coa" => "required|string",
                //                "budget_details.*.coa_sub" => "required|string",
                //                "budget_details.*.amount" => "required|string",
                //                "budget_details.*.quantity" => "required|string",
                //                "budget_details.*.financial_year" => "required|string",
                //                "budget_details.*.financial_month" => "required|string",
                //                "budget_details.*.note" => 'nullable|string',
                //
                //                "budget_details.*.coa_name" => 'nullable|string',
                //                "budget_details.*.coa_sub_name" => 'nullable|string',
                //                "budget_details.*.site_name" => 'nullable|string',
                //                "budget_details.*.unit_name" => 'nullable|string',
                //                "budget_details.*.gl_code" => 'nullable|string',
            ];

            $payload = \Validator::make($request->all(), $rules)->validate();

            //            $payloadGroups = collect($payloadRequest['budget_details'])->map(function ($data) {
            //                $data['chart_of_account_id'] = $data['coa'];
            //                $data['coa_sub_id'] = $data['coa_sub'];
            //                $data['business_id'] = auth()->user()->business_id;
            //                return $data;
            //            })
            //                ->groupBy(
            //                    [
            //                        "business_entities_id",
            //                        "business_sites_id",
            //                        "business_units_id",
            //                        "financial_year",
            //                        "chart_of_account_id"
            //                    ]
            //                )->flatten(4)
            //                ->map(function($item){
            //                    return collect(collect($item)->first())->only([
            //                        "business_entities_id",
            //                        "business_sites_id",
            //                        "business_units_id",
            //                        "financial_year",
            //                        "chart_of_account_id"])
            //                        ->toArray();
            //                })
            //                ->toArray();
            //            $payloads = [];
            //            $budgetIds = collect($payload['budget_details'])->unique('budget_id')->pluck('budget_id')->toArray();
            //            $budgetDetailIds = collect($payload['budget_details'])->unique('id')->pluck('id')->toArray();

            $budgetApprovalHistoryIds = collect($payload['budget_details'])->map(function ($item) use ($props) {
                // return $item['id']; // approve from coulmn waiting
                return $item['id']; // approve from coulmn waiting
                // return  $props['type'] ? $item['budget_detail_id'] : $item['id'];
            })->toArray();
            $budgetIds = collect($payload['budget_details'])->map(function ($item) {
                return $item['budget_id'];
            })->toArray();
            $budgetDetailIds = collect($payload['budget_details'])->map(function ($item) use ($props) {
                return $item['budget_detail_id'];
                // return $props['type'] ? $item['id'] : $item['budget_detail_id'];
            })->toArray();
            // return response()->json(['budget_details' => $payload['budget_details'], 'type' => $props['type'], 'budgetApprovalHistoryIds' => $budgetApprovalHistoryIds, 'budgetIds' => $budgetIds, 'budgetDetailIds' => $budgetDetailIds]);
            DB::beginTransaction();
            try {
                //                Budget::query()->whereIn('id', $budgetIds)->update(['status_id'=>$payload['status_id']]);

                //                $budgetApprovals = collect($budgets)->pluck('budgetApproval')->toArray();
                //                $budgetApprovalHistories = collect($budgetApprovals)->pluck('budgetApprovalHistory')->toArray();
                //                $budgetApprovalIds = collect($budgetApprovals)->unique('id')->pluck('id')->toArray();
                //                $budgetApprovalHistoryIds = collect($budgetApprovalHistories)->unique('id')->pluck('id')->toArray();


                if ($payload['status_id'] == ApprovalStatusEnum::APPROVED) {
                    BudgetApprovalHistory::whereIn('id', $budgetApprovalHistoryIds)
                        ->update(['approval_by_budget_controller' => $payload['status_id']]);
                    // ->update(['note' => $payload['note'] ?? null, 'approval_by_budget_controller' => $payload['status_id']]);
                    BudgetApprovalHistory::whereIn('id', $budgetApprovalHistoryIds)->delete();

                    $budgets = Budget::query()
                        ->whereIn('id', $budgetIds)
                        ->with(['budgetDetails' => function ($query) {
                            $query->doesntHave('budgetApprovalHistory');
                        }, 'budgetDetails.budgetApprovalHistory'])
                        ->get();

                    //
                    //                    if (auth()->user()->can('budgeting.approval_as_controller')) {
                    //                    $budgetApproval = BudgetApprovalHistory::query()
                    //                        ->whereIn('id', $budgetApprovalHistoryIds)
                    //                        ->update(['approval_by_budget_controller'=>$payload['status_id']]);

                    $budgetDetails = BudgetDetail::query()
                        ->whereIn('id', $budgetDetailIds)
                        ->update(['status_id' => $payload['status_id']]);

                    $budgetData = collect($budgets)->map(function ($budget) {
                        $data = [
                            'id' => $budget->id,
                        ];
                        $yearly = 0;
                        foreach ([1, 2, 3, 4, 5, 6, 7, 8, 9, 10, 11, 12] as $month) {
                            $totalMonthly = collect($budget->budgetDetails)
                                ->where('financial_month', $month)
                                ->sum(function ($item) {
                                    return $item->quantity * $item->amount;
                                });

                            $data['month_' . $month] = $totalMonthly;
                            $yearly = $yearly + $totalMonthly;
                        }
                        $data['yearly'] = $yearly;
                        return $data;
                    })->toArray();

                    Budget::query()->upsert($budgetData, ['id'], [
                        "month_1",
                        "month_2",
                        "month_3",
                        "month_4",
                        "month_5",
                        "month_6",
                        "month_7",
                        "month_8",
                        "month_9",
                        "month_10",
                        "month_11",
                        "month_12",
                        "yearly"
                    ]);
                    //                    }

                } else if ($request->status_id == ApprovalStatusEnum::REJECTED) {
                    BudgetApprovalHistory::withTrashed()
                        ->whereIn('id', $budgetApprovalHistoryIds)
                        ->whereNotNull('business_entities_id')
                        ->update(['note_history' => $payload['note'] ?? null, 'approval_by_budget_controller' => $payload['status_id']]);
                    // BudgetApprovalHistory::withTrashed()
                    //     ->whereIn('id', $budgetApprovalHistoryIds)
                    //     ->whereNotNull('business_entities_id')
                    //     ->delete();
                    // Budget::query()->whereIn('id', $budgetIds)->delete();
                    $updateData = ['status_id' => ApprovalStatusEnum::REJECTED];
                    BudgetDetail::query()
                        ->whereIn('budget_id', $budgetIds)
                        ->whereIn('id', $budgetDetailIds)
                        ->update($updateData);
                    BudgetDetail::query()
                        ->where('budget_id', $budgetIds)
                        ->whereIn('id', $budgetDetailIds)
                        ->delete();
                } else {
                    BudgetApprovalHistory::whereIn('id', $budgetApprovalHistoryIds)
                        ->update(['note' => $payload['note'] ?? null, 'approval_by_budget_controller' => $payload['status_id']]);
                    $budgetApprovalHistories = BudgetApprovalHistory::whereIn('id', $budgetApprovalHistoryIds)->get()->toArray();
                    BudgetApprovalHistory::whereIn('id', $budgetApprovalHistoryIds)->delete();

                    $this->budgetService->createBudgetDetailApprovalHistory(
                        $budgetApprovalHistories,
                        $payload['status_id'],
                        'controller',
                        $payload['note']
                    );
                }

                $output = [
                    'success' => true,
                    'msg' => __("lang_v1.success")
                ];
                DB::commit();
            } catch (Exception $e) {
                DB::rollBack();
                $output = [
                    'success' => false,
                    'msg' => $e->getMessage() . $e->getLine() //__('messages.something_went_wrong')
                ];
            }
            return $output;
        }
    }

    /* public function dashboardBudgeting(Request $request)
    {
        // $dashboard = $this->budgetService->dashboardCount('no')->get();
        // $dashboardAssets = $this->budgetService->dashboardCount('yes')->get();

        // $dashboard = $this->budgetService->dashboardCountRevise('no')->get();
        // $dashboardAssets = $this->budgetService->dashboardCountRevise('yes')->get();

        $dashboard = $this->budgetService->dashboardCountWithExpense('no')->get();
        $dashboardAssets = $this->budgetService->dashboardCountWithExpense('yes')->get();

        // $dashboard = $this->budgetService->dashboardCountWithExpenseDetail('no')->get();
        // $dashboardAssets = $this->budgetService->dashboardCountWithExpenseDetail('yes')->get();

        // $sumMonths = $dashboard->sum('sum_month') / 2;
        $sumMonths = $dashboard->sum('sum_month');
        $sumRequests = $dashboard->sum('budget_request_summary');
        $sumActual = $dashboard->sum('actual_sum');

        // $percentage = $sumMonths != 0 ? min(($sumRequests / $sumMonths) * 100, 100) : 0;
        $percentage = $sumMonths != 0 ? ($sumRequests / $sumMonths) * 100 : 0;
        $leftOver = $sumMonths - $sumRequests;
        // $percentage = $sumActual != 0 ? ($sumActual / $sumMonths) * 100 : 0;
        // $leftOver = $sumMonths - $sumActual;

        // $sumMonthsAssets = $dashboardAssets->sum('sum_month') / 2;
        $sumMonthsAssets = $dashboardAssets->sum('sum_month');
        $sumRequestsAssets = $dashboardAssets->sum('budget_request_summary');
        $sumActualAssets = $dashboardAssets->sum('actual_sum');
        // $percentageAssets = $sumMonthsAssets != 0 ? min(($sumRequestsAssets / $sumMonthsAssets) * 100, 100) : 0;
        $percentageAssets = $sumMonthsAssets != 0 ? ($sumRequestsAssets / $sumMonthsAssets) * 100 : 0;
        $leftOverAssets = $sumMonthsAssets - $sumRequestsAssets;

        if ($request->is_filter == 1) {
            // $query = $this->budgetService->dashboardAnalytics('yes');
            // $query = $this->budgetService->dashboardAnalyticsRevise('yes');
            $query = $this->budgetService->dashboardAnalyticsWithExpense('yes');
            // $query = $this->budgetService->dashboardAnalyticsWithExpenseDetail('yes');

            $dataTable = $this->budgetService->viewData->table->dashboardDatatable($query);

            // $dashboard = $this->budgetService->dashboardCount('no', 'yes')->get();
            // $dashboard = $this->budgetService->dashboardCountRevise('no', 'yes')->get();
            $dashboard = $this->budgetService->dashboardCountWithExpense('no', 'yes')->get();
            // $dashboard = $this->budgetService->dashboardCountWithExpenseDetail('no', 'yes')->get();

            // $dashboardAssets = $this->budgetService->dashboardCount('yes', 'yes')->get();
            // $dashboardAssets = $this->budgetService->dashboardCountRevise('yes', 'yes')->get();
            $dashboardAssets = $this->budgetService->dashboardCountWithExpense('yes', 'yes')->get();
            // $dashboardAssets = $this->budgetService->dashboardCountWithExpenseDetail('yes', 'yes')->get();

            // $sumMonths = $dashboard->sum('sum_month') / 2;
            $sumMonths = $dashboard->sum('sum_month');
            $sumRequests = $dashboard->sum('budget_request_summary');
            $sumActual = $dashboard->sum('actual_sum');
            // $percentage = $sumMonths != 0 ? min(($sumRequests / $sumMonths) * 100, 100) : 0;
            $percentage = $sumMonths != 0 ? ($sumRequests / $sumMonths) * 100 : 0;
            $leftOver = $sumMonths - $sumRequests;
            // $percentage = $sumMonths != 0 ? ($sumActual / $sumMonths) * 100 : 0;
            // $leftOver = $sumMonths - $sumActual;

            // $sumMonthsAssets = $dashboardAssets->sum('sum_month') / 2;
            $sumMonthsAssets = $dashboardAssets->sum('sum_month');
            $sumRequestsAssets = $dashboardAssets->sum('budget_request_summary');
            $sumActualAssets = $dashboardAssets->sum('actual_sum');
            // $percentageAssets = $sumMonthsAssets != 0 ? min(($sumRequestsAssets / $sumMonthsAssets) * 100, 100) : 0;
            $percentageAssets = $sumMonthsAssets != 0 ? ($sumRequestsAssets / $sumMonthsAssets) * 100 : 0;
            $leftOverAssets = $sumMonthsAssets - $sumRequestsAssets;
            return response()->json([
                'dashboard' => [
                    'sumMonths' => number_format($sumMonths, 2),
                    'sumRequests' => number_format($sumRequests, 2),
                    'sumActual' => number_format($sumActual, 2),
                    'percentage' => (int)$percentage,
                    'leftover' => number_format($leftOver, 2)
                ],
                'dashboardAssets' => [
                    'leftoverAssets' => number_format($leftOverAssets, 2),
                    'sumMonthsAssets' => number_format($sumMonthsAssets, 2),
                    'sumRequestsAssets' => number_format($sumRequestsAssets, 2),
                    'sumActualAssets' => number_format($sumActualAssets, 2),
                    'percentageAssets' => (int)$percentageAssets,
                ],
                'data' => $dataTable
            ]);
        }
        return response()->json([
            'dashboard' => [
                'sumMonths' => number_format($sumMonths, 2),
                'sumRequests' => number_format($sumRequests, 2),
                'sumActual' => number_format($sumActual, 2),
                'percentage' => (int)$percentage,
                'leftover' => number_format($leftOver, 2)
            ],
            'dashboardAssets' => [
                'leftoverAssets' => number_format($leftOverAssets, 2),
                'sumMonthsAssets' => number_format($sumMonthsAssets, 2),
                'sumRequestsAssets' => number_format($sumRequestsAssets, 2),
                'sumActualAssets' => number_format($sumActualAssets, 2),
                'percentageAssets' => (int)$percentageAssets,
            ],
        ]);
    } */

    public function dashboardBudgeting(Request $request)
    {
        $dashboard = $this->budgetService->dashboardCountWithChartOfAccounts($request, false)->get();

        $sumMonths = $dashboard->sum('budget');
        $sumRequests = $dashboard->sum('budget_request');
        $sumActual = $dashboard->sum('actual_sum');

        $percentage = $sumMonths != 0 ? ($sumRequests / $sumMonths) * 100 : 0;
        $leftOver = $sumMonths - $sumRequests;

        $dashboardAssets = $this->budgetService->dashboardCountWithChartOfAccounts($request, true)->get();

        $sumMonthsAssets = $dashboardAssets->sum('budget');
        $sumRequestsAssets = $dashboardAssets->sum('budget_request');
        $sumActualAssets = $dashboardAssets->sum('actual_sum');

        $percentageAssets = $sumMonthsAssets != 0 ? ($sumRequestsAssets / $sumMonthsAssets) * 100 : 0;
        $leftOverAssets = $sumMonthsAssets - $sumRequestsAssets;

        return response()->json([
            'dashboard' => [
                'sumMonths' => number_format($sumMonths, 2),
                'sumRequests' => number_format($sumRequests, 2),
                'sumActual' => number_format($sumActual, 2),
                'percentage' => (int)$percentage,
                'leftover' => number_format($leftOver, 2)
            ],
            'dashboardAssets' => [
                'leftoverAssets' => number_format($leftOverAssets, 2),
                'sumMonthsAssets' => number_format($sumMonthsAssets, 2),
                'sumRequestsAssets' => number_format($sumRequestsAssets, 2),
                'sumActualAssets' => number_format($sumActualAssets, 2),
                'percentageAssets' => (int)$percentageAssets,
            ],
        ]);
    }

    public function downloads($id)
    {
        $data = $this->budgetService->viewData->showDetails($id);

        // The request must be approved by both the creator and the approver first before it can be downloaded
        if (empty($data['approvedByCreator']) || empty($data['approvedByOwner'])) {
            return view('budgeting::partials.pdf.budget_request_not_approved');
        }

        return view('budgeting::partials.pdf.budget_request', $data);
    }

    public function getChartOfAccounts(Request $request)
    {
        $filter = $request->validate([
            "business_entities_id" => ["nullable"],
            "business_sites_id" => ["nullable"],
            "category_id" => ["nullable"],
        ]);

        $coa = $this->budgetService->getChartOfAccounts($filter);
        return $coa;
    }

    /**
     * Get paginated list of chart of account options.
     *
     * @param  \Illuminate\Http\Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function getChartOfAccountOptions(Request $request)
    {
        if (!$request->ajax()) {
            abort(404);
        }

        $request->validate([
            'account_type' => 'nullable',
            'account_detail_type_id' => 'nullable',
            'account_subtype_id' => 'nullable',
            'business_entities_id' => 'required',
            'business_sites_id' => 'required',
            'business_units_id' => 'nullable',
            'department_id' => 'required',
            'exclude_id' => 'nullable',
            'size' => 'nullable|integer',
            'type' => 'nullable',
            'financial_year' => 'required_if:type,budget_request',
        ]);

        $chartOfAccounts = ChartOfAccount::forBusiness()
            ->select(['chart_of_accounts.*', DB::raw('CONCAT(name, " (", accounting_code, ")") AS label')])
            ->where('active', 1)
            ->when($request->filled('account_type'), function ($query) use ($request) {
                $query->where('account_type', $request->account_type);
            })->when($request->filled('account_subtype_id'), function ($query) use ($request) {
                $query->where('account_subtype_id', $request->account_subtype_id);
            })->when($request->filled('account_detail_type_id'), function ($query) use ($request) {
                $query->where('account_detail_type_id', $request->account_detail_type_id);
            })->when($request->filled('exclude_id'), function ($query) use ($request) {
                $query->where('id', '!=', $request->exclude_id);
            })->when($request->filled('business_entities_id'), function ($query) use ($request) {
                $query->whereHas('coaHasLocations', function ($query) use ($request) {
                    $query->where('business_entities_id', $request->business_entities_id);
                });
            })->when($request->filled('business_sites_id'), function ($query) use ($request) {
                $query->whereHas('coaHasLocations', function ($query) use ($request) {
                    $query->where('business_sites_id', $request->business_sites_id);
                });
            })->when($request->filled('business_units_id'), function ($query) use ($request) {
                $query->whereHas('coaHasLocations', function ($query) use ($request) {
                    $query->where('business_units_id', $request->business_units_id);
                });
            })->when($request->filled('department_id'), function ($query) use ($request) {
                $query->where(function ($query) use ($request) {
                    $query->whereHas('coaDepartments', function ($query) use ($request) {
                        $query->where('category_id', $request->department_id);
                    })->orWhereHas('coaSubs', function ($query) use ($request) {
                        $query->whereHas('coaSubDepartments', function ($query) use ($request) {
                            $query->where('category_id', $request->department_id);
                        });
                    });
                });
            })->when($request->filled('search'), function ($query) use ($request) {
                $query->where(function ($query) use ($request) {
                    $query->where('name', 'LIKE', '%' . $request->search . '%')
                        ->orWhere('accounting_code', 'LIKE', '%' . $request->search . '%')
                        ->orWhereRaw('CONCAT(name, " (", accounting_code, ")") LIKE ?', ['%' . $request->search . '%']);
                });
            })->when($request->filled('include_id'), function ($query) use ($request) {
                $query->orWhere('id', $request->include_id);
            })
            ->when($request->type === 'budget_request', function ($query) use ($request) {
                $query->whereHas('budgetApprovalHistories', function ($query) use ($request) {
                    $query->withTrashed()
                        ->where('business_entities_id', $request->business_entities_id)
                        ->where('business_sites_id', $request->business_sites_id)
                        ->when($request->business_units_id, function ($query) use ($request) {
                            $query->where('business_units_id', $request->business_units_id);
                        })
                        ->where('category_id', $request->department_id)
                        ->when($request->filled('financial_year'), function ($query) use ($request) {
                            $query->where('year', $request->financial_year);
                        })
                        ->where('approval_by_budget_controller', ApprovalStatusEnum::APPROVED);
                });
            })
            ->orderBy('accounting_code')
            ->paginate($request->size ?? 15);

        return response()->json(['data' => $chartOfAccounts]);
    }

    /**
     * Get paginated list of sub chart of account options.
     *
     * @param  \Illuminate\Http\Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function getSubChartOfAccountOptions(Request $request)
    {
        if (!$request->ajax()) {
            abort(404);
        }

        $request->validate([
            'chart_of_account_id' => 'required',
            'business_entities_id' => 'required',
            'business_sites_id' => 'required',
            'business_units_id' => 'nullable',
            'department_id' => 'required',
            'exclude_id' => 'nullable',
            'size' => 'nullable|integer',
            'type' => 'nullable',
            'financial_year' => 'required_if:type,budget_request',
        ]);

        $chartOfAccounts = CoaSub::forBusiness()
            ->select(['coa_subs.*', DB::raw('CONCAT(name, " (", accounting_code, ")") AS label')])
            ->where('is_active', 1)
            ->when($request->filled('chart_of_account_id'), function ($query) use ($request) {
                $query->where('coa_id', $request->chart_of_account_id);
            })->when($request->filled('exclude_id'), function ($query) use ($request) {
                $query->where('id', '!=', $request->exclude_id);
            })->when($request->filled('business_entities_id'), function ($query) use ($request) {
                $query->whereHas('coaHasLocations', function ($query) use ($request) {
                    $query->where('business_entities_id', $request->business_entities_id);
                });
            })->when($request->filled('business_sites_id'), function ($query) use ($request) {
                $query->whereHas('coaHasLocations', function ($query) use ($request) {
                    $query->where('business_sites_id', $request->business_sites_id);
                });
            })->when($request->filled('business_units_id'), function ($query) use ($request) {
                $query->whereHas('coaHasLocations', function ($query) use ($request) {
                    $query->where('business_units_id', $request->business_units_id);
                });
            })->when($request->filled('department_id'), function ($query) use ($request) {
                $query->whereHas('coaSubDepartments', function ($query) use ($request) {
                    $query->where('category_id', $request->department_id);
                });
            })->when($request->filled('search'), function ($query) use ($request) {
                $query->where(function ($query) use ($request) {
                    $query->where('name', 'LIKE', '%' . $request->search . '%')
                        ->orWhere('accounting_code', 'LIKE', '%' . $request->search . '%')
                        ->orWhereRaw('CONCAT(name, " (", accounting_code, ")") LIKE ?', ['%' . $request->search . '%']);
                });
            })->when($request->filled('include_id'), function ($query) use ($request) {
                $query->orWhere('id', $request->include_id);
            })->when($request->type === 'budget_request', function ($query) use ($request) {
                // $query->whereHas('coa', function ($query) use ($request) {
                $query->whereHas('budgetApprovalHistories', function ($query) use ($request) {
                    $query->withTrashed()
                        ->where('coa_id', $request->chart_of_account_id)
                        ->where('business_entities_id', $request->business_entities_id)
                        ->where('business_sites_id', $request->business_sites_id)
                        ->when($request->business_units_id, function ($query) use ($request) {
                            $query->where('business_units_id', $request->business_units_id);
                        })
                        ->where('category_id', $request->department_id)
                        ->when($request->filled('financial_year'), function ($query) use ($request) {
                            $query->where('year', $request->financial_year);
                        })
                        ->where('approval_by_budget_controller', ApprovalStatusEnum::APPROVED);
                });
                // });
            })
            ->orderBy('accounting_code')
            ->paginate($request->size ?? 15);

        return response()->json(['data' => $chartOfAccounts]);
    }

    /**
     * Get default sub account of a chart of account.
     *
     * @param  \Illuminate\Http\Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function getCoaDefaultSubOption(Request $request)
    {
        if (!$request->ajax()) {
            abort(404);
        }

        $request->validate([
            'chart_of_account_id' => 'required',
            'business_entities_id' => 'nullable',
            'business_sites_id' => 'nullable',
            'business_units_id' => 'nullable',
            'department_id' => 'nullable',
            'financial_year' => 'nullable',
        ]);

        $chartOfAccount = ChartOfAccount::forBusiness()
            ->where('id', $request->chart_of_account_id)
            ->first();

        if (empty($chartOfAccount)) {
            return response()->json([
                'data' => null,
                'msg' => 'Chart of account not found'
            ], 404);
        }

        $defaultCoaSub = CoaSub::forBusiness()
            ->select(['coa_subs.*', DB::raw('CONCAT(name, " (", accounting_code, ")") AS label')])
            ->where('coa_id', $request->chart_of_account_id)
            ->where('is_active', 1)
            ->when($request->type === 'budget_request', function ($query) use ($request) {
                $query->whereHas('coa', function ($query) use ($request) {
                    $query->whereHas('budgetApprovalHistories', function ($query) use ($request) {
                        $query->withTrashed()
                            ->where('coa_id', $request->chart_of_account_id)
                            ->where('business_entities_id', $request->business_entities_id)
                            ->where('business_sites_id', $request->business_sites_id)
                            ->when($request->business_units_id, function ($query) use ($request) {
                                $query->where('business_units_id', $request->business_units_id);
                            })
                            ->where('category_id', $request->department_id)
                            ->when($request->filled('financial_year'), function ($query) use ($request) {
                                $query->where('year', $request->financial_year);
                            })
                            ->where('approval_by_budget_controller', ApprovalStatusEnum::APPROVED);
                    });
                });
            })
            ->first();

        return response()->json(['data' => $defaultCoaSub], 200);
    }

    public function getDepartmentOptions(Request $request)
    {
        $results = AppCategory::forOptions($request, true, true);
        return response()->json(['data' => $results]);
    }

    public function getMaxAmount(Request $request)
    {
        $query = DB::table('budget_details')
            ->where('business_entities_id', $request->business_entities_id)
            ->where('business_sites_id', $request->business_sites_id)
            ->whereNull('deleted_at');

        // Add business unit filter if provided
        if ($request->business_units_id) {
            $query->where('business_units_id', $request->business_units_id);
        }

        $totalAmount = $query->sum('amount');

        return response()->json([
            'success' => true,
            'total_amount' => $totalAmount
        ]);
    }

    public function getBusinessUnitsByBudgetPlans(Request $request)
    {
        $query = DB::table('budget_details')
            ->select('budget_details.business_units_id', 'business_units.name as unit_name')
            ->join('business_units', 'business_units.id', '=', 'budget_details.business_units_id')
            ->where('budget_details.business_entities_id', $request->business_entities_id)
            ->where('budget_details.business_sites_id', $request->business_sites_id)
            ->whereNull('budget_details.deleted_at')
            ->distinct();

        if ($request->search) {
            $query->where('business_units.name', 'like', '%' . $request->search . '%');
        }

        $businessUnits = $query->paginate($request->size);

        return response()->json([
            'data' => $businessUnits->items(),
            'current_page' => $businessUnits->currentPage(),
            'last_page' => $businessUnits->lastPage()
        ]);
    }
}
