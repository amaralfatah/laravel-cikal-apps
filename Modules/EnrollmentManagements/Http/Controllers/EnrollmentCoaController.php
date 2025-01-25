<?php

namespace Modules\EnrollmentManagements\Http\Controllers;

use Illuminate\Contracts\Support\Renderable;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\DB;
use Modules\Accounting\Entities\ChartOfAccount;
use Modules\EnrollmentManagements\Entities\EnrollmentCoa;
use Modules\EnrollmentManagements\Entities\EnrollmentStudentGrades;
use Yajra\DataTables\Facades\DataTables;

class EnrollmentCoaController extends Controller
{
    /**
     * Display a listing of the resource.
     * @return Renderable
     */
    public function index()
    {
        if (request()->ajax()) {
            $data = EnrollmentCoa::with([
                'grade:id,name',
                'debetChart:id,gl_code,name',
                'creditChart:id,gl_code,name', 
                'revenueDebetChart:id,gl_code,name',
                'revenueCreditChart:id,gl_code,name'
            ])
            ->select([
                'id',
                'enrollment_student_grade_id',
                'debet_chart_id',
                'credit_chart_id', 
                'revenue_debet_chart_id',
                'revenue_credit_chart_id',
                'revenue_recognition'
            ])
            ->get();
            return DataTables::of($data)
                ->addIndexColumn()
                ->addColumn('grade_name', function($row){
                    return $row->grade->name;
                })
                ->addColumn('debet_code', function($row){
                    return $row->debetChart->gl_code . ' - ' . $row->debetChart->name;
                })
                ->addColumn('credit_code', function($row){
                    return $row->creditChart->gl_code . ' - ' . $row->creditChart->name;
                })
                ->addColumn('revenue_debet_code', function($row){
                    return $row->revenueDebetChart->gl_code . ' - ' . $row->revenueDebetChart->name;
                })
                ->addColumn('revenue_credit_code', function($row){
                    return $row->revenueCreditChart->gl_code . ' - ' . $row->revenueCreditChart->name;
                })
                ->addColumn('revenue_recognition', function($row){
                    return $row->revenue_recognition;
                })
                // ->addColumn('action', function($row){
                //     return '<button class="btn btn-sm btn-primary edit-btn" data-id="'.$row->id.'">Edit</button>
                //             <button class="btn btn-sm btn-danger delete-btn" data-id="'.$row->id.'">Delete</button>';
                // })
                // ->rawColumns(['action'])
                ->make(true);
        }
        return view('enrollmentmanagements::coa.index');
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
     * @param Request $request
     * @return Renderable
     */
    public function store(Request $request)
    {
        try {
            // validation
            $request->validate([
                'enrollment_student_grade_id' => 'required',
                'debet_chart_id' => 'required',
                'credit_chart_id' => 'required',
                'revenue_debet_chart_id' => 'required',
                'revenue_credit_chart_id' => 'required',
                'revenue_recognition' => 'required'
            ]);
            DB::beginTransaction();
            
            EnrollmentCoa::create([
                'enrollment_student_grade_id' => $request->enrollment_student_grade_id,
                'debet_chart_id' => $request->debet_chart_id,
                'credit_chart_id' => $request->credit_chart_id,
                'revenue_debet_chart_id' => $request->revenue_debet_chart_id, 
                'revenue_credit_chart_id' => $request->revenue_credit_chart_id,
                'revenue_recognition' => $request->revenue_recognition
            ]);
 
            DB::commit();
            return response()->json(['success' => true]);
 
        } catch (\Exception $e) {
            DB::rollback();
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    /**
     * Show the specified resource.
     * @param int $id
     * @return Renderable
     */
    public function show($id)
    {
        return view('enrollmentmanagements::show');
    }

    /**
     * Show the form for editing the specified resource.
     * @param int $id
     * @return Renderable
     */
    public function edit($id)
    {
        return view('enrollmentmanagements::edit');
    }

    /**
     * Update the specified resource in storage.
     * @param Request $request
     * @param int $id
     * @return Renderable
     */
    public function update(Request $request, $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     * @param int $id
     * @return Renderable
     */
    public function destroy($id)
    {
        //
    }

    public function getGrade(Request $request)
    {
        $search = $request->search;
        $page = $request->page;
        $perPage = 10;

        $query = EnrollmentStudentGrades::query();

        if ($search) {
            $query->where('name', 'like', "%$search%");
        }

        $grades = $query->paginate($perPage);

        $formattedGrades = $grades->map(function($grade) {
            return [
                'id' => $grade->id,
                'text' => $grade->name
            ];
        });

        return response()->json([
            'data' => $formattedGrades,
            'current_page' => $grades->currentPage(),
            'last_page' => $grades->lastPage()
        ]);
    }

    public function getChart(Request $request)
    {
        $search = $request->search;
        $page = $request->page;
        $perPage = 10;

        $query = ChartOfAccount::query();

        if ($search) {
            $query->where('gl_code', 'like', "%$search%");
        }

        $charts = $query->paginate($perPage);

        $formattedCharts = $charts->map(function($chart) {
            return [
                'id' => $chart->id,
                'text' => $chart->gl_code,
                'name' => $chart->name
            ];
        });

        return response()->json([
            'data' => $formattedCharts,
            'current_page' => $charts->currentPage(),
            'last_page' => $charts->lastPage()
        ]);
    }
}
