<?php

namespace Modules\Budgeting\Services\BudgetingServices;

use App\BudgetApprovalHistory;
use App\Business;
use App\BusinessEntities;
use App\BusinessLocation;
use App\BusinessUnits;
use App\Category;
use App\Enums\ApprovalStatusEnum;
// use App\ExpenseCategory;
use Modules\Accounting\Entities\ExpenseCategory;
use App\Services\CoreServices;
use App\TaxRate;
use App\User;
use App\Utils\TransactionUtil;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Modules\Accounting\Entities\Budget;
use Modules\Accounting\Entities\ChartOfAccount;
use Modules\Accounting\Entities\CoaSub;
use Modules\Accounting\Entities\Contact;
use Modules\Accounting\Entities\Transaction;
use Modules\Budgeting\Entities\BudgetApprovalStatus;
use Modules\Budgeting\Entities\BudgetRequests;
use Modules\Budgeting\Services\BudgetingServices\Services\BudgetDataTableService;
use Modules\Budgeting\Services\BudgetingServices\Services\BudgetDropdownService;
use Modules\Budgeting\Services\BudgetingServices\Services\BudgetModalService;
use Modules\Budgeting\Services\BudgetService;
use App\Utils\Util;

class BudgetViewDataService
{

    public BudgetDropdownService $dropdown;
    public BudgetDataTableService $table;
    protected static ?Util $commonUtil = null;

    public function __construct()
    {
        $this->dropdown = (new BudgetDropdownService());
        $this->table = (new BudgetDataTableService());
    }

    public function owner(string $businessId): array
    {
        if (self::$commonUtil === null) {
            self::$commonUtil = new Util();
        }
        $userId = auth()->user()->id;
        $is_user_admin = self::$commonUtil->is_admin(auth()->user(), $businessId);
        $financial_year_start = Business::findOrFail(session('business.id'))->fy_start_month;
        $financial_year = !empty(request()->year) ? request()->year : BudgetService::getCurrentFinancialYear($financial_year_start);
        $months = (new BudgetService($financial_year_start, $financial_year))->getMonths();
        $calendar_year = get_calendar_year();
        $url = (object)[
            'monthly' => url("budget/owner?view=monthly&year=$financial_year"),
            'quarterly' => url("budget/owner?view=quarterly&year=$financial_year"),
            'semester' => url("budget/owner?view=semester&year=$financial_year"),
            'yearly' => url("budget/owner?view=yearly&year=$financial_year"),
        ];

        // Dropdown
        $categories = $this->dropdown->categories($businessId);
        $expanseCategories = $this->dropdown->expanseCategories($businessId);
        $expense = ExpenseCategory::forDropDownBudget($businessId);
        $taxRates = $this->dropdown->taxRates($businessId);

        $businessEntities = $this->dropdown->businessEntities($businessId);
        $businessSites = $this->dropdown->businessSites($businessId);
        $businessSites2 = $this->dropdown->businessSites($businessId);
        $businessUnits = $this->dropdown->businessUnits($businessId);
        $businessUnits2 = $this->dropdown->businessUnits($businessId);

        $businessIdentityDefault = (new CoreServices())->getIdentityDefault(session('business.id'), $businessEntities, $businessSites, $businessUnits);
        $defaultEntity = $businessIdentityDefault ? $businessIdentityDefault->id : null;
        $defaultSite = collect($businessIdentityDefault->businessEntities ?? [])->first()->id ?? null;
        $businessUnits = BusinessUnits::where('business_sites_id', $defaultSite)->pluck('name', 'id');
        $businessSites = BusinessEntities::where('business_sites_id', $defaultEntity)->pluck('name', 'id');
        $year = (\Illuminate\Support\Carbon::now()->year);
        $defaultUnit = (collect(collect($businessIdentityDefault->businessEntities ?? [])->first()->businessUnits ?? [])->first()->id ?? null);
        $budgetApprovalStatuses = BudgetApprovalStatus::pluck('name', 'id');

        $coa = (new CoreServices())->getChartOfAccount([
            'business_entities_id' => ($businessIdentityDefault ? $businessIdentityDefault->id : null),
            'business_sites_id' => (collect($businessIdentityDefault->businessEntities ?? [])->first()->id ?? null),
            'business_units_id' => null
        ])
            ->whereNotNull('gl_code')
            ->select(DB::raw("IF(id IS NULL OR id='', name, IF(gl_code IS NULL OR gl_code='', name, CONCAT(name, ' (', gl_code, ')'))) AS name, id, business_id"))
            ->orDoesntHave('coaHasLocations')
            ->whereNotNull('gl_code')
            ->pluck('name', 'id') ?? [];

        $coaSubs = CoaSub::query()
            ->where('coa_id', collect($coa)->keys()->first())
            ->where('business_entities_id', $defaultEntity)
            ->where('business_sites_id', $defaultSite)
            ->where('business_units_id', $defaultUnit)
            ->pluck('name', 'id') ?? [];

        $chart_of_accounts = $this->getBudgetPlan(
            coaId: collect($coa)->keys()->first(),
            year: (\Illuminate\Support\Carbon::now()->year),
            unit: (collect(collect($businessIdentityDefault->businessEntities ?? [])->first()->businessUnits ?? [])->first()->id ?? null),
            entity: ($businessIdentityDefault ? $businessIdentityDefault->id : null),
            site: (collect($businessIdentityDefault->businessEntities ?? [])->first()->id ?? null)
        );

        $budgetOwner = $this->dropdown->budgetOwner($businessId);
        $query = (new BudgetService())->getListBudgetPlan()->first();

        return compact(
            'chart_of_accounts',
            'months',
            'calendar_year',
            'coa',
            'businessUnits',
            'businessUnits2',
            'businessSites',
            'businessSites2',
            'businessEntities',
            'financial_year_start',
            'financial_year',
            'categories',
            'taxRates',
            'expanseCategories',
            'expense',
            'url',
            'coaSubs',
            // 'coaSubOnly',
            'budgetOwner',
            'businessIdentityDefault',
            'query',
            'budgetApprovalStatuses',
            'is_user_admin'
        );
    }

    public function getExpenseByCategory(string $categoryId)
    {
        $businessId = auth()->user()->business_id;
        return $this->dropdown->expanseByCategoryId($businessId, $categoryId);
    }

    public function createBudget(string $businessId): array
    {
        $roleId = collect(auth()->user()->roles)->map(function ($role) {
            return $role->id;
        })->first();
        $financial_year_start = Business::findOrFail(session('business.id'))->fy_start_month;
        $financial_year = !empty(request()->year) ? request()->year : BudgetService::getCurrentFinancialYear($financial_year_start);
        $months = (new BudgetService($financial_year_start, $financial_year))->getMonths();
        $calendar_year = get_calendar_year();
        $url = (object)[
            'monthly' => url("budget/owner?view=monthly&year=$financial_year"),
            'quarterly' => url("budget/owner?view=quarterly&year=$financial_year"),
            'semester' => url("budget/owner?view=semester&year=$financial_year"),
            'yearly' => url("budget/owner?view=yearly&year=$financial_year"),
        ];

        // Dropdown
        $invoiceTypes = $this->dropdown->invoiceType();
        $budgetTypes = $this->dropdown->budgetType();
        $categories = $this->dropdown->categories($businessId);
        $categoryId = auth()->user()->essentials_department_id;
        if (!in_array($roleId, [1, 4, 6]) && array_key_exists($categoryId, collect($categories)->toArray())) {
            $categories = [$categoryId => $categories[$categoryId]];
        }

        $expanseCategories = $this->dropdown->expanseCategories($businessId);
        // $ownExpenseCategories = collect($expanseCategories)->keys();
        // if (!in_array($roleId, [1, 4, 6])) {
        $keyExpanseCategories = ExpenseCategory::select('expense_categories.id', 'expense_categories.name')
            ->leftJoin('categories as cat', 'expense_categories.code', '=', 'cat.short_code')
            ->where('cat.id', $categoryId)
            ->where('cat.category_type', 'hrm_department')
            ->orderBy('cat.short_code', 'asc')
            ->orderBy('expense_categories.name', 'asc')
            ->pluck('name', 'id');
        $ownExpenseCategories = collect($keyExpanseCategories)->keys();
        // }
        $taxRates = $this->dropdown->taxRates($businessId);

        $businessEntities = $this->dropdown->businessEntities($businessId);
        $businessSites = $this->dropdown->businessSites($businessId);
        $businessUnits = $this->dropdown->businessUnits($businessId);

        $businessIdentityDefault = (new CoreServices())->getIdentityDefault(session('business.id'), $businessEntities, $businessSites, $businessUnits);
        $defaultEntity = $businessIdentityDefault ? $businessIdentityDefault->id : null;
        $defaultSite = collect($businessIdentityDefault->businessEntities ?? [])->first()->id ?? null;
        $businessUnits = BusinessUnits::where('business_sites_id', $defaultSite)->pluck('name', 'id');
        $businessSites = BusinessEntities::where('business_sites_id', $defaultEntity)->pluck('name', 'id');
        $year = (\Illuminate\Support\Carbon::now()->year);
        $defaultUnit = (collect(collect($businessIdentityDefault->businessEntities ?? [])->first()->businessUnits ?? [])->first()->id ?? null);

        $coa = (new CoreServices())->getChartOfAccount([
            'business_entities_id' => ($businessIdentityDefault ? $businessIdentityDefault->id : null),
            'business_sites_id' => (collect($businessIdentityDefault->businessEntities ?? [])->first()->id ?? null),
            'business_units_id' => null
        ])
            ->whereNotNull('gl_code')
            ->select(DB::raw("IF(id IS NULL OR id='', name, IF(gl_code IS NULL OR gl_code='', name, CONCAT(name, ' (', gl_code, ')'))) AS name, id, business_id"))
            ->orDoesntHave('coaHasLocations')
            ->whereNotNull('gl_code')
            ->pluck('name', 'id') ?? [];

        $coaSubs = CoaSub::query()
            ->where('coa_id', collect($coa)->keys()->first())
            ->where('business_entities_id', $defaultEntity)
            ->where('business_sites_id', $defaultSite)
            ->where('business_units_id', $defaultUnit)
            ->pluck('name', 'id') ?? [];

        $chart_of_accounts = $this->getBudgetPlan(
            coaId: collect($coa)->keys()->first(),
            year: (\Illuminate\Support\Carbon::now()->year),
            unit: (collect(collect($businessIdentityDefault->businessEntities ?? [])->first()->businessUnits ?? [])->first()->id ?? null),
            entity: ($businessIdentityDefault ? $businessIdentityDefault->id : null),
            site: (collect($businessIdentityDefault->businessEntities ?? [])->first()->id ?? null)
        );
        // ->selectRaw('concat(name, " ( ", gl_code," )") as display_name, id')
        // ->pluck('display_name',  'id');

        $budgetOwner = $this->dropdown->budgetOwner($businessId);

        $allLocation = (new CoreServices())->getEntitiesSitesUnitsDefault(session('business.id'));

        $entities = $allLocation['business_entities'];
        $entities_default = $allLocation['default_business_entities'];

        $sites = $allLocation['business_sites'];
        $sites_default = $allLocation['default_business_sites'];

        $units = $allLocation['business_units'];
        $units_default = $allLocation['default_business_units'];
        $vendor = Contact::suppliersDropdown($businessId);
        $employee = User::forDropdown($businessId, true, false, false, false, true);

        return compact(
            'chart_of_accounts',
            'months',
            'calendar_year',
            'coa',
            'businessUnits',
            'businessSites',
            'businessEntities',
            'financial_year_start',
            'financial_year',
            'categories',
            'invoiceTypes',
            'budgetTypes',
            'taxRates',
            'expanseCategories',
            'keyExpanseCategories',
            'ownExpenseCategories',
            'url',
            'coaSubs',
            'budgetOwner',
            'businessIdentityDefault',
            'entities',
            'entities_default',
            'sites',
            'sites_default',
            'units',
            'units_default',
            'vendor',
            'employee',
        );
    }

    public function plan(string $businessId): array
    {
        $roleId = collect(auth()->user()->roles)->map(function ($role) {
            return $role->id;
        })->first();

        $financial_year_start = Business::findOrFail(session('business.id'))->fy_start_month;
        $financial_year = !empty(request()->year) ? request()->year : BudgetService::getCurrentFinancialYear($financial_year_start);
        $months = (new BudgetService($financial_year_start, $financial_year))->getMonths();
        $calendar_year = get_calendar_year();
        $url = (object)[
            'monthly' => url("budget/owner?view=monthly&year=$financial_year"),
            'quarterly' => url("budget/owner?view=quarterly&year=$financial_year"),
            'semester' => url("budget/owner?view=semester&year=$financial_year"),
            'yearly' => url("budget/owner?view=yearly&year=$financial_year"),
        ];

        // Dropdown
        $categories = $this->dropdown->categories($businessId);
        $categoryId = auth()->user()->essentials_department_id;
        if (!in_array($roleId, [1, 4, 6]) && array_key_exists($categoryId, collect($categories)->toArray())) {
            $categories = [$categoryId => $categories[$categoryId]];
        }
        $expanseCategories = $this->dropdown->expanseCategories($businessId);
        $taxRates = $this->dropdown->taxRates($businessId);

        $businessEntities = $this->dropdown->businessEntities($businessId);
        $businessSites = $this->dropdown->businessSites($businessId);
        $businessUnits = $this->dropdown->businessUnits($businessId);

        $businessIdentityDefault = (new CoreServices())->getIdentityDefault(session('business.id'), $businessEntities, $businessSites, $businessUnits);
        $defaultEntity = $businessIdentityDefault ? $businessIdentityDefault->id : null;
        $defaultSite = collect($businessIdentityDefault->businessEntities ?? [])->first()->id ?? null;
        $businessUnits = BusinessUnits::where('business_sites_id', $defaultSite)->pluck('name', 'id');
        $businessSites = BusinessEntities::where('business_sites_id', $defaultEntity)->pluck('name', 'id');

        $year = (\Illuminate\Support\Carbon::now()->year);
        $defaultUnit = (collect(collect($businessIdentityDefault->businessEntities ?? [])->first()->businessUnits ?? [])->first()->id ?? null);
        $coa = (new CoreServices())->getChartOfAccount([
            'business_entities_id' => ($businessIdentityDefault ? $businessIdentityDefault->id : null),
            'business_sites_id' => (collect($businessIdentityDefault->businessEntities ?? [])->first()->id ?? null),
            'business_units_id' => null
        ])
            ->whereNotNull('gl_code')
            ->select(DB::raw("IF(id IS NULL OR id='', name, IF(gl_code IS NULL OR gl_code='', name, CONCAT(name, ' (', gl_code, ')'))) AS name, id, business_id"))
            ->orDoesntHave('coaHasLocations')
            ->whereNotNull('gl_code')
            ->pluck('name', 'id') ?? [];

        $coaSubs = CoaSub::query()
            ->where('coa_id', collect($coa)->keys()->first())
            ->where('business_entities_id', $defaultEntity)
            ->where('business_sites_id', $defaultSite)
            ->where('business_units_id', $defaultUnit)
            ->pluck('name', 'id') ?? [];


        $chart_of_accounts = $this->getBudgetPlan(
            coaId: collect($coa)->keys()->first(),
            year: (\Illuminate\Support\Carbon::now()->year),
            unit: (collect(collect($businessIdentityDefault->businessEntities ?? [])->first()->businessUnits ?? [])->first()->id ?? null),
            entity: ($businessIdentityDefault ? $businessIdentityDefault->id : null),
            site: (collect($businessIdentityDefault->businessEntities ?? [])->first()->id ?? null)
        );


        $isBudgetApprove = Budget::query()
            ->where('financial_year', $year)
            //            ->where('business_units_id', $defaultUnit)
            ->where('business_entities_id', $defaultEntity)
            ->where('business_sites_id', $defaultSite)
            ->whereHas('budgetDetails.budgetApprovalHistory')
            ->orderBy('financial_year')
            ->exists();

        $budgetPlans = Budget::query()
            ->where('financial_year', $year)
            //            ->where('business_units_id', $defaultUnit)
            ->where('business_entities_id', $defaultEntity)
            ->where('business_sites_id', $defaultSite)
            ->with([
                'budgetApproval',
                'budgetDetails',
                'budgetDetails.chartOfAccount:id,name,gl_code',
                'budgetDetails.chartOfAccountSub:id,name',
                'budgetDetails.businessLocation:id,name',
                'budgetDetails.businessSite:id,name',
                'budgetDetails.businessUnit:id,name',
            ])
            ->orderBy('financial_year')
            ->get();


        $budgetOwner = $this->dropdown->budgetOwner($businessId);


        return compact(
            'chart_of_accounts',
            'months',
            'calendar_year',
            'coa',
            'businessUnits',
            'businessSites',
            'businessEntities',
            'financial_year_start',
            'financial_year',
            'categories',
            'taxRates',
            'expanseCategories',
            'url',
            'budgetOwner',
            'businessIdentityDefault',
            'isBudgetApprove',
            'budgetPlans',
            'coaSubs'
        );
    }

    public function mapBudgetRequestToDataTableData($budgetRequest)
    {
        return collect($budgetRequest->budgetRequestDetails ?? [])
            ->map(function ($budgetRequestDetail) use ($budgetRequest) {
                if (blank($budgetRequestDetail->splitBills ?? null)) {
                    $transaction = collect($budgetRequest->transactions)
                        ->where('business_units_id', $budgetRequestDetail->business_units_id)
                        ->where('coa_id', $budgetRequestDetail->coa_id)
                        ->first();
                    $taxAmount = $transaction->tax_amount ?? 0;
                } else {
                    $taxAmount = collect($budgetRequest->transactions)
                        ->whereIn('business_units_id', $budgetRequestDetail->splitBills->pluck('business_units_id')->toArray())
                        ->sum('tax_amount');
                    $transaction = null;
                }


                $data = collect($budgetRequestDetail)->except(['split_bills'])->toArray();
                $data['business_units_from_id'] = optional($budgetRequest)->business_units_id;
                $data['category_name'] = $budgetRequest->category->name;
                $data['tax_amount'] = $taxAmount;
                $data['transaction_id'] = $transaction ? $transaction->id : null;
                $data['coa'] = $budgetRequestDetail->coa_id;
                $data['coa_name'] = $budgetRequestDetail->coa->name;
                $data['gl_code'] = $budgetRequestDetail->coa->gl_code;
                $data['coa_sub'] = $budgetRequestDetail->coa_sub_id;
                $data['coa_sub_name'] = optional($budgetRequestDetail->coaSub)->name ?? '-';
                $data['request_coa'] = optional($budgetRequestDetail->requestCoa)->id;
                $data['request_coa_name'] = optional($budgetRequestDetail->requestCoa)->name;
                $data['request_coa_sub'] = optional($budgetRequestDetail->requestCoaSub)->id;
                $data['request_coa_sub_name'] = optional($budgetRequestDetail->requestCoaSub)->name;
                $data['expense_name'] = optional($budgetRequest->expenseCategory)->name;
                $data['entity_name'] = optional($budgetRequest->businessLocation)->name;
                $data['site_name'] = optional($budgetRequest->businessSite)->name;
                $data['unit_from_name'] = optional($budgetRequest->businessUnit)->name;
                $data['unit_name'] = optional($budgetRequestDetail->businessUnit)->name;
                $data['budget_type_name'] = optional($budgetRequest->budgetTypes)->name;
                $data['desc'] = $budgetRequestDetail->note ?? '-';
                $data['invoice_number'] = $budgetRequest->invoice_number;
                $data['ftaName'] = optional($budgetRequest->ftaStatuses)->name ?? null;

                $data['split_units'] = collect($budgetRequestDetail->splitBills ?? [])
                    ->map(function ($splitBill) use ($budgetRequest, $budgetRequestDetail) {
                        $transaction = collect($budgetRequest->transactions)
                            ->where('business_units_id', $splitBill->business_units_id)
                            ->where('coa_id', $splitBill->coa_id)
                            ->first();
                        $taxAmount = $transaction->tax_amount ?? 0;

                        $data = collect($splitBill)->except(['split_bills'])->toArray();
                        $data['business_units_from_id'] = $splitBill->business_units_id;
                        $data['category_name'] = $budgetRequest->category->name;
                        $data['tax_amount'] = $taxAmount;
                        $data['transaction_id'] = $transaction ? $transaction->id : null;
                        $data['coa'] = $splitBill->coa_id;
                        $data['coa_name'] = $splitBill->coa->name;
                        $data['gl_code'] = $splitBill->coa->gl_code;
                        $data['coa_sub'] = $splitBill->coa_sub_id;
                        $data['coa_sub_name'] = optional($splitBill->coaSub)->name ?? '-';
                        $data['request_coa'] = $splitBill->request_coa_id;
                        $data['request_coa_name'] = $splitBill->request_coa;
                        $data['request_coa_sub'] = $splitBill->request_coa_sub_id;
                        $data['request_coa_sub_name'] = $splitBill->request_coa_sub;
                        $data['expense_name'] = optional($budgetRequest->expenseCategory)->name;
                        $data['entity_name'] = optional($budgetRequest->businessLocation)->name;
                        $data['site_name'] = optional($budgetRequest->businessSite)->name;
                        $data['unit_from_name'] = optional($budgetRequest->businessUnit)->name;
                        $data['unit_name'] = $splitBill->businessUnit->name;
                        $data['desc'] = $splitBill->note ?? '-';
                        $data['invoice_number'] = $budgetRequest->invoice_number;
                        $data['budget_type_name'] = $budgetRequest->budget_type;
                        return $data;
                    })->toArray();
                return $data;
            })->toArray();
    }

    public function showDetails($id): array
    {
        $query = BudgetRequests::query()
            ->where('id', $id)
            ->with([
                'budgetRequestDetails' => function ($query) {
                    $query->whereNull('parent_id')
                        ->with([
                            'coa:name,gl_code,id',
                            'coaSub:name,id',
                            'requestCoa:name,gl_code,id',
                            'requestCoaSub:name,id',
                            'splitBills',
                            'splitBills.coa:name,gl_code,id',
                            'splitBills.coaSub:name,id',
                            'splitBills.businessUnit:name,id,share_rate'
                        ]);
                },
                'budgetRequestDetails.businessUnit:name,id,share_rate',
                'category:id,name',
                'codeOfAccount:name,gl_code,id',
                'createdBy:first_name,last_name,id',
                'businessLocation:id,name',
                // 'contact',
                'contact' => function ($query) {
                    $query->with('taxRate:id,business_id,name,tax_object_desc,amount,amount_non_npwp');
                },
                'userContact:id,first_name,last_name,email,bank_details',
                'businessSite:id,name',
                'businessUnit:name,id,share_rate',
                'expenseCategory:name,id',
                'ftaStatuses',
                'taxRate',
                'budgetTypes',
                'invoiceTypes',
                'transactions:id,total_before_tax,wht_tax_amount,wht_percentage,business_units_id,coa_id,tax_amount,final_total,ref_no,business_units_id,is_custom_wht_tax_amount',
                'transactions.businessUnit:id,name',
                'expenseCategory',
                'transactions.transactionPayments',
                'budgetApprovals',
                'budgetApproval',
                'budgetApproval.budgetApprovalHistories' => function ($query) {
                    return $query->withTrashed()->with('userApproval:id,first_name,last_name,username,email');
                },
            ])
            ->withSum('transactions', 'total_before_tax')
            ->withSum('transactions', 'wht_tax_amount')
            ->first();

        $owner = null;
        $budgetApprovalHistories = $query->budgetApproval->budgetApprovalHistories;
        foreach ($budgetApprovalHistories as $history) {
            $owner = [
                'name' => optional($history->userApproval)->first_name . ' ' . optional($history->userApproval)->last_name,
                'created_at' => $history->created_at
            ];
        }

        $userContact = null;
        if ($query->budget_type == '2' && !empty($query->userContact)) {
            $userContact = [
                'id' => optional($query->userContact)->id,
                'name' => optional($query->userContact)->first_name . ' ' . optional($query->userContact)->last_name,
                'bank_details' => optional($query->userContact)->bank_details
            ] ?? null;
            $userContact['bank_details'] = $userContact['bank_details'] ? json_decode($userContact['bank_details']) : null;
            $taxRateUser = TaxRate::where('id', optional($userContact['bank_details'])->tax_rate_id)
                ->select('id', 'name', 'tax_object_desc', 'tax_object_code', 'amount', 'amount_non_npwp', 'coa_id')
                ->first() ?? null;
            $userContact['tax_rate']  = $taxRateUser;
        }


        $dataTable = $this->mapBudgetRequestToDataTableData($query);
        $budgetApprovalStatus = BudgetApprovalStatus::query()->get();

        $invoiceTypes = $this->dropdown->invoiceType();

        $approvedByCreator = $query->budgetApprovals->where('approval_by_budget_creator', ApprovalStatusEnum::APPROVED)->count() ?? 0;
        $approvedByOwner = $query->budgetApprovals->where('approval_by_budget_owner', ApprovalStatusEnum::APPROVED)->count() ?? 0;

        $paymentTypes = (new TransactionUtil())->payment_types(false, true);
        $shareRate = [];
        \Log::info('VAT ?? : ' . $query->taxRate);
        return compact('query', 'dataTable', 'shareRate', 'paymentTypes', 'budgetApprovalStatus', 'owner', 'userContact', 'invoiceTypes', 'approvedByCreator', 'approvedByOwner');
    }

    public function calculateShares(array $percentages, int $amount,): array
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
            $share = ($normalizedPercentage / 100) * $amount;
            $shares[$friend] = $share;
        }

        return $this->adjustCalculateShares($shares, $amount);
    }

    function adjustCalculateShares($array, $targetSum)
    {
        // Check if the input array is empty
        if (empty($array)) {
            return [];
        }

        // Step 1: Calculate the sum of the array
        $sum = array_sum($array);
        // Handle the case where the sum of the array is zero
        if ($sum == 0) {
            // If the sum is zero, distribute the target sum equally among elements
            $numElements = count($array);
            $adjustedValue = $targetSum / $numElements;
            return array_fill(0, $numElements, $adjustedValue);
        }

        // Step 2: Adjust the array elements if the sum is not equal to the target sum
        if ($sum != $targetSum) {
            // Calculate the ratio to distribute the difference
            $difference = $targetSum - $sum;
            $ratio = $difference / $sum;

            // Adjust each element proportionally
            foreach ($array as &$element) {
                $element += $element * $ratio;
            }
        }

        // Step 3: Round the elements of the array to the nearest integer
        $array = array_map('round', $array);

        // Step 4: Check if the sum is equal to the target sum after rounding
        $sum = array_sum($array);

        // Step 5: Distribute remaining difference if the sum is still not equal to the target sum
        if ($sum != $targetSum) {
            $remaining_difference = $targetSum - $sum;
            // Distribute remaining difference to the first element of the array
            $array[0] += $remaining_difference;
        }

        return $array;
    }

    public function getReportUsedBudgetMonthly($year, $site, $entity, $unit, $coaId, $month = null)
    {
        $query = Transaction::query()
            ->whereHas('budgetRequest', function ($query) use ($month, $year, $site, $entity, $unit, $coaId) {
                $query->where('coa', $coaId)
                    ->where('business_units_id', $unit)
                    ->where('business_entities_id', $entity)
                    ->where('business_sites_id', $site)
                    ->whereYear('created_at', $year)
                    ->whereHas('budgetApprovals', function ($query) {
                        $query
                            ->where('approval_by_budget_controller', ApprovalStatusEnum::APPROVED)
                            ->where('approval_by_budget_owner', ApprovalStatusEnum::APPROVED)
                            ->where('approval_by_budget_creator', ApprovalStatusEnum::APPROVED);
                    })
                    ->when($month, function ($query) use ($month) {
                        $query->whereMonth('created_at', $month);
                    });
            })
            ->select([
                DB::raw("(SELECT MONTH(created_at) FROM budget_requests WHERE budget_no = transactions.ref_no LIMIT 1) as budget_date"),
                DB::raw("SUM(final_total) as total_amount"),
            ])
            ->groupBy(DB::raw("budget_date"));

        if ($month ?? false) {
            $query = $query->first();
        } else {
            $query = $query->get();
        }


        return $query;
    }

    public function getBudgetPlan($coaId, $year, $unit, $entity, $site)
    {
        return ChartOfAccount::forBusiness()
            //            ->withBudgetPlan(
            //                year: $year,
            //                unit: $unit,
            //                entity: $entity,
            //                site: $site
            //            )
            ->with([
                'budgetPlan' => function ($query) use ($site, $entity, $unit, $year) {
                    $query->where('financial_year', $year)
                        ->where('business_units_id', $unit)
                        ->where('business_entities_id', $entity)
                        ->where('business_sites_id', $site);
                },
                'budgetPlan.budgetApproval'
            ])
            ->where('active', 1)
            ->where('id', $coaId)
            ->first();
    }

    public function checkBudgetNeedApprove($coaId, $year, $unit, $entity, $site)
    {
        return ChartOfAccount::forBusiness()
            ->withBudgetPlan(
                year: $year,
                unit: $unit,
                entity: $entity,
                site: $site
            )
            ->whereHas('budgetPlan.budgetDetails.budgetApprovalHistory')
            ->where('active', 1)
            ->where('id', $coaId)
            ->first();
    }

    public function getReportBudgetPlan($coaId, $year, $unit, $entity, $site, $reportRange)
    {
        $query = $this->getBudgetPlan($coaId, $year, $unit, $entity, $site);
        Carbon::setLocale('id');
        $reportUsedBudgetMonthly = $this->getReportUsedBudgetMonthly($year, $site, $entity, $unit, $coaId);
        $budgetApprovalHistory = BudgetApprovalHistory::query()
            ->where('budget_approval_id', $query->budgetPlan->budgetApproval->id ?? null)
            ->orderBy('created_at', 'DESC')
            ->first();

        $reports = $this->calculateReportBudget($year, $query, $reportUsedBudgetMonthly, $budgetApprovalHistory);
        return $reports[$reportRange];

        // Distribute quarterly amounts across months
        //        for ($quarter = 1; $quarter <= 4; $quarter++) {
        //            $quarterlyAmount = $quarterlyAmounts[$quarter];
        //            $monthlyAmount = floor($quarterlyAmount / 3);
        //
        //            // Distribute the monthly amount across the corresponding months
        //            for ($month = ($quarter - 1) * 3 + 1; $month <= $quarter * 3; $month++) {
        //                $payload["month_$month"] += $monthlyAmount;
        //            }
        //
        //            // Distribute the remaining amount evenly across the months
        //            $remainingAmount = $quarterlyAmount % 3;
        //            for ($i = 1; $i <= $remainingAmount; $i++) {
        //                $payload["month_" . (($quarter - 1) * 3 + $i)] += 1;
        //            }
        //        }


    }

    public function calculateReportBudget($year, $query, $reportUsedBudgetMonthly, $budgetApprovalHistory): array
    {
        $payloadHistoryData = $budgetApprovalHistory ? $budgetApprovalHistory->data : null;
        $arrayData = [
            'monthly' => $this->calculatedUsedBudgetPlan('monthly', $year, $query, $reportUsedBudgetMonthly, $budgetApprovalHistory),
            'quarterly' => $this->calculatedUsedBudgetPlan('quarterly', $year, $query, $reportUsedBudgetMonthly, $budgetApprovalHistory),
            'semester' => $this->calculatedUsedBudgetPlan('semester', $year, $query, $reportUsedBudgetMonthly, $budgetApprovalHistory),
            'yearly' => $this->calculatedUsedBudgetPlan('yearly', $year, $query, $reportUsedBudgetMonthly, $budgetApprovalHistory),
        ];

        $monthlyData = collect($arrayData["monthly"]);

        // Use Laravel collection to group monthly data by quarter
        $groupedData = $monthlyData->groupBy(function ($item) {
            $number = filter_var($item['period'], FILTER_SANITIZE_NUMBER_INT);
            return ceil($number / 3);
        });

        // Sum the used_amount for each quarter
        $quarterlySum = $groupedData->map(function ($quarterData, $key) {
            return ["quarter_$key" => $quarterData->where('balance', '<', 0)->sum('balance')];
        })->collapse();

        $quarterlyData = collect($arrayData["quarterly"])->map(function ($q) use ($payloadHistoryData, $quarterlySum) {
            $valueUsed = abs($quarterlySum[$q['period']]);
            $amount = $q['amount'];
            $q['used_amount'] = $valueUsed;
            $q['balance'] = $amount - $valueUsed;
            return $q;
        });

        if ($payloadHistoryData ?? false) {
            $quarterlySumApproval = $groupedData->map(function ($quarterData, $key) {
                return ["quarter_$key" => $quarterData->where('approval_balance', '<', 0)->sum('balance')];
            })->collapse();

            $quarterlyData = collect($quarterlyData)->map(function ($q) use ($quarterlySumApproval) {
                $valueUsed = abs($quarterlySumApproval[$q['period']]);
                $amount = $q['approval_amount'];
                $q['approval_used_amount'] = $valueUsed;
                $q['approval_balance'] = $amount ? ($amount - $valueUsed) : 0;
                return $q;
            });
        }


        $groupedQuarterlyData = $quarterlyData
            ->groupBy(function ($item) {
                return ceil(substr($item['period'], -1) / 2);
            });

        // Sum the used_amount for each semester
        $semesterSum = $groupedQuarterlyData->map(function ($semesterData, $key) {
            return ["semester_$key" => $semesterData->where('balance', '<', 0)->sum('balance')];
        })->collapse();

        $semesterData = collect($arrayData["semester"])->map(function ($q) use ($semesterSum) {
            $valueUsed = abs($semesterSum[$q['period']]);
            $amount = $q['amount'];
            $q['used_amount'] = $valueUsed;
            $q['balance'] = $amount - $valueUsed;
            return $q;
        });


        if ($payloadHistoryData ?? false) {
            $semesterSumApproval = $groupedData->map(function ($semesterData, $key) {
                return ["semester_$key" => $semesterData->where('approval_balance', '<', 0)->sum('approval_balance')];
            })->collapse();

            $semesterData = collect($semesterData)->map(function ($q) use ($semesterSumApproval) {
                $valueUsed = abs($semesterSumApproval[$q['period']]);
                $amount = $q['approval_amount'];
                $q['approval_used_amount'] = $valueUsed;
                $q['approval_balance'] = $amount ? ($amount - $valueUsed) : 0;
                return $q;
            });
        }


        $yearData = collect($arrayData["yearly"])->map(function ($q) use ($semesterData) {
            $valueUsed = abs(collect($semesterData)
                ->where('balance', '<', 0)
                ->sum('balance'));
            $amount = $q['amount'];
            $q['used_amount'] = $valueUsed;
            $q['balance'] = $amount - $valueUsed;
            return $q;
        });

        if ($payloadHistoryData ?? false) {
            $yearData = collect($yearData)->map(function ($q) use ($semesterData) {
                $valueUsed = abs(collect($semesterData)
                    ->where('approval_balance', '<', 0)
                    ->sum('approval_balance'));
                $amount = $q['approval_amount'];
                $q['approval_used_amount'] = $valueUsed;
                $q['approval_balance'] = $amount ? ($amount - $valueUsed) : 0;
                return $q;
            });
        }

        $arrayData['yearly'] = $yearData->toArray();
        $arrayData['semester'] = $semesterData->toArray();
        $arrayData['quarterly'] = $quarterlyData->toArray();

        return $arrayData;
    }

    public function calculatedUsedBudgetPlan($reportRange, $year, $query, $reportUsedBudgetMonthly, $budgetApprovalHistory)
    {
        // Set default amount
        $yearlyAmount = ['yearly' => $query->budgetPlan->yearly ?? 0];
        $quarterlyAmounts = [
            "quarter_1" => $query->budgetPlan->quarter_1 ?? 0,
            "quarter_2" => $query->budgetPlan->quarter_2 ?? 0,
            "quarter_3" => $query->budgetPlan->quarter_3 ?? 0,
            "quarter_4" => $query->budgetPlan->quarter_4 ?? 0,
        ];

        $semesterAmounts = [
            "semester_1" => $query->budgetPlan->semester_1 ?? 0,
            "semester_2" => $query->budgetPlan->semester_2 ?? 0,
        ];

        $monthlyAmounts = [];
        for ($i = 1; $i <= 12; $i++) {
            $column = "month_$i";
            $monthlyAmounts["month_$i"] = $query->budgetPlan->$column ?? 0;
        }

        if (($reportRange ?? false) == 'monthly') {
            $reports = collect($monthlyAmounts)
                ->map(function ($data, $key) use ($budgetApprovalHistory, $reportUsedBudgetMonthly, $query) {
                    $monthNumber = filter_var($key, FILTER_SANITIZE_NUMBER_INT);
                    $monthName = Carbon::now()->setMonth($monthNumber)->getTranslatedMonthName();
                    $usedBudget = collect($reportUsedBudgetMonthly ?? [])->where('budget_date', $monthNumber)->first();
                    $approvalAmount = $budgetApprovalHistory?->data->$key;
                    $approvalBalance = $approvalAmount ? ($approvalAmount - ($usedBudget ? $usedBudget->total_amount : 0)) : null;
                    return [
                        'name' => $monthName,
                        'amount' => $data,
                        'period' => $key,
                        'approval_amount' => $approvalAmount,
                        'approval_balance' => $approvalBalance,
                        'approval_used_amount' => $usedBudget ? $usedBudget->total_amount : 0,
                        'used_amount' => $usedBudget ? $usedBudget->total_amount : 0,
                        'balance' => $data - ($usedBudget ? $usedBudget->total_amount : 0),
                        'id' => $query->id
                    ];
                })->values();

            return $reports;
        }
        if (($reportRange ?? false) == 'yearly') {
            $sumTotalUsedBudget = collect($reportUsedBudgetMonthly ?? [])->sum('total_amount');
            $reports = [
                [
                    'name' => $year,
                    'amount' => $query->budgetPlan->yearly,
                    'period' => 'yearly',
                    'approval_amount' => $budgetApprovalHistory?->data->yearly,
                    'id' => $query->id,
                    'used_amount' => 0,
                    'balance' => 0,
                ]
            ];

            return $reports;
        }
        if (($reportRange ?? false) == 'semester') {

            $mountlyReports = collect($semesterAmounts)
                ->map(function ($data, $key) use ($budgetApprovalHistory, $query) {
                    $semesterNumber = filter_var($key, FILTER_SANITIZE_NUMBER_INT);
                    return [
                        'name' => 'Semester ' . $semesterNumber,
                        'amount' => $data,
                        'period' => $key,
                        'approval_amount' => $budgetApprovalHistory?->data->$key,
                        'used_amount' => 0,
                        'balance' => 0,
                        'id' => $query->id
                    ];
                })->values();

            return $mountlyReports;
        }
        if (($reportRange ?? false) == 'quarterly') {
            $quarterKeys = [
                1 => [1, 2, 3],
                2 => [4, 5, 6],
                3 => [7, 8, 9],
                4 => [10, 11, 12],
            ];


            $reports = collect($quarterlyAmounts)
                ->map(function ($data, $key) use ($budgetApprovalHistory, $quarterKeys, $query) {
                    $quarterNumber = filter_var($key, FILTER_SANITIZE_NUMBER_INT);
                    return [
                        'name' => 'Quarter ' . $quarterNumber,
                        'amount' => $data,
                        'period' => $key,
                        'approval_amount' => $budgetApprovalHistory?->data->$key,
                        'used_amount' => 0,
                        'balance' => 0,
                        'id' => $query->id
                    ];
                })->values();

            return $reports;
        }
    }
}
