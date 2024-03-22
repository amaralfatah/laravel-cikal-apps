<?php

namespace Modules\EnrollmentManagements\Services;


use App\BusinessEntities;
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
     * @param $alias
     * @return int|mixed|null
     */
    public function getUnitsId($alias): mixed
    {
        // -- TODO: this is not business_units_id but entities_id please FIXME: [Change to business_units]
        return BusinessEntities::where('name', 'LIKE', '%' . $alias . '%')->first()?->id;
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
     * @param $request
     * @return void
     * @throws \Exception
     */
    public function enrollmentData($importedData, $request): void
    {
        $is_valid  = true;
        $error_msg = '';

        $totalRows      = count($importedData);
        $enrollmentData = [];
        $businessId     = request()?->session()->get('user.business_id');
        $userId         = request()?->session()->get('user.id');

        foreach ($importedData as $key => $value) {
            // -- Contact data
            $contactData['type']         = 'customer';
            $contactData['first_name']   = $value[5];
            $contactData['name']         = $contactData['first_name'];
            $contactData['email']        = $value[8];
            $contactData['mobile']       = $value[9];
            $contactData['business_id']  = $businessId;
            $contactData['parent_name']  = $value[4];
            $contactData['parent_email'] = $value[8];
            $contactData['unit_id']      = $request->unit_id;
            $contactData['created_by']   = $userId;

            if (empty($contactData['contact_id'])) {
                $refCount                  = $this->transactionUtil->setAndGetReferenceCount('contacts');
                $contactData['contact_id'] = $this->commonUtil->generateReferenceNumber('contacts', $refCount);
            }

            // -- Package / Product Data
            $productData['name'] = $value[15] . ' ' . trim($value[0]);
            $package             = $this->productCreateOrFirst($productData);

            // -- Transaction Data
            $transactions['discount_name']                   = $value[16];
            $transactions['invoice_no']                      = $value[17];
            $transactions['amount']                          = $value[18];
            $transactions['total_be_paid']                   = $value[19];
            $transactions['discount_amount']                 = $value[20];
            $transactions['invoice_date']                    = $value[21];
            $transactions['invoice_due_date']                = $value[22];
            $transactions['enrollment_period']               = $value[23];
            $transactions['multiple_channel']                = $value[24];
            $transactions['payment_method']                  = $value[25];
            $transactions['installment_period']              = $value[26];
            $transactions['payment_status_enrollment_notes'] = $value[27];
            $transactions['remark_by_amr']                   = $value[28];
            $transactions['remark_by_fta']                   = $value[29];
            $transactions['product']                         = $package;

            // --  Enrollment main data
            $isAccepted                            = $value[7];
            $acceptanceMapping                     = [
                'No'      => 0,
                'Not Yet' => 1,
                'Yes'     => 2
            ];
            $enrollmentMainData['is_accept']       = $acceptanceMapping[$isAccepted] ?? null;
            $enrollmentMainData['grade_id']        = $this->getGradeId($value[3]);
            $enrollmentMainData['registration_no'] = $this->generateRegistrationId();
            $enrollmentMainData['progress']        = $value[6];

            // -- Enrollment detail data
            $enrollmentDetails['academic_year']           = $value[0];
            $enrollmentDetails['registration_student_id'] = $this->generateRegistrationId();
            $enrollmentDetails['product_id']              = $package?->id;

            // -- Enrollment Student Registration
            // -- TODO: first_start_year, first_end_year, term is not completed task
            // -- FIXME
            $enrollmentStudentRegister['database']        = $value[10];
            $enrollmentStudentRegister['req_date']        = convert_date_excel($value[11]);
            $enrollmentStudentRegister['validation_date'] = convert_date_excel($value[12]);
            $enrollmentStudentRegister['student_status']  = $value[13];
            $enrollmentStudentRegister['pic_membership']  = $value[14];

            // -- Final process of data
            $enrollmentData[] = [
                'contact'                     => $contactData,
                'enrollment_main'             => $enrollmentMainData,
                'enrollment_detail'           => $enrollmentDetails,
                'enrollment_student_register' => $enrollmentStudentRegister,
                'product_name'                => $productData,
                'transactions'                => $transactions
            ];
            // var_dump(Date::excelToDateTimeObject($value[11])->format('Y-m-d'));
        }

        $this->saveBulkContactWithTransactions($enrollmentData);
    }

    /**
     * @param $data
     * @return void
     */
    public function saveBulkContactWithTransactions($data): void
    {
        foreach ($data as $item) {
            $contact         = Contact::create($item['contact']);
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
                $item['transactions']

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
            EnrollmentManagements::create($mainData);
        } catch (Exception $e) {

        }
    }

    /**
     * @param $contact
     * @param $enrollmentDetail
     * @param $masterData
     * @param $registerData
     * @return void
     */
    public function saveEnrollmentDetailsBulk(
        $contact,
        $enrollmentDetail,
        $masterData,
        $registerData,
        $transaction
    ): void {
        try {
            // -- Enrollment master data detail
            $detailRegisters = $this->saveStudentRegister($registerData, $transaction);
            $detail          = [
                'academic_year'           => $enrollmentDetail['academic_year'],
                'product_id'              => $enrollmentDetail['product_id'],
                'registration_student_id' => $detailRegisters->id,
                'contact_id'              => $contact->id,
            ];
            $details         = EnrollmentDetails::create($detail);
            $this->saveEnrollmentMain($details, $masterData);
            $this->saveTransactions($contact, $transaction);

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
     */
    private function saveTransactions($contact, $sellData)
    {
        $requireData      = $this->transactionWithPaymentData($contact, $sellData);
        $transactionFinal = $requireData['transaction_data'];
        $sellFinal        = $requireData['sell_lines_data'];
        $notes            = $requireData['notes'];
        $this->storeTransactions($transactionFinal, $sellFinal, $notes);
    }

    /**
     * @param $contact
     * @param $sellData
     * @return array[]
     */
    public function transactionWithPaymentData($contact, $sellData): array
    {
        $products = $sellData['product'];
        // -- check discount name & get id
        $discountData                = Category::where('name', $sellData['discount_name'])?->first();
        $discount['name']            = $discountData->name;
        $discount['business_id']     = auth()->user()->id;
        $discount['category_id']     = $discountData->id;
        $discount['discount_type']   = 'fixed';
        $discount['discount_amount'] = $sellData['discount_amount'];
        $discountId                  = Discount::create($discount);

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
            'discount_id'                => $discountId->id,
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
    public function storeTransactions($transactions, $formattedData, $notes = null)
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
    public function storeSellTransactions($transactions, $line, $notes = null)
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
    public function storeTransactionPayments($transactions, $notes)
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
        $paymentsFormatted[] = new TransactionPayment($payments);
        $transactions->payment_lines()->saveMany($paymentsFormatted);
    }

    public function createOrSelectDiscounts($discounts)
    {
        $idExists = $discounts->exists();
        if ($idExists) {
            $discount = Discount::where('id', $discounts->id)->first();
        }else {

        }
    }
}
