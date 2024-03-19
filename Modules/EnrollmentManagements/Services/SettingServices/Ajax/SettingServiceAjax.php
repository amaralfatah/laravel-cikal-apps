<?php

namespace Modules\EnrollmentManagements\Services\SettingServices\Ajax;

use Modules\EnrollmentManagements\Services\SettingServices\SettingsService;
use Yajra\DataTables\Facades\DataTables;
class SettingServiceAjax
{

    public function __construct(SettingsService $settingService)
    {
        $this->settingService = $settingService;
    }

    public function getTable($businessId){

        $query = $this->settingService->get($businessId, true);
        return Datatables::of($query)
            ->addColumn(
                'action',
                ' 
                    <button data-href="{{action(\'Modules\EnrollmentManagements\Http\Controllers\SettingsController@edit\', [$id])}}" class="btn btn-xs btn-primary btn-modal " data-container=".student-grade-edit-modal"><i class="glyphicon glyphicon-edit"></i></button>
                        &nbsp;
               
                        <button data-href="{{action(\'Modules\EnrollmentManagements\Http\Controllers\SettingsController@destroy\', [$id])}}" class="btn btn-xs btn-danger student-grade-delete"><i class="glyphicon glyphicon-trash"></i></button>
                    
                    '
            )
            ->make(true);
    }
}