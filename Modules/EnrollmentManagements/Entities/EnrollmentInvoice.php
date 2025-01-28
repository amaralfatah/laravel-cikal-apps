<?php

namespace Modules\EnrollmentManagements\Entities;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class EnrollmentInvoice extends Model
{
    use HasFactory;

    protected $table = 'enrollment_invoice';
    protected $fillable = [];
    
    protected static function newFactory()
    {
        return \Modules\EnrollmentManagements\Database\factories\EnrollmentInvoiceFactory::new();
    }
}
