<?php

namespace Modules\Accounting\Entities;

use App\BudgetApprovalHistory;
use App\BusinessUnits;
use App\BusinessEntities;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Modules\Accounting\Entities\Category;
use Modules\Accounting\Entities\ChartOfAccount;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class CoaSub extends Model
{
    use HasFactory, HasUuids, SoftDeletes;

    protected $table = 'coa_subs';

    protected $guarded = [];

    /**
     * Scope a query to only include for the user's business.
     *
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeForBusiness($query)
    {
        return $query->where('coa_subs.business_id', session('business.id'));
    }

    public function coa(): BelongsTo
    {
        return $this->belongsTo(ChartOfAccount::class, 'coa_id', 'id');
    }

    public function budgetApprovalHistories(): HasMany
    {
        return $this->hasMany(BudgetApprovalHistory::class, 'coa_sub_id', 'id');
    }

    public function businessLocation(): BelongsTo
    {
        return $this->belongsTo(BusinessLocation::class, 'business_entities_id');
    }

    public function businessSite(): BelongsTo
    {
        return $this->belongsTo(BusinessEntities::class, 'business_sites_id');
    }

    public function businessUnit(): BelongsTo
    {
        return $this->belongsTo(BusinessUnits::class, 'business_units_id');
    }

    public  function category(): BelongsTo
    {
        return $this->belongsTo(Category::class, 'categories_id');
    }

    /**
     * Get the coa has locations that owns the sub chart of account.
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function coaHasLocations(): HasMany
    {
        return $this->hasMany(CoaHasLocation::class, 'coa_sub_id', 'id');
    }

    /**
     * Get the departments that owns the sub chart of account.
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsToMany
     */
    public function coaSubDepartments(): BelongsToMany
    {
        return $this->belongsToMany(Category::class, 'coa_sub_departments', 'coa_sub_id', 'category_id');
    }
}
