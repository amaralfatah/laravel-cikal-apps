<?php

namespace Modules\Budgeting\Services\BudgetingServices;

use App\Business;
use App\Utils\TransactionUtil;
use Modules\Accounting\Entities\ChartOfAccount;
use Modules\Budgeting\Entities\BudgetApprovalStatus;
use Modules\Budgeting\Entities\BudgetRequests;
use Modules\Budgeting\Services\BudgetingServices\Services\BudgetDataTableService;
use Modules\Budgeting\Services\BudgetingServices\Services\BudgetDropdownService;
use Modules\Budgeting\Services\BudgetingServices\Services\BudgetModalService;
use Modules\Budgeting\Services\BudgetService;

class BudgetViewDataService
{

    public BudgetDropdownService  $dropdown;
    public BudgetDataTableService $table;

    public function __construct()
    {
        $this->dropdown = (new BudgetDropdownService());
        $this->table = (new BudgetDataTableService());
    }

    public function owner(string $businessId):array
    {
        $financial_year_start = Business::findOrFail(session('business.id'))->fy_start_month;
        $chart_of_accounts = ChartOfAccount::forBusiness()->with('budget')->where('active', 1)->get();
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
        $coa = $this->dropdown->coa($businessId);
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
            'budgetOwner'
        );
    }

    public function showDetails($id):array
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

        $paymentTypes = (new TransactionUtil())->payment_types ( false, true );
        $shareRate = [];

        return compact('query', 'shareRate', 'paymentTypes', 'budgetApprovalStatus');

    }

    public function calculateShares(array $percentages, int $amount, ): array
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

}