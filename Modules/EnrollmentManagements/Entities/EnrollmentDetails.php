<?php

namespace Modules\EnrollmentManagements\Entities;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class EnrollmentDetails extends Model
{
    use HasFactory;

    protected $guarded = ['id'];

    protected static function newFactory()
    {
        return \Modules\EnrollmentManagements\Database\factories\EnrollmentDetailsFactory::new();
    }
}
