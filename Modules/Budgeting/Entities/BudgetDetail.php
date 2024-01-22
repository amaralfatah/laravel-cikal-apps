<?php

namespace Modules\Budgeting\Entities;

use App\BudgetApprovalHistory;
use App\BusinessEntities;
use App\BusinessUnits;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\SoftDeletes;
use Modules\Accounting\Entities\Budget;
use Modules\Accounting\Entities\ChartOfAccount;
use Modules\Accounting\Entities\CoaSub;

class BudgetDetail extends Model
{
    use HasFactory,HasUuids,SoftDeletes;

    protected $guarded = [];

    public function budgetRequestDetails(): HasMany
    {
        return $this->hasMany(BudgetRequestDetail::class, 'budget_detail_id', 'id');
    }

    public function budget(): BelongsTo
    {
        return $this->belongsTo(Budget::class, 'budget_id', 'id');
    }

    public function chartOfAccount(): BelongsTo
    {
        return $this->belongsTo(ChartOfAccount::class, 'chart_of_account_id', 'id');
    }

    public function chartOfAccountSub(): BelongsTo
    {
        return $this->belongsTo(CoaSub::class, 'coa_sub_id', 'id');
    }

    public function businessLocation(): BelongsTo
    {
        return $this->belongsTo(\Modules\Accounting\Entities\BusinessLocation::class, 'business_entities_id');
    }

    public function businessSite(): BelongsTo
    {
        return $this->belongsTo(BusinessEntities::class, 'business_sites_id');
    }

    public function businessUnit(): BelongsTo
    {
        return $this->belongsTo(BusinessUnits::class, 'business_units_id');
    }

    public function budgetApprovalHistory(): HasOne
    {
        return $this->hasOne(BudgetApprovalHistory::class, 'budget_detail_id', 'id');
    }

}
