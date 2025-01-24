<?php

namespace App;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Modules\Accounting\Entities\ChartOfAccount;

class CoaMappingTuition extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'invoice_type',
        'grade',
        'payment_term',
        'discount_type',
        'category',
        'billing_type',
        'coa_id'
    ];

    public function chartOfAccount()
    {
        return $this->belongsTo(ChartOfAccount::class, 'coa_id');
    }
}