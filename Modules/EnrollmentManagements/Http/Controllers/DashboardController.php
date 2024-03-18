<?php

namespace Modules\EnrollmentManagements\Http\Controllers;

use Illuminate\Contracts\Support\Renderable;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Modules\EnrollmentManagements\Services\DashboardService;

class DashboardController extends Controller
{
    public DashboardService $dashboardService;

    public function __construct() {
        $this->dashboardService = (new DashboardService());
    }
    /**
     * Display a listing of the resource.
     * @return Renderable
     */
    public function index()
    {
        $dataSet = $this->dashboardService->enrollmentStudentChart();
        $chart = $dataSet['chart'];
        $highCart = $dataSet['highcart'];
        return view('enrollmentmanagements::dashboard.index',
        compact('chart', 'highCart'));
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
