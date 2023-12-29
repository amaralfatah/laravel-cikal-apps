<?php

namespace Modules\Budgeting\Services\BudgetingServices;

use App\Business;
use App\BusinessLocation;
use App\Enums\ApprovalStatusEnum;
use App\Services\CoreServices;
use App\Utils\TransactionUtil;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Modules\Accounting\Entities\ChartOfAccount;
use Modules\Accounting\Entities\Transaction;
use Modules\Budgeting\Entities\BudgetApprovalStatus;
use Modules\Budgeting\Entities\BudgetRequests;
use Modules\Budgeting\Services\BudgetingServices\Services\BudgetDataTableService;
use Modules\Budgeting\Services\BudgetingServices\Services\BudgetDropdownService;
use Modules\Budgeting\Services\BudgetingServices\Services\BudgetModalService;
use Modules\Budgeting\Services\BudgetService;

class BudgetViewDataService
{

    public BudgetDropdownService $dropdown;
    public BudgetDataTableService $table;

    public function __construct()
    {
        $this->dropdown = (new BudgetDropdownService());
        $this->table = (new BudgetDataTableService());
    }

    public function owner(string $businessId): array
    {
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
        $taxRates = $this->dropdown->taxRates($businessId);
        $businessEntities = $this->dropdown->businessEntities($businessId);
        $businessSites = $this->dropdown->businessSites($businessId);
        $businessUnits = $this->dropdown->businessUnits($businessId);
        $businessIdentityDefault = (new CoreServices())->getIdentityDefault(session('business.id'),$businessEntities, $businessSites, $businessUnits );
        $coa = $this->dropdown->coa($businessId);
        $chart_of_accounts = $this->getBudgetPlan(
            coaId: collect($coa)->keys()->first(),
            year: (\Illuminate\Support\Carbon::now()->year),
            unit: (collect(collect($businessIdentityDefault->businessEntities ?? [])->first()->businessUnits ?? [])->first()->id ?? null),
            entity: ($businessIdentityDefault ? $businessIdentityDefault->id : null),
            site: (collect($businessIdentityDefault->businessEntities ?? [])->first()->id ?? null)
        );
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
            'businessIdentityDefault'
        );
    }

    public function showDetails($id): array
    {
        $query = BudgetRequests::query()->where('id', $id)
            ->with([
                'category:id,name',
                'codeOfAccount:name,id',
                'createdBy:first_name,last_name,id',
                'businessLocation:id,name',
                'contact',
                'businessSite:id,name',
                'businessUnit:name,id',
                'expenseCategory:name,id',
                'taxRate',
                'transactions:id,total_before_tax,tax_amount,final_total,ref_no,business_units_id',
                'transactions.businessUnit:id,name',
                'expenseCategory',
                'transactions.transactionPayments',
                'budgetApproval',
                'budgetApproval.budgetApprovalHistories' => function ($query) {
                    return $query->withTrashed();
                },
            ])
            ->first();
        $budgetApprovalStatus = BudgetApprovalStatus::query()->get();

        $paymentTypes = (new TransactionUtil())->payment_types(false, true);
        $shareRate = [];

        return compact('query', 'shareRate', 'paymentTypes', 'budgetApprovalStatus');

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

        return $shares;
    }

    public function getReportUsedBudgetMonthly($year, $site, $entity, $unit, $coaId, $month = null){
        $query =  Transaction::query()
            ->whereHas('budgetRequest', function ($query) use ($month, $year, $site, $entity, $unit, $coaId) {
                $query->where('coa', $coaId)
                    ->where('business_units_id', $unit)
                    ->where('business_entities_id', $entity)
                    ->where('business_sites_id', $site)
                    ->whereYear('created_at', $year)
                    ->whereHas('approval', function($query){
                        $query
                            ->where('approval_by_budget_controller', ApprovalStatusEnum::APPROVED)
                            ->where('approval_by_budget_owner', ApprovalStatusEnum::APPROVED)
                            ->where('approval_by_budget_creator', ApprovalStatusEnum::APPROVED);
                    })
                    ->when($month, function($query) use ($month) {
                       $query->whereMonth('created_at', $month) ;
                    });
            })
            ->select([
                DB::raw("(SELECT MONTH(created_at) FROM budget_requests WHERE budget_no = transactions.ref_no LIMIT 1) as budget_date"),
                DB::raw("SUM(final_total) as total_amount"),
            ])
            ->groupBy(DB::raw("budget_date"));

        if($month ?? false){
            $query = $query->first();
        } else{
            $query = $query->get();
        }


        return $query;
    }

    public function getBudgetPlan($coaId, $year, $unit, $entity, $site)
    {
        return ChartOfAccount::forBusiness()
            ->withBudgetPlan(
                year: $year,
                unit: $unit,
                entity: $entity,
                site: $site
            )
            ->with(['budgetPlan.budgetApproval'])
            ->where('active', 1)
            ->where('id', $coaId)
            ->first();
    }
    public function getReportBudgetPlan($coaId, $year, $unit, $entity, $site, $reportRange)
    {
        $query = $this->getBudgetPlan($coaId, $year, $unit, $entity, $site);
        // Set default amount

        $quarterlyAmounts = [
            "quarter_1" => $query->budgetPlan->quarter_1 ?? 0,
            "quarter_2" => $query->budgetPlan->quarter_2 ?? 0,
            "quarter_3" => $query->budgetPlan->quarter_3 ?? 0,
            "quarter_4" => $query->budgetPlan->quarter_4 ?? 0,
        ];

        $semesterAmounts = [
            "semester_1" => $query->budgetPlan->semester_1??0,
            "semester_2" => $query->budgetPlan->semester_2??0,
        ];

        $monthlyAmounts = [];
        for ($i = 1; $i <= 12; $i++) {
            $column = "month_$i";
            $monthlyAmounts["month_$i"] = $query->budgetPlan->$column?? 0;
        }

        $yearlyAmount = ['yearly' => $query->budgetPlan->yearly ?? 0];

        Carbon::setLocale('id');
        $reportUsedBudgetMonthly = $this->getReportUsedBudgetMonthly($year, $site, $entity, $unit, $coaId);
        if (($reportRange ?? false) == 'monthly') {
            $reports = collect($monthlyAmounts)
                ->map(function ($data, $key) use ($reportUsedBudgetMonthly, $query) {
                    $monthNumber = filter_var($key, FILTER_SANITIZE_NUMBER_INT);
                    $monthName = Carbon::now()->setMonth($monthNumber)->getTranslatedMonthName();
                    $usedBudget = collect($reportUsedBudgetMonthly ?? [])->where('budget_date', $monthNumber)->first();
                    return [
                        'name' => $monthName,
                        'amount' => $data,
                        'period' => $key,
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
                    'id' => $query->id,
                    'used_amount' => $sumTotalUsedBudget ?? 0,
                    'balance' => $query->budgetPlan->yearly - $sumTotalUsedBudget,
                ]
            ];

            return $reports;
        }
        if (($reportRange ?? false) == 'semester') {

            $mountlyReports = collect($semesterAmounts)
                ->map(function ($data, $key) use ($query) {
                    $semesterNumber = filter_var($key, FILTER_SANITIZE_NUMBER_INT);
                    $usedBudget = collect($reportUsedBudgetMonthly ?? [])
                        ->whereIn('budget_date', ($semesterNumber == 1) ? [1, 2, 3, 4, 5, 6] : [7, 8, 9, 10, 11, 12])
                        ->sum('total_amount');
                    return [
                        'name' => 'Semester ' . $semesterNumber,
                        'amount' => $data,
                        'period' => $key,
                        'used_amount' => $usedBudget,
                        'balance' => $data - $usedBudget,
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
                ->map(function ($data, $key) use ($quarterKeys, $query) {
                    $quarterNumber = filter_var($key, FILTER_SANITIZE_NUMBER_INT);
                    $usedBudget = collect($reportUsedBudgetMonthly ?? [])
                        ->whereIn('budget_date', $quarterNumber)
                        ->sum('total_amount');
                    return [
                        'name' => 'Quarter ' . $quarterNumber,
                        'amount' => $data,
                        'period' =>  $key,
                        'used_amount' => $usedBudget,
                        'balance' => $data - $usedBudget,
                        'id' => $query->id
                    ];
                })->values();

            return $reports;
        }
    }

}