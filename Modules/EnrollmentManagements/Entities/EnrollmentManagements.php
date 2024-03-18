<?php

namespace Modules\EnrollmentManagements\Entities;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class EnrollmentManagements extends Model
{
    use HasFactory;

    protected $guarded = ['id'];

    protected static function newFactory()
    {
        return \Modules\EnrollmentManagements\Database\factories\EnrollmentManagementsFactory::new();
    }
}
