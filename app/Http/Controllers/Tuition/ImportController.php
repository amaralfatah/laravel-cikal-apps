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

        $transactions = DB::table('transactions as t')
            ->select(
                'c.contact_id as student_id',
                'c.name',
                't.grade',
                't.period',
                't.discount_ctm',
                't.discount_sibling',
                't.discount_annual',
                't.discount_other',
                't.type',
                't.transaction_date as sell_date'
            )
            ->leftJoin('contacts as c', 't.contact_id', '=', 'c.id')
            ->where('t.business_id', 1)
            ->where('t.type', 'sell')
            ->orderBy('t.transaction_date', 'desc')
            ->limit(15)
            ->get();

        return view('tuition.import.index', compact(
            'importFields', 'businessLocations', 'businessSites', 'businessUnits', 'transactions'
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
                    if (empty(array_filter($row))) {
                        continue;
                    }

                    $rowData = [
                        'student_id' => $row[0],
                        'name' => $row[1],
                        'grade' => $row[2],
                        'period' => $row[3],
                        'discount_ctm' => $row[4] ?? 0,
                        'discount_sibling' => $row[5] ?? 0,
                        'discount_annual' => $row[6] ?? 0,
                        'discount_other' => $row[7] ?? 0,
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

                    // Generate transaction number
                    $ref_no = $this->transactionUtil->generateReferenceNumber('tuition_fee', $request->location_id);

                    // Insert or update contact
                    $contact = DB::table('contacts')
                        ->where('contact_id', $rowData['student_id'])
                        ->where('business_id', $business_id)
                        ->first();

                    $contactData = [
                        'business_id' => $business_id,
                        'business_entities_id' => $request->sites_id,
                        'business_sites_id' => $request->sites_id,
                        'business_units_id' => $request->units_id,
                        'type' => 'student',
                        'name' => $rowData['name'],
                        'contact_id' => $rowData['student_id'],
                        'contact_status' => 'active',
                        'created_by' => $user_id,
                        'updated_at' => $created_at,
                    ];

                    if (!$contact) {
                        $contactData['created_at'] = $created_at;
                        $contact_id = DB::table('contacts')->insertGetId($contactData);
                    } else {
                        $contact_id = $contact->id;
                        DB::table('contacts')
                            ->where('id', $contact_id)
                            ->update($contactData);
                    }

                    // Calculate total amount and final total
//                    $total_amount = $this->transactionUtil->calculateTuitionFee($rowData['grade']);
//                    $total_discount = $rowData['discount_ctm'] + $rowData['discount_sibling'] +
//                        $rowData['discount_annual'] + $rowData['discount_other'];
//                    $final_total = $total_amount - $total_discount;

                    // Insert transaction
                    $transactionData = [
                        'business_id' => $business_id,
                        'location_id' => $request->location_id,
                        'business_sites_id' => $request->sites_id,
                        'business_units_id' => $request->units_id,
                        'type' => 'sell',
                        'status' => 'final',
                        'contact_id' => $contact_id,
                        'transaction_date' => $created_at,
                        'invoice_no' => $ref_no,
                        'invoice_type' => 'tuition_fee',
                        'grade' => $rowData['grade'],
                        'period' => $rowData['period'],
//                        'total_before_tax' => $total_amount,
                        'discount_ctm' => $rowData['discount_ctm'],
                        'discount_sibling' => $rowData['discount_sibling'],
                        'discount_annual' => $rowData['discount_annual'],
                        'discount_other' => $rowData['discount_other'],
//                        'final_total' => $final_total,
                        'created_by' => $user_id,
                        'created_at' => $created_at,
                        'updated_at' => $created_at,
                    ];

                    DB::table('transactions')->insert($transactionData);
                    $successCount++;

                } catch (\Exception $e) {
                    $errors[] = $e->getMessage();
                }
            }

            if (!empty($errors)) {
                DB::rollBack();
                return redirect()
                    ->back()
                    ->with('status', [
                        'success' => false,
                        'msg' => 'Import failed. Errors: ' . implode("; ", $errors)
                    ]);
            }

            DB::commit();
            return redirect()
                ->back()
                ->with('status', [
                    'success' => true,
                    'msg' => "Successfully imported {$successCount} records"
                ]);

        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()
                ->back()
                ->with('status', [
                    'success' => false,
                    'msg' => 'Import failed: ' . $e->getMessage()
                ]);
        }
    }
}