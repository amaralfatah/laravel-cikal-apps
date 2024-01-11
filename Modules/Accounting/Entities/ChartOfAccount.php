<?php

namespace Modules\Accounting\Entities;

use App\BusinessEntities;
use App\BusinessUnits;
use App\Enums\COAEnum;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Collection;
use Modules\Accounting\Entities\Currency;
use Illuminate\Database\Eloquent\Model;
use DB;
use Modules\Budgeting\Entities\BudgetRequests;

class ChartOfAccount extends Model
{
    use SoftDeletes;
    protected $table = "chart_of_accounts";
    protected $fillable = [
        'reconcile_opening_balance',
        'name',
        'parent_id',
        'gl_code',
        'account_type',
        'allow_manual',
        'active',
        'notes',
        'business_id',
        'opening_balance',
        'currency_id',
        'payment_type_id',
        'account_subtype_id',
        'detail_type_id',
        'business_entities_id',
        'business_units_id',
        'business_sites_id',
        'entity_type',
        'group',
        'depreciation_period',
        'accounting_code'
    ];
    protected $appends = ['name_with_subtype', 'current_balance', 'last_opening_balance', 'last_reconcile_transaction_id'];

    /**
     * Get all of the journal_entries for the ChartOfAccount
     *
     * @return HasMany
     */
    public function journal_entries(): HasMany
    {
        return $this->hasMany(JournalEntry::class);
    }

    public function journal_entries_not_reversed()
    {
        return $this->journal_entries()->notReversed();
    }

    /**
     * Get all of the budget for the ChartOfAccount
     *
     * @return HasOne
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

    public function scopeWithBudgetPlan(Builder $builder, int $year, string $unit, string $entity, string $site)
    {
        return $builder->with([
            'budgetPlan' => function ($query) use ( $site, $entity, $unit, $year) {
                $query->where('financial_year', $year)
                    ->where('business_units_id', $unit)
                    ->where('business_entities_id', $entity)
                    ->where('business_sites_id', $site);
            }
        ]);
    }

    public function scopeIsBudgetExist(Builder $builder, int $year, string $unit, string $entity, string $site)
    {
        return $builder->whereHas(
            'budgetPlan', function ($query) use ($site, $entity, $unit, $year) {
            $query
                ->where('financial_year', $year)
                ->where('business_units_id', $unit)
                ->where('business_entities_id', $entity)
                ->where('business_sites_id', $site);
        }
        );
    }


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

    public function entities(): belongsTo
    {
        return $this->belongsTo(\App\BusinessLocation::class, 'business_entities_id');
    }

    public function sites(): belongsTo
    {
        return $this->belongsTo(BusinessEntities::class, 'business_sites_id');
    }

    public function units(): belongsTo
    {
        return $this->belongsTo(BusinessUnits::class, 'business_units_id');
    }

    public function getAmountAttribute()
    {
        return optional($this->expensesBudget)->amount ?? 0;
    }

    public function getYearsAmountAttribute()
    {
        return optional($this->expensesBudgetYearly)->amount ?? 0;
    }
    public function getMonthAmountAttribute()
    {
        return optional($this->expensesBudgetMonthly)->amount ?? 0;
    }

    public function expensesBudget(): HasOne
    {
        return $this->hasOne(BudgetRequests::class, 'coa', 'id');
    }

    public function expensesBudgetYearly(): HasOne
    {
        return $this->hasOne(BudgetRequests::class, 'coa', 'id')
                    ->whereYear('created_at', now()->year ? request()->year : request()->financial_year);
    }

    public function expensesBudgetMonthly(): HasOne
    {
        return $this->hasOne(BudgetRequests::class, 'coa', 'id')
                    ->whereHas('transactions', function ($query) {
                        $query->whereMonth('transaction_date', now()->month);
                    });
    }


    /**
     * Get the parent that owns the ChartOfAccount
     *
     * @return BelongsTo
     */
    public function parent(): BelongsTo
    {
        return $this->belongsTo(ChartOfAccount::class, 'parent_id')->withDefault([
            'name' => trans('accounting::lang.none')
        ]);
    }

    /**
     * Get the currency that owns the ChartOfAccount
     *
     * @return BelongsTo
     */
    public function currency(): BelongsTo
    {
        return $this->belongsTo(Currency::class)->withDefault();
    }

    /**
     * Get the account_subtype associated with the ChartOfAccount
     *
     * @return BelongsTo
     */
    public function account_subtype(): BelongsTo
    {
        return $this->belongsTo(AccountSubtype::class)->withDefault();
    }

    public function accountSubtype(): BelongsTo
    {
        return $this->belongsTo(AccountSubtype::class, 'account_subtype_id');
    }
    public function accountDetailType(): BelongsTo
    {
        return $this->belongsTo(AccountDetailType::class, 'detail_type_id');
    }

    /**
     * Get the account_detail_type associated with the ChartOfAccount
     *
     * @return BelongsTo
     */
    public function account_detail_type(): BelongsTo
    {
        return $this->belongsTo(AccountDetailType::class, 'detail_type_id')->withDefault();
    }

    public function getCurrentBalanceAttribute()
    {
        return $this->journal_entries_not_reversed->sum('credit') - $this->journal_entries_not_reversed->sum('debit');
    }

    public function getNameWithSubtypeAttribute(): string
    {
        return $this->name . ' (' . $this->account_subtype->name . ')';
    }

    public function getLastOpeningBalanceAttribute()
    {
        return !empty($this->reconcile_opening_balance) ? $this->reconcile_opening_balance : $this->opening_balance;
    }

    public function getLastReconcileTransactionIdAttribute()
    {
        $journal_entry = JournalEntry::reconcileEntry()
            ->where('chart_of_account_id', $this->id)
            ->notReversed()
            ->orderBy('id', 'DESC')
            ->first();
        return !empty($journal_entry) ? $journal_entry->id : null;
    }

    public static function getAccountTypes(): Collection
    {
        return ChartOfAccount::select('account_type')->distinct('account_type')->get()->pluck('account_type');
    }

    public function scopeForBusiness($query)
    {
        return $query->where('chart_of_accounts.business_id', session('business.id'));
    }

    public static function forDropdown($business_id, $show_all = false, $receipt_printer_type_attribute = false, $append_id = true, $check_permission = true, $entity_type = null): Collection
    {
        $business_id = auth()->user()->business_id;
        $query = ChartOfAccount::where('business_id', $business_id)
            ->when($entity_type, function($query) use ($entity_type) {
            $query->where('entity_type', $entity_type);
        });

        if ($append_id) {
            $query->select(
                DB::raw("IF(id IS NULL OR id='', name, CONCAT(name, ' (', gl_code, ')')) AS name"),
                'id',
            );
        }

        $result = $query->get();

        $locations = $result->pluck('name', 'id');


        return $locations;
    }

    public function childrens():HasMany
    {
        return $this->hasMany(ChartOfAccount::class, 'parent_id', 'id');
    }

    public function coaSubs():HasMany
    {
        return $this->hasMany(CoaSub::class, 'coa_id', 'id');
    }

    public function coaHasLocations():HasMany{
        return $this->hasMany(CoaHasLocation::class, 'coa_id', 'id');
    }
}
