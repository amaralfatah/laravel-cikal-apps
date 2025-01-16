<?php

namespace Modules\EnrollmentManagements\Http\Controllers;

use App\BusinessEntities;
use App\BusinessLocation;
use App\BusinessUnits;
use App\Utils\TransactionUtil;
use App\Utils\Util;
use Illuminate\Contracts\Foundation\Application;
use Illuminate\Contracts\Support\Renderable;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Routing\Redirector;
use Illuminate\Support\Facades\DB;
use Modules\EnrollmentManagements\Entities\EnrollmentDetails;
use Modules\EnrollmentManagements\Services\ImportService;

class ImportController extends Controller
{
    protected ImportService   $importService;
    protected TransactionUtil $transactionUtil;
    protected Util            $commonUtil;

    public function __construct()
    {
        $this->importService   = (new ImportService());
        $this->transactionUtil = (new TransactionUtil());
        $this->commonUtil      = (new Util());
    }

    /**
     * Display a listing of the resource.
     * @return Renderable
     */
    public function index()
    {
        $importFields = instruction_import();
        $businessId = request ()->session ()->get ( 'user.business_id' );
        $businessLocations = BusinessLocation::forDropdown ( $businessId );
        $businessSites = BusinessEntities::forDropdown ( $businessId );
        $businessUnits = BusinessUnits::forDropdown ( $businessId );

        return view('enrollmentmanagements::import.index', compact(
            'importFields', 'businessLocations', 'businessSites', 'businessUnits'
        ));
    }

    public function invoice()
    {
        $importFields = instruction_import();
        $businessId = request ()->session ()->get ( 'user.business_id' );
        $businessLocations = BusinessLocation::forDropdown ( $businessId );
        $businessSites = BusinessEntities::forDropdown ( $businessId );
        $businessUnits = BusinessUnits::forDropdown ( $businessId );

        return view('enrollmentmanagements::import.invoice', compact(
            'importFields', 'businessLocations', 'businessSites', 'businessUnits'
        ));
    }

    public function storeinvoice(Request $request)
    {
        try {
            if (!auth()->user()->can('enrollment.invoice_import')) {
                abort(403, 'Unauthorized action.');
            }
    
            ini_set('max_execution_time', 0);
            ini_set('memory_limit', -1);
    
            if (!$request->hasFile('invoice_file')) {
                return redirect('/enrollment/import/invoice')
                    ->with('error', 'Please upload a file');
            }
    
            $file = $request->file('invoice_file');
            $parsedArray = \Excel::toArray([], $file);
    
            // Remove header row and empty rows
            $importedData = array_splice($parsedArray[0], 1);
            $importedData = array_filter($importedData, function ($row) {
                return !is_null($row[0]) && trim($row[0]) !== '';
            });
    
            // Remove duplicate registration IDs already in the database
            $uniqueRegistrationIds = [];
            $filteredData = [];
    
            foreach ($importedData as $row) {
                $registrationId = trim($row[0]); // Registration ID is now at index 0
                $exists = DB::table('enrollment_invoice')->where('registration_id', $registrationId)->exists();
    
                if (!in_array($registrationId, $uniqueRegistrationIds) && !$exists) {
                    // Check if the registration_id exists in enrollment_managements.registration_no
                    $hasManagementRecord = DB::table('enrollment_managements')
                        ->where('registration_no', $registrationId)
                        ->exists();
    
                    if ($hasManagementRecord) {
                        $uniqueRegistrationIds[] = $registrationId;
                        $filteredData[] = $row;
                    }
                }
            }
            $displayData = [];
            foreach ($importedData as $row) {
                $registrationId = trim($row[0]); 
                $exists = DB::table('enrollment_invoice')->where('registration_id', $registrationId)->exists();
                // dd($uniqueRegistrationIds);
                if (in_array($registrationId, $uniqueRegistrationIds)) {
                    $hasManagementRecord = DB::table('enrollment_managements')
                        ->where('registration_no', $registrationId)
                        ->exists();
    
                    if ($hasManagementRecord) {
                        $uniqueRegistrationIds[] = $registrationId;
                        $filteredData[] = $row;
                        
                        // Menyiapkan data untuk ditampilkan
                        $displayData[] = [
                            'registration_id' => $row[0],
                            'academic_year' => $row[1],
                            'school_location' => $row[2],
                            'alias_school' => $row[3],
                            'grade' => $row[8], // apply_for_grade
                            'student_name' => $row[5],
                            'student_status' => $row[6],
                            'pic_membership' => $row[7],
                            'package' => $row[9],
                            'total_enrollment' => $row[10] ?? 0,
                            'invoice_date' => $row[11] ? date('Y-m-d', strtotime($row[11])) : null,
                            'due_date' => $row[12] ? date('Y-m-d', strtotime($row[12])) : null,
                            'invoice_amount' => $row[13] ?? 0,
                            'installment' => $row[14] ?? ''
                        ];
                    }
                }
            }
            // Process filtered data into enrollment_invoice
            DB::beginTransaction();
            foreach ($filteredData as $row) {
                DB::table('enrollment_invoice')->insert([
                    'registration_id' => $row[0],
                    'academic_year' => $row[1],
                    'school_location' => $row[2],
                    'alias_school' => $row[3],
                    'bu' => $row[4],
                    'student_name' => $row[5],
                    'student_status' => $row[6],
                    'pic_membership' => $row[7],
                    'apply_for_grade' => $row[8],
                    'package' => $row[9],
                    'total_enrollment' => $row[10] ?? 0,
                    'invoice_date' => $row[11] ? date('Y-m-d', strtotime($row[11])) : null,
                    'due_date' => $row[12] ? date('Y-m-d', strtotime($row[12])) : null,
                    'invoice_amount' => $row[13] ?? 0,
                    'installment' => $row[14] ?? '',
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }
            DB::commit();
            // dd($displayData);
            return redirect('/enrollment/import/invoice')->with("status", ['success' => 1,'msg' => __('lang_v1.success')])->with('imported_data', $displayData);
        } catch (\Exception $e) {
            DB::rollBack();
            \Log::error('Import Error: ' . $e->getMessage());
    
            return redirect('/enrollment/import/invoice')
                ->with('error', 'An error occurred while processing the import: ' . $e->getMessage());
        }
    }

    /**
     * Store a newly created resource in storage.
     * @param  Request  $request
     * @return Application|RedirectResponse|Redirector|void
     * @throws \Throwable
     */

    public function store(Request $request)
    {
        try {
            if (!auth()->user()->can('enrollment.import')) {
                abort(403, 'Unauthorized action.');
            }

            ini_set('max_execution_time', 0);
            ini_set('memory_limit', -1);

            if (!$request->hasFile('enrollment_files')) {
                return redirect('/enrollment/import')
                ->with('error', 'Please upload a file');
            }

            $file = $request->file('enrollment_files');
            $parsedArray = \Excel::toArray([], $file);

            // Remove header row and empty rows
            $importedData = array_splice($parsedArray[0], 1);
            $importedData = array_filter($importedData, function ($row) {
                return !is_null($row[0]) && trim($row[0]) !== '';
            });

            // Remove duplicate registration IDs
            $uniqueRegistrationIds = [];
            $filteredData = [];

            foreach ($importedData as $row) {
                $registrationId = trim($row[0]); // Registration ID is now at index 0
                if (!in_array($registrationId, $uniqueRegistrationIds)) {
                    $uniqueRegistrationIds[] = $registrationId;
                    $filteredData[] = $row;
                }
            }

            $result = $this->importService->enrollmentData($filteredData);
            if ($result['success']) {
                $displayData = array_map(function($row) {
                    return [
                        'registration_id' => $row[0],
                        'academic_year' => $row[1], 
                        'school_location' => $row[2],
                        'alias_school' => $row[3],
                        'grade' => $row[4],
                        'student_name' => $row[5],
                        'progress' => $row[6]
                    ];
                }, $filteredData);
                return redirect('/enrollment/import')
                    ->with($result)
                    ->with('imported_data', $displayData);
            }
            
            return redirect('/enrollment/import')->with('status', $result);
        } catch (\Exception $e) {
            \Log::emergency("File:" . $e->getFile() . "Line:" . $e->getLine() . "Message:" . $e->getMessage());

            return redirect('/enrollment/import')
            ->with('error', 'An error occurred while processing the import: ' . $e->getMessage());
        }
    }
}
