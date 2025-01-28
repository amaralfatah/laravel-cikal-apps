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
        'billing_debet_coa_id',
        'billing_credit_coa_id',
        'revenue_debet_coa_id',
        'revenue_credit_coa_id',
    ];

    public function billingDebitAccount()
    {
        return $this->belongsTo(ChartOfAccount::class, 'billing_debet_coa_id');
    }

    public function billingCreditAccount()
    {
        return $this->belongsTo(ChartOfAccount::class, 'billing_credit_coa_id');
    }

    public function revenueDebitAccount()
    {
        return $this->belongsTo(ChartOfAccount::class, 'revenue_debet_coa_id');
    }

    public function revenueCreditAccount()
    {
        return $this->belongsTo(ChartOfAccount::class, 'revenue_credit_coa_id');
    }
}