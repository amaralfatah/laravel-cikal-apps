<?php

namespace Modules\EnrollmentManagements\Entities;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Modules\Accounting\Entities\ChartOfAccount;

class EnrollmentCoa extends Model
{
    use SoftDeletes;

    protected $table = 'enrollments_coa';

    protected $fillable = [
        'enrollment_student_grade_id',
        'debet_chart_id',
        'credit_chart_id',
        'revenue_debet_chart_id',
        'revenue_credit_chart_id',
        'revenue_recognition'
    ];

    public function grade()
    {
        return $this->belongsTo(EnrollmentStudentGrades::class, 'enrollment_student_grade_id');
    }

    public function debetChart()
    {
        return $this->belongsTo(ChartOfAccount::class, 'debet_chart_id');
    }

    public function creditChart()
    {
        return $this->belongsTo(ChartOfAccount::class, 'credit_chart_id');
    }

    public function revenueDebetChart()
    {
        return $this->belongsTo(ChartOfAccount::class, 'revenue_debet_chart_id');
    }

    public function revenueCreditChart()
    {
        return $this->belongsTo(ChartOfAccount::class, 'revenue_credit_chart_id');
    }
}
