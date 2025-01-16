<?php

namespace App\Http\Controllers\Tuition;

use App\BusinessEntities;
use App\BusinessLocation;
use App\BusinessUnits;
use App\Http\Controllers\Controller;
use App\Services\Imports\ImportTuitionService;
use App\Tuition;
use App\Utils\TransactionUtil;
use App\Utils\Util;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Maatwebsite\Excel\Facades\Excel;
use PhpOffice\PhpSpreadsheet\IOFactory;

class ImportController extends Controller
{
    protected ImportTuitionService $importTuitionService;

    public function __construct(ImportTuitionService $ImportTuitionService)
    {
        $this->importTuitionService = $ImportTuitionService;
    }

    public function index()
    {
        $tuitions = Tuition::limit(25)->get();

        return view('tuition.import.index', compact(
            'tuitions'
        ));
    }

    public function store(Request $request)
    {
        try {
            // Validate request
            $validated = $request->validate([
                'tuition_files' => 'required|mimes:xlsx,xls|max:2048',
                'payment_list_filter_location_id' => 'required',
                'payment_list_filter_site_id' => 'required',
                'payment_list_filter_unit_id' => 'required',
            ]);

            $businessId = session('user.business_id');
            if (!$businessId) {
                throw new \Exception('Business ID not found in session');
            }

            $file = $request->file('tuition_files');
            if (!$file || !$file->isValid()) {
                throw new \Exception('Invalid file upload');
            }

            // Load spreadsheet
            $spreadsheet = \PhpOffice\PhpSpreadsheet\IOFactory::load($file);
            $worksheet = $spreadsheet->getActiveSheet();
            $headers = [];
            $importedData = [];

            // Get headers from first row
            foreach ($worksheet->getRowIterator(1, 1) as $row) {
                $cellIterator = $row->getCellIterator();
                $cellIterator->setIterateOnlyExistingCells(false);
                foreach ($cellIterator as $cell) {
                    $value = trim($cell->getValue());
                    if (!empty($value)) {
                        $headers[] = $value;
                    }
                }
            }

            if (empty($headers)) {
                throw new \Exception('No headers found in Excel file');
            }

            // Process data rows
            $highestRow = $worksheet->getHighestRow();
            for ($rowIndex = 2; $rowIndex <= $highestRow; $rowIndex++) {
                $rowData = [];
                $hasData = false;

                foreach ($headers as $columnIndex => $header) {
                    $value = $worksheet->getCellByColumnAndRow($columnIndex + 1, $rowIndex)->getValue();
                    if (!empty($value)) {
                        $hasData = true;
                    }
                    $rowData[$header] = $value;
                }

                if ($hasData) {
                    // Add additional data
                    $rowData = array_merge($rowData, [
                        'business_location_id' => $validated['payment_list_filter_location_id'],
                        'business_locations_sites_id' => $validated['payment_list_filter_site_id'],
                        'business_units_id' => $validated['payment_list_filter_unit_id'],
                        'business_id' => $businessId,
                    ]);

                    $importedData[] = $rowData;
                }
            }

            if (empty($importedData)) {
                throw new \Exception('No valid data found in Excel file');
            }

            // Log import data
            \Log::info('Importing Excel Data', [
                'total_rows' => count($importedData),
                'headers' => $headers
            ]);

            // Database transaction
            \DB::beginTransaction();
            try {
                foreach ($importedData as $data) {
                    Tuition::create($data);
                }
                \DB::commit();
            } catch (\Exception $e) {
                \DB::rollBack();
                throw new \Exception('Failed to save data: ' . $e->getMessage());
            }

            return redirect()->back()->with('status', [
                'success' => true,
                'msg' => 'Berhasil mengimpor ' . count($importedData) . ' data'
            ]);

        } catch (\Exception $e) {
            \Log::error('Import Error', [
                'message' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);

            return redirect()->back()->with('status', [
                'success' => false,
                'msg' => 'Gagal mengimpor data: ' . $e->getMessage()
            ]);
        }
    }







//    protected $transactionUtil;
//
//    public function __construct(TransactionUtil $transactionUtil)
//    {
//        $this->transactionUtil = $transactionUtil;
//    }
//
//    public function index()
//    {
//        $importFields = instruction_import();
//        $businessId = request()->session()->get('user.business_id');
//        $businessLocations = BusinessLocation::forDropdown($businessId);
//        $businessSites = BusinessEntities::forDropdown($businessId);
//        $businessUnits = BusinessUnits::forDropdown($businessId);
//
//        $transactions = DB::table('transactions as t')
//            ->select([
//                'c.contact_id as student_id',
//                'c.name as student_name',
//                DB::raw('YEAR(t.transaction_date) as academic_year'),
//                'bl.name as school_location',
//                'bls.alias as alias_school', // Using business_locations_sites
//                'bu.name as bu_name',
//                't.grade',
//                DB::raw("CONCAT(t.pay_term_number, ' ', t.pay_term_type) as payment_term"),
//                DB::raw('COALESCE(t.discount_ctm, 0) as discount_ctm'),
//                DB::raw('COALESCE(t.discount_sibling, 0) as discounts_siblings'),
//                DB::raw('COALESCE(t.discount_marketing, 0) as discounts_marketing'),
//                DB::raw('COALESCE(t.discount_annual, 0) as discounts_annual_tuition_fee'),
//                DB::raw('COALESCE(t.discount_other, 0) as discounts_others'),
//                't.transaction_date as invoice_date',
//                't.invoice_no',
//                't.due_date_at as due_date',
//                't.final_total as invoice_amount',
//                't.invoice_type',
//                't.period'
//            ])
//            ->leftJoin('contacts as c', 't.contact_id', '=', 'c.id')
//            ->leftJoin('business_locations as bl', 't.location_id', '=', 'bl.id')
//            ->leftJoin('business_locations_sites as bls', 't.business_sites_id', '=', 'bls.business_sites_id')
//            ->leftJoin('business_units as bu', function($join) {
//                $join->on('t.business_units_id', '=', 'bu.id')
//                    ->where('bu.is_active', '=', 1);
//            })
//            ->where('t.business_id', $businessId)
//            ->where('t.type', 'sell')
//            ->orderBy('t.transaction_date', 'desc')
//            ->limit(15)
//            ->get();
//
//        return view('tuition.import.index', compact(
//            'importFields', 'businessLocations', 'businessSites', 'businessUnits', 'transactions'
//        ));
//    }
//
//    public function store(Request $request)
//    {
//        try {
//            $validator = Validator::make($request->all(), [
//                'enrollment_files' => 'required|mimes:xlsx,xls|max:10240',
//                'location_id' => 'required',
//                'sites_id' => 'required',
//                'units_id' => 'required',
//            ]);
//
//            if ($validator->fails()) {
//                return redirect()->back()->with('status', [
//                    'success' => false,
//                    'msg' => 'Validation failed: ' . implode(', ', $validator->errors()->all())
//                ]);
//            }
//
//            $file = $request->file('enrollment_files');
//            $spreadsheet = IOFactory::load($file->getPathname());
//            $worksheet = $spreadsheet->getActiveSheet();
//            $rows = $worksheet->toArray();
//
//            // Remove header row
//            $header = array_shift($rows);
//
//            DB::beginTransaction();
//
//            $business_id = request()->session()->get('user.business_id');
//            $user_id = request()->session()->get('user.id');
//            $created_at = now();
//
//            $successCount = 0;
//            $errors = [];
//
//            $allowedInvoiceTypes = [
//                'Tuition Fee', 'Annual Fee', 'Fieldtrips', 'Late Charges',
//                'Sales of Merchandise & Uniform', 'Others', 'Psikotes', 'Events',
//                'Student Development', 'Daycare & Pop Up'
//            ];
//
//            foreach ($rows as $index => $row) {
//                try {
//                    if (empty(array_filter($row))) continue;
//
//                    $rowData = [
//                        'student_id' => $row[0],
//                        'student_name' => $row[1],
//                        'academic_year' => $row[2],
//                        'school_location' => $row[3],
//                        'alias_school' => $row[4],
//                        'bu' => $row[5],
//                        'grade' => $row[6],
//                        'payment_term' => $row[7],
//                        'discount_ctm' => $row[8] ?? 0,
//                        'discount_sibling' => $row[9] ?? 0,
//                        'discount_marketing' => $row[10] ?? 0,
//                        'discount_annual' => $row[11] ?? 0,
//                        'discount_other' => $row[12] ?? 0,
//                        'invoice_date' => $row[13],
//                        'invoice_no' => $row[14],
//                        'due_date' => $row[15],
//                        'invoice_amount' => $row[16],
//                        'invoice_type' => $row[17],
//                        'period' => $row[18]
//                    ];
//
//                    $validator = Validator::make($rowData, [
//                        'student_id' => 'required',
//                        'student_name' => 'required|string',
//                        'academic_year' => 'required|numeric',
//                        'school_location' => 'required',
//                        'grade' => 'required',
//                        'payment_term' => 'required',
//                        'invoice_date' => 'required|date_format:Y-m-d',
//                        'due_date' => 'required|date_format:Y-m-d',
//                        'invoice_amount' => 'required|numeric',
//                        'invoice_type' => ['required', 'string', Rule::in($allowedInvoiceTypes)],
//                        'period' => 'required',
//                        'discount_ctm' => 'nullable|numeric',
//                        'discount_sibling' => 'nullable|numeric',
//                        'discount_marketing' => 'nullable|numeric',
//                        'discount_annual' => 'nullable|numeric',
//                        'discount_other' => 'nullable|numeric',
//                    ]);
//
//                    if ($validator->fails()) {
//                        throw new \Exception("Row " . ($index + 2) . ": " . implode(", ", $validator->errors()->all()));
//                    }
//
//                    // Generate transaction number if not provided
//                    $invoice_no = $rowData['invoice_no'] ?: $this->transactionUtil->generateReferenceNumber('tuition_fee', $request->location_id);
//
//                    // Insert or update contact
//                    $contact = DB::table('contacts')
//                        ->where('contact_id', $rowData['student_id'])
//                        ->where('business_id', $business_id)
//                        ->first();
//
//                    $contactData = [
//                        'business_id' => $business_id,
//                        'business_entities_id' => $request->sites_id,
//                        'business_sites_id' => $request->sites_id,
//                        'business_units_id' => $request->units_id,
//                        'type' => 'student',
//                        'name' => $rowData['student_name'],
//                        'contact_id' => $rowData['student_id'],
//                        'contact_status' => 'active',
//                        'created_by' => $user_id,
//                        'updated_at' => $created_at,
//                    ];
//
//                    $contact_id = $contact ? $contact->id : DB::table('contacts')->insertGetId($contactData + ['created_at' => $created_at]);
//
//                    if ($contact) {
//                        DB::table('contacts')->where('id', $contact_id)->update($contactData);
//                    }
//
//                    // Insert transaction
//                    $transactionData = [
//                        'business_id' => $business_id,
//                        'location_id' => $request->location_id,
//                        'business_sites_id' => $request->sites_id,
//                        'business_units_id' => $request->units_id,
//                        'type' => 'sell',
//                        'status' => 'final',
//                        'contact_id' => $contact_id,
//                        'transaction_date' => $rowData['invoice_date'],
//                        'due_date_at' => $rowData['due_date'],
//                        'invoice_no' => $invoice_no,
//                        'invoice_type' => $rowData['invoice_type'],
//                        'grade' => $rowData['grade'],
//                        'period' => $rowData['period'],
//                        'discount_ctm' => $rowData['discount_ctm'],
//                        'discount_sibling' => $rowData['discount_sibling'],
//                        'discount_marketing' => $rowData['discount_marketing'],
//                        'discount_annual' => $rowData['discount_annual'],
//                        'discount_other' => $rowData['discount_other'],
//                        'final_total' => $rowData['invoice_amount'],
//                        'created_by' => $user_id,
//                        'created_at' => $created_at,
//                        'updated_at' => $created_at,
//                    ];
//
//                    DB::table('transactions')->insert($transactionData);
//                    $successCount++;
//
//                } catch (\Exception $e) {
//                    $errors[] = $e->getMessage();
//                }
//            }
//
//            if (!empty($errors)) {
//                DB::rollBack();
//                return redirect()->back()->with('status', [
//                    'success' => false,
//                    'msg' => 'Import failed. Errors: ' . implode("; ", $errors)
//                ]);
//            }
//
//            DB::commit();
//            return redirect()->back()->with('status', [
//                'success' => true,
//                'msg' => "Successfully imported {$successCount} records"
//            ]);
//
//        } catch (\Exception $e) {
//            DB::rollBack();
//            return redirect()->back()->with('status', [
//                'success' => false,
//                'msg' => 'Import failed: ' . $e->getMessage()
//            ]);
//        }
//    }
}