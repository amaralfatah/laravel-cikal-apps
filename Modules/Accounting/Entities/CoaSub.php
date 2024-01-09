<?php

namespace Modules\Accounting\Entities;

use App\BusinessEntities;
use App\BusinessUnits;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class CoaSub extends Model
{
    use HasFactory, HasUuids, SoftDeletes;

    protected $guarded = [];

    public function coa():BelongsTo
    {
        return $this->belongsTo(ChartOfAccount::class, 'coa_id', 'id');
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

}
