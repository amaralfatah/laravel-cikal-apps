<?php

namespace App\Http\Controllers;

use App\BudgetType;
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
use App\Services\Services\TaxService;
use Modules\Accounting\Entities\ChartOfAccount;

class TaxRateController extends Controller
{
    /**
     * All Utils instance.
     */
    protected TaxUtil $taxUtil;
    protected ContactUtil $contactUtil;
    protected BudgetService $budgetService;
    protected TaxService $taxServices;

    /**
     * Constructor
     *
     * @param  TaxUtil  $taxUtil
     * @param  ContactUtil  $contactUtil
     * @param  BudgetService  $budgetService
     * @param  TaxService  $taxServices
     */
    public function __construct(
        TaxUtil     $taxUtil,
        ContactUtil $contactUtil,
        BudgetService $budgetService,
        TaxService $taxServices
    ) {
        $this->taxUtil = $taxUtil;
        $this->contactUtil = $contactUtil;
        $this->budgetService = $budgetService;
        $this->taxServices = $taxServices;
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
        $countTransactionWithTaxId = $this->taxServices->countableDashboard()['tax'];
        $countTransactionWithoutTaxId = $this->taxServices->countableDashboard()['non_tax'];

        $business_locations = BusinessLocation::forDropdown($business_id, true);
        $businessSites = BusinessEntities::forDropdown($business_id, true);
        $businessUnits = BusinessUnits::forDropdown($business_id, true);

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

        $business_id = request()->session()->get('user.business_id');
        // $coa = ChartOfAccount::forDropdown($business_id);
        $coa = ChartOfAccount::query()->where('name', 'LIKE', '%pph%')->pluck('name', 'id');

        return view('tax_rate.create')
            ->with(compact('coa'));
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
            $input = $request->only(['tax_object_desc', 'tax_object_code', 'amount', 'amount_non_npwp', 'name', 'coa_id']);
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
            $tax_rate = TaxRate::where('business_id', $business_id)
                // ->with(['coa'])
                ->find($id);

            // $coa = ChartOfAccount::forDropdown($business_id);
            $coa = ChartOfAccount::query()->where('name', 'LIKE', '%pph%')->pluck('name', 'id');

            return view('tax_rate.edit')
                ->with(compact('tax_rate', 'coa'));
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
                $input = $request->only(['tax_object_desc', 'tax_object_code', 'amount', 'amount_non_npwp', 'name', 'coa_id']);
                $business_id = $request->session()->get('user.business_id');

                $tax_rate = TaxRate::where('business_id', $business_id)->findOrFail($id);
                $tax_rate->tax_object_desc = $input['tax_object_desc'];
                $tax_rate->tax_object_code = $input['tax_object_code'];
                $tax_rate->amount = $this->taxUtil->num_uf($input['amount']);
                $tax_rate->amount_non_npwp = $this->taxUtil->num_uf($input['amount_non_npwp']);
                $tax_rate->name = $input['name'];
                $tax_rate->for_tax_group = !empty($request->for_tax_group) ? 1 : 0;
                $tax_rate->coa_id = $input['coa_id'];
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
     * @throws Exception|Exception
     */

    public function setting(Request $request)
    {
        if (!auth()->user()->can('tax_rate.view') && !auth()->user()->can('tax_rate.create')) {
            abort(403, 'Unauthorized action.');
        }

        $business_id = request()->session()->get('user.business_id');
        $props = $request->all();
        if (request()->ajax()) {

            $tax_rates = TaxRate::where('tax_rates.business_id', $business_id)
                ->select([
                    'tax_rates.tax_object_desc',
                    'tax_rates.tax_object_code',
                    'tax_rates.amount',
                    'tax_rates.amount_non_npwp',
                    'tax_rates.name',
                    'coa.name as coa_name',
                    'coa.accounting_code as coa_code',
                    'tax_rates.id',
                    'tax_rates.for_tax_group',
                    'coa.id as coa_id',
                ])
                ->leftjoin('chart_of_accounts as coa', 'tax_rates.coa_id', '=', 'coa.id')
                ->where('tax_rates.is_tax_group', '0');

            $tax_rates->when($props['tax_code'], function ($q) use ($props) {
                $q->where('tax_rates.tax_object_code', '=', $props['tax_code']);
            });
            $tax_rates->when($props['wht_art'], function ($q) use ($props) {
                $q->where('tax_rates.name', '=', $props['wht_art']);
            });
            $tax_rates->when($props['coa_id'], function ($q) use ($props) {
                $q->where('coa.id', '=', $props['coa_id']);
            });

            // $searchValue = null;
            // if ($request->has('search') && !empty($request->search['value'])) {
            //     $searchValue = $request->search['value'];
            //     $tax_rates->where(function ($query) use ($searchValue) {
            //         $query->where('tax_rates.tax_object_desc', 'LIKE', "%{$searchValue}%")
            //             ->orWhere('tax_rates.tax_object_code', 'LIKE', "%{$searchValue}%")
            //             ->orWhere('tax_rates.name', 'LIKE', "%{$searchValue}%")
            //             ->orWhere('coa.name', 'LIKE', "%{$searchValue}%");
            //     });
            // }

            // return Datatables::of($tax_rates)
            return datatables()->eloquent($tax_rates)
                // ->addColumn(
                //     'action',
                //     ' @can("tax_rate.update")
                //     <button data-href="{{action(\'App\Http\Controllers\TaxRateController@edit\', [$id])}}" class="btn btn-xs btn-primary edit_tax_rate_button"><i class="glyphicon glyphicon-edit"></i></button>
                //         &nbsp;
                //     @endcan
                //     @can("tax_rate.delete")
                //         <button data-href="{{action(\'App\Http\Controllers\TaxRateController@destroy\', [$id])}}" class="btn btn-xs btn-danger delete_tax_rate_button"><i class="glyphicon glyphicon-trash"></i></button>
                //     @endcan
                //     '
                // )
                ->addColumn('action', function ($tax_rate) {
                    $editButton = '';
                    $deleteButton = '';

                    if (auth()->user()->can('tax_rate.update')) {
                        $editButton = '<button data-href="' . action('App\Http\Controllers\TaxRateController@edit', [$tax_rate->id]) . '" class="btn btn-xs btn-primary edit_tax_rate_button"><i class="glyphicon glyphicon-edit"></i></button>';
                    }

                    if (auth()->user()->can('tax_rate.delete')) {
                        $deleteButton = '<button data-href="' . action('App\Http\Controllers\TaxRateController@destroy', [$tax_rate->id]) . '" class="btn btn-xs btn-danger delete_tax_rate_button"><i class="glyphicon glyphicon-trash"></i></button>';
                    }

                    return $editButton . ' ' . $deleteButton;
                })
                // ->editColumn(
                //     'name',
                //     '
                //     @if($for_tax_group == 1) 
                //     {{$name}} 
                //         <small>
                //             (
                //             @lang("lang_v1.for_tax_group_only")
                //             )
                //         </small> 
                //         @else {{$name}} 
                //     @endif
                //     '
                // )
                ->editColumn('name', function ($tax_rate) {
                    if ($tax_rate->for_tax_group == 1) {
                        return $tax_rate->name . ' <small>(' . __('lang_v1.for_tax_group_only') . ')</small>';
                    } else {
                        return $tax_rate->name;
                    }
                })
                // ->editColumn('amount', '
                // {{@num_format($amount)}}
                // ') 
                // ->removeColumn('for_tax_group')
                // ->removeColumn('id')
                // ->removeColumn('coa_id')
                // ->rawColumns([0, 6])
                ->rawColumns(['tax_object_desc', 'tax_object_code', 'amount', 'amount_non_npwp', 'name,', 'coa_name', 'coa_code', 'action'])
                ->make(true);
        }

        $coa = ChartOfAccount::forDropdown($business_id);
        return view('tax_rate.setting')
            ->with(compact('coa'));
    }

    public function budgetRequestTable(Request $request)
    {
        if (request()->ajax()) {

            $query = (new BudgetService())
                ->getDetailBudgetRequest()
                ->with([
                    'transactions:id,ref_no,payment_status',
                    'contact',
                    'userContact:id,first_name,last_name,email,bank_details',
                    'taxRate',
                    'ftaStatuses' => function ($query) {
                        $query->withoutGlobalScope('isShow');
                    },
                    'budgetTypes',
                    'invoiceTypes'
                ]);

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

            if (request()->has('is_advance')) {
                // $query->where('budget_requests.budget_type', 'advance');
                $query->where('budget_requests.budget_type', '2');
            }

            if (request()->filled('business_sites_id')) {
                $query->where('budget_requests.business_sites_id', request()->business_sites_id);
            }

            if (request()->filled('location_id')) {
                $query->where('budget_requests.business_entities_id', request()->location_id);
            }

            if (request()->filled('business_units_id')) {
                $query->where('budget_requests.business_units_id', request()->business_units_id);
            }

            if (request()->filled('start_date') && request()->filled('end_date')) {
                $query->whereBetween('budget_requests.created_at', [
                    request()->start_date . ' 00:00:01',
                    request()->end_date . ' 23:59:59'
                ]);
            }

            $query->whereHas('ftaStatuses', function ($ftaStatusQuery) {
                $ftaStatusQuery->whereIn('name', ['Verified', 'Verify To Payment', 'Needs Correction']);
            });
            return $this->taxServices->taxDatatable($query);
        }

        return false;
    }

    public function showDetails($id)
    {
        if (request()->ajax()) {
            $business_id = request()->session()->get('user.business_id');
            $budgetRequest = BudgetRequests::findOrFail($id);
            $data = $this->budgetService->viewData->showDetails($id);

            $query = $data['query'];
            $dataTable = $data['dataTable'];
            $paymentTypes = $data['paymentTypes'];
            $budgetTypes = BudgetType::dropdown();
            $contactType = Contact::checkContactType($business_id, $query->vendor->id);
            $taxRates = TaxRate::forDropdown($business_id);
            $selectedContactType = $contactType ? 1 : 0;
            $coreUnits = collect(BusinessUnits::forDropdown($business_id))->toArray();
            $units = ['' => 'Multiple Units'] + $coreUnits;
            $contact = Contact::suppliersDropdown(business_id: $business_id, type: $selectedContactType);
            $userContact  = $data['userContact'];
            $vendor = $query->budget_type == '2' ? User::forDropdown($business_id, true, false, false, false, true) : Contact::suppliersDropdown($business_id);

            return view(
                'tax_rate.partials.show_details',
                compact('query', 'taxRates', 'contact', 'selectedContactType', 'dataTable', 'paymentTypes', 'budgetTypes', 'units', 'userContact', 'vendor')
            );
        }
        return false;
    }

    public function newUpdateBudget($id, Request $request)
    {

        if ($request->ajax()) {
            return response()->json(['req' => $request()->all()]);
            $isHasAccess = true;
            $output = [
                'success' => true,
                'msg' => __("lang_v1.success")
            ];
            DB::beginTransaction();
            try {

                DB::commit();
            } catch (\Throwable $th) {
                DB::rollBack();
                \Log::warning($th->getMessage());
                $output = [
                    'success' => false,
                    'msg' => $th->getMessage() //__('messages.something_went_wrong')
                ];
            }

            return  $output;
        }
        abort(403);
    }
    /**
     * @throws Throwable
     */
    public function updateBudget($id, Request $request)
    {
        if ($request->ajax()) {
            $isHasAccess = true;
            DB::beginTransaction();

            $output = [
                'success' => true,
                'msg' => __("lang_v1.success")
            ];

            try {
                // $payload = Validator::make($request->only('tax_id', 'is_npwp', 'transaction_tax_rates', 'vendor_id'), [
                //     'tax_id' => 'required|string',
                //     'vendor_id' => 'nullable',
                //     'is_npwp' => 'required|numeric|min:0|max:1',
                //     'transaction_tax_rates' => 'required|array',
                //     'transaction_tax_rates.*.id' => 'required|string',
                //     'transaction_tax_rates.*.tax_amount' => 'required|numeric',

                //     //                    'split_bills' => 'required|array',
                //     //                    'split_bills.*.id' => 'required|string',
                //     //                    'split_bills.*.tax_amount' => 'required|numeric',
                //     //                    'split_bills.*.total_before_tax' => 'required|numeric',
                //     //                    'split_bills.*.final_total' => 'required|numeric|integer',

                // ])->validate();
                $payload = Validator::make($request->only('amount', 'taxBasis'), ['amount'  => 'required|numeric', 'taxBasis'  => 'required|numeric'])->validate();

                // BudgetRequests::where('id', $id)
                //     ->update([
                //         'tax_rate_id' => $payload['tax_id']
                //     ]);
                // $transactions = Transaction::whereIn('id', collect($payload['transaction_tax_rates'])->pluck('id')->toArray())->get()->toArray();

                $budgetRequest = BudgetRequests::findOrFail($id);
                $transactions = Transaction::where('ref_no', $budgetRequest->budget_no)->get()->toArray();
                $transactionData = collect($transactions)->map(function ($item) use ($payload) {
                    // $transactionPayloadData = collect($payload['transaction_tax_rates'])->where('id', $item['id'])->first();
                    // $item['tax_amount'] = $transactionPayloadData['tax_amount'];
                    // $item['final_total'] = $item['total_before_tax'] - $transactionPayloadData['tax_amount']; // apakah ini WHT withoout holding?
                    // $item['tax_id'] = $payload['tax_id'];

                    $isPPN = $item['tax_id'] == 1 ? true : false;
                    $taxAmount = $isPPN  ? $item['tax_amount'] : 0;
                    $item['total_before_tax'] = $payload['taxBasis'];
                    $item['final_total'] = $payload['taxBasis'] + $taxAmount - $item['wht_tax_amount'];

                    return $item;
                })->toArray();

                if ($isHasAccess) {
                    // Transaction::upsert($transactionData, ['id'], ['tax_amount', 'tax_id', 'final_total']);
                    Transaction::upsert($transactionData, ['id'], ['total_before_tax', 'final_total']);
                }
                // ini proses email services dari mas dean yang kalo di uncomment proses add taxrates error
                //                if (!blank($budgetReq)) {
                //                    $paymentUser = User::whereHas('roles', function ($q) {
                //                        return $q->whereIn('name', [RoleEnum::Payment . auth()->user()->business_id . ' ']); // If the user has one of the roles
                //                    })->get();
                //
                //                    (new EmailService())
                //                        ->to($paymentUser)
                //                        ->subject('Budget Request Need Payment')
                //                        ->title('Budget Request')
                //                        ->text('There is a new budget request, please add payment')
                //                        ->data([
                //                            ['name' => 'Attention', 'value' => $budgetReq->payment_type],
                //                            ['name' => 'Budget number', 'value' => $budgetReq->budget_no],
                //                            ['name' => 'DateTime', 'value' => \Illuminate\Support\Carbon::parse($budgetReq->updated_at)->format('d-m-Y / H:i:s')]
                //                        ])->send();
                //                }

                DB::commit();
            } catch (Exception $e) {
                DB::rollBack();
                \Log::warning($e->getMessage());
                $output = [
                    'success' => false,
                    'msg' => $e->getMessage() //__('messages.something_went_wrong')
                ];
            }
            return $output;
        }
        abort(403);
    }

    public function calculate(Request $request)
    {
        if (!auth()->user()->can('tax_rate.update')) {
            abort(403, 'Unauthorized action.');
        }

        // return response()->json(['data' => $request->all()]);

        if (request()->ajax()) {
            $taxAmount = $request->tax_amount;
            $business_id = request()->session()->get('user.business_id');
            $taxRate = TaxRate::where('business_id', $business_id)->find($request->tax_rate_id);
            $budgetRequest = BudgetRequests::where('id', $request->budget_request_id)
                ->with([
                    'transactions:id,total_before_tax,tax_amount,final_total,ref_no,business_units_id',
                    'vendor:id,name,is_npwp'
                ])->first();

            $splitBusinessUnits = collect($budgetRequest->transactions)->pluck('business_units_id');

            $shareBillRate = BusinessUnits::whereIn('id', $splitBusinessUnits)
                ->get();
            $budgetSplitBills = [];
            foreach ($splitBusinessUnits ?? [] as $id) {
                $tax = collect($shareBillRate)->where('id', $id)->first();
                $budgetSplitBills[$id] = $tax->share_rate == 0 ? 1 : 0;
            }

            $taxAmountNpwp = ($budgetRequest->amount * ($taxRate->amount / 100));
            $taxAmountNonNpwp = ($budgetRequest->amount * ($taxRate->amount_non_npwp / 100));

            if ($budgetRequest->vendor->is_npwp == 1) {
                $taxAmountNpwp = blank($taxAmount) ?  $taxAmountNpwp : $taxAmount;
                $taxAmount = $taxAmountNpwp;
            } else {
                $taxAmountNonNpwp = blank($taxAmount) ? $taxAmountNonNpwp : $taxAmount;
                $taxAmount = $taxAmountNonNpwp;
            }

            $shareAmount = $this->calculateShares(
                $budgetSplitBills,
                $budgetRequest->amount,
                $taxAmountNpwp,
                $taxAmountNonNpwp,
                collect($budgetRequest->transactions)->toArray(),
                $taxAmount
            );

            return [
                'success' => true,
                'data' => $shareAmount,
                'tax_rates' => $taxRate,
                'test' => $budgetSplitBills
            ];
        }
    }

    private function calculateShares($percentages, $amount, $amountNpwp, $amountNonNpwp, $transactions, $taxAmount)
    {
        //        dd($percentages, $amount, $amountNpwp, $amountNonNpwp);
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
            $shares = [
                'amount' => $shareAmount,
                'final_npwp' => $shareAmount - $shareAmountNpwp,
                'final_non_npwp' => $shareAmount - $shareAmountNonNpwp,
                'npwp_amount' => $shareAmountNpwp,
                'non_npwp_amount' => $shareAmountNonNpwp,
                'tax' => ($normalizedPercentage / 100),
                'details' => [$amount, $amountNonNpwp, $amountNpwp],
                'distributed_tax_amount' => $this->distributeTax($transactions, $taxAmount)
            ];
        }

        return $shares;
    }

    public function distributeTax($persons, $totalTax)
    {
        // Calculate the total final amount
        $totalFinalAmount = array_reduce($persons, function ($carry, $person) {
            return $carry + $person['final_total'];
        }, 0);

        // Calculate the total tax amount needed
        $totalTaxNeeded = floor(($totalTax / $totalFinalAmount) * array_sum(array_column($persons, 'final_total')));

        // Distribute tax amount proportionally
        foreach ($persons as &$person) {
            $person['tax_amount'] = floor(($person['final_total'] / $totalFinalAmount) * $totalTax);
        }

        // Distribute remaining tax if any
        $remainingTax = $totalTaxNeeded - array_sum(array_column($persons, 'tax_amount'));

        // Distribute remaining tax evenly among persons
        if ($remainingTax > 0) {
            // Sort persons by final amount ascending
            usort($persons, function ($a, $b) {
                return $a['final_total'] <=> $b['final_total'];
            });

            // Distribute remaining tax evenly among persons
            for ($i = 0; $i < $remainingTax; $i++) {
                $persons[$i % count($persons)]['tax_amount']++;
            }
        }

        // Output the result
        return $persons;
    }



    public function reportTax()
    {
        if (!auth()->user()->can('tax_rate.view') && !auth()->user()->can('tax_rate.create')) {
            abort(403, 'Unauthorized action.');
        }


        return view('tax_rate.report');
    }

    /**
     * @throws Exception
     */
    public function listReportBudgetRequest()
    {
        if (request()->ajax()) {

            $query = (new BudgetService())->getDetailBudgetRequest()
                ->where('tc.payment_status', PaymentStatusEnum::PAID)
                ->with('transactions:id,ref_no,payment_status');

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

            return $this->taxServices->taxBudgetRequestDatatable($query);
        }
        abort(403);
    }

    /**
     * @throws Exception
     * @throws \PhpOffice\PhpSpreadsheet\Writer\Exception
     */
    public function downloadExcel()
    {
        if (!auth()->user()->can('tax_rate.view') && !auth()->user()->can('tax_rate.create')) {
            abort(403, 'Unauthorized action.');
        }

        $filename = 'tax-rate-export-' . \Carbon::now()->format('Y-m-d') . '.xlsx';
        return Excel::download(new TaxRateExport, $filename);

        // $budgetRequests = BudgetRequests::query()
        //     ->whereHas('transactions', function (Builder $query) {
        //         $query->where('business_id', 1);
        //     })
        //     ->whereHas('contact')
        //     ->whereHas('taxRate')
        //     ->whereHas('businessSite')
        //     ->whereHas('codeOfAccount')
        //     ->with(['transactions', 'transactionPayments', 'contact.taxRate', 'taxRate', 'businessLocation', 'businessSite', 'businessSite', 'codeOfAccount'])
        //     ->get();

        // return response()->json(['report' => $budgetRequests]);
    }
}
