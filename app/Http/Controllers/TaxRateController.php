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
use App\Services\Services\FTAService;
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
    protected FTAService $ftaService;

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
        TaxService $taxServices,
        FTAService $ftaService
    ) {
        $this->taxUtil = $taxUtil;
        $this->contactUtil = $contactUtil;
        $this->budgetService = $budgetService;
        $this->taxServices = $taxServices;
        $this->ftaService = $ftaService;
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

        $ftaStatus1        = $this->ftaService->statusForDropdown('data_verification')->filter(function ($item) {
            return $item == 'Verified';
        });

        $ftaStatus2        = $this->ftaService->statusForDropdown('tax_system');
        $ftaStatus         = $ftaStatus1->merge($ftaStatus2);

        $business_locations = BusinessLocation::forDropdown($business_id, true);
        $businessSites = BusinessEntities::forDropdown($business_id, true);
        $businessUnits = BusinessUnits::forDropdown($business_id, true);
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
        ->where('tax_rates.is_tax_group', '0')
        ->get();
    
        $withholding_taxes = $tax_rates->mapWithKeys(function ($tax_rate) {
            $description = $tax_rate->name . ' -  ' . $tax_rate->tax_object_desc;
            return [$tax_rate->id => $description ?: 'No-WHT'];
        })->unique()->toArray();

        return view('tax_rate.index', compact('business_locations', 'businessSites', 'businessUnits', 'countTransactionWithTaxId', 'countTransactionWithoutTaxId', 'ftaStatus', 'withholding_taxes'));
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
            $input['amount'] = $input['amount'] / 100;
            $input['amount_non_npwp'] = $input['amount_non_npwp'] / 100;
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
        return back();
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
                $tax_rate->amount = $input['amount'] / 100;
                $tax_rate->amount_non_npwp = $input['amount_non_npwp'] / 100;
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

                redirect()->back();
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


            return datatables()->eloquent($tax_rates)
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
                ->editColumn('name', function ($tax_rate) {
                    if ($tax_rate->for_tax_group == 1) {
                        return $tax_rate->name . ' <small>(' . __('lang_v1.for_tax_group_only') . ')</small>';
                    } else {
                        return $tax_rate->name;
                    }
                })
                ->rawColumns(['tax_object_desc', 'tax_object_code', 'amount', 'amount_non_npwp', 'name,', 'coa_name', 'coa_code', 'action'])
                ->make(true);
        }

        $coa = ChartOfAccount::query()->where('name', 'LIKE', '%pph%')->pluck('name', 'id');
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
                    'userContact:id,first_name,last_name,email,contact_number,bank_details',
                    'taxRate',
                    'ftaStatuses' => function ($query) {
                        $query->withoutGlobalScope('isShow');
                    },
                    'transactionPayments',
                    'transactions',
                    'budgetTypes',
                    'invoiceTypes'
                ])->where(function ($query) {
                    $query->where('budget_approvals.approval_by_budget_creator', 3)
                        ->where('budget_approvals.approval_by_budget_owner', 3)
                        ->where('budget_approvals.approval_by_budget_controller', 3);
                });

            if ($request->has('search') && !empty($request->search['value'])) {
                $searchValue = $request->search['value'];
                $query->where(function ($query) use ($searchValue) {
                    // Pencarian di tabel utama
                    $columns = \Schema::getColumnListing('budget_requests');
                    foreach($columns as $column) {
                        $query->orWhere('budget_requests.'.$column, 'LIKE', "%{$searchValue}%");
                    }

                    // Pencarian di tabel yang di-join
                    $query->orWhere('bl.name', 'LIKE', "%{$searchValue}%")
                        ->orWhere('cat.name', 'LIKE', "%{$searchValue}%")
                        ->orWhere('coas.name', 'LIKE', "%{$searchValue}%")
                        ->orWhere('bls.name', 'LIKE', "%{$searchValue}%")
                        ->orWhere('bu.name', 'LIKE', "%{$searchValue}%")
                        ->orWhere('bt.name', 'LIKE', "%{$searchValue}%")
                        ->orWhere('it.name', 'LIKE', "%{$searchValue}%");

                    // Kondisi khusus untuk Employee
                    $query->orWhere(function($q) use ($searchValue) {
                        $q->where('budget_requests.budget_type', '2')
                            ->whereRaw("CONCAT(users.first_name, ' ', users.last_name) LIKE ?", ["%{$searchValue}%"]);
                    });

                    // Kondisi khusus untuk Vendor
                    $query->orWhere(function($q) use ($searchValue) {
                        $q->where('budget_requests.budget_type', '!=', '2')
                            ->where('contacts.supplier_business_name', 'LIKE', "%{$searchValue}%");
                    });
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

            if (request()->filled('fta_status')) {
                $query->whereHas('ftaStatuses', function ($payments) {
                    $payments->where('fta_status.status_id', request()->fta_status);
                });
            }

            if (request()->filled('withholding_tax_id')) {
                $query->where(function($query) {
                    $withholding_tax_id = request()->withholding_tax_id;
                    \Log::info('Withholding Tax ID: ' . $withholding_tax_id);
                    $query->where(function($q) use ($withholding_tax_id) {
                        // Untuk budget_type = 2 (Employee)
                        $q->where('budget_requests.budget_type', '2')
                        ->whereHas('userContact', function($q) use ($withholding_tax_id) {
                            $q->whereRaw("CAST(JSON_EXTRACT(bank_details, '$.tax_rate_id') AS UNSIGNED) = ?", [$withholding_tax_id]);
                        });
                    })
                    ->orWhere(function($q) use ($withholding_tax_id) {
                        // Untuk budget_type != 2 (Vendor)
                        $q->where('budget_requests.budget_type', '!=', '2')
                        ->whereHas('contact', function($q) use ($withholding_tax_id) {
                            $q->whereHas('taxRate', function($q) use ($withholding_tax_id) {
                                $q->where('id', $withholding_tax_id);
                            });
                        });
                    });
                });
            }

            if (request()->filled('vat_filter')) {
                $vatFilter = request()->vat_filter;
                if ($vatFilter === 'yes') {
                    $query->whereHas('taxRate');
                } elseif ($vatFilter === 'no') {
                    $query->whereDoesntHave('taxRate');
                }
            }
            

            $query->whereHas('ftaStatuses', function ($ftaStatusQuery) {
                $ftaStatusQuery->whereIn('name', ['Verified', 'Verify To Payment', 'Needs Correction']);
            });

            return $this->taxServices->taxDatatable($query);
        }

        return false;
    }

    public function checkDataAvailability(Request $request)
    {
        try {
            // Base query 
            $query = BudgetRequests::query()
                ->leftJoin('transactions as tc', 'budget_requests.budget_no', '=', 'tc.ref_no')
                ->leftJoin('transaction_payments as tp', 'tc.id', '=', 'tp.transaction_id')
                ->whereHas('transactions', function (Builder $query) {
                    $query->where('business_id', 1);
                })
                ->where('tc.payment_status', PaymentStatusEnum::PAID)
                ->whereHas('contact')
                ->whereHas('taxRate')
                ->whereHas('businessSite')
                ->whereHas('codeOfAccount');

            // Filter berdasarkan entities
            if ($request->filled('download_filter_location_id')) {
                $query->where('budget_requests.business_entities_id', $request->download_filter_location_id);
            }

            // Filter berdasarkan sites  
            if ($request->filled('download_filter_site_id')) {
                $query->where('budget_requests.business_sites_id', $request->download_filter_site_id);
            }

            // Filter berdasarkan units
            if ($request->filled('download_filter_unit_id')) {
                $query->where('budget_requests.business_units_id', $request->download_filter_unit_id);
            }

            // Filter VAT
            if ($request->filled('download_vat_filter')) {
                $vatFilter = $request->download_vat_filter;
                if ($vatFilter === 'yes') {
                    $query->whereHas('taxRate');
                } elseif ($vatFilter === 'no') {
                    $query->whereDoesntHave('taxRate');
                }
            }

            // Filter Withholding Tax
            if ($request->filled('download_withholding_tax_id')) {
                $query->where(function($query) use ($request) {
                    $withholding_tax_id = $request->download_withholding_tax_id;
                    $query->where(function($q) use ($withholding_tax_id) {
                        $q->where('budget_requests.budget_type', '2')
                        ->whereHas('userContact', function($q) use ($withholding_tax_id) {
                            $q->whereRaw("CAST(JSON_EXTRACT(bank_details, '$.tax_rate_id') AS UNSIGNED) = ?", [$withholding_tax_id]);
                        });
                    })
                    ->orWhere(function($q) use ($withholding_tax_id) {
                        $q->where('budget_requests.budget_type', '!=', '2')
                        ->whereHas('contact', function($q) use ($withholding_tax_id) {
                            $q->whereHas('taxRate', function($q) use ($withholding_tax_id) {
                                $q->where('id', $withholding_tax_id);
                            });
                        });
                    });
                });
            }

            // Filter Date Range
            if ($request->filled('download_date_range')) {
                $dates = explode(' - ', $request->download_date_range);
                if (count($dates) == 2) {
                    $startDate = \Carbon\Carbon::createFromFormat('d/m/Y', trim($dates[0]))->startOfDay();
                    $endDate = \Carbon\Carbon::createFromFormat('d/m/Y', trim($dates[1]))->endOfDay();
                    
                    $query->whereBetween('budget_requests.created_at', [
                        $startDate->format('Y-m-d H:i:s'),
                        $endDate->format('Y-m-d H:i:s')
                    ]);
                }
            }

            $hasData = $query->exists();

            return response()->json([
                'success' => true,
                'hasData' => $hasData,
                'count' => $query->count()
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error checking data availability'
            ], 500);
        }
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

            $payload = Validator::make(
                $request->only('amount', 'taxBasis', 'taxWht', 'amountTaxWht', 'vatCheck', 'isAutoCalculateWht', 'customWhtTaxAmount'),
                [
                    'amount'  => 'required|numeric',
                    'taxBasis'  => 'required|numeric',
                    'taxWht' => 'nullable',
                    'amountTaxWht' => 'nullable',
                    'vatCheck' => 'required',
                    'isAutoCalculateWht' => 'nullable|boolean',
                    'customWhtTaxAmount' => 'nullable|numeric'
                ],
            )->validate();



            try {
                $budgetRequest = BudgetRequests::findOrFail($id);
                $transactions = Transaction::where('ref_no', $budgetRequest->budget_no)->get()->toArray();
                $transactionData = collect($transactions)->map(function ($item) use ($payload) {
                    $isPPN = $item['tax_id'] == 1 ? true : false;
                    $taxAmount = $isPPN  ? $item['tax_amount'] : 0;
                    $item['total_before_tax'] = $payload['taxBasis'];

                    $whtTaxAmount = 0;
                    if (!empty($payload['isAutoCalculateWht'])) {
                        $whtTaxAmount = $item['wht_percentage'] * round($payload['taxBasis']);
                    } else {
                        $whtTaxAmount = $payload['customWhtTaxAmount'] ?? 0;
                    }

                    $item['wht_tax_amount'] = $whtTaxAmount;
                    $item['final_total'] = $payload['taxBasis'] + $taxAmount - $item['wht_tax_amount'];
                    $item['is_custom_wht_tax_amount'] = empty($payload['isAutoCalculateWht']) ? 1 : 0;

                    $item['tax_amount'] = $payload['vatCheck'] === "true" ? $payload['taxBasis'] * 0.11 : 0;                    return $item;
                })->toArray();

                if ($isHasAccess) {
                    Transaction::upsert($transactionData, ['id'], ['total_before_tax', 'final_total', 'wht_tax_amount', 'tax_amount', 'is_custom_wht_tax_amount']);
                }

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

        $business_id = request()->session()->get('user.business_id');
        $business_locations = BusinessLocation::forDropdown($business_id, true);
        $businessSites = BusinessEntities::forDropdown($business_id, true);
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
        ->where('tax_rates.is_tax_group', '0')
        ->get();
    
        $withholding_taxes = $tax_rates->mapWithKeys(function ($tax_rate) {
            $description = $tax_rate->name . ' -  ' . $tax_rate->tax_object_desc;
            return [$tax_rate->id => $description ?: 'No-WHT'];
        })->unique()->toArray();
        return view('tax_rate.report', compact('business_locations', 'businessSites', 'withholding_taxes'));
    }

    /**
     * @throws Exception
     */
    public function listReportBudgetRequest(Request $request)
    {
        if (request()->ajax()) {
            $query = (new BudgetService())->getDetailBudgetRequest()
                ->where('tc.payment_status', PaymentStatusEnum::PAID)
                ->with([
                    'transactions:id,ref_no,payment_status',
                    'contact',
                    'userContact:id,first_name,last_name,email,contact_number,bank_details',
                    'taxRate',
                    'transactionPayments',
                    'transactions',
                    'budgetTypes',
                    'invoiceTypes'
                ]);

            // Search filter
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

            // Filter Business Entities (location_id)
            if (request()->filled('location_id')) {
                $query->where('budget_requests.business_entities_id', request()->location_id);
            }

            // Filter Business Sites
            if (request()->filled('business_sites_id')) {
                $query->where('budget_requests.business_sites_id', request()->business_sites_id);
            }

            // Filter Date Range
            if (request()->filled('start_date') && request()->filled('end_date')) {
                $query->whereBetween('budget_requests.created_at', [
                    request()->start_date . ' 00:00:01',
                    request()->end_date . ' 23:59:59'
                ]);
            }

            // Filter Business Units
            if ($request->filled('business_units_id')) {
                $query->where('budget_requests.business_units_id', $request->business_units_id);
            }

            // Filter Contact
            if ($request->filled('contact_id')) {
                $query->where('budget_requests.contact_id', $request->contact_id);
            }

            // Permission based filters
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
