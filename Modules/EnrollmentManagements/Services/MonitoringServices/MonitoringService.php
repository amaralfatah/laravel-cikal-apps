<?php

namespace Modules\EnrollmentManagements\Services\MonitoringServices;

use Illuminate\Support\Facades\Validator;
use Modules\EnrollmentManagements\Entities\EnrollmentManagements;
use Modules\EnrollmentManagements\Services\MonitoringServices\Ajax\MonitoringServiceAjax;

class MonitoringService
{
    public function get($businessId = null, $onlyQuery = false)
    {
        if ($onlyQuery) {
            return EnrollmentManagements::query()->with([
                'enrollmentDetail',
                'enrollmentDetail.contact',
                'enrollmentDetail.product.transactionSellLine.transaction',
                'enrollmentDetail.product.transactionSellLine.discount.category.subCategory',
                'enrollmentDetail.enrolmentStudentRegistration.enrollmentStudentTests',
                'enrollmentStudentGrade',
            ]);
        }
        return EnrollmentManagements::query()->with([
            'enrollmentDetail',
            'enrollmentDetail.contact',
            'enrollmentDetail.product.transactionSellLine.transaction',
            'enrollmentDetail.product.transactionSellLine.discount.category.subCategory',
            'enrollmentDetail.enrolmentStudentRegistration.enrollmentStudentTests',
            'enrollmentStudentGrade',
        ])->get();
    }

    public function find($id)
    {
        return EnrollmentManagements::query()->with([
            'enrollmentDetail',
            'enrollmentDetail.contact',
            'enrollmentDetail.product',
            'enrollmentDetail.enrolmentStudentRegistration.enrollmentStudentTests',
            'enrollmentStudentGrade',


        ])->find($id);
    }

    public function store($payload)
    {
        $enrolmentManagement = Validator::make([
        ], [
            'enrolment_detail_id' => 'string|required',
            'registration_no' => 'string|required',
            'grade_id' => 'string|required',
            'progress' => 'string|required',
            'is_accept' => 'string|required',
        ])->validate();

        $payload['enrollment_management'];
    }

    public function ajax()
    {
        if (is_null($this->filament ?? null)) {
            $this->ajax = new MonitoringServiceAjax($this);
        }
        return $this->ajax;
    }
}