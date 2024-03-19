<?php

namespace Modules\EnrollmentManagements\Services\SettingServices;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Request;
use Modules\EnrollmentManagements\Entities\EnrollmentStudentGrades;
use Modules\EnrollmentManagements\Services\SettingServices\Ajax\SettingServiceAjax;

class SettingsService
{
    public function __construct()
    {

    }

    public function get($businessId = null, $onlyQuery = false)
    {

        if ($onlyQuery) {
            return EnrollmentStudentGrades::query();
        }
        return EnrollmentStudentGrades::query()->get();
    }

    public function find($id){
        return EnrollmentStudentGrades::query()->find($id);
    }

    public function store($payload){
        try {
            DB::beginTransaction();
            $enrollmentStudentGrade = EnrollmentStudentGrades::query()->create($payload);
            DB::commit();
        } catch (\Exception $e) {
            DB::rollBack();
            throw new \Exception($e->getMessage());
        }
        return $enrollmentStudentGrade;
    }

    public function update($id, $payload){
        try {
            DB::beginTransaction();
            EnrollmentStudentGrades::query()->where('id', $id)->update($payload);
            DB::commit();
        } catch (\Exception $e) {
            DB::rollBack();
            throw new \Exception($e->getMessage());
        }

        return $this->find($id);
    }

    public function delete($id){
        try {
            DB::beginTransaction();
            EnrollmentStudentGrades::query()

                ->where('id', $id)->delete();
            DB::commit();
        } catch (\Exception $e) {
            DB::rollBack();
            throw new \Exception($e->getMessage());
        }
    }

    public function ajax()
    {
        if (is_null($this->filament ?? null)) {
            $this->ajax = new SettingServiceAjax($this);
        }
        return $this->ajax;
    }
}
