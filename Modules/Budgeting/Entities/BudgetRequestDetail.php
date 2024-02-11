<?php

namespace Modules\Budgeting\Entities;

use App\BusinessEntities;
use App\BusinessLocation;
use App\BusinessUnits;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Modules\Accounting\Entities\ChartOfAccount;
use Modules\Accounting\Entities\CoaSub;

class BudgetRequestDetail extends Model
{
    use HasFactory, HasUuids, SoftDeletes;

    protected $guarded = [];

    public function budgetRequest(): BelongsTo
    {
        return $this->belongsTo(BudgetRequests::class, 'budget_request_id', 'id');
    }

    public function budgetRequestDetail(): BelongsTo
    {
        return $this->belongsTo(BudgetRequestDetail::class, 'budget_request_detail_id', 'id');
    }

    public function coa(): BelongsTo
    {
        return $this->belongsTo(ChartOfAccount::class, 'coa_id', 'id');
    }

    public function coaSub(): BelongsTo
    {
        return $this->belongsTo(CoaSub::class, 'coa_sub_id', 'id');
    }

    public function requestCoa(): BelongsTo
    {
        return $this->belongsTo(ChartOfAccount::class, 'request_coa_id', 'id');
    }

    public function requestCoaSub(): BelongsTo
    {
        return $this->belongsTo(CoaSub::class, 'request_coa_sub_id', 'id');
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

    public function splitBills(): HasMany
    {
        return $this->hasMany(BudgetRequestDetail::class, 'parent_id', 'id');
    }
}
