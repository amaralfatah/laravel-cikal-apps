<?php

namespace Modules\EnrollmentManagements\Entities;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class EnrollmentStudentTests extends Model
{
    use HasFactory;

    protected $guarded = ['id'];

    public function enrollmentStudentRegister()
    {
        return $this->belongsTo(EnrollmentStudentRegistrations::class, 'registration_student_id');
    }
    protected static function newFactory()
    {
        return \Modules\EnrollmentManagements\Database\factories\EnrollmentStudentTestsFactory::new();
    }
}
