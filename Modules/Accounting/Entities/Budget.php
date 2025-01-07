<?php

namespace Modules\Accounting\Entities;

use App\BudgetApprovalHistory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Modules\Budgeting\Entities\BudgetApprovals;
use Modules\Budgeting\Entities\BudgetDetail;
use Illuminate\Database\Eloquent\SoftDeletes;


class Budget extends Model
{
    use SoftDeletes;
    protected $fillable = [
        'chart_of_account_id',
        'business_id',
        'business_entities_id',
        'business_sites_id',
        'business_units_id',
        'category_id',
        'expense_id',
        'financial_year',
        'month_1',
        'month_2',
        'month_3',
        'month_4',
        'month_5',
        'month_6',
        'month_7',
        'month_8',
        'month_9',
        'month_10',
        'month_11',
        'month_12',
        'yearly',
        'created_by',
        'quarter_1',
        'quarter_2',
        'quarter_3',
        'quarter_4',
        'semester_1',
        'semester_2',
    ];

    protected $appends = [
        'quarterly',
        //        'yearly',
        'semester'
    ];

    public function getQuarterlyAttribute()
    {
        return collect([
            1 => $this->quarter_1,
            2 => $this->quarter_2,
            3 => $this->quarter_3,
            4 => $this->quarter_4
        ]);
    }
    //
    //    public function getYearlyAttribute()
    //    {
    //        return $this->quarterly->sum();
    //    }

    public function getSemesterAttribute()
    {
        return [
            'semester_1' => $this->semester_1 ?? 0,
            'semester_2' => $this->semester_2 ?? 0
        ];
    }

    public function budgetApproval(): HasOne
    {
        return $this->hasOne(BudgetApprovals::class, 'budget_id', 'id');
    }

    public function budgetApprovalHistory(): HasOne
    {
        return $this->hasOne(BudgetApprovalHistory::class, 'budget_id', 'id');
    }

    public function budgetApprovalHistories(): HasMany
    {
        return $this->hasMany(BudgetApprovalHistory::class, 'budget_id', 'id');
    }

    public function budgetDetails(): HasMany
    {
        return $this->hasMany(BudgetDetail::class, 'budget_id', 'id');
    }

    public function chartOfAccount(): BelongsTo
    {
        return $this->belongsTo(ChartOfAccount::class, 'chart_of_account_id', 'id');
    }

    public function scopeFromUserDepartments(Builder $builder): Builder
    {
        if (!auth()->user()->can_access_all_departments) {
            return $builder->where('budgets.category_id', auth()->user()->essentials_department_id);
        }

        return $builder;
    }
}
