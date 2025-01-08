<?php

namespace Modules\EnrollmentManagements\Http\Controllers;

use Illuminate\Contracts\Support\Renderable;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Modules\EnrollmentManagements\Entities\EnrollmentManagements;
use Modules\EnrollmentManagements\Services\MonitoringServices\MonitoringService;
use Yajra\DataTables\Facades\DataTables;
use Modules\Accounting\Entities\Product;
use Modules\EnrollmentManagements\Entities\EnrollmentStudentRegistrations;

class MonitoringController extends Controller
{

    public MonitoringService $monitoringService;

    public function __construct()
    {
        $this->monitoringService = new MonitoringService();
    }
    /**
     * Display a listing of the resource.
     * @return Renderable
     */
    public function index()
    {
        if (request()->ajax()) {
            $businessId = request()->session()->get('user.business_id');
            return $this->monitoringService->ajax()->getTable($businessId);
        }
        $packages = Product::pluck('name', 'name')->toArray();
        $statuses = EnrollmentStudentRegistrations::pluck('student_status', 'student_status')->toArray();

        return view('enrollmentmanagements::monitoring.index', compact('packages', 'statuses'));
    }

    /**
     * Show the form for creating a new resource.
     * @return Renderable
     */
    public function create()
    {
        return view('enrollmentmanagements::create');
    }

    /**
     * Store a newly created resource in storage.
     * @param  Request  $request
     * @return Renderable
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Show the specified resource.
     * @param  int  $id
     * @return Renderable
     */
    public function show($id)
    {
        return view('enrollmentmanagements::show');
    }

    /**
     * Show the form for editing the specified resource.
     * @param  int  $id
     * @return Renderable
     */
    public function edit($id)
    {
        return view('enrollmentmanagements::edit');
    }

    /**
     * Update the specified resource in storage.
     * @param  Request  $request
     * @param  int  $id
     * @return Renderable
     */
    public function update(Request $request, $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     * @param  int  $id
     * @return Renderable
     */
    public function destroy($id)
    {
        //
    }
}
