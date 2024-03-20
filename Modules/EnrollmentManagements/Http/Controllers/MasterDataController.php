<?php

namespace Modules\EnrollmentManagements\Http\Controllers;

use App\BusinessEntities;
use App\BusinessLocation;
use App\BusinessUnits;
use Illuminate\Contracts\Support\Renderable;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\DB;
use Modules\EnrollmentManagements\Services\ImportService;
use PhpParser\Node\Stmt\TryCatch;

class MasterDataController extends Controller
{

    protected ImportService $importService;

    public function __construct() {
        $this->importService = (new ImportService());
    }

    /**
     * Display a listing of the resource.
     * @return Renderable
     */
    public function index()
    {
        return view('enrollmentmanagements::master_data.index');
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
     * @throws \Throwable
     */
    public function store(Request $request)
    {
        Try {
			ini_set('max_execution_time', 0);
			ini_set('memory_limit', -1);

            if ($request->hasFile('enrollment_files')) {
                $file = $request->file('enrollment_files');
                $parsedArray = \Excel::toArray([], $file);

                $importedData = array_splice($parsedArray[0], 1);
                $importedData = array_filter($importedData, function($row) {
                    return !is_null($row[0]);
                });

                return $importedData;
                $businessId            = $request->session()->get('user.business_id');
				$userId                = $request->session()->get('user.id');

				$formated_data = [];

				$is_valid  = true;
				$error_msg = '';

				$totalRows = count($importedData);
                $businessLocations = BusinessLocation::where('business_id', $businessId)->get();
				$businessSite = BusinessEntities::where('business_id', $businessId)->get();
				$businessUnits = BusinessUnits::where('business_id', $businessId)->get();
				DB::beginTransaction();
                foreach ($importedData as $key => $value) {
                    //Check if any column is missing
					if (count($value) < 37) {
						$is_valid  = false;
						$error_msg = 'Some of the columns are missing. Please, use latest CSV file template.';
						break;
					}

                    $rowNo = $key + 1;
                }
            }
        }
        catch (\Exception $e){

        }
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
