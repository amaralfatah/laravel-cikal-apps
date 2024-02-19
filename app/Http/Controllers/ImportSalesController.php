<?php

namespace App\Http\Controllers;

use App\BusinessEntities;
use App\BusinessLocation;
use App\BusinessUnits;
use App\Contact;
use App\Product;
use App\Services\Imports\ImportSaleService;
use App\TaxRate;
use App\Transaction;
use App\TypesOfService;
use App\Unit;
use App\Utils\BusinessUtil;
use App\Utils\ModuleUtil;
use App\Utils\ProductUtil;
use App\Utils\TransactionUtil;
use App\Variation;
use DB;
use Excel;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

class ImportSalesController extends Controller
{
	/**
	 * All Utils instance.
	 */
	protected $productUtil;

	protected $businessUtil;

	protected $transactionUtil;

	protected $moduleUtil;

    protected $importSaleService;
	/**
	 * Constructor
	 *
	 * @param ProductUtils $product
	 * @return void
	 */
	public function __construct(
		ProductUtil     $productUtil,
		BusinessUtil    $businessUtil,
		TransactionUtil $transactionUtil,
		ModuleUtil      $moduleUtil,
        ImportSaleService $importSaleService,
	)
	{
		$this->productUtil     = $productUtil;
		$this->businessUtil    = $businessUtil;
		$this->transactionUtil = $transactionUtil;
		$this->moduleUtil      = $moduleUtil;
		$this->importSaleService      = $importSaleService;
	}

	/**
	 * Display a listing of the resource.
	 *
	 * @return \Illuminate\Http\Response
	 */
	public function index()
	{
		if (!auth ()->user ()->can ( 'sell.create' )) {
			abort ( 403, 'Unauthorized action.' );
		}

		$business_id = request ()->session ()->get ( 'user.business_id' );

		$imported_sales = Transaction::where ( 'business_id', $business_id )
		                             ->where ( 'type', 'sell' )
		                             ->whereNotNull ( 'import_batch' )
		                             ->with ( [ 'sales_person' ] )
		                             ->select ( 'id', 'import_batch', 'import_time', 'invoice_no', 'created_by' )
		                             ->orderBy ( 'import_batch', 'desc' )
		                             ->get ()
		;

		$imported_sales_array = [];
		foreach ($imported_sales as $sale) {
			$imported_sales_array[$sale->import_batch]['import_time'] = $sale->import_time;
			$imported_sales_array[$sale->import_batch]['created_by']  = $sale->sales_person->user_full_name;
			$imported_sales_array[$sale->import_batch]['invoices'][]  = $sale->invoice_no;
		}

		$import_fields = $this->importSaleService->getDefaultHeader();

		return view ( 'import_sales.index' )->with ( compact ( 'imported_sales_array', 'import_fields' ) );
	}

	/**
	 * Preview imported data and map columns with sale fields
	 *
	 * @return \Illuminate\Http\Response
	 */
	public function preview(Request $request )
	{
		if (!auth ()->user ()->can ( 'sell.create' )) {
			abort ( 403, 'Unauthorized action.' );
		}

		$notAllowed = $this->businessUtil->notAllowedInDemo ();
		if (!empty( $notAllowed )) {
			return $notAllowed;
		}

		$business_id = request ()->session ()->get ( 'user.business_id' );

		if ($request->hasFile ( 'sales' )) {

            $file_name = $this->importSaleService->storeAsTemp($request->sales);
			$parsed_array = $this->importSaleService->getExelData( $file_name );
            $defaultFields= $this->importSaleService->getDefaultHeader();
            $import_fields = collect($defaultFields)->map(function($item){
                return $item['label'];
            })->toArray();

            $headers     = $parsed_array[0];
            $body = array_slice($parsed_array, 1);
            $match_array =  $this->importSaleService->findMatchingFields($headers,  $import_fields);
            $dateKey = collect($match_array)->search('date');
            $parsed_array = $this->importSaleService->convertDateToExelDateFormat($dateKey, $headers, $body);

            $business_locations = BusinessLocation::forDropdown ( $business_id );
			$businessSites = BusinessEntities::forDropdown ( $business_id );
			$businessUnits = BusinessUnits::forDropdown ( $business_id );

			 return view ( 'import_sales.preview' )->with ( compact ( 'parsed_array', 'import_fields', 'file_name', 'business_locations','businessSites','businessUnits', 'match_array' ) );
		}
	}

	public function __parseData($file_name)
	{

		$array = Excel::toArray ( [], public_path ( 'uploads/temp/' . $file_name ) )[0];

		//remove blank columns from headers
		$headers = array_filter ( $array[0] );

		//Remove header row
		unset( $array[0]);
		$parsed_array[] = $headers;
		foreach ($array as $row) {
			$temp = [];
			foreach ($row as $k => $v) {
				if (array_key_exists ( $k, $headers )) {
					$temp[] = $v;
				}
			}
			$parsed_array[] = $temp;
		}

		return $parsed_array;
	}

	/**
	 * Import sales to database
	 *
	 * @return \Illuminate\Http\Response
	 */
	public function import(Request $request)
	{
		if (!auth ()->user ()->can ( 'sell.create' )) {
			abort ( 403, 'Unauthorized action.' );
		}

		try {
			DB::beginTransaction ();


			$file_name     = $request->input ( 'file_name' );
			$import_fields = $request->input ( 'import_fields' );
			$group_by      = $request->input ( 'group_by' );
			$location_id   = $request->input ( 'location_id' );
			$business_sites_id = !blank($request->input ( 'sites_id' )) ? $request->input ( 'sites_id' ) : null;
			$business_units_id= !blank($request->input ( 'units_id' )) ? $request->input ( 'units_id' ) : null ;
			$business_id   = $request->session ()->get ( 'user.business_id' );
            $user_id  = $request->session ()->get ( 'user.id' );

            $formatted_sales_data = $this->importSaleService->reformatExelData($file_name, $import_fields, $group_by, $location_id, $business_sites_id ?? null , $business_units_id ?? null  );
			//Set maximum php execution time
			ini_set ( 'max_execution_time', 0 );
			ini_set ( 'memory_limit', -1 );

            $this->importSaleService->save($user_id, $formatted_sales_data, $business_id, $location_id, $business_sites_id ?? null, $business_units_id?? null );


            DB::commit ();

			$output = [
				'success' => 1,
				'msg'     => __ ( 'lang_v1.sales_imported_successfully' ),
			];
		}
		catch ( \Exception $e ) {
			DB::rollBack ();
			\Log::emergency ( 'File:' . $e->getFile () . 'Line:' . $e->getLine () . 'Message:' . $e->getMessage () );

			$output = [
				'success' => 0,
				'msg'     => $e->getMessage (),
			];
            $this->importSaleService->unlinkFile();

			return redirect ( 'import-sales' )->with ( 'notification', $output );
		}

        $this->importSaleService->unlinkFile();

		return redirect ( 'import-sales' )->with ( 'status', $output );
	}

	/**
	 * Deletes all sales from a batch
	 *
	 * @return \Illuminate\Http\Response
	 */
	public function revertSaleImport($batch)
	{
		if (!auth ()->user ()->can ( 'sell.delete' )) {
			abort ( 403, 'Unauthorized action.' );
		}

		try {
			$business_id = request ()->session ()->get ( 'user.business_id' );

			$sales = Transaction::where ( 'business_id', $business_id )
			                    ->where ( 'type', 'sell' )
			                    ->where ( 'import_batch', $batch )
			                    ->get ()
			;
			//Begin transaction
			DB::beginTransaction ();
			foreach ($sales as $sale) {
				$this->transactionUtil->deleteSale ( $business_id, $sale->id );
			}

			DB::commit ();

			$output = [ 'success' => 1, 'msg' => __ ( 'lang_v1.import_reverted_successfully' ) ];
		}
		catch ( \Exception $e ) {
			DB::rollBack ();
			\Log::emergency ( 'File:' . $e->getFile () . 'Line:' . $e->getLine () . 'Message:' . $e->getMessage () );

			$output = [
				'success' => 0,
				'msg'     => trans ( 'messages.something_went_wrong' ),
			];
		}

		return redirect ( 'import-sales' )->with ( 'status', $output );
	}
}
