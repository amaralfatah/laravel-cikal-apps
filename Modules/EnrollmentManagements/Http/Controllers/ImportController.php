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
                        'progress' => $row[6],
                        'accepted' => $row[7]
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
