<?php

namespace Modules\Budgeting\Services\BudgetingServices\Services;

use App\BudgetType;
use App\BusinessEntities;
use App\BusinessUnits;
use App\InvoiceType;
use App\User;
use Illuminate\Support\Collection;
use Modules\Accounting\Entities\BusinessLocation;
use Modules\Accounting\Entities\Category;
use Modules\Accounting\Entities\ChartOfAccount;
use Modules\Accounting\Entities\ExpenseCategory;
use Modules\Accounting\Entities\TaxRate;
use Modules\Budgeting\Entities\BudgetApprovalStatus;

class BudgetDropdownService
{
    public function businessEntities(string $businessId): Collection|array
    {
        return BusinessLocation::forDropdown($businessId) ?? [];
    }

    public function businessSites(string $businessId): Collection|array
    {
        return BusinessEntities::forDropdown(business_id: $businessId, check_permission: true) ?? [];
    }

    public function businessUnits(string $businessId): Collection|array
    {
        return BusinessUnits::forDropdown(business_id: $businessId, check_permission: true) ?? [];
    }

    public function coa(string $businessId): Collection|array
    {

        return ChartOfAccount::forDropdown($businessId) ?? [];
    }

    public function budgetOwner(string $businessId): Collection|array
    {

        return User::forDropdown($businessId, false) ?? [];
    }

    public function categories(string $businessId): Collection|array
    {
        return Category::forDropdown($businessId, 'hrm_department') ?? [];
    }


    public function expanseCategories(string $businessId): Collection|array
    {
        return ExpenseCategory::forDropdown($businessId) ?? [];
    }

    public function expanseByCategoryId(string $businessId, string $categoryId)
    {
        return ExpenseCategory::forDropDownByCategoryId($businessId, $categoryId);
    }

    public function taxRates(string $businessId): Collection|array
    {

        return TaxRate::forDropdown($businessId) ?? [];
    }

    public function budgetApprovalStatus(string $businessId): Collection|array
    {

        return BudgetApprovalStatus::fordropdown($businessId);
    }

    public function invoiceType(): Collection|array
    {
        return InvoiceType::dropdown();
    }

    public function budgetType(): Collection|array
    {
        return BudgetType::dropdown();
    }
}
