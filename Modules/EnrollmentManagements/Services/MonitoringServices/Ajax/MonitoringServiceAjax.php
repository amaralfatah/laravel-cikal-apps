<?php

namespace Modules\EnrollmentManagements\Services\MonitoringServices\Ajax;

use Modules\EnrollmentManagements\Entities\EnrollmentManagements;
use Modules\EnrollmentManagements\Services\MonitoringServices\MonitoringService;
use Yajra\DataTables\Facades\DataTables;

class MonitoringServiceAjax
{
    public MonitoringService $monitoringService;

    public function __construct(MonitoringService $monitoringService)
    {
        $this->monitoringService = $monitoringService;
    }

    public function getTable($businessId){

        $query = $this->monitoringService->get($businessId, true);
        return Datatables::of($query)
            ->make(true);
    }
}