<?php

namespace Modules\Budgeting\Entities;

use App\BusinessUnits;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Modules\Accounting\Entities\Category;

class ShareBillRate extends Model
{
    use HasFactory;

    protected $guarded = [];
    
    protected static function newFactory()
    {
        return \Modules\Budgeting\Database\factories\ShareBillRateFactory::new();
    }

    public function category():BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function businessUnit():BelongsTo
    {
        return $this->belongsTo(BusinessUnits::class);
    }
}
