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

            // Database transaction
            DB::beginTransaction();
            try {
                foreach ($importedData as $data) {
                    // Create tuition record
                    $tuition = Tuition::create($data);

                    // Get COA mapping using snake case values
                    $coaMapping = CoaMappingTuition::where([
                        'invoice_type' => toSnakeCase($data['invoice_type']),
                        'grade' => toSnakeCase($data['grade']),
                        'payment_term' => toSnakeCase($data['payment_term'])
                    ])->first();

                    if (!$coaMapping) {
                        if (!CoaMappingTuition::where('invoice_type', toSnakeCase($data['invoice_type']))->exists()) {
                            throw new \Exception('COA Mapping not found for the given invoice type: ' . $data['invoice_type']);
                        }
                        if (!CoaMappingTuition::where('grade', toSnakeCase($data['grade']))->exists()) {
                            throw new \Exception('COA Mapping not found for the given grade: ' . $data['grade']);
                        }
                        if (!CoaMappingTuition::where('payment_term', toSnakeCase($data['payment_term']))->exists()) {
                            throw new \Exception('COA Mapping not found for the given payment term: ' . $data['payment_term']);
                        }
                        throw new \Exception('COA Mapping not found for the given criteria');
                    }

                    // Create payment detail
                    $payment_detail = new PaymentDetail();
                    $payment_detail->created_by_id = auth()->id();
                    $payment_detail->transaction_type = 'tuition_import';
                    $payment_detail->save();

                    // Create journal entries and transaction
                    $this->createJournalEntries($data, $coaMapping, $payment_detail);
                }

                DB::commit();

                return redirect()->back()->with('status', [
                    'success' => true,
                    'msg' => 'Berhasil mengimpor ' . count($importedData) . ' data'
                ]);

            } catch (\Exception $e) {
                DB::rollBack();
                Log::error('Import Error', [
                    'message' => $e->getMessage(),
                    'trace' => $e->getTraceAsString()
                ]);

                return redirect()->back()->with('status', [
                    'success' => false,
                    'msg' => 'Gagal mengimpor data: ' . $e->getMessage()
                ]);
            }
        } catch (\Exception $e) {
            Log::error('Import Error', [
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

            // Generate transaction number
            $transaction_number = generateUniqueNumber();

            // Create transaction
            $transaction = new \App\Transaction();
            $transaction->business_id = $data['business_id'];
            $transaction->business_units_id = $data['business_units_id'];
            $transaction->business_entities_id = $data['business_locations_sites_id'];
            $transaction->business_sites_id = $data['business_locations_sites_id'];
            $transaction->location_id = $data['business_location_id'];
            $transaction->type = 'tuition';
            $transaction->status = 'final';
            $transaction->ref_no = $data['invoice_number'];
            $transaction->invoice_no = $data['invoice_number'];
            $transaction->transaction_date = $data['invoice_date'];
            $transaction->final_total = $amount;
            $transaction->created_by = auth()->id();
            $transaction->save();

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
            $journal_entry->manual_entry = 0;
            $journal_entry->notes = "Tuition Invoice - {$data['student_name']} - {$data['invoice_number']}";
            $journal_entry->save();

            // Update transaction with journal entry id
            $transaction->journal_entry_id = $journal_entry->id;
            $transaction->journal_no = $transaction_number;
            $transaction->save();

            // Create credit entry (Using billing_credit_coa_id)
            $journal_entry = new JournalEntry();
            $journal_entry->created_by_id = auth()->id();
            $journal_entry->payment_detail_id = $payment_detail->id;
            $journal_entry->transaction_number = $transaction_number;
            $journal_entry->location_id = $data['business_location_id'];
            $journal_entry->business_sites_id = $data['business_locations_sites_id'];
            $journal_entry->business_units_id = $data['business_units_id'];
            $journal_entry->currency_id = 54; // Default currency for tuition
            $journal_entry->chart_of_account_id = $coaMapping->billing_credit_coa_id;
            $journal_entry->transaction_type = 'tuition_import';
            $journal_entry->date = $data['invoice_date'];
            $date = explode('-', $data['invoice_date']);
            $journal_entry->month = $date[1];
            $journal_entry->year = $date[0];
            $journal_entry->credit = $amount;
            $journal_entry->manual_entry = 0;
            $journal_entry->notes = "Tuition Invoice - {$data['student_name']} - {$data['invoice_number']}";
            $journal_entry->save();

            // Log activity
            activity()
                ->on($journal_entry)
                ->withProperties(['id' => $journal_entry->id])
                ->log('Create Journal Entry - Tuition Import');

            DB::commit();
            return [
                'success' => true,
                'transaction_number' => $transaction_number
            ];

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Journal Entry Creation Error:', [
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