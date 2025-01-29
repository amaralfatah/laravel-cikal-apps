<?php

namespace Modules\Accounting\Entities;

use App\BudgetApprovalHistory;
use App\BusinessEntities;
use App\BusinessUnits;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Collection;
use Modules\Accounting\Entities\Currency;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Support\Facades\DB;
use Modules\Budgeting\Entities\BudgetRequests;

class ChartOfAccount extends Model
{
    use SoftDeletes;

    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = "chart_of_accounts";

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'reconcile_opening_balance',
        'name',
        'business_id',
        'gl_code',
        'accounting_code',
        'account_type',
        'parent_id',
        'group',
        'account_subtype_id',
        'account_detail_type_id',
        'allow_manual',
        'active',
        'notes',
        'currency_id',
        'entity_type',
        'depreciation_period',
        // 'payment_type_id',
        // 'opening_balance',
    ];

    /**
     * The attributes that should be mutated to dates.
     *
     * @var array<int, string>
     */
    protected $appends = [
        'name_with_subtype',
        'name_with_accounting_code',
        'name_with_gl_code',
        'current_balance',
        'last_opening_balance',
        'last_reconcile_transaction_id'
    ];

    /**
     * Get all of the journal entries for the chart of account.
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function journal_entries(): HasMany
    {
        return $this->hasMany(JournalEntry::class);
    }

    /**
     * Get all of the not reversed journal entries for the chart of account.
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function journal_entries_not_reversed()
    {
        return $this->journal_entries()->notReversed();
    }

    /**
     * Get the budget that owns the chart of account.
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasOne
     */
    public function budget(): HasOne
    {
        $default_budget = [
            'quarterly' => array_fill(0, 4, 0),
            'yearly' => 0,
            'semester' => array_fill(0, 2, 0)
        ];

        for ($i = 1; $i <= 12; $i++) {
            $default_budget["month_$i"] = 0;
        }

        return $this->hasOne(Budget::class, 'chart_of_account_id', 'id')
            ->where('financial_year', request()->year)
            ->withDefault($default_budget);
    }

    public function budgetApprovalHistories(): HasMany
    {
        return $this->hasMany(BudgetApprovalHistory::class, 'coa_id', 'id');
    }

    /**
     * Get the budget plan that owns the chart of account.
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasOne
     */
    public function budgetPlan(): HasOne
    {
        $default_budget = [
            'quarterly' => array_fill(0, 4, 0),
            'yearly' => 0,
            'semester' => array_fill(0, 2, 0)
        ];

        for ($i = 1; $i <= 12; $i++) {
            $default_budget["month_$i"] = 0;
        }

        return $this->hasOne(Budget::class, 'chart_of_account_id', 'id')->withDefault($default_budget);
    }

    /**
     * Scope a query to only include with budget plan.
     *
     * @param  \Illuminate\Database\Eloquent\Builder  $builder
     * @param  int  $year
     * @param  string  $unit
     * @param  string  $entity
     * @param  string  $site
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeWithBudgetPlan(Builder $builder, int $year, string $unit, string $entity, string $site)
    {
        return $builder->with([
            'budgetPlan' => function ($query) use ($site, $entity, $unit, $year) {
                $query->where('financial_year', $year)
                    ->where('business_units_id', $unit)
                    ->where('business_entities_id', $entity)
                    ->where('business_sites_id', $site);
            }
        ]);
    }

    /**
     * Scope a query to only include coa with budget.
     *
     * @param  \Illuminate\Database\Eloquent\Builder  $builder
     * @param  int  $year
     * @param  string  $unit
     * @param  string  $entity
     * @param  string  $site
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeIsBudgetExist(Builder $builder, int $year, string $unit, string $entity, string $site)
    {
        return $builder->whereHas(
            'budgetPlan',
            function ($query) use ($site, $entity, $unit, $year) {
                $query
                    ->where('financial_year', $year)
                    ->where('business_units_id', $unit)
                    ->where('business_entities_id', $entity)
                    ->where('business_sites_id', $site);
            }
        );
    }

    /**
     * Get the budget semester that owns the chart of account.
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasOne
     */
    public function budgetSemester(): HasOne
    {
        $default_budget = [
            'semester' => array_fill(0, 2, 0), // Two semesters
        ];

        for ($semester = 1; $semester <= 2; $semester++) {
            $monthRange = ($semester == 1) ? range(1, 6) : range(7, 12);

            foreach ($monthRange as $month) {
                $default_budget["semester_$semester"]["month_$month"] = 0;
            }
        }

        return $this->hasOne(Budget::class)
            ->where('financial_year', request()->year)
            ->withDefault($default_budget);
    }

    public function businessLocation(): BelongsTo
    {
        return $this->belongsTo(\App\BusinessLocation::class, 'business_id', 'id');
    }


    /**
     * Get the entities that owns the chart of account.
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function entities(): BelongsTo
    {
        return $this->belongsTo(\App\BusinessLocation::class, 'business_entities_id');
    }

    /**
     * Get the sites that owns the chart of account.
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function sites(): BelongsTo
    {
        return $this->belongsTo(BusinessEntities::class, 'business_sites_id');
    }

    /**
     * Get the units that owns the chart of account.
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function units(): BelongsTo
    {
        return $this->belongsTo(BusinessUnits::class, 'business_units_id');
    }

    /**
     * Get the amount attribute.
     *
     * @return int
     */
    public function getAmountAttribute()
    {
        return optional($this->expensesBudget)->amount ?? 0;
    }

    /**
     * Get the years of amount attribute.
     *
     * @return int
     */
    public function getYearsAmountAttribute()
    {
        return optional($this->expensesBudgetYearly)->amount ?? 0;
    }

    /**
     * Get the payment type that owns the chart of account.
     *
     * @return int
     */
    public function getMonthAmountAttribute()
    {
        return optional($this->expensesBudgetMonthly)->amount ?? 0;
    }

    /**
     * Get the budget request that owns the chart of account.
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasOne
     */
    public function expensesBudget(): HasOne
    {
        return $this->hasOne(BudgetRequests::class, 'coa', 'id');
    }

    /**
     * Get the budget request that owns the chart of account.
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasOne
     */
    public function expensesBudgetYearly(): HasOne
    {
        return $this->hasOne(BudgetRequests::class, 'coa', 'id')
            ->whereYear('created_at', now()->year ? request()->year : request()->financial_year);
    }

    /**
     * Get the budget request that owns the chart of account.
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasOne
     */
    public function expensesBudgetMonthly(): HasOne
    {
        return $this->hasOne(BudgetRequests::class, 'coa', 'id')
            ->whereHas('transactions', function ($query) {
                $query->whereMonth('transaction_date', now()->month);
            });
    }

    /**
     * Get the currency that owns the chart of account.
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function currency(): BelongsTo
    {
        return $this->belongsTo(Currency::class)->withDefault();
    }

    /**
     * Get the current balance attribute.
     *
     * @return int
     */
    public function getCurrentBalanceAttribute()
    {
        return $this->journal_entries_not_reversed->sum('credit') - $this->journal_entries_not_reversed->sum('debit');
    }

    /**
     * Get the account subtype of the chart of account.
     * @note: created this snake case version of accountSubtype because of some modules that use it.
     * 
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function account_subtype()
    {
        return $this->belongsTo(AccountSubtype::class, 'account_subtype_id');
    }

    /**
     * Get the account subtype of the chart of account.
     * 
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function accountSubtype()
    {
        return $this->belongsTo(AccountSubtype::class, 'account_subtype_id');
    }

    /**
     * Get the account detail type of the chart of account.
     * @note: created this snake case version of accountDetailType because of some modules that use it.
     * 
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function account_detail_type()
    {
        return $this->belongsTo(AccountDetailType::class, 'account_detail_type_id');
    }

    /**
     * Get the account detail type of the chart of account.
     * 
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function accountDetailType()
    {
        return $this->belongsTo(AccountDetailType::class, 'account_detail_type_id');
    }

    /**
     * Get the name with subtype attribute.
     *
     * @return string
     */
    public function getNameWithSubtypeAttribute(): string
    {
        return $this->name . ' (' . ($this->accountSubtype->name ?? '-') . ')';
    }

    /**
     * Get the name with accounting code attribute.
     *
     * @return string
     */
    public function getNameWithAccountingCodeAttribute(): string
    {
        return $this->name . ' (' . ($this->accounting_code ?? '-') . ')';
    }

    /**
     * Get the name with gl code attribute.
     *
     * @return string
     */
    public function getNameWithGlCodeAttribute(): string
    {
        return $this->name . ' (' . ($this->gl_code ?? '-') . ')';
    }

    /**
     * Get the last opening balance attribute.
     *
     * @return int
     */
    public function getLastOpeningBalanceAttribute()
    {
        return !empty($this->reconcile_opening_balance) ? $this->reconcile_opening_balance : $this->opening_balance;
    }

    /**
     * Get the last reconcile transaction id attribute.
     *
     * @return int
     */
    public function getLastReconcileTransactionIdAttribute()
    {
        $journal_entry = JournalEntry::reconcileEntry()
            ->where('chart_of_account_id', $this->id)
            ->notReversed()
            ->orderBy('id', 'DESC')
            ->first();

        return !empty($journal_entry) ? $journal_entry->id : null;
    }

    /**
     * Get all of the account types for the chart of account.
     *
     * @return \Illuminate\Database\Eloquent\Collection
     */
    public static function getAccountTypes(): Collection
    {
        return ChartOfAccount::select('account_type')->distinct('account_type')->get()->pluck('account_type');
    }

    /**
     * Scope a query to only include for business.
     *
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeForBusiness($query)
    {
        return $query->where('chart_of_accounts.business_id', session('business.id'));
    }

    /**
     * Scope a query to only include coa from permitted locations.
     * 
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeOnlyPermittedAccounts(Builder $query): Builder
    {
        $permittedLocationIds = auth()->user()->permitted_locations();
        $permittedSitesIds = auth()->user()->permitted_locations_entities();

        if ($permittedLocationIds != 'all') {
            $query->whereHas('coaHasLocations', function ($query) use ($permittedLocationIds) {
                $query->whereIn('business_entities_id', $permittedLocationIds);
            });
        }

        if ($permittedSitesIds != 'all') {
            $query->whereHas('coaHasLocations', function ($query) use ($permittedSitesIds) {
                $query->whereIn('business_sites_id', $permittedSitesIds);
            });
        }

        return $query;
    }

    /**
     * Get the chart of account for dropdown options.
     *
     * @param  bool  $show_all
     * @param  bool  $receipt_printer_type_attribute
     * @param  bool  $append_id
     * @param  bool  $check_permission
     * @param  string|null  $entity_type
     * @return \Illuminate\Database\Eloquent\Collection
     */

    /**
     * Don't remove this comment method
     */
//    public static function forDropdown($business_id, $show_all = false, $receipt_printer_type_attribute = false, $append_id = true, $check_permission = true, $entity_type = null): Collection
//    {
//        $business_id = auth()->user()->business_id;
//        $query = ChartOfAccount::where('business_id', $business_id);
//
//        if ($append_id) {
//            $query->select(DB::raw("IF(id IS NULL OR id='', name, IF(gl_code IS NULL OR gl_code='', name, CONCAT(name, ' (', gl_code, ')'))) AS name, id"));
//        }
//
//        $result = $query->get();
//
//        $locations = $result->pluck('name', 'id');
//
//        return $locations;
//    }

    public static function forDropdown($show_all = false, $receipt_printer_type_attribute = false, $append_id = true, $check_permission = true, $entity_type = null): Collection
    {
        $query = self::query();

        if ($append_id) {
            $query->select(DB::raw("IF(id IS NULL OR id='', name, IF(gl_code IS NULL OR gl_code='', name, CONCAT(name, ' (', gl_code, ')'))) AS name, id"));
        }

        $result = $query->get();
        $accounts = $result->pluck('name', 'id');

        return $accounts;
    }

    /**
     * Get the childrens that owns the chart of account.
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function childrens(): HasMany
    {
        return $this->hasMany(ChartOfAccount::class, 'parent_id', 'id');
    }

    /**
     * Get the coa subs that owns the chart of account.
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function coaSubs(): HasMany
    {
        return $this->hasMany(CoaSub::class, 'coa_id', 'id');
    }

    /**
     * Get the coa has locations that owns the chart of account.
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function coaHasLocations(): HasMany
    {
        return $this->hasMany(CoaHasLocation::class, 'coa_id', 'id');
    }

    /**
     * Get the account type label attribute.
     *
     * @return string|null
     */
    public function getAccountTypeLabelAttribute()
    {
        $accountType = $this->account_type;

        if (empty($accountType)) {
            return null;
        }

        $allAccountTypes = AccountType::getTypes();
        $selectedAccountType = $allAccountTypes->where('id', $accountType)->first();

        return $selectedAccountType ? $selectedAccountType->name : null;
    }

    /**
     * Get the account type plural label attribute.
     *
     * @return string|null
     */
    public function getAccountTypePluralLabelAttribute()
    {
        $accountType = $this->account_type;

        if (empty($accountType)) {
            return null;
        }

        $allAccountTypes = AccountType::getTypes();
        $selectedAccountType = $allAccountTypes->where('id', $accountType)->first();

        return $selectedAccountType ? $selectedAccountType->plural_name : null;
    }

    /**
     * Get the departments that owns the chart of account.
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsToMany
     */
    public function coaDepartments(): BelongsToMany
    {
        return $this->belongsToMany(Category::class, 'chart_of_account_departments', 'chart_of_account_id', 'category_id');
    }

    /**
     * Scope a query to only include active coa.
     *
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeActive($query)
    {
        return $query->where('chart_of_accounts.active', 1);
    }
}
