<?php

namespace Modules\Accounting\Entities;

use App\BusinessEntities;
use App\BusinessLocation;
use App\BusinessLocationSite;
use App\BusinessUnits;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class CoaHasLocation extends Model
{
    use HasFactory, HasUuids, SoftDeletes;

    protected $guarded = [];

    protected static function newFactory()
    {
        return \Modules\Accounting\Database\factories\CoaHasLocationFactory::new();
    }

    public function chartOfAccount(): BelongsTo
    {
        return $this->belongsTo(ChartOfAccount::class, 'coa_id','id');
    }

    public function businessEntity(): BelongsTo
    {
        return $this->belongsTo(BusinessEntities::class, 'business_sites_id', 'id');
    }

    public function businessLocation() : BelongsTo
    {
        return $this->belongsTo(BusinessLocation::class, 'business_entities_id','id');
    }

    public function businessLocationSite() : BelongsTo
    {
        return $this->belongsTo(BusinessLocationSite::class, 'business_sites_id','id');
    }

    public function businessUnit() : BelongsTo
    {
        return $this->belongsTo(BusinessUnits::class, 'business_units_id','id');
    }


}
