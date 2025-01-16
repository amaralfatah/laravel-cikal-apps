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
        $progressList = EnrollmentManagements::distinct('progress')
        ->whereNotNull('progress')
        ->pluck('progress', 'progress')
        ->toArray();
        return view('enrollmentmanagements::monitoring.index', compact('packages', 'progressList'));
    }

    public function getInvoiceDetails($id)
    {
        $invoiceDetails = \DB::table('enrollment_managements as em')
        ->leftJoin('enrollment_invoice as ei', 'em.registration_no', '=', 'ei.registration_id')
        ->select(
            'ei.id',
            'ei.registration_id',
            'ei.academic_year',
            'ei.school_location',
            'ei.alias_school',
            'ei.bu',
            'ei.student_name',
            'ei.student_status',
            'ei.pic_membership',
            'ei.apply_for_grade',
            'ei.package',
            'ei.total_enrollment',
            'ei.mkt_discount_1',
            'ei.mkt_discount_1_amount',
            'ei.mkt_discount_2',
            'ei.mkt_discount_2_amount', 
            'ei.ctm_discount',
            'ei.ctm_discount_amount',
            'ei.other_discount',
            'ei.other_discount_amount',
            'ei.total_to_be_paid',
            'ei.half_enrollment',
            'ei.invoice_date',
            'ei.invoice_no',
            'ei.due_date',
            'ei.invoice_amount',
            'ei.installment'
        )
        ->where('em.id', $id)
        ->get();

        if ($invoiceDetails->isEmpty()) {
            return response()->json(['error' => 'No invoices found'], 404);
        }

        return response()->json($invoiceDetails);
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
