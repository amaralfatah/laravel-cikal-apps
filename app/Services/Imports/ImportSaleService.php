<?php

namespace App\Services\Imports;

use App\Contact;
use App\Exceptions\ImportSaleExceptions\ContactNotFoundException;
use App\Exceptions\ImportSaleExceptions\ProductNotFound;
use App\Exceptions\ImportSaleExceptions\ProductNotFoundException;
use App\Exceptions\ImportSaleExceptions\TaxNotFoundException;
use App\Exceptions\ImportSaleExceptions\UnitNotFoundException;
use App\Product;
use App\TaxRate;
use App\Transaction;
use App\TypesOfService;
use App\Unit;
use App\Utils\BusinessUtil;
use App\Utils\ModuleUtil;
use App\Utils\ProductUtil;
use App\Utils\TransactionUtil;
use App\Variation;
use App\VariationLocationDetails;
use Illuminate\Support\Carbon;
use Maatwebsite\Excel\Facades\Excel;
use PhpOffice\PhpSpreadsheet\Shared\Date;

class ImportSaleService
{

    public $header = [];
    public $body = [];
    public $data = [];
    public $userId = null;
    public $businessId = null;
    public $unit = null;
    public $tax = null;
    public $contact = null;
    public $locationId = null;
    public $businessSiteId = null;
    public $businessUnitId = null;
    public $path = 'uploads/temp/';
    public $filePath = null;

    public $unitPrice = 0;
    public $priceBeforeTax = 0;
    public $priceIncTax = 0;

    public function __construct(ProductUtil $productUtil, ModuleUtil $moduleUtil, TransactionUtil $transactionUtil, BusinessUtil $businessUtil)
    {
        $this->productUtil = $productUtil;
        $this->moduleUtil = $moduleUtil;
        $this->transactionUtil = $transactionUtil;
        $this->businessUtil = $businessUtil;

        //barcode types
        $this->barcode_types = $this->productUtil->barcode_types();
    }


    public function import($file, $import_fields, $group_by, $business_id, $location_id, $business_sites_id = null, $business_units_id = null)
    {
        $parsed_array = $this->getExelData($file);
        //Remove header row
        unset($parsed_array[0]);
        $formatted_sales_data = $this->reformatExelData($parsed_array, $import_fields, $group_by, $location_id, $business_sites_id ?? null, $business_units_id ?? null);

        //Set maximum php execution time
        ini_set('max_execution_time', 0);
        ini_set('memory_limit', -1);

        $this->save($formatted_sales_data, $business_id, $location_id, $business_sites_id ?? null, $business_units_id ?? null);
    }

    public function storeAsTemp($sales)
    {
        $file_name = time() . '_' . $sales->getClientOriginalName();
        $sales->storeAs('temp', $file_name);
        $this->filePath = $file_name;

        return $file_name;
    }

    private function getFilePath()
    {
        return $this->filePath;
    }

    public function unlinkFile()
    {
        @unlink($this->getFilePath());
        $this->filePath = null;
    }

    public function getExelData($file_name)
    {
        $this->filePath = public_path($this->path . $file_name);
        $array = Excel::toArray([], $this->filePath)[0];

        // Remove blank columns from headers
        $headers = array_filter($array[0]);
        $this->header = $headers;

        // Remove header row
        unset($array[0]);

        $this->body = collect($array)
            ->map(function ($row) use ($headers) {
                return collect($row)
                    ->filter(function ($value, $index) use ($headers) {
                        return array_key_exists($index, $headers);
                    })
                    ->values()
                    ->toArray();
            })
            ->filter(function ($innerArray) {
                // Check if at least one value is not null
                return !empty(array_filter($innerArray, function ($value) {
                        return $value !== null;
                    })) || !in_array(null, $innerArray, true);
            })
            ->toArray();

        $this->data = collect($this->body)->prepend($this->header)->toArray();
        return $this->data;
    }

    public function convertDateToExelDateFormat($dateKey, $header, $body)
    {
        //Evaluate highest matching field with the header to pre select from dropdown
        $parsed_array = collect($body)->map(function ($q) use ($dateKey) {
            if (!blank($dateKey)) {
                $q[$dateKey] = Date::excelToDateTimeObject($q[$dateKey])->format('Y-m-d h:i:s');
            }
            return $q;
        })->prepend($header)->toArray();

        return $parsed_array;
    }

    public function findMatchingFields(array $headers, array $import_fields): array
    {
        return collect($headers)->map(function ($headerValue) use ($import_fields) {
            $matchPercentage = collect($import_fields)->map(function ($importFieldValue) use ($headerValue) {
                similar_text($headerValue, $importFieldValue, $percentage);
                return $percentage;
            });

            $maxPercentage = $matchPercentage->max();
            $maxIndex = $matchPercentage->search($maxPercentage);

            return $maxPercentage >= 50 ? $maxIndex : null;
        })->toArray();
    }

    public function reformatExelData($file_name, $import_fields, $group_by, $location_id, $business_sites_id, $business_units_id)
    {
        $data = $this->getExelData($file_name);
        $imported_data = $this->getBody();


        if (!blank($group_by)) {
            $imported_data = collect($imported_data)->whereNotNull($group_by)->toArray();
        }


        $formatted_array = [];
        $invoice_number_key = array_search('invoice_no', $import_fields);
        $customer_name_key = array_search('customer_name', $import_fields);
        $customer_phone_key = array_search('customer_phone_number', $import_fields);
        $customer_email_key = array_search('customer_email', $import_fields);
        $date_key = array_search('date', $import_fields);
        $product_key = array_search('product', $import_fields);
        $sku_key = array_search('sku', $import_fields);
        $quantity_key = array_search('quantity', $import_fields);
        $unit_price_key = array_search('unit_price', $import_fields);
        $item_tax_key = array_search('item_tax', $import_fields);
        $item_discount_key = array_search('item_discount', $import_fields);
        $item_description_key = array_search('item_description', $import_fields);
        $order_total_key = array_search('order_total', $import_fields);
        $unit_key = array_search('unit', $import_fields);
        $tos_key = array_search('types_of_service', $import_fields);
        $student_id = array_search('student_id', $import_fields);
        $grade = array_search('grade', $import_fields);
        $payTermType = array_search('pay_term_type', $import_fields);
        $period = array_search('period', $import_fields);
        $discount_ctm = array_search('discount_ctm', $import_fields);
        $discount_sibling = array_search('discount_sibling', $import_fields);
        $discount_annual = array_search('discount_annual', $import_fields);
        $discount_other = array_search('discount_other', $import_fields);
        $invoice_type = array_search('invoice_type', $import_fields);

        $service_custom_field1_key = array_search('service_custom_field1', $import_fields);
        $service_custom_field2_key = array_search('service_custom_field2', $import_fields);
        $service_custom_field3_key = array_search('service_custom_field3', $import_fields);
        $service_custom_field4_key = array_search('service_custom_field4', $import_fields);
//		$business_entities_key     = array_search('business_entities', $import_fields);
//		$business_sites_key        = array_search('business_sites', $import_fields);
//		$business_units_key        = array_search('business_units', $import_fields);
        $group_by_key = !blank($group_by) ? ($import_fields[$group_by] ?? null) : null;
        $row_index = 2;

        $rules = [
            'date' => 'required|date_format:Y-m-d H:i:s',
            'invoice_no' => 'nullable|string',
            'customer_name' => 'nullable|string',
            'customer_phone_number' => 'required|string',
            'customer_email' => 'required|string',
            'product' => 'required|string',
            'sku' => 'required|string',
            'quantity' => 'nullable||numeric|int',
            'unit_price' => 'required|numeric|int',
            'item_tax' => 'nullable|numeric',
            'item_discount' => 'nullable||numeric',
            'item_description' => 'nullable|string',
            'order_total' => 'nullable|numeric|int',
            'unit' => 'nullable|string',
            'types_of_service' => 'nullable|string',
            'service_custom_field1' => 'nullable|string',
            'service_custom_field2' => 'nullable|string',
            'service_custom_field3' => 'nullable|string',
            'service_custom_field4' => 'nullable|string',
            'group_by' => 'nullable|string',
        ];


        $reformatDatas = [];
        foreach ($imported_data as $key => $value) {

            $formatted_array[$key]['invoice_no'] = $invoice_number_key !== false ? $value[$invoice_number_key] : null;
            $formatted_array[$key]['customer_name'] = $customer_name_key !== false ? $value[$customer_name_key] : null;
            $formatted_array[$key]['customer_phone_number'] = $customer_phone_key !== false ? (string)$value[$customer_phone_key] : null;
            $formatted_array[$key]['customer_email'] = $customer_email_key !== false ? $value[$customer_email_key] : null;
            $formatted_array[$key]['date'] = $date_key !== false ? Date::excelToDateTimeObject($value[$date_key])->format('Y-m-d h:i:s') : null;
            $formatted_array[$key]['product'] = $product_key !== false ? $value[$product_key] : null;
            $formatted_array[$key]['sku'] = $sku_key !== false ? $value[$sku_key] : null;
            $formatted_array[$key]['quantity'] = $quantity_key !== false ? filter_var($value[$quantity_key], FILTER_SANITIZE_NUMBER_INT) : null;
            $formatted_array[$key]['unit_price'] = $unit_price_key !== false ? filter_var($value[$unit_price_key], FILTER_SANITIZE_NUMBER_INT) : null;
            $formatted_array[$key]['item_tax'] = $item_tax_key !== false ? $value[$item_tax_key] : null;
            $formatted_array[$key]['item_discount'] = $item_discount_key !== false ? $value[$item_discount_key] : null;
            $formatted_array[$key]['item_description'] = $item_description_key !== false ? $value[$item_description_key] : null;
            $formatted_array[$key]['order_total'] = $order_total_key !== false ? filter_var($value[$order_total_key], FILTER_SANITIZE_NUMBER_INT) : null;
            $formatted_array[$key]['unit'] = $unit_key !== false ? $value[$unit_key] : null;

            $formatted_array[$key]['student_id'] = $student_id !== false ? $value[$student_id] : null;
            $formatted_array[$key]['grade'] = $grade !== false ? $value[$grade] : null;
            $formatted_array[$key]['pay_term_type'] = $payTermType !== false ? $value[$payTermType] : null;
            $formatted_array[$key]['period'] = $period !== false ? $value[$period] : null;
            $formatted_array[$key]['discount_ctm'] = $discount_ctm !== false ? $value[$discount_ctm] : null;
            $formatted_array[$key]['discount_sibling'] = $discount_sibling !== false ? $value[$discount_sibling] : null;
            $formatted_array[$key]['discount_annual'] = $discount_annual !== false ? $value[$discount_annual] : null;
            $formatted_array[$key]['discount_other'] = $discount_other !== false ? $value[$discount_other] : null;
            $formatted_array[$key]['invoice_type'] = $invoice_type !== false ? $value[$invoice_type] : null;
            $formatted_array[$key]['types_of_service'] = $tos_key !== false ? $value[$tos_key] : null;


            $formatted_array[$key]['service_custom_field1'] = $service_custom_field1_key !== false ? $value[$service_custom_field1_key] : null;
            $formatted_array[$key]['service_custom_field2'] = $service_custom_field2_key !== false ? $value[$service_custom_field2_key] : null;
            $formatted_array[$key]['service_custom_field3'] = $service_custom_field3_key !== false ? $value[$service_custom_field3_key] : null;
            $formatted_array[$key]['service_custom_field4'] = $service_custom_field4_key !== false ? $value[$service_custom_field4_key] : null;
            $formatted_array[$key]['group_by'] = $value[$group_by] ?? null;
            $formatted_array[$key]['business_entities'] = $location_id;
            $formatted_array[$key]['business_sites'] = $business_sites_id;
            $formatted_array[$key]['business_units'] = $business_units_id;

            //check empty

            if (empty($formatted_array[$key]['customer_phone_number']) && empty($formatted_array[$key]['customer_email'])) {
                throw new \Exception(__('lang_v1.email_or_phone_cannot_be_empty_in_row', ['row' => $row_index]));
            }

            if (empty($formatted_array[$key]['product']) && empty($formatted_array[$key]['sku'])) {
                throw new \Exception(__('lang_v1.product_cannot_be_empty_in_row', ['row' => $row_index]));
            }
            if (empty($formatted_array[$key]['quantity'])) {
                throw new \Exception(__('lang_v1.quantity_cannot_be_empty_in_row', ['row' => $row_index]));
            }
            if (empty($formatted_array[$key]['unit_price'])) {
                throw new \Exception(__('lang_v1.unit_price_cannot_be_empty_in_row', ['row' => $row_index]));
            }


            \Validator::make($formatted_array[$key], $rules, [
                'required' => 'The :attribute field is required' . ' on row ' . $row_index,
                'date_format' => __('lang_v1.invalid_date_format_at', ['row' => $row_index]),
            ])->validate();

            $row_index++;

//            $formatted_data = [];
//            $group_by_key = !blank($group_by) ? ($import_fields[$group_by] ?? null) : null;
//
//            if (is_array($formatted_array) || is_object($formatted_array)) {
//                foreach ($formatted_array as $array) {
//                    $formatted_data[$array['group_by']][] = $array;
//                }
//            }
        }

        return $formatted_array;
    }

    public function getDefaultHeader()
    {
        $fields = [
            'invoice_no' => ['label' => __('sale.invoice_no')],
            'customer_name' => ['label' => __('sale.customer_name')],
            'customer_phone_number' => ['label' => __('lang_v1.customer_phone_number'), 'instruction' => __('lang_v1.either_cust_email_or_phone_required')],
            'customer_email' => ['label' => __('lang_v1.customer_email'), 'instruction' => __('lang_v1.either_cust_email_or_phone_required')],
            'date' => ['label' => __('sale.sale_date'), 'instruction' => __('lang_v1.date_format_instruction')],
            'product' => ['label' => __('product.product_name'), 'instruction' => __('lang_v1.either_product_name_or_sku_required')],
            'sku' => ['label' => __('lang_v1.product_sku'), 'instruction' => __('lang_v1.either_product_name_or_sku_required')],
            'quantity' => ['label' => __('lang_v1.quantity'), 'instruction' => __('lang_v1.required')],
            'unit' => ['label' => __('lang_v1.product_unit')],
            'unit_price' => ['label' => __('sale.unit_price')],
            'item_tax' => ['label' => __('lang_v1.item_tax')],
            'item_discount' => ['label' => __('lang_v1.item_discount')],
            'item_description' => ['label' => __('lang_v1.item_description')],
            'order_total' => ['label' => __('lang_v1.order_total')],
            'student_id' => ['label' => __('lang_v1.student_id')],
            'grade' => ['label' => __('lang_v1.grade')],
            'pay_term_type' => ['label' => __('lang_v1.pay_term_type')],
            'period' => ['label' => __('lang_v1.period')],
            'discount_ctm' => ['label' => __('lang_v1.discount_ctm')],
            'discount_sibling' => ['label' => __('lang_v1.discount_sibling')],
            'discount_annual' => ['label' => __('lang_v1.discount_annual')],
            'discount_other' => ['label' => __('lang_v1.discount_other')],
            'invoice_type' => ['label' => __('lang_v1.invoice_type')],
//			'business_entities'     => ['label'  => __('Business Entities')],
//			'business_sites'        => ['label'  => __('Business Sites')],
//			'business_units'        => ['label'  => __('Business Units')],

        ];

        $is_types_service_enabled = (new ModuleUtil())->isModuleEnabled('types_of_service');

        if ($is_types_service_enabled) {
            $fields['types_of_service'] = ['label' => __('lang_v1.types_of_service')];
            $fields['service_custom_field1'] = ['label' => __('lang_v1.service_custom_field_1')];
            $fields['service_custom_field2'] = ['label' => __('lang_v1.service_custom_field_2')];
            $fields['service_custom_field3'] = ['label' => __('lang_v1.service_custom_field_3')];
            $fields['service_custom_field4'] = ['label' => __('lang_v1.service_custom_field_4')];

        }

        return $fields;
    }


    public function getHeader()
    {
        return $this->header;
    }

    public function getBody()
    {
        return $this->body;
    }

    public function getData()
    {
        return $this->data;
    }


    public function save($user_id, $data, $business_id, $location_id, $business_sites_id = null, $business_units_id = null)
    {

        $this->userId = $user_id;
        $this->businessId = $business_id;

        $import_batch = Transaction::where('business_id', $business_id)->max('import_batch');

        if (empty($import_batch)) {
            $import_batch = 1;
        } else {
            $import_batch = $import_batch + 1;
        }

        $row_index = 2;


        $sell_lines = [];
        $sell_transactions = [];
        $invoice_total = [];
        $order_total = 0;

        foreach ($data as $line_data) {
            $order_total = $this->getOrderTotal($data, $line_data);
            $sellLine = $this->syncSellLineImportData($business_id, $line_data, $row_index, $location_id, $business_sites_id, $business_units_id);
            $sell_lines[] = $sellLine;
            $order_total += ($sellLine['unit_price_inc_tax'] * ($line_data['quantity'] ?? 0));
            $row_index++;
            $sellTransaction = $this->getSellTransaction($business_id, $line_data, $row_index, $import_batch, $order_total, $location_id, $business_sites_id, $business_units_id);


            $invoiceTotal = [
                'total_before_tax' => $sellTransaction['order_total'] ?? 0,
                'tax' => 0,
            ];
            $transaction = $this->transactionUtil->createSellTransaction($business_id, $sellTransaction, $invoiceTotal, $this->userId, false);
            $this->transactionUtil->createOrUpdateSellLines($transaction, [$sellLine], $location_id, false, null, [], false);
            $this->descraseQuantity($sellLine, $location_id, $business_sites_id , $business_units_id );

            //Update payment status
            $this->transactionUtil->updatePaymentStatus($transaction->id, $transaction->final_total);

            $business_details = $this->businessUtil->getDetails($business_id);
            $pos_settings = empty($business_details->pos_settings) ? $this->businessUtil->defaultPosSettings() : json_decode($business_details->pos_settings, true);

            $business = [
                'id' => $business_id,
                'accounting_method' => request()->session()->get('business.accounting_method'),
                'location_id' => $location_id,
                'business_sites_id' => $business_sites_id,
                'business_units_id' => $business_units_id,

            ];
            $transactionPayment = $this->getTransactionPaymentData($transaction);
            $this->transactionUtil->storePayment($transaction, $transactionPayment);
            $this->transactionUtil->mapPurchaseSell($business, $transaction->sell_lines, 'purchase');
        }
    }

    private function syncSellLineImportData($business_id, $line_data, $row_index, $location_id, $business_sites_id = null, $business_units_id = null)
    {
        try {
            $sellLine = $this->getSellLine($business_id, $line_data, $row_index, $location_id, $business_sites_id, $business_units_id);
        } catch (ProductNotFoundException) {
            $product = $this->createProduct($line_data);
            $line_data['sku'] = $product->sku;
            $sellLine = $this->syncSellLineImportData($business_id, $line_data, $row_index, $location_id, $business_sites_id, $business_units_id);
        } catch (UnitNotFoundException) {
            $unit = $this->createUnit($line_data);
            $sellLine = $this->syncSellLineImportData($business_id, $line_data, $row_index, $location_id, $business_sites_id, $business_units_id);
        } catch (ContactNotFoundException) {
            $this->createContact($line_data);
            $sellLine = $this->syncSellLineImportData($business_id, $line_data, $row_index, $location_id, $business_sites_id, $business_units_id);
        } catch (TaxNotFoundException) {
            dd('acccaa');
        } catch (\Exception $e) {
            dd($e->getMessage());
        }
        return $sellLine;
    }

    private function getTransactionPaymentData($transaction)
    {
        return [
            "amount" => $transaction->final_total,
            "method" => "cash",
            "note" => null,
            "card_number" => null,
            "card_holder_name" => null,
            "card_transaction_number" => null,
            "card_type" => "credit",
            "card_month" => null,
            "card_year" => null,
            "card_security" => null,
            "cheque_number" => null,
            "bank_account_number" => null,
            "bank_account_name" => null,
            "bank_account_holder" => null,
            "paid_on" => Carbon::now()->format('Y-m-d H:i:s'),
            "transaction_id" => $transaction->id,
            "created_by" => $transaction->created_by,
            "payment_for" => $transaction->contact_id,
            "business_id" => $transaction->business_id,
            "document" => null,
        ];
    }

    private function checkDateFormat($date, $row_index)
    {
        if (!empty($date)) {
            try {
                \Carbon::parse($date);
            } catch (\Exception $e) {
                throw new \Exception(__('lang_v1.invalid_date_format_at', ['row' => $row_index]));
            }
        }
    }

    private function descraseQuantity($line, $location_id, $business_sites_id = null, $business_units_id = null)
    {
        if ($line['enable_stock']) {
            $this->productUtil->decreaseProductQuantity(
                product_id: $line['product_id'],
                variation_id: $line['variation_id'],
                location_id: $location_id,
                new_quantity: $line['quantity'],
                businessSiteId: $business_units_id ?? null,
                businessUnitId: $business_sites_id ?? null,
            );
        }

        if ($line['type'] == 'combo') {
            $line_total_quantity = $line['quantity'];
            if (!empty($line['base_unit_multiplier'])) {
                $line_total_quantity = $line_total_quantity * $line['base_unit_multiplier'];
            }

            //Decrease quantity of combo as well.
            $combo_details = [];
            foreach ($line['combo_variations'] as $combo_variation) {
                $combo_variation_obj = Variation::find($combo_variation['variation_id']);

                //Multiply both subunit multiplier of child product and parent product to the quantity
                $combo_variation_quantity = $combo_variation['quantity'];
                if (!empty($combo_variation['unit_id'])) {
                    $combo_variation_unit = Unit::find($combo_variation['unit_id']);
                    if (!empty($combo_variation_unit->base_unit_multiplier)) {
                        $combo_variation_quantity = $combo_variation_quantity * $combo_variation_unit->base_unit_multiplier;
                    }
                }

                $combo_details[] = [
                    'product_id' => $combo_variation_obj->product_id,
                    'variation_id' => $combo_variation['variation_id'],
                    'quantity' => $combo_variation_quantity * $line_total_quantity,
                ];
            }

            $this->productUtil
                ->decreaseProductQuantityCombo(
                    $combo_details,
                    $location_id,
                    $business_sites_id,
                    $business_units_id
                );
        }
    }

    private function getProductAndVariation($business_id, $line_data, $row_index)
    {
        $product = Product::where('business_id', $business_id)
            ->where('name', $line_data['product'])
            ->with(['variations'])
            ->first();
        $variation = !empty($product) ? $product->variations->first() : null;

        if (empty($variation)) {
            throw new ProductNotFoundException(__('lang_v1.import_sale_product_not_found', ['row' => $row_index, 'product_name' => $line_data['product'], 'sku' => $line_data['sku']]));
        }

        return ['product' => $product, 'variation' => $variation, 'product_sku' => $product->sku];
    }

    private function getTax($business_id, $line_data, $row_index)
    {
        $tax = null;
        if (!empty($line_data['item_tax'])) {
            $tax = TaxRate::where('business_id', $business_id)
                ->where('name', $line_data['item_tax'])
                ->first();


            if (empty($tax)) {
                throw new TaxNotFoundException(__('lang_v1.import_sale_tax_not_found', ['row' => $row_index, 'tax_name' => $line_data['item_tax']]));
            }

        }
        return $tax;
    }

    private function getUnit($line_data, $row_index)
    {
        $unit = null;
        if (!empty($line_data['unit'])) {
            $unit_name = trim($line_data['unit']);
            $unit = Unit::query()
                ->where('business_id', $this->businessId)
                ->where(function ($query) use ($unit_name) {
                    $query->where('actual_name', $unit_name)
                        ->orWhere('short_name', $unit_name);
                })
                ->first();

            if (empty($unit)) {
                throw new UnitNotFoundException(__('lang_v1.import_sale_unit_not_found', ['row' => $row_index, 'unit_name' => $unit_name]));
            }
        }

        return $unit;
    }

    private function getContact($line_data, $row_index)
    {

        $contact = Contact::query()
            ->where('business_id', $this->businessId)
            ->when(!empty($line_data['customer_name']) ,function($query) use ($line_data) {
                $query->where('name', $line_data['customer_name']);
            })
            ->when(!empty($line_data['customer_phone_number']) ,function($query) use ($line_data) {
                $query->where('mobile', $line_data['customer_phone_number']);
            })
            ->when(!empty($line_data['customer_email']) ,function($query) use ($line_data) {
                $query->where('email', $line_data['customer_email']);
            })
            ->when(!empty($line_data['student_id']) ,function($query) use ($line_data) {
                $query->where('contact_id', $line_data['student_id']);
            })
            ->first();

        if (empty($contact)) {
            throw new ContactNotFoundException(__('lang_v1.import_contact_not_found', ['row' => $row_index]));
        }

        return $contact;
    }

    private function getOrderTotal($data, $line_data)
    {
        if (!empty($line_data['customer_phone_number'])) {
            $contactId = 'customer_phone_number';
        } elseif (!empty($line_data['customer_email'])) {
            $contactId = 'customer_email';
        } elseif (!empty($line_data['student_id'])) {
            $contactId = 'student_id';
        } else {
            $contactId = null;
            return [];
        }

        $result = collect($data)->where($contactId, $line_data[$contactId])->sum(function ($item) {
            return ($item['unit_price'] - ($item['item_discount'] ?? 0)) * ($item['quantity'] ?? 1);
        });

        return $result;
    }

    private function getSellLine($business_id, $line_data, $row_index, $location_id, $business_sites_id = null, $business_units_id = null)
    {
        $this->locationId = $location_id;
        $this->businessSiteId = $business_sites_id;
        $this->businessUnitId = $business_units_id;

        $unit = $this->getUnit($line_data, $row_index);
        $this->unit = $unit;
        $tax = $this->getTax($business_id, $line_data, $row_index);
        $this->tax = $tax;
        $contact = $this->getContact($line_data, $row_index);
        $this->contact = $contact;
        // Tax
        $tax_id = $tax ? $tax->id : null;
        $item_tax = 0;

        // Discount
        $line_discount = $line_data['item_discount'] ?? 0;

        // Price
        $unit_price = $line_data['unit_price'];
        $price_before_tax = $line_data['unit_price'] - $line_discount;
        $price_inc_tax = $price_before_tax;

        if ($tax_id) {
            $tax_id = $tax->id;
            $item_tax = $this->transactionUtil->calc_percentage($price_before_tax, $tax->amount);
            $price_inc_tax = $price_before_tax + $item_tax;
        }

        $this->unitPrice = $unit_price;
        $this->priceBeforeTax = $price_before_tax;
        $this->priceIncTax = $price_inc_tax;

        $productAndVariation = $this->getProductAndVariation($business_id, $line_data, $row_index);

        // Product
        $product = $productAndVariation['product'];
        $variation = $productAndVariation['variation'];
        $line_data['sku'] = $productAndVariation['product_sku'];


        //check if date is correct
        $this->checkDateFormat($line_data['date'] ?? null, $row_index);


        $temp = [
            'product_id' => $variation->product_id,
            'variation_id' => $variation->id,
            'quantity' => $line_data['quantity'],
            'unit_price' => $unit_price,
            'unit_price_inc_tax' => $price_inc_tax,
            'line_discount_type' => 'fixed',
            'line_discount_amount' => $line_discount,
            'item_tax' => $item_tax,
            'tax_id' => $tax_id,
            'sell_line_note' => $line_data['item_description'],
            'product_unit_id' => $product->unit_id,
            'enable_stock' => $product->enable_stock,
            'type' => $product->type,
            'combo_variations' => $product->type == 'combo' ? $variation->combo_variations : [],
        ];

        $line_quantity = $line_data['quantity'];

        if ($unit) {
            $unit_name = trim($line_data['unit']);
            //Check if sub unit
            if ($unit->id != $product->unit_id) {
                $temp['sub_unit_id'] = $unit->id;
                $temp['base_unit_multiplier'] = $unit->base_unit_multiplier;
                $line_quantity = ($line_quantity * $unit->base_unit_multiplier);
            }
        }

        return $temp;
    }

    private function getSellTransaction($business_id, $line_data, $row_index, $import_batch, $order_total, $location_id, $business_sites_id = null, $business_units_id = null)
    {
        $now = \Carbon::now()->toDateTimeString();

        $totalDiscount = ($line_data['discount_amount'] ?? 0) + ($line_data['discount_sibling'] ?? 0) + ($line_data['discount_annual'] ?? 0) + ($line_data['discount_other'] ?? 0);
        $priceItem = ($line_data['unit_price'] - ($line_data['item_discount'] ?? 0)) * ($line_data['quantity'] ?? 1);
        $finalTotal = $priceItem - $totalDiscount;
        $payTermType = $line_data['pay_term_type'] ?? 'days';

        $payTermNumbers = [
            'monthly' => 1,
            'annual' => 12,
            'term' => 3,
        ];
        $payTermType = !blank($payTermNumbers[$payTermType] ?? null) ? $payTermType : 'days';
        $payTermNumber = $payTermNumbers[$payTermType] ?? 1;
        $payTermType = !blank($payTermNumbers[$payTermType] ?? null) ? 'months' : 'days';

        $sale_data = [
            'invoice_no' => $line_data['invoice_no'],
            'location_id' => $location_id,
            'business_sites_id' => $business_sites_id,
            'business_units_id' => $business_units_id,
            'status' => 'final',
            'contact_id' => $this->contact->id,
            'final_total' => !empty($line_data['order_total']) ? $line_data['order_total'] : $finalTotal,
            'transaction_date' => !empty($line_data['date']) ? $line_data['date'] : $now,
            'discount_amount' => 0,
            'import_batch' => $import_batch,
            'import_time' => $now,
            'commission_agent' => null,
            'pay_term_type' => $payTermType,
            'pay_term_number' => $payTermNumber,
            'discount_sibling' => $line_data['discount_sibling'] ?? 0,
            'discount_annual' => $line_data['discount_annual'] ?? 0,
            'discount_other' => $line_data['discount_other'] ?? 0,
            'grade' => $line_data['grade'] ?? null,
            'period' => $line_data['period'] ? \Carbon::createFromFormat('F', $line_data['period'])->month : null,
            'invoice_type' => $line_data['invoice_type'] ? strtolower(str_replace(' ', '_', $line_data['invoice_type'])) : null
        ];

        $is_types_service_enabled = $this->moduleUtil->isModuleEnabled('types_of_service');
        if ($is_types_service_enabled && !empty($line_data['types_of_service'])) {
            $types_of_service = TypesOfService::where('business_id', $business_id)
                ->where('name', $line_data['types_of_service'])
                ->first();

            if (empty($types_of_service)) {
                throw new \Exception(__('lang_v1.types_of_servicet_not_found', ['row' => $row_index, 'types_of_service_name' => $line_data['types_of_service']]));
            }

            $sale_data['types_of_service_id'] = $types_of_service->id;
            $sale_data['service_custom_field_1'] = !empty($line_data['service_custom_field1']) ? $line_data['service_custom_field1'] : null;
            $sale_data['service_custom_field_2'] = !empty($line_data['service_custom_field2']) ? $line_data['service_custom_field2'] : null;
            $sale_data['service_custom_field_3'] = !empty($line_data['service_custom_field3']) ? $line_data['service_custom_field3'] : null;
            $sale_data['service_custom_field_4'] = !empty($line_data['service_custom_field4']) ? $line_data['service_custom_field4'] : null;
        }

        return $sale_data;
    }

    private function createProduct($line_data)
    {
        $payload = [
            "name" => $line_data['product'],
            "brand_id" => null,
            "unit_id" => $this->unit ? $this->unit->id : null,
            "category_id" => null,
            "tax" => null,
            "type" => "single",
            "barcode_type" => "C128",
            "sku" => " ",
            "alert_quantity" => null,
            "tax_type" => "exclusive",
            "weight" => null,
            "product_description" => null,
            "preparation_time_in_minutes" => null,
            "business_id" => $this->businessId,
            "created_by" => $this->userId,
            "enable_stock" => 0,
            "not_for_selling" => 0,
            "image" => null,
            "warranty_id" => null,
        ];

        $product = Product::create($payload);
        $sku = $this->productUtil->generateProductSku($product->id);
        $product->sku = $sku;
        $product->save();
        $product->product_locations()->sync($this->locationId);
        $product->product_sites()->sync($this->businessSiteId);
        $product->product_units()->sync($this->businessUnitId);

        $variation = $this->productUtil->createSingleProductVariation(
            product: $product->id,
            sku: $product->sku,
            purchase_price: $this->unitPrice,
            dpp_inc_tax: $this->unitPrice,
            profit_percent: 0,
            selling_price: $this->priceIncTax,
            selling_price_inc_tax: $this->priceIncTax
        );
        $data = [
            'product_id' => $product->id,
            'location_id' => $this->locationId,
            'variation_id' => $variation->id,
            'business_sites_id' => $this->businessSiteId,
            'business_units_id' => $this->businessUnitId,
            'qty_available' => 0,
        ];

        VariationLocationDetails::create($data);

        return $product;
    }

    private function createUnit($line_data)
    {
        $unit = Unit::create([
            'business_id' => $this->businessId,
            'actual_name' => trim($line_data['unit']),
            'short_name' => trim($line_data['unit']),
            'created_by' => $this->userId
        ]);

        return $unit;
    }

    private function createContact($line_data)
    {
        $customer_name = !empty($line_data['customer_name']) ? $line_data['customer_name'] : $line_data['customer_phone_number'];
        $contact = Contact::create([
            'business_id' => $this->businessId,
            'type' => 'customer',
            'name' => $customer_name,
            'first_name' => $customer_name,
            'email' => $line_data['customer_email'] ?? null,
            'mobile' => $line_data['customer_phone_number'] ?? null,
            'contact_id' => $line_data['student_id'] ?? null,
            'created_by' => $this->userId,
        ]);

        return $contact;
    }
}