<?php

namespace App\Http\Controllers\Tuition;

use App\BusinessEntities;
use App\BusinessLocation;
use App\BusinessUnits;
use App\Http\Controllers\Controller;
use App\Utils\TransactionUtil;
use App\Utils\Util;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;
use PhpOffice\PhpSpreadsheet\IOFactory;

class ImportController extends Controller
{
    protected $transactionUtil;

    public function __construct(TransactionUtil $transactionUtil)
    {
        $this->transactionUtil = $transactionUtil;
    }

    public function index()
    {
        $importFields = instruction_import();
        $businessId = request()->session()->get('user.business_id');
        $businessLocations = BusinessLocation::forDropdown($businessId);
        $businessSites = BusinessEntities::forDropdown($businessId);
        $businessUnits = BusinessUnits::forDropdown($businessId);

        return view('tuition.import.index', compact(
            'importFields', 'businessLocations', 'businessSites', 'businessUnits'
        ));
    }

    public function store(Request $request)
    {
        try {
            $validator = Validator::make($request->all(), [
                'enrollment_files' => 'required|mimes:xlsx,xls|max:10240',
                'location_id' => 'required',
                'sites_id' => 'required',
                'units_id' => 'required',
            ]);

            if ($validator->fails()) {
                return redirect()
                    ->back()
                    ->with('status', [
                        'success' => false,
                        'msg' => 'Validation failed: ' . implode(', ', $validator->errors()->all())
                    ]);
            }

            if (!$request->hasFile('enrollment_files')) {
                return redirect()
                    ->back()
                    ->with('status', [
                        'success' => false,
                        'msg' => 'No file uploaded'
                    ]);
            }

            $file = $request->file('enrollment_files');
            $spreadsheet = IOFactory::load($file->getPathname());
            $worksheet = $spreadsheet->getActiveSheet();
            $rows = $worksheet->toArray();

            // Remove header row
            $header = array_shift($rows);

            // Begin transaction
            DB::beginTransaction();

            $business_id = request()->session()->get('user.business_id');
            $user_id = request()->session()->get('user.id');
            $created_at = now();

            $successCount = 0;
            $errors = [];

            foreach ($rows as $index => $row) {
                try {
                    // Skip empty rows
                    if (empty(array_filter($row))) {
                        Log::info("Skipping empty row at index: " . ($index + 2));
                        continue;
                    }

                    Log::info("Processing row " . ($index + 2), ['row_data' => $row]);

                    // Validate row data
                    $rowData = [
                        'student_id' => $row[0], // Student ID
                        'name' => $row[1], // Student Name
                        'grade' => $row[2],
                        'period' => $row[3],
                        'discount_ctm' => $row[4],
                        'discount_sibling' => $row[5],
                        'discount_annual' => $row[6],
                        'discount_other' => $row[7],
                    ];

                    $validator = Validator::make($rowData, [
                        'student_id' => 'required',
                        'name' => 'required|string',
                        'grade' => 'required',
                        'period' => 'required',
                        'discount_ctm' => 'nullable|numeric',
                        'discount_sibling' => 'nullable|numeric',
                        'discount_annual' => 'nullable|numeric',
                        'discount_other' => 'nullable|numeric',
                    ]);

                    if ($validator->fails()) {
                        throw new \Exception("Row " . ($index + 2) . ": " . implode(", ", $validator->errors()->all()));
                    }

                    // First, insert or get contact
                    $contactData = [
                        'business_id' => $business_id,
                        'business_entities_id' => $request->location_id,
                        'business_sites_id' => $request->sites_id,
                        'business_units_id' => $request->units_id,
                        'type' => 'student',
                        'name' => $rowData['name'],
                        'contact_id' => $rowData['student_id'],
                        'contact_status' => 'active',
                        'created_by' => $user_id,
                        'created_at' => $created_at,
                        'updated_at' => $created_at,
                    ];

                    // Check if contact exists
                    $contact = DB::table('contacts')
                        ->where('contact_id', $rowData['student_id'])
                        ->where('business_id', $business_id)
                        ->first();

                    if (!$contact) {
                        // Insert new contact
                        $contact_id = DB::table('contacts')->insertGetId($contactData);
                        Log::info("Created new contact", ['contact_id' => $contact_id]);
                    } else {
                        $contact_id = $contact->id;
                        Log::info("Using existing contact", ['contact_id' => $contact_id]);
                    }

                    // Then insert transaction
                    $transactionData = [
                        'business_id' => $business_id,
                        'location_id' => $request->location_id,
                        'business_sites_id' => $request->sites_id,
                        'business_units_id' => $request->units_id,
                        'type' => 'sell',
                        'status' => 'final',
                        'contact_id' => $contact_id, // Use the actual contact.id
                        'invoice_type' => 'tuition_fee',
                        'grade' => $rowData['grade'],
                        'period' => $rowData['period'],
                        'discount_ctm' => $rowData['discount_ctm'],
                        'discount_sibling' => $rowData['discount_sibling'],
                        'discount_annual' => $rowData['discount_annual'],
                        'discount_other' => $rowData['discount_other'],
                        'created_by' => $user_id,
                        'created_at' => $created_at,
                        'updated_at' => $created_at,
                    ];

                    Log::info("Inserting transaction", ['transaction_data' => $transactionData]);
                    DB::table('transactions')->insert($transactionData);

                    $successCount++;
                    Log::info("Row " . ($index + 2) . " processed successfully");
                } catch (\Exception $e) {
                    Log::error("Error processing row " . ($index + 2), [
                        'error' => $e->getMessage(),
                        'row_data' => $row ?? null
                    ]);
                    $errors[] = $e->getMessage();
                }
            }

            if (!empty($errors)) {
                Log::error('Import errors found, rolling back transaction', ['errors' => $errors]);
                DB::rollBack();
                return redirect()
                    ->back()
                    ->with('status', [
                        'success' => false,
                        'msg' => 'Import failed. Errors: ' . implode("; ", $errors)
                    ]);
            }

            DB::commit();
            Log::info('Import completed successfully', ['records_imported' => $successCount]);

            return redirect()
                ->back()
                ->with('status', [
                    'success' => true,
                    'msg' => "Successfully imported {$successCount} records"
                ]);

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Critical import error', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);

            return redirect()
                ->back()
                ->with('status', [
                    'success' => false,
                    'msg' => 'Import failed: ' . $e->getMessage()
                ]);
        }
    }
}