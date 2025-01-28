<?php

namespace Modules\EnrollmentManagements\Services;


use App\BusinessEntities;
use App\BusinessLocationSite;
use App\BusinessUnits;
use App\Category;
use App\Contact;
use App\Discount;
use App\Events\ProductsCreatedOrModified;
use App\Events\TransactionPaymentAdded;
use App\Product;
use App\Transaction;
use App\TransactionPayment;
use App\TransactionSellLine;
use App\TypesOfService;
use App\Utils\ModuleUtil;
use App\Utils\ProductUtil;
use App\Utils\TransactionUtil;
use App\Utils\Util;
use App\Variation;
use App\VariationLocationDetails;
use DB;
use Doctrine\DBAL\Exception;
use Modules\EnrollmentManagements\Entities\EnrollmentDetails;
use Modules\EnrollmentManagements\Entities\EnrollmentManagements;
use Modules\EnrollmentManagements\Entities\EnrollmentStudentGrades;
use Modules\EnrollmentManagements\Entities\EnrollmentStudentRegistrations;

class ImportService
{
    protected TransactionUtil $transactionUtil;
    protected Util            $commonUtil;
    protected ProductUtil     $productUtil;
    protected ModuleUtil      $moduleUtil;

    public function __construct()
    {
        $this->transactionUtil = (new TransactionUtil());
        $this->commonUtil      = (new Util());
        $this->productUtil     = (new ProductUtil());
        $this->moduleUtil      = (new ModuleUtil());
    }

    /**
     * @param  int  $min
     * @param  int  $max
     * @param  int  $length
     * @return string
     * @throws \Exception
     */
    public function generateRegistrationId(int $min = 100000000000, int $max = 999999999999, int $length = 12): string
    {
        $usedNumbers = [];
        do {
            $number = random_int($min, $max);
            $number = str_pad($number, $length, '0', STR_PAD_LEFT);
        } while (in_array($number, $usedNumbers));
        $usedNumbers[] = $number;
        return $number;
    }

    /**
     * @param $name
     * @return int|mixed|null
     */
    public function getGradeId($name): mixed
    {
        return EnrollmentStudentGrades::where('name', 'LIKE', '%' . $name . '%')->first()?->id;
    }

    /**
     * @param $importedData
     * @return array|null
     * @throws \Throwable
     */
    public function enrollmentData($importedData): ?array 
    {
        try {
            $requiredFields = [
                'Registration ID',
                'Academic Year', 
                'School Location',
                'Alias School',
                'Apply for Grade',
                'Student Name',
                'Progress'
            ];
            DB::beginTransaction();
            $is_valid = true;
            $error_msg = '';
            
            foreach ($importedData as $key => $value) {
                $row = $key + 1;
                
                if (count($value) !== count($requiredFields)) {
                    $is_valid = false;
                    $error_msg = "The number of columns in row {$row} does not match the required template.";
                    break;
                }
                
                // Cek apakah registration_no sudah ada
                $existingEnrollment = EnrollmentManagements::with('enrollmentDetail')->where('registration_no', $value[0])->first();

                // Generate atau cari produk berdasarkan tahun akademik dan grade
                $package = $this->createOrFindPackage($value[1], $value[4]);

                // Buat atau cari kontak
                $contact = $this->createOrFindContact($value);
                if ($existingEnrollment) {
                    // Update existing data
                    // dd($existingEnrollment);
                    $studentRegistration = EnrollmentStudentRegistrations::where('id', $existingEnrollment->enrollmentDetail->registration_student_id)->first();
                    
                    $studentRegistration->update([
                        'academic_year' => $value[1],
                        'school_location' => $value[2],
                        'database' => '',
                        'reg_date' => $studentRegistration->reg_date,
                        'validate_date' => $studentRegistration->validate_date,
                        'student_status' => $studentRegistration->student_status,
                        'pic_membership' => $studentRegistration->pic_membership,
                    ]);
                    

                    $enrollmentDetail = EnrollmentDetails::find($existingEnrollment->enrollmentDetail->id);
                    $schoolLocation = BusinessLocationSite::where('name', $value[2])->orWhere('alias', $value[3])->first();
                    $enrollmentDetail->update([
                        'contact_id' => $contact->id,
                        'registration_student_id' => $studentRegistration->id,
                        'academic_year' => $value[1],
                        'product_id' => $package->id,
                        'business_locations_sites_id' => $schoolLocation ? $schoolLocation->id : null
                    ]);
                    
                    $gradeId = $this->getGradeId($value[4]);
                    $existingEnrollment->update([
                        'enrollment_detail_id' => $enrollmentDetail->id,
                        'grade_id' => $gradeId,
                        'progress' => $value[6],
                        'is_accept' => $existingEnrollment->is_accept,
                        'registration_no' => $value[0]
                    ]);

                    // Update transaction if exists
                    if ($studentRegistration->transaction_id) {
                        $this->updateTransaction($contact, $value, $package, $studentRegistration->transaction_id);
                    } else {
                        // Create new transaction if doesn't exist
                        $this->processTransaction($contact, $value, $package);
                    }

                } else {
                    // Create new data
                    // Buat registrasi siswa
                    $studentRegistration = $this->createStudentRegistration($value);
                    $schoolLocation = BusinessLocationSite::where('name', $value[2])->orWhere('alias', $value[3])->first();
                    // Buat detail enrollment
                    $enrollmentDetail = $this->createEnrollmentDetail(
                        $contact, 
                        $studentRegistration, 
                        $value[1],  // Academic Year
                        $package,
                        $schoolLocation ? $schoolLocation->id : null
                    );

                    // Buat manajemen enrollment
                    $this->createEnrollmentManagement(
                        $enrollmentDetail, 
                        $value[4],   // Apply for Grade
                        $value[6],   // Progress
                        $value[0]    // Register ID
                    );

                    // Proses transaksi jika ada informasi pembayaran
                    $this->processTransaction($contact, $value, $package);
                }
            }

            if ($is_valid) {
                DB::commit();
                return [
                    'success' => 1,
                    'msg' => __('lang_v1.success')
                ];
            } else {
                DB::rollBack();
                return [
                    'success' => 0,
                    'msg' => $error_msg
                ];
            }
        } catch (\Exception $e) {
            DB::rollBack();
            dd($e);
            \Log::error('Import Error: ' . $e->getMessage());
            return [
                'success' => 0,
                'msg' => $e->getMessage()
            ];
        }
    }


    /**
     * Menentukan student status berdasarkan progress dan accepted
     * 
     * @param string $progress
     * @return string
     */
    private function determineStudentStatus($progress)
    {
        $statusMapping = [
            'Completed' => 'Active',
            'In Progress' => 'Processing',
            'Not Started' => 'New Registration',
            'Cancelled' => 'Cancelled'
        ];
    
        // Jika ada mapping yang sesuai, gunakan itu
        if (isset($statusMapping[$progress])) {
            return $statusMapping[$progress];
        }
    
        // Jika tidak ada mapping yang sesuai, gunakan default
        return 'New Registration';
    }
    

    private function createOrFindPackage($academicYear, $grade)
    {
        $packageName = "Enrollment {$academicYear} - Grade {$grade}";
        
        $existingPackage = Product::where('name', $packageName)->first();
        if ($existingPackage) {
            return $existingPackage;
        }

        return Product::create([
            'name' => $packageName,
            'business_id' => request()->session()->get('user.business_id'),
            'created_by' => request()->session()->get('user.id'),
            'type' => 'single',
            'unit_id' => 1,  // Default unit
            'enable_stock' => 0
        ]);
    }

    private function createOrFindContact($value)
    {
        return Contact::firstOrCreate(
            [
                'first_name' => $value[5],  // Student Name
                'business_id' => request()->session()->get('user.business_id')
            ],
            [
                'type' => 'customer',
                'name' => $value[5],
                'email' => $value[8] ?? null,
                'mobile' => $value[9] ?? null,
                'created_by' => request()->session()->get('user.id')
            ]
        );
    }

    private function createStudentRegistration($value)
    {
        return EnrollmentStudentRegistrations::create([
            // 'id' => $value[0],
            'academic_year' => $value[1],
            'school_location' => $value[2],
            'database' => '',
            'reg_date' => now(),
            'validate_date' => now(),
            'student_status' => "",
            'pic_membership' => '',
        ]);
    }

    private function createEnrollmentDetail($contact, $studentRegistration, $academicYear, $package, $schoolLocationId)
    {
        return EnrollmentDetails::create([
            'contact_id' => $contact->id,
            'registration_student_id' => $studentRegistration->id,
            'academic_year' => $academicYear,
            'product_id' => $package->id,
            'business_locations_sites_id' => $schoolLocationId
        ]);
    }

    private function createEnrollmentManagement($enrollmentDetail, $grade, $progress, $registration_no)
    {
        $gradeId = $this->getGradeId($grade);
        
        return EnrollmentManagements::create([
            'enrollment_detail_id' => $enrollmentDetail->id,
            'grade_id' => $gradeId,
            'progress' => $progress,
            'is_accept' => "",
            'registration_no' => $registration_no
        ]);
    }

    private function updateTransaction($contact, $value, $package, $transactionId)
    {
        // Skip if no total amount
        if (empty($value[10])) {
            return null;
        }

        $transaction = Transaction::find($transactionId);
        if ($transaction) {
            $transaction->update([
                'payment_status' => $value[15] ?? 'due',
                'final_total' => $value[10],
                'transaction_date' => $value[11] ? date('Y-m-d', strtotime($value[11])) : $transaction->transaction_date,
                'due_date_at' => $value[12] ? date('Y-m-d', strtotime($value[12])) : $transaction->due_date_at
            ]);

            // Update or create payment
            $payment = TransactionPayment::where('transaction_id', $transaction->id)->first();
            if ($payment) {
                $payment->update([
                    'amount' => $value[10],
                    'method' => $value[14] ?? 'cash',
                    'paid_on' => $value[11] ? date('Y-m-d', strtotime($value[11])) : $payment->paid_on
                ]);
            } else {
                TransactionPayment::create([
                    'transaction_id' => $transaction->id,
                    'amount' => $value[10],
                    'method' => $value[14] ?? 'cash',
                    'paid_on' => $value[11] ? date('Y-m-d', strtotime($value[11])) : now()
                ]);
            }
        }

        return $transaction;
    }

    private function processTransaction($contact, $value, $package)
    {
        // Hanya proses transaksi jika ada total amount
        if (empty($value[10])) {
            return null;
        }

        $transaction = Transaction::create([
            'business_id' => request()->session()->get('user.business_id'),
            'created_by' => auth()->user()->id,
            'location_id' => request()->location_id,
            'business_entities_id' => request()->location_id,
            'business_sites_id' => request()->sites_id,
            'business_units_id' => request()->units_id,
            'contact_id' => $contact->id,
            'type' => 'sell',
            'status' => 'final',
            'payment_status' => $value[15] ?? 'due',  // Payment Status
            'final_total' => $value[10],  // Total Amount
            'transaction_date' => $value[11] ? date('Y-m-d', strtotime($value[11])) : now(),  // Invoice Date
            'due_date_at' => $value[12] ? date('Y-m-d', strtotime($value[12])) : null,  // Invoice Due Date
            'invoice_no' => $value['invoice_no'] ?? null,
            'discount_type' => 'fixed',
            'discount_amount' => 0,
            'commission_agent' => null,
            'pay_term_type' => null,
            'pay_term_number' => null,
            'discount_sibling' => 0,
            'discount_annual' => 0, 
            'discount_other' => 0,
            'grade' => null,
            'period' => null,
            'invoice_type' => 'sell'
        ]);

        // Tambahkan pembayaran jika ada
        if ($transaction) {
            TransactionPayment::create([
                'transaction_id' => $transaction->id,
                'amount' => $value[10],
                'method' => $value[14] ?? 'cash',  // Payment Channel
                'paid_on' => $value[11] ? date('Y-m-d', strtotime($value[11])) : now()
            ]);
        }

        return $transaction;
    }



    private function mapAcceptanceStatus($status) {
        $acceptanceMapping = [
            'No' => 0,
            'Not Yet' => 1,
            'Yes' => 2
        ];
        return $acceptanceMapping[$status] ?? null;
    }


    /**
     * @param $data
     * @return void
     */
    public function saveBulkContactWithTransactions($data): void
    {
        foreach ($data as $item) {
            $contactCheck         = //Contact::create($item['contact']);
                Contact::where('first_name', $item['contact']['first_name']);
            if ($contactCheck->exists()) {
                $contact = Contact::where('first_name', $item['contact']['first_name'])->first();
            } else {
                $contact = Contact::create($item['contact']);
            }
            $opening_balance = 0;
            if (!empty($opening_balance)) {
                $this->transactionUtil->createOpeningBalanceTransaction(auth()->user()->business_id, $contact->id,
                    $opening_balance, auth()->user()->id, false);
            }
            $this->transactionUtil->activityLog($contact, 'imported contact ' . $contact->first_name);
            $this->saveEnrollmentDetailsBulk(
                $contact,
                $item['enrollment_detail'],
                $item['enrollment_main'],
                $item['enrollment_student_register'],
                $item['transactions'],
                $item['discounts']

            );
        }
    }

    /**
     * @param $data
     * @param $masterData
     * @return void
     */
    public function saveEnrollmentMain($data, $masterData): void
    {
        try {
            $mainData = [
            'enrollment_detail_id' => $data->id,
            'is_accept'            => $masterData['is_accept'],
            'grade_id'             => $masterData['grade_id'],
            'registration_no'      => $masterData['registration_no'],
            'progress'             => $masterData['progress'],
        ];
        EnrollmentManagements::updateOrCreate(
            ['enrollment_detail_id' => $data->id],
            $mainData
        );

        } catch (Exception $e) {

        }
    }

    /**
     * @param $contact
     * @param $enrollmentDetail
     * @param $masterData
     * @param $registerData
     * @param $transaction
     * @param $discountData
     * @return void
     */
    public function saveEnrollmentDetailsBulk(
        $contact,
        $enrollmentDetail,
        $masterData,
        $registerData,
        $transaction,
        $discountData
    ): void {
        try {
            // -- Enrollment master data detail
            $detailRegisters = $this->saveStudentRegister($registerData, $transaction);
            $detail = [
                'academic_year'           => $enrollmentDetail['academic_year'],
                'product_id'              => $enrollmentDetail['product_id'],
                'registration_student_id' => $detailRegisters->id,
                'contact_id'              => $contact->id,
            ];
            $enrollmentDetail = EnrollmentDetails::updateOrCreate(
                ['registration_student_id' => $detailRegisters->id],
                $detail
            );
            $this->saveEnrollmentMain($enrollmentDetail, $masterData);
            $this->saveTransactions($contact, $transaction, $discountData);

        } catch (\Exception $e) {
            dd($e->getMessage());
        }
    }

    /**
     * @param $registerData
     * @return EnrollmentStudentRegistrations
     */
    public function saveStudentRegister($registerData, $transactions): EnrollmentStudentRegistrations
    {
        try {
            $register = [
                'database'        => $registerData['database'],
                'req_date'        => $registerData['req_date'],
                'validation_date' => $registerData['validation_date'],
                'student_status'  => $registerData['student_status'],
                'pic_membership'  => $registerData['pic_membership'],
            ];
        } catch (\Exception $e) {
            dd($e->getMessage());
        }
        return EnrollmentStudentRegistrations::create($register);
    }

    public function productCreateOrFirst($productData): ?Product
    {
        // -- Package / Product
        $packageName  = $productData['name'];
        $checkPackage = Product::where('name', $packageName)->exists();
        if ($checkPackage) {
            $packages = $this->productQuery($packageName);
        } else {
            $packages = $this->createProduct($packageName);
        }
        return $packages;
    }

    /**
     * @param  string|null  $name
     * @return Product|null
     */
    public function productQuery(string $name = null): ?Product
    {
        $query = Product::join('units', 'products.unit_id', '=', 'units.id')
                        ->join('variations as v', 'v.product_id', '=', 'products.id')
                        ->whereNull('v.deleted_at')
                        ->where('products.type', '!=', 'modifier')
        ;
        $query->with('product_locations');
        $query->with('product_sites');
        $query->with('product_units');
        $query->with('product_variations');
        $query->select(
            'products.id',
            'v.id as variation_id',
            'products.name as product',
            'products.type',
            'units.actual_name as unit',
            'products.sku',
            'products.image',
            'products.enable_stock',
            'products.is_inactive',
            'products.not_for_selling',
            'products.product_custom_field1', 'products.product_custom_field2', 'products.product_custom_field3',
            'products.product_custom_field4', 'products.product_custom_field5', 'products.product_custom_field6',
            'products.product_custom_field7', 'products.product_custom_field8', 'products.product_custom_field9',
            'products.product_custom_field10', 'products.product_custom_field11', 'products.product_custom_field12',
            'products.product_custom_field13', 'products.product_custom_field14', 'products.product_custom_field15',
            'products.product_custom_field16', 'products.product_custom_field17', 'products.product_custom_field18',
            'products.product_custom_field19', 'products.product_custom_field20',
            'products.alert_quantity'
        );
        if ($name != null) {
            $query->where('products.name', $name);
        }
        return $query?->first();
    }

    public function createProduct($data): Product
    {
        $package                        = [];
        $package['business_id']         = auth()->user()->business_id;
        $package['created_by']          = auth()->user()->id;
        $package['name']                = $data;
        $package['location_id']         = request()->location_id;
        $package['business_sites_id']   = request()->sites_id;
        $package['business_units_id']   = request()->units_id;
        $package['image']               = '';
        $package['product_description'] = $data;
        $package['enable_stock']        = 0;
        $package['type']                = 'single';
        $package['unit_id']             = 1;
        $package['barcode_type']        = 'C128';
        //Create new product
        $product = Product::create($package);

        $sku          = $this->productUtil->generateProductSku($product->id);
        $product->sku = $sku;
        $product->save();
        $product->product_locations()->sync($package['location_id']);
        $product->product_sites()->sync($package['business_sites_id']);
        $product->product_units()->sync($package['business_units_id']);
        $this->productUtil->createSingleProductVariation($product, $product->sku,
            0, 0, 0, 0, 0);
        $variationId = Variation::where('product_id', $product->id)
                                ->first()->id;

        $data = [
            'product_id'        => $product->id,
            'location_id'       => request()->location_id,
            'variation_id'      => $variationId,
            'business_sites_id' => request()->sites_id,
            'business_units_id' => request()->units_id,
            'qty_available'     => 0,
        ];

        VariationLocationDetails::create($data);
        event(new ProductsCreatedOrModified($product, 'added'));

        return $product;
    }

    /**
     * @param $contact
     * @param $sellData
     * @param $discountData
     */
    private function saveTransactions($contact, $sellData, $discountData)
    {
        $requireData      = $this->transactionWithPaymentData($contact, $sellData, $discountData);
        $transactionFinal = $requireData['transaction_data'];
        $sellFinal        = $requireData['sell_lines_data'];
        $notes            = $requireData['notes'];
        $this->storeTransactions($transactionFinal, $sellFinal, $notes);
    }

    /**
     * @param $contact
     * @param $sellData
     * @param $discountData
     * @return array[]
     */
    public function transactionWithPaymentData($contact, $sellData, $discountData): array
    {
        $products = $sellData['product'];
        $discounts = $discountData;
        $totalDiscount = $sellData['discount_amount'];

        $priceItem = $sellData['total_be_paid'] * 1;

        $finalTotal = $priceItem - $totalDiscount;

        $variationId      = Variation::where('product_id', $products->id)
                                     ->first()->id;
        $transactionsData = [
            'invoice_no'           => $sellData['invoice_no'],
            'business_id'          => auth()->user()->business_id,
            'created_by'           => auth()->user()->id,
            'location_id'          => request()->location_id,
            'business_entities_id' => request()->location_id,
            'business_sites_id'    => request()->sites_id,
            'business_units_id'    => request()->units_id,
            'status'               => 'final',
            'payment_status'       => 'due',
            'contact_id'           => $contact->id,
            'final_total'          => $finalTotal,
            'transaction_date'     => convert_date_excel($sellData['invoice_date']),
            'discount_type'        => 'fixed',
            'discount_amount'      => $totalDiscount,
            'commission_agent'     => null,
            'pay_term_type'        => null,
            'pay_term_number'      => null,
            'discount_sibling'     => 0,
            'discount_annual'      => 0,
            'discount_other'       => 0,
            'grade'                => null,
            'period'               => null,
            'invoice_type'         => 'sell',
            'type'                 => 'sell',
            'due_date_at'          => convert_date_excel($sellData['invoice_due_date'])
        ];

        $sellLinesData = [
            'product_id'                 => $products->id,
            'variation_id'               => $products->variation_id ?? $variationId,
            'quantity'                   => 1,
            'unit_price_before_discount' => $priceItem,
            'unit_price'                 => $finalTotal,
            'line_discount_type'         => null,
            'line_discount_amount'       => 0,
            'item_tax'                   => 0,
            'tax_id'                     => null,
            'unit_price_inc_tax'         => $finalTotal,
            'sell_line_note'             => '',
            'sub_unit_id'                => null,
            'discount_id'                => $discounts->id,
            'res_service_staff_id'       => null,
            'res_line_order_status'      => null,
            'so_line_id'                 => null,
            'secondary_unit_quantity'    => 0,
        ];

        $notes['note']        = '';
        $notes['note_by_amr'] = $sellData['remark_by_amr'];
        $notes['note_by_fta'] = $sellData['remark_by_fta'];
        $notes['paid_on']     = convert_date_excel($sellData['invoice_date']);
        $notes['paid_amount'] = $sellData['amount'];

        return [
            'transaction_data' => $transactionsData,
            'sell_lines_data'  => $sellLinesData,
            'notes'            => $notes
        ];
    }

    /**
     * @param $transactions
     * @param $formattedData
     * @param $notes
     */
    public function storeTransactions($transactions, $formattedData, $notes = null): void
    {
        $transaction = Transaction::create($transactions);
        // -- update employee_register_id
        $enrollmentDetail                   = EnrollmentDetails::where('contact_id', $transaction->contact_id)->first();
        $enrollmentRegister                 = EnrollmentStudentRegistrations::find($enrollmentDetail->registration_student_id);
        $enrollmentRegister->transaction_id = $transaction->id;
        $enrollmentRegister->is_billed      = 1;
        $enrollmentRegister->save();
        $this->storeSellTransactions($transaction, $formattedData, $notes);
    }

    /**
     * @param $transactions
     * @param $line
     * @param $notes
     */
    public function storeSellTransactions($transactions, $line, $notes = null): void
    {
        $sellLinesFormatted[] = new TransactionSellLine($line);
        $transactions->sell_lines()->saveMany($sellLinesFormatted);
        $this->storeTransactionPayments($transactions, $notes);
    }

    /**
     * @param $transactions
     * @param $notes
     * @return void
     */
    public function storeTransactionPayments($transactions, $notes): void
    {
        $refCount                   = $this->productUtil->setAndGetReferenceCount('sell_payment',
            auth()->user()->business_id);
        $payments['transaction_id'] = $transactions->id;
        $payments['business_id']    = $transactions->business_id;
        $payments['amount']         = $notes['paid_amount'];
        $payments['method']         = 'bank_transfer';
        $payments['payment_type']   = 'credit';
        $payments['card_type']      = 'credit';
        $payments['paid_on']        = $notes['paid_on'];
        $payments['note']           = $notes['note'] ?? $notes['note_by_amr'];
        $payments['note_by_amr']    = $notes['note_by_amr'];
        $payments['note_by_fta']    = $notes['note_by_fta'];
        $payments['payment_ref_no'] = $this->productUtil->generateReferenceNumber('sell_payment', $refCount);
        // -- saving
        $makePayments = $paymentsFormatted[] = new TransactionPayment($payments);
        $transactions->payment_lines()->saveMany($paymentsFormatted);
        $this->transactionUtil->activityLog($makePayments, 'payment_edited');
    }
}
