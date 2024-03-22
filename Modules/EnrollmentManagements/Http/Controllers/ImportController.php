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
     * @return Application|RedirectResponse|Redirector|void
     * @throws \Throwable
     */

    public function store(Request $request)
    {
        try {
            ini_set('max_execution_time', 0);
            ini_set('memory_limit', -1);

            if ($request->hasFile('enrollment_files')) {
                $file        = $request->file('enrollment_files');
                $parsedArray = \Excel::toArray([], $file);

                $importedData     = array_splice($parsedArray[0], 1);
                $importedData     = array_filter($importedData, static function ($row) {
                    return !is_null($row[0]);
                });
                $uniqueFirstNames = [];
                $filteredData     = [];

                foreach ($importedData as $row) {
                    $firstName = $row[5];
                    if (!in_array($firstName, $uniqueFirstNames)) {
                        $uniqueFirstNames[] = $firstName;
                        $filteredData[]     = $row;
                    }
                }
                DB::beginTransaction();
                $this->importService->enrollmentData($filteredData, $request);
                DB::commit();
            }
            $output = [
                    'success' => 1,
                    'msg'     => __ ( 'lang_v1.success' ),
                    ];
        } catch (\Exception $e) {
            $output = [
				'success' => 0,
				'msg'     => $e->getMessage (),
			];
            DB::rollBack();
            return redirect ( '/enrollment/monitoring' )->with ( 'notification', $output );
        }
        return redirect ( '/enrollment/monitoring' )->with ( 'status', $output );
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
