<?php

namespace Modules\EnrollmentManagements\Entities;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class EnrollmentManagements extends Model
{
    use HasFactory;

    protected $guarded = ['id'];

    public function enrollmentDetail(): BelongsTo
    {
        return $this->belongsTo(EnrollmentDetails::class, 'enrollment_detail_id');
    }

    public function enrollmentStudentGrade(): BelongsTo
    {
        return $this->belongsTo(EnrollmentStudentGrades::class, 'grade_id');
    }

//    protected static function newFactory()
//    {
//        return \Modules\EnrollmentManagements\Database\factories\EnrollmentManagementsFactory::new();
//    }
}
