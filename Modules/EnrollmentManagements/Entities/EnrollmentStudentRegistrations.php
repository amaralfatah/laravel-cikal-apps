<?php

namespace Modules\EnrollmentManagements\Entities;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;

class EnrollmentStudentRegistrations extends Model
{
    use HasFactory;

    protected $guarded = ['id'];


    public function enrollmentStudentTests():HasMany
    {
        return $this->hasMany(EnrollmentStudentTests::class, 'registration_student_id');
    }
    protected static function newFactory()
    {
        return \Modules\EnrollmentManagements\Database\factories\EnrollmentStudentRegistrationsFactory::new();
    }
}
