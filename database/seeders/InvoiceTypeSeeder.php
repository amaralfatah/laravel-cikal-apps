<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class InvoiceTypeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $invoiceTypes = [
            [
                "id" => 1,
                "code" => "full_payment",
                "name" => "Full Payment",
                "is_active" => 1,
                "description" => null,
                "created_at" => "2024-07-17 14:35:09",
                "updated_at" => "2024-07-17 14:35:09"
            ],
            [
                "id" => 2,
                "code" => "split_bill_by_amount",
                "name" => "Split Bill By Amount",
                "is_active" => 1,
                "description" => null,
                "created_at" => "2024-07-17 14:35:09",
                "updated_at" => "2024-07-17 14:35:09"
            ],
            [
                "id" => 3,
                "code" => "split_bill_by_percent",
                "name" => "Split Bill By Percent",
                "is_active" => 1,
                "description" => null,
                "created_at" => "2024-07-17 14:35:09",
                "updated_at" => "2024-07-17 14:35:09"
            ]
        ];

        \DB::table('invoice_types')->insert($invoiceTypes);
        // foreach ($invoiceTypes as $invoiceType) {
        //     \DB::table('invoice_types')->updateOrInsert(
        //         ['id' => $invoiceType['id']], // The condition to check for existing records
        //         $invoiceType // The data to update or insert
        //     );
        // }

        // Query data from the table
        // $allInvoiceTypes = InvoiceType::all();
        // foreach ($allInvoiceTypes as $invoiceType) {
        //     echo $invoiceType->name . "\n";
        // }
        // Query data from the table
        // $allInvoiceTypes = DB::table('invoice_types')->get();
        // foreach ($allInvoiceTypes as $invoiceType) {
        //     echo $invoiceType->name . "\n";
        // }
    }
}
