<?php

namespace App\Http\Controllers\Tuition;

use App\BusinessEntities;
use App\BusinessLocation;
use App\BusinessUnits;
use App\CoaMappingTuition;
use App\Http\Controllers\Controller;
use App\Services\Imports\ImportTuitionService;
use App\Tuition;
use App\Utils\TransactionUtil;
use App\Utils\Util;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Maatwebsite\Excel\Facades\Excel;
use Modules\Accounting\Entities\JournalEntry;
use Modules\Accounting\Entities\PaymentDetail;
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
                    // Convert to snake case before adding additional data
                    $rowData['invoice_type'] = toSnakeCase($rowData['invoice_type']);
                    $rowData['grade'] = toSnakeCase($rowData['grade']);
                    $rowData['payment_term'] = toSnakeCase($rowData['payment_term']);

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

            // Log converted data
            \Log::info('Importing Excel Data', [
                'total_rows' => count($importedData),
                'headers' => $headers,
                'data' => collect($importedData)->map(function ($row) use ($headers) {
                    $excelData = array_intersect_key($row, array_flip($headers));
                    return array_map(function ($value) {
                        return is_null($value) ? 'null' : $value;
                    }, $excelData);
                })->toArray(),
            ], JSON_PRETTY_PRINT);

            // Declare variables with snake case values
            $i_student_id = $importedData[0]['student_id'];
            $i_student_name = $importedData[0]['student_name'];
            $i_academic_year = $importedData[0]['academic_year'];
            $i_school_location = $importedData[0]['school_location'];
            $i_alias_school = $importedData[0]['alias_school'];
            $i_bu = $importedData[0]['bu'];
            $i_grade = $importedData[0]['grade']; // Already snake case
            $i_payment_term = $importedData[0]['payment_term']; // Already snake case
            $i_discounts_ctm = $importedData[0]['discounts_ctm'];
            $i_discounts_siblings = $importedData[0]['discounts_siblings'];
            $i_discounts_marketing = $importedData[0]['discounts_marketing'];
            $i_discounts_annual = $importedData[0]['discounts_annual'];
            $i_discounts_others = $importedData[0]['discounts_others'];
            $i_invoice_date = $importedData[0]['invoice_date'];
            $i_invoice_number = $importedData[0]['invoice_number'];
            $i_due_date = $importedData[0]['due_date'];
            $i_invoice_amount = $importedData[0]['invoice_amount'];
            $i_invoice_type = $importedData[0]['invoice_type']; // Already snake case
            $i_period = $importedData[0]['period'];

            // Additional request data
            $i_business_location_id = $validated['payment_list_filter_location_id'];
            $i_business_locations_sites_id = $validated['payment_list_filter_site_id'];
            $i_business_units_id = $validated['payment_list_filter_unit_id'];
            $i_business_id = $businessId;

            // Log variables
            \Log::info('Import Variables', [
                'Excel Data' => [
                    'i_student_id' => $i_student_id,
                    'i_student_name' => $i_student_name,
                    'i_academic_year' => $i_academic_year,
                    'i_school_location' => $i_school_location,
                    'i_alias_school' => $i_alias_school,
                    'i_bu' => $i_bu,
                    'i_grade' => $i_grade,
                    'i_payment_term' => $i_payment_term,
                    'i_discounts_ctm' => $i_discounts_ctm,
                    'i_discounts_siblings' => $i_discounts_siblings,
                    'i_discounts_marketing' => $i_discounts_marketing,
                    'i_discounts_annual' => $i_discounts_annual,
                    'i_discounts_others' => $i_discounts_others,
                    'i_invoice_date' => $i_invoice_date,
                    'i_invoice_number' => $i_invoice_number,
                    'i_due_date' => $i_due_date,
                    'i_invoice_amount' => $i_invoice_amount,
                    'i_invoice_type' => $i_invoice_type,
                    'i_period' => $i_period
                ],
                'Request Data' => [
                    'i_business_location_id' => $i_business_location_id,
                    'i_business_locations_sites_id' => $i_business_locations_sites_id,
                    'i_business_units_id' => $i_business_units_id,
                    'i_business_id' => $i_business_id
                ]
            ], JSON_PRETTY_PRINT);

            // Database transaction
            \DB::beginTransaction();
            try {
                foreach ($importedData as $data) {
                    // Create tuition record
                    $tuition = Tuition::create($data);

                    // Get COA mapping using snake case values
                    $coaMapping = CoaMappingTuition::where([
                        'invoice_type' => $data['invoice_type'],
                        'grade' => $data['grade'],
                        'payment_term' => $data['payment_term']
                    ])->first();

                    if (!$coaMapping) {
                        throw new \Exception('COA Mapping not found for the given criteria');
                    }

                    // Create payment detail
                    $payment_detail = new PaymentDetail();
                    $payment_detail->created_by_id = auth()->id();
                    $payment_detail->transaction_type = 'tuition_import';
                    $payment_detail->save();

                    // Create journal entries
                    $this->createJournalEntries($data, $coaMapping, $payment_detail);
                }

                \DB::commit();

                return redirect()->back()->with('status', [
                    'success' => true,
                    'msg' => 'Berhasil mengimpor ' . count($importedData) . ' data'
                ]);

            } catch (\Exception $e) {
                \DB::rollBack();
                \Log::error('Import Error', [
                    'message' => $e->getMessage(),
                    'trace' => $e->getTraceAsString()
                ]);

                return redirect()->back()->with('status', [
                    'success' => false,
                    'msg' => 'Gagal mengimpor data: ' . $e->getMessage()
                ]);
            }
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

    private function createJournalEntries($data, $coaMapping, $payment_detail)
    {
        try {
            DB::beginTransaction();

            // Format amount properly
            $amount = preg_replace('/[^0-9]/', '', $data['invoice_amount']);

            // Create payment detail
            $payment_detail = new PaymentDetail();
            $payment_detail->created_by_id = auth()->id();
            $payment_detail->payment_type_id = 4; // Default payment type for tuition
            $payment_detail->transaction_type = 'tuition_import';
            $payment_detail->save();

            // Generate transaction number
            $transaction_number = generateUniqueNumber();

            // Create debit entry (Using billing_debet_coa_id)
            $journal_entry = new JournalEntry();
            $journal_entry->created_by_id = auth()->id();
            $journal_entry->payment_detail_id = $payment_detail->id;
            $journal_entry->transaction_number = $transaction_number;
            $journal_entry->location_id = $data['business_location_id'];
            $journal_entry->business_sites_id = $data['business_locations_sites_id'];
            $journal_entry->business_units_id = $data['business_units_id'];
            $journal_entry->currency_id = 54; // Default currency for tuition
            $journal_entry->chart_of_account_id = $coaMapping->billing_debet_coa_id;
            $journal_entry->transaction_type = 'tuition_import';
            $journal_entry->date = $data['invoice_date'];
            $date = explode('-', $data['invoice_date']);
            $journal_entry->month = $date[1];
            $journal_entry->year = $date[0];
            $journal_entry->debit = $amount;
            $journal_entry->manual_entry = 0; // Karena ini import, bukan manual
            $journal_entry->notes = "Tuition Invoice - {$data['student_name']} - {$data['invoice_number']}";
            $journal_entry->save();

            // Log activity for debit entry
            activity()
                ->on($journal_entry)
                ->withProperties(['id' => $journal_entry->id])
                ->log('Create Journal Entry (Debit) - Tuition Import');

            // Create credit entry (Using billing_credit_coa_id)
            $journal_entry = new JournalEntry();
            $journal_entry->created_by_id = auth()->id();
            $journal_entry->payment_detail_id = $payment_detail->id;
            $journal_entry->transaction_number = $transaction_number;
            $journal_entry->location_id = $data['business_location_id'];
            $journal_entry->business_sites_id = $data['business_locations_sites_id'];
            $journal_entry->business_units_id = $data['business_units_id'];
            $journal_entry->currency_id = 1; // Default currency, sesuaikan jika perlu
            $journal_entry->chart_of_account_id = $coaMapping->billing_credit_coa_id;
            $journal_entry->transaction_type = 'tuition_import';
            $journal_entry->date = $data['invoice_date'];
            $date = explode('-', $data['invoice_date']);
            $journal_entry->month = $date[1];
            $journal_entry->year = $date[0];
            $journal_entry->credit = $amount;
            $journal_entry->manual_entry = 0; // Karena ini import, bukan manual
            $journal_entry->notes = "Tuition Invoice - {$data['student_name']} - {$data['invoice_number']}";
            $journal_entry->save();

            // Log activity for credit entry
            activity()
                ->on($journal_entry)
                ->withProperties(['id' => $journal_entry->id])
                ->log('Create Journal Entry (Credit) - Tuition Import');

            DB::commit();
            return [
                'success' => true,
                'transaction_number' => $transaction_number
            ];

        } catch (\Exception $e) {
            DB::rollBack();
            \Log::error('Journal Entry Creation Error:', [
                'message' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            return [
                'success' => false,
                'error' => $e->getMessage()
            ];
        }
    }

}