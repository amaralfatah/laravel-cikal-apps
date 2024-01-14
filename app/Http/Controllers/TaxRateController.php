<?php

namespace App\Http\Controllers;

use App\Enums\PaymentStatusEnum;
use App\BusinessLocation;
use App\BusinessEntities;
use App\BusinessUnits;
use App\Enums\RoleEnum;
use App\GroupSubTax;
use App\Services\EmailService;
use App\TaxRate;
use App\Contact;
use App\Transaction;
use App\Exports\TaxRateExport;
use App\User;
use App\Utils\TaxUtil;
use App\Utils\ContactUtil;
use Exception;
use Illuminate\Contracts\Foundation\Application;
use Illuminate\Contracts\View\Factory;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Modules\Budgeting\Entities\BudgetRequests;
use Modules\Budgeting\Entities\ShareBillRate;
use Modules\Budgeting\Http\Controllers\BudgetingController;
use Modules\Budgeting\Services\BudgetingServices\BudgetViewDataService;
use Modules\Budgeting\Services\BudgetService;
use Throwable;
use Yajra\DataTables\Facades\DataTables;
use Excel;

class TaxRateController extends Controller
{
    /**
     * All Utils instance.
     */
    protected TaxUtil $taxUtil;
    protected ContactUtil $contactUtil;

    /**
     * Constructor
     *
     * @param TaxUtil $taxUtil
     * @param ContactUtil $contactUtil
     */
    public function __construct(
        TaxUtil     $taxUtil,
        ContactUtil $contactUtil
    )
    {
        $this->taxUtil = $taxUtil;
        $this->contactUtil = $contactUtil;
    }

    /**
     * Display a listing of the resource.
     *
     * @return Application|Factory|View
     */
    public function index()
    {
        if (!auth()->user()->can('tax_rate.view')) {
            abort(403, 'Unauthorized action.');
        }
        $business_id = request()->session()->get('user.business_id');
        $countTransactionWithTaxId = Transaction::query()
            ->where('type', 'expense')
            ->whereHas('budgetRequest', function (Builder $query) {
                $query->whereNotNull('tax_rate_id');
            })
            ->count();
        $countTransactionWithoutTaxId = Transaction::query()
            ->where('type', 'expense')
            ->whereHas('budgetRequest', function (Builder $query) {
                $query->whereNull('tax_rate_id');
            })
            ->count();

        $business_locations = BusinessLocation::forDropdown($business_id, false);
        $businessSites = BusinessEntities::forDropdown($business_id, false);
        $businessUnits = BusinessUnits::forDropdown($business_id, false);

        return view('tax_rate.index', compact('business_locations', 'businessSites', 'businessUnits', 'countTransactionWithTaxId', 'countTransactionWithoutTaxId'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return Application|Factory|View
     */
    public function create()
    {
        if (!auth()->user()->can('tax_rate.create')) {
            abort(403, 'Unauthorized action.');
        }

        return view('tax_rate.create');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param Request $request
     * @return array
     */
    public function store(Request $request)
    {
        if (!auth()->user()->can('tax_rate.create')) {
            abort(403, 'Unauthorized action.');
        }

        try {
            $input = $request->only(['tax_object_desc', 'tax_object_code', 'amount', 'amount_non_npwp', 'name']);
            $input['business_id'] = $request->session()->get('user.business_id');
            $input['created_by'] = $request->session()->get('user.id');
            $input['amount'] = $this->taxUtil->num_uf($input['amount']);
            $input['amount_non_npwp'] = $this->taxUtil->num_uf($input['amount_non_npwp']);
            $input['for_tax_group'] = !empty($request->for_tax_group) ? 1 : 0;

            $tax_rate = TaxRate::create($input);
            $output = [
                'success' => true,
                'data' => $tax_rate,
                'msg' => __('tax_rate.added_success'),
            ];
        } catch (Exception $e) {
            \Log::emergency('File:' . $e->getFile() . 'Line:' . $e->getLine() . 'Message:' . $e->getMessage());

            $output = [
                'success' => false,
                'msg' => __('messages.something_went_wrong'),
            ];
        }

        return $output;
    }

    /**
     * Display the specified resource.
     *
     * @param int $id
     * @return array
     */
    public function show($id)
    {
        if (!auth()->user()->can('tax_rate.update')) {
            abort(403, 'Unauthorized action.');
        }
        if (request()->ajax()) {
            $business_id = request()->session()->get('user.business_id');
            $taxRate = TaxRate::where('business_id', $business_id)->find($id);

            return [
                'success' => true,
                'data' => $taxRate
            ];
        }
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param int $id
     * @return Application|Factory|View
     */
    public function edit($id)
    {
        if (!auth()->user()->can('tax_rate.update')) {
            abort(403, 'Unauthorized action.');
        }

        if (request()->ajax()) {
            $business_id = request()->session()->get('user.business_id');
            $tax_rate = TaxRate::where('business_id', $business_id)->find($id);

            return view('tax_rate.edit')
                ->with(compact('tax_rate'));
        }
    }

    /**
     * Update the specified resource in storage.
     *
     * @param Request $request
     * @param int $id
     * @return array
     */
    public function update(Request $request, $id)
    {
        if (!auth()->user()->can('tax_rate.update')) {
            abort(403, 'Unauthorized action.');
        }

        if (request()->ajax()) {
            try {
                $input = $request->only(['tax_object_desc', 'tax_object_code', 'amount', 'amount_non_npwp', 'name']);
                $business_id = $request->session()->get('user.business_id');

                $tax_rate = TaxRate::where('business_id', $business_id)->findOrFail($id);
                $tax_rate->tax_object_desc = $input['tax_object_desc'];
                $tax_rate->tax_object_code = $input['tax_object_code'];
                $tax_rate->amount = $this->taxUtil->num_uf($input['amount']);
                $tax_rate->amount_non_npwp = $this->taxUtil->num_uf($input['amount_non_npwp']);
                $tax_rate->name = $input['name'];
                $tax_rate->for_tax_group = !empty($request->for_tax_group) ? 1 : 0;
                $tax_rate->save();

                //update group tax amount
                $group_taxes = GroupSubTax::where('tax_id', $id)
                    ->get();

                foreach ($group_taxes as $group_tax) {
                    $this->taxUtil->updateGroupTaxAmount($group_tax->group_tax_id);
                }

                $output = [
                    'success' => true,
                    'msg' => __('tax_rate.updated_success'),
                ];
            } catch (Exception $e) {
                \Log::emergency('File:' . $e->getFile() . 'Line:' . $e->getLine() . 'Message:' . $e->getMessage());

                $output = [
                    'success' => false,
                    'msg' => __('messages.something_went_wrong'),
                ];
            }

            return $output;
        }
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param int $id
     * @return array
     */
    public function destroy($id)
    {
        if (!auth()->user()->can('tax_rate.delete')) {
            abort(403, 'Unauthorized action.');
        }

        if (request()->ajax()) {
            try {
                //update group tax amount
                $group_taxes = GroupSubTax::where('tax_id', $id)
                    ->get();
                if ($group_taxes->isEmpty()) {
                    $business_id = request()->user()->business_id;

                    $tax_rate = TaxRate::where('business_id', $business_id)->findOrFail($id);
                    $tax_rate->delete();

                    $output = [
                        'success' => true,
                        'msg' => __('tax_rate.deleted_success'),
                    ];
                } else {
                    $output = [
                        'success' => false,
                        'msg' => __('tax_rate.can_not_be_deleted'),
                    ];
                }
            } catch (Exception $e) {
                \Log::emergency('File:' . $e->getFile() . 'Line:' . $e->getLine() . 'Message:' . $e->getMessage());

                $output = [
                    'success' => false,
                    'msg' => __('messages.something_went_wrong'),
                ];
            }

            return $output;
        }
    }

    /**
     * Display a listing of the resource.
     *
     * @return Application|Factory|View
     * @throws Exception
     */

    public function setting()
    {
        if (!auth()->user()->can('tax_rate.view') && !auth()->user()->can('tax_rate.create')) {
            abort(403, 'Unauthorized action.');
        }

        if (request()->ajax()) {
            $business_id = request()->session()->get('user.business_id');

            $tax_rates = TaxRate::where('business_id', $business_id)
                ->where('is_tax_group', '0')
                ->select(['tax_object_desc', 'tax_object_code', 'amount', 'amount_non_npwp', 'name', 'id', 'for_tax_group']);


            return Datatables::of($tax_rates)
                ->addColumn(
                    'action',
                    ' @can("tax_rate.delete")
                    <button data-href="{{action(\'App\Http\Controllers\TaxRateController@edit\', [$id])}}" class="btn btn-xs btn-primary edit_tax_rate_button"><i class="glyphicon glyphicon-edit"></i></button>
                        &nbsp;
                    @endcan
                    @can("tax_rate.delete")
                        <button data-href="{{action(\'App\Http\Controllers\TaxRateController@destroy\', [$id])}}" class="btn btn-xs btn-danger delete_tax_rate_button"><i class="glyphicon glyphicon-trash"></i></button>
                    @endcan'
                )
                ->editColumn('name', '@if($for_tax_group == 1) {{$name}} <small>(@lang("lang_v1.for_tax_group_only"))</small> @else {{$name}} @endif')
                ->editColumn('amount', '{{@num_format($amount)}}')
                ->removeColumn('for_tax_group')
                ->removeColumn('id')
                ->rawColumns([0, 5])
                ->make(false);
        }

        return view('tax_rate.setting');
    }

    public function budgetRequestTable()
    {
        if (request()->ajax()) {

            $query = (new BudgetService())->getDetailBudgetRequest()->with('transactions:id,ref_no,payment_status');

            $entitiesPermitted = auth()->user()->permitted_locations_entities();

            if ($entitiesPermitted != 'all' && auth()->user()->can('budgeting.approval_as_owner')) {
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

            if (isset(request()->business_sites_id)) {
                $query->where('budget_requests.business_sites_id', request()->business_sites_id);
            }

            if (isset(request()->location_id)) {
                $query->where('budget_requests.business_entities_id', request()->location_id);
            }

            if (isset(request()->business_units_id)) {
                $query->where('budget_requests.business_units_id', request()->business_units_id);
            }

            if (isset(request()->start_date)) {
                $query->whereBetween('budget_requests.created_at', [request()->start_date . ' 00:00:01', request()->end_date . ' 23:59:59']);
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
                ->editColumn('budget_no', function ($row) {
                    return '<a data-href="' . action([TaxRateController::class, 'showDetails'], ['id' => $row->id]) . '" class="edit_budget_status cursor-pointer" data-orig-value="' . '">
                                    ' . $row->budget_no . '
                            </a>
                        ';
                })
                ->editColumn('status', function ($row) {
                    $status = collect($row->transactions)->pluck('payment_status')->unique();
                    if (collect($status)->contains(PaymentStatusEnum::PARTIAL)) {
                        $name = PaymentStatusEnum::PARTIAL;
                    } else if (collect($status)->contains(PaymentStatusEnum::DOE) && collect($status)->contains(PaymentStatusEnum::PAID)) {
                        $name = PaymentStatusEnum::PARTIAL;
                    } else if (collect($status)->contains(PaymentStatusEnum::DOE)) {
                        $name = PaymentStatusEnum::DOE;
                    } else {
                        $name = PaymentStatusEnum::PAID;
                    }
                    return (string)view('sell.partials.payment_status', ['payment_status' => $name, 'id' => $row->id, 'withoutAction' => true, 'type' => 'budget', 'className' => 'edit_budget_status cursor-pointer']);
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
                    return '<span class="label" style="background-color:' . $row->approval_color_creator . ';" >
                                    ' . $row->approval_name_creator . '
                                </span>';
                })
                ->editColumn('approval_owner', function ($row) {
                    if (auth()->user()->can('budgeting.approval_as_owner')) {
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
                ->editColumn('report_documents', function ($row) {
                    if (blank($row->attachments ?? [])) {
                        return '<a data-href="'
                            . action([BudgetingController::class, 'uploadAttachments'], ['id' => $row->id ?? 0])
                            . '" class="edit_budget_status_controller cursor-pointer" data-orig-value="'
                            . $row->status . '" data-status-name="' . $row->status . '">
                                <span class="label" style="background-color:'
                            . $row->approval_color_controller . ';"  title="' . "" . '" >
                                    ' . (blank($row->attachments) ? "Waiting upload" : "Uploaded") . '
                                </span>
                            </a>
                        ';
                    } else {
                        return '<span title="' . "" . '">' . 'Uploaded' . '<span>';
                    }
                })
                ->editColumn(
                    'amount',
                    '<span class="amount" data-orig-value="{{$amount}}">@format_currency($amount)</span>'
                )
                ->editColumn(
                    'date',
                    '{{@format_datetime($date)}}'
                )->editColumn('tax_rate_name', function ($row) {
//                    if (auth()->user()->can('budgeting.approval_as_controller')) {
//                        return '<a data-href="' . action([BudgetingController::class, 'changeTaxRate'], ['id' => $row->id ?? 0]) . '" class="edit_budget_status_controller cursor-pointer" data-orig-value="' . $row->status . '" data-status-name="' . $row->status . '">
//                                <span class="label" style="background-color:' . $row->approval_color_controller . ';"  title="' . $row->tax_rate_name . '" >
//                                    ' . ($row->tax_rate_code ?? "Seting Tax") . '
//                                </span>
//                            </a>
//                        ';
//                    }
                    if (is_null($row->tax_rate_id)) {
                        return '<span class="badge" style="background-color:#fb3636"> No Tax</span>';
                    }else{
                        return '<span title="' . $row->tax_rate_name . '">' . $row->tax_rate_code . '<span>';
                    }
                })
                ->rawColumns(['action', 'budget_no', 'amount', 'tax_rate_name', 'date', 'status', 'approval_creator', 'approval_owner', 'approval_controller', 'report_documents'])
                ->make(true);
        }

    }

    public function showDetails($id)
    {
        if (request()->ajax()) {
            $business_id = request()->session()->get('user.business_id');
            $budgetRequest = BudgetRequests::findOrFail($id);
            $query = BudgetRequests::query()
                ->with([
                    'category:id,name',
                    // 'codeOfAccount:name,id',
                    'createdBy:first_name,last_name,id',
                    'businessLocation:id,name',
                    'businessSite:id,name',
                    'businessUnit:name,id',
                    'expenseCategory:name,id',
                    'taxRate',
                    'transactions:id,total_before_tax,tax_amount,final_total,ref_no,business_units_id,contact_id',
                    'transactions.businessUnit:id,name',
                    'transactions.businessUnit.shareBillRate' => function ($query) use ($budgetRequest) {
                        return $query->where('category_id', $budgetRequest->category_id);
                    },
                    'expenseCategory',
                    'vendor'
                ])
                ->findOrFail($id);
            $contactType = Contact::checkContactType($business_id, $query->vendor->id);
            $taxRates = TaxRate::forDropdown($business_id);
            $selectedContactType = $contactType == true ? 1 : 0;
            $contact = Contact::suppliersDropdown(business_id: $business_id, type: $selectedContactType);

            return view('tax_rate.partials.show_details',
                compact('query', 'taxRates', 'contact', 'selectedContactType'));
        }
        return false;
    }

    /**
     * @throws Throwable
     */
    public function updateBudget($id, Request $request)
    {
        if ($request->ajax()) {

            $isHasAccess = true;

            DB::beginTransaction();

            $output = ['success' => true,
                'msg' => __("lang_v1.success")
            ];


            try {
                $payload = Validator::make($request->only('tax_id', 'is_npwp', 'split_bills', 'vendor_id'), [
                    'tax_id' => 'required|string',
                    'vendor_id' => 'nullable',
                    'is_npwp' => 'required|numeric|min:0|max:1',
                    'split_bills' => 'required|array',
                    'split_bills.*.id' => 'required|string',
                    'split_bills.*.tax_amount' => 'required|numeric',
                    'split_bills.*.total_before_tax' => 'required|numeric',
                    'split_bills.*.final_total' => 'required|numeric|integer',

                ])->validate();
                BudgetRequests::where('id', $id)
                    ->update([
                        'tax_rate_id' => $payload['tax_id'],
                        'vendor_id' => $payload['vendor_id']
                    ]);

                $transactions = Transaction::whereIn('id', collect($payload['split_bills'])->pluck('id')->toArray())->get()->toArray();
                $transactionData = collect($transactions)->map(function ($item) use ($payload) {
                    $payloadData = collect($payload['split_bills'])->where('id', $item['id'])->first();
                    $item['tax_amount'] = $payloadData['tax_amount'];
                    $item['total_before_tax'] = $payloadData['total_before_tax'];
                    $item['final_total'] = $payloadData['final_total'];
                    return $item;
                })->toArray();

                // -- update transaction table tax_id for budget
                $budgetReq = BudgetRequests::where('id', $id)->first();
                Transaction::where('ref_no', $budgetReq->budget_no)->update(['tax_id' => $payload['tax_id']]);

                if ($isHasAccess) {
                    Transaction::upsert($transactionData, ['id'], ['tax_amount', 'total_before_tax', 'final_total']);
                }

                DB::commit();

            } catch (Exception $e) {
                DB::rollBack();
                \Log::warning($e->getMessage());
                $output = ['success' => false,
                    'msg' => __('messages.something_went_wrong')
                ];
            }

            // Send notification
            try {
                if (!blank($budgetReq)) {
                    $paymentUser = User::whereHas('roles', function ($q) {
                        return $q->whereIn('name', [RoleEnum::Payment . auth()->user()->business_id . ' ']); // If the user has one of the roles
                    })->get();

                    (new EmailService())
                        ->to($paymentUser)
                        ->subject('Budget Request Need Payment')
                        ->title('Budget Request')
                        ->text('There is a new budget request, please add payment')
                        ->data([
                            ['name' => 'Attention', 'value' => $budgetReq->payment_type],
                            ['name' => 'Budget number', 'value' => $budgetReq->budget_no],
                            ['name' => 'DateTime', 'value' => \Illuminate\Support\Carbon::parse($budgetReq->updated_at)->format('d-m-Y / H:i:s')]
                        ])->send();
                }
            } catch (Exception $e) {
                \Log::emergency('File:' . $e->getFile() . 'Line:' . $e->getLine() . 'Message:' . $e->getMessage());
            }

            return $output;
        }
    }

    public function calculate(Request $request)
    {
        if (!auth()->user()->can('tax_rate.update')) {
            abort(403, 'Unauthorized action.');
        }
        if (request()->ajax()) {

            $business_id = request()->session()->get('user.business_id');
            $taxRate = TaxRate::where('business_id', $business_id)->find($request->tax_rate_id);
            $budgetRequest = BudgetRequests::where('id', $request->budget_request_id)->with(['transactions:id,total_before_tax,tax_amount,final_total,ref_no,business_units_id'])->first();

            $splitBusinessUnits = collect($budgetRequest->transactions)->pluck('business_units_id');

            $shareBillRate = ShareBillRate::query()->whereIn('business_unit_id', $splitBusinessUnits)
                ->where('category_id', $budgetRequest->category_id)
                ->get();
            $budgetSplitBills = [];
            foreach ($splitBusinessUnits ?? [] as $id) {
                $tax = collect($shareBillRate)->where('business_unit_id', $id)->first();
                $budgetSplitBills[$id] = $tax->share_rate ?? 0;
            }
            $shareAmount = $this->calculateShares(
                $budgetSplitBills, $budgetRequest->amount,
                ($budgetRequest->amount * $taxRate->amount),
                ($budgetRequest->amount * $taxRate->amount_non_npwp));

            return [
                'success' => true,
                'data' => $shareAmount,
                'tax_rates' => $taxRate
            ];


        }
    }

    private function calculateShares($percentages, $amount, $amountNpwp, $amountNonNpwp)
    {
        // Normalize percentages to ensure the sum is 100%
        $totalPercentage = array_sum($percentages);
        $totalPercentage = $totalPercentage == 0 ? 100 : $totalPercentage;
        $adjustment = 100 / $totalPercentage;
        // Calculate the shares
        $shares = [];
        foreach ($percentages as $friend => $percentage) {
            $normalizedPercentage = $percentage * $adjustment;
//            $normalizedPercentage = $normalizedPercentage ?? 100;
            $shareAmount = ($normalizedPercentage / 100) * $amount;
            $shareAmountNonNpwp = ($normalizedPercentage / 100) * $amountNonNpwp;
            $shareAmountNpwp = ($normalizedPercentage / 100) * $amountNpwp;
            $shares[$friend] = [
                'amount' => $shareAmount,
                'final_npwp' => $shareAmount - $shareAmountNpwp,
                'final_non_npwp' => $shareAmount - $shareAmountNonNpwp,
                'npwp_amount' => $shareAmountNpwp,
                'non_npwp_amount' => $shareAmountNonNpwp,
                'tax' => ($normalizedPercentage / 100),
                'details' => [$amount, $amountNonNpwp, $amountNpwp]
            ];
        }

        return $shares;
    }

    public function reportTax()
    {
        if (!auth()->user()->can('tax_rate.view') && !auth()->user()->can('tax_rate.create')) {
            abort(403, 'Unauthorized action.');
        }


        return view('tax_rate.report');
    }

    public function listReportBudgetRequest()
    {
        if (request()->ajax()) {

            $query = (new BudgetService())->getDetailBudgetRequest()->with('transactions:id,ref_no,payment_status');

            $entitiesPermitted = auth()->user()->permitted_locations_entities();

            if ($entitiesPermitted != 'all' && auth()->user()->can('budgeting.approval_as_owner')) {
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
                // ->addColumn('action', function ($row) {
                //     $html = '<div class="btn-group">
                //     <button type="button" class="btn btn-info dropdown-toggle btn-xs" 
                //         data-toggle="dropdown" aria-expanded="false">' .
                // 	                 __ ( 'messages.actions' ) .
                // 	                 '<span class="caret"></span><span class="sr-only">Toggle Dropdown
                //         </span>
                //     </button>
                //     <ul class="dropdown-menu dropdown-menu-left" role="menu">';

                //     $html .= '<li><a href="' . action([TaxRateController::class, 'downloadExcel'], [ $row->id ] ) . '"><i class="fas fa-file-excel" aria-hidden="true"></i>Download Report Tax</a></li>';
                //     $html .= '</ul></div>';
                //     return $html;
                // })
                ->editColumn('budget_no', function ($row) {
                    return '<a data-href="' . action([TaxRateController::class, 'showDetails'], ['id' => $row->id]) . '" class="edit_budget_status cursor-pointer" data-orig-value="' . '">
                                    ' . $row->budget_no . '
                            </a>
                        ';
                })
                ->editColumn('status', function ($row) {
                    $status = collect($row->transactions)->pluck('payment_status')->unique();
                    if (collect($status)->contains(PaymentStatusEnum::PARTIAL)) {
                        $name = PaymentStatusEnum::PARTIAL;
                    } else if (collect($status)->contains(PaymentStatusEnum::DOE) && collect($status)->contains(PaymentStatusEnum::PAID)) {
                        $name = PaymentStatusEnum::PARTIAL;
                    } else if (collect($status)->contains(PaymentStatusEnum::DOE)) {
                        $name = PaymentStatusEnum::DOE;
                    } else {
                        $name = PaymentStatusEnum::PAID;
                    }
                    return (string)view('sell.partials.payment_status', ['payment_status' => $name, 'id' => $row->id, 'withoutAction' => true, 'type' => 'budget', 'className' => 'edit_budget_status cursor-pointer']);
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
                    return '<span class="label" style="background-color:' . $row->approval_color_creator . ';" >
                                    ' . $row->approval_name_creator . '
                                </span>';
                })
                ->editColumn('approval_owner', function ($row) {
                    if (auth()->user()->can('budgeting.approval_as_owner')) {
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
                ->editColumn('report_documents', function ($row) {

                    if (blank($row->attachments ?? [])) {
                        return '<a data-href="'
                            . action([BudgetingController::class, 'uploadAttachments'], ['id' => $row->id ?? 0])
                            . '" class="edit_budget_status_controller cursor-pointer" data-orig-value="'
                            . $row->status . '" data-status-name="' . $row->status . '">
                                <span class="label" style="background-color:'
                            . $row->approval_color_controller . ';"  title="' . "" . '" >
                                    ' . (blank($row->attachments) ? "Waiting upload" : "Uploaded") . '
                                </span>
                            </a>
                        ';
                    } else {
                        return '<span title="' . "" . '">' . 'Uploaded' . '<span>';
                    }

                })
                ->editColumn(
                    'amount',
                    '<span class="amount" data-orig-value="{{$amount}}">@format_currency($amount)</span>'
                )
                ->editColumn(
                    'date',
                    '{{@format_datetime($date)}}'
                )->editColumn('tax_rate_name', function ($row) {
//                    if (auth()->user()->can('budgeting.approval_as_controller')) {
//                        return '<a data-href="' . action([BudgetingController::class, 'changeTaxRate'], ['id' => $row->id ?? 0]) . '" class="edit_budget_status_controller cursor-pointer" data-orig-value="' . $row->status . '" data-status-name="' . $row->status . '">
//                                <span class="label" style="background-color:' . $row->approval_color_controller . ';"  title="' . $row->tax_rate_name . '" >
//                                    ' . ($row->tax_rate_code ?? "Seting Tax") . '
//                                </span>
//                            </a>
//                        ';
//                    }
                    return '<span title="' . $row->tax_rate_name . '">' . $row->tax_rate_code . '<span>';
                })
                ->rawColumns(['budget_no', 'amount', 'tax_rate_name', 'date', 'status', 'approval_creator', 'approval_owner', 'approval_controller', 'report_documents'])
                ->make(true);
        }
    }

    public function downloadExcel()
    {
        if (!auth()->user()->can('tax_rate.view') && !auth()->user()->can('tax_rate.create')) {
            abort(403, 'Unauthorized action.');
        }

        $filename = 'tax-rate-export-' . \Carbon::now()->format('Y-m-d') . '.xlsx';

        return Excel::download(new TaxRateExport, $filename);
    }
}
