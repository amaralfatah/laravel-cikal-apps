<?php

namespace Modules\EnrollmentManagements\Services\MonitoringServices;

use Illuminate\Support\Facades\Validator;
use Modules\EnrollmentManagements\Entities\EnrollmentManagements;
use Modules\EnrollmentManagements\Services\MonitoringServices\Ajax\MonitoringServiceAjax;

class MonitoringService
{
    public function get($businessId = null, $onlyQuery = false)
    {
        // \DB::enableQueryLog();
        $query = EnrollmentManagements::query()->with([
            'enrollmentDetail',
            'enrollmentDetail.contact',
            'enrollmentDetail.product.transactionSellLine.transaction',
            'enrollmentDetail.product.transactionSellLine.discount.category.subCategory',
            'enrollmentDetail.enrolmentStudentRegistration.enrollmentStudentTests',
            'enrollmentStudentGrade',
            'enrollmentDetail.businessLocationSite'
        ]);
        $query->when(request()->filled('progress') && request('progress') !== '', function ($q) {
            $q->where('enrollment_managements.progress', request('progress'));
        })->when(request()->filled('package') && request('package') !== '', function ($q) {
            $q->whereHas('enrollmentDetail.product', function ($q2) {
                $q2->where('name', 'like', '%' . request('package') . '%');
            });
        })->when(request()->filled('status') && request('status') !== '', function ($q) {
            $q->whereHas('enrollmentDetail.enrolmentStudentRegistration', function ($q2) {
                $q2->where('student_status', request('status'));
            });
        });
        $searchValue = request()->input('search.value');
        if (!empty($searchValue)) {
            $query->where(function ($q) use ($searchValue) {
                $q->where('enrollment_managements.registration_no', 'like', "%{$searchValue}%")
                    ->orWhereHas('enrollmentDetail.contact', function ($q2) use ($searchValue) {
                        $q2->where('first_name', 'like', "%{$searchValue}%")
                        ->orWhere('last_name', 'like', "%{$searchValue}%")
                        ->orWhere('email', 'like', "%{$searchValue}%")
                        ->orWhere('mobile', 'like', "%{$searchValue}%");
                    })
                    ->orWhereHas('enrollmentDetail', function ($q2) use ($searchValue) {
                        $q2->where('academic_year', 'like', "%{$searchValue}%");
                    })
                    ->orWhereHas('enrollmentDetail.product', function ($q2) use ($searchValue) {
                        $q2->where('name', 'like', "%{$searchValue}%");
                    })
                    ->orWhereHas('enrollmentStudentGrade', function ($q2) use ($searchValue) {
                        $q2->where('name', 'like', "%{$searchValue}%");
                    })
                    ->orWhereHas('enrollmentDetail.enrolmentStudentRegistration', function ($q2) use ($searchValue) {
                        $q2->where('student_status', 'like', "%{$searchValue}%")
                        ->orWhere('pic_membership', 'like', "%{$searchValue}%");
                    });
            });
        }
        // dd(\DB::getQueryLog());
        
        return $onlyQuery ? $query : $query->get();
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