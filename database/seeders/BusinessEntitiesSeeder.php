<?php

namespace Database\Seeders;

use App\BusinessEntities;
use App\BusinessLocation;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class BusinessEntitiesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $business_locations = [

            ['business_id' => '1', 'name' => 'PT SEKOLAH CIKAL', 'invoice_scheme_id' => '1', 'sale_invoice_scheme_id' => '1', 'invoice_layout_id' => '1', 'sale_invoice_layout_id' => '1', 'selling_price_group_id' => '0', 'receipt_printer_type' => 'browser', 'printer_id' => 'NULL'],
            ['business_id' => '1', 'name' => 'PT RUMAH MAIN CIKAL (LEBAK BULUS)', 'invoice_scheme_id' => '1', 'sale_invoice_scheme_id' => '1', 'invoice_layout_id' => '1', 'sale_invoice_layout_id' => '1', 'selling_price_group_id' => '0', 'receipt_printer_type' => 'browser', 'printer_id' => 'NULL'],
            ['business_id' => '1', 'name' => 'PT RUMAH MAIN CIKAL (BANDUNG)', 'invoice_scheme_id' => '1', 'sale_invoice_scheme_id' => '1', 'invoice_layout_id' => '1', 'sale_invoice_layout_id' => '1', 'selling_price_group_id' => '0', 'receipt_printer_type' => 'browser', 'printer_id' => 'NULL'],
            ['business_id' => '1', 'name' => 'YAYASAN CINTA KELUARGA (LEBAK BULUS)', 'invoice_scheme_id' => '1', 'sale_invoice_scheme_id' => '1', 'invoice_layout_id' => '1', 'sale_invoice_layout_id' => '1', 'selling_price_group_id' => '0', 'receipt_printer_type' => 'browser', 'printer_id' => 'NULL'],
            ['business_id' => '1', 'name' => 'YAYASAN CINTA KELUARGA (SERPONG)', 'invoice_scheme_id' => '1', 'sale_invoice_scheme_id' => '1', 'invoice_layout_id' => '1', 'sale_invoice_layout_id' => '1', 'selling_price_group_id' => '0', 'receipt_printer_type' => 'browser', 'printer_id' => 'NULL'],
            ['business_id' => '1', 'name' => 'PT CIKAL AMRI', 'invoice_scheme_id' => '1', 'sale_invoice_scheme_id' => '1', 'invoice_layout_id' => '1', 'sale_invoice_layout_id' => '1', 'selling_price_group_id' => '0', 'receipt_printer_type' => 'browser', 'printer_id' => 'NULL'],
            ['business_id' => '1', 'name' => 'PT CIKAL EDUKASI SURABAYA', 'invoice_scheme_id' => '1', 'sale_invoice_scheme_id' => '1', 'invoice_layout_id' => '1', 'sale_invoice_layout_id' => '1', 'selling_price_group_id' => '0', 'receipt_printer_type' => 'browser', 'printer_id' => 'NULL'],

        ];

        foreach ($business_locations as $location) {
            BusinessLocation::create($location);
        }
    }
}
