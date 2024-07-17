<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class BudgetRequestSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        // Query data from the table
        $allBRs = \DB::table('budget_requests')->get();
        // foreach ($allBRs as $allBR) {
        //     if ($allBR->invoice_type == 'all') {
        //         \DB::table('budget_requests')
        //             ->where('id', $allBR->id)
        //             ->update([
        //                 'invoice_type' => '1',
        //             ]);
        //     }
        //     if ($allBR->invoice_type == 'split_by_amount') {
        //         \DB::table('budget_requests')
        //             ->where('id', $allBR->id)
        //             ->update([
        //                 'invoice_type' => '2',
        //             ]);
        //     }
        //     if ($allBR->invoice_type == 'split_by_percent') {
        //         \DB::table('budget_requests')
        //             ->where('id', $allBR->id)
        //             ->update([
        //                 'invoice_type' => '3',
        //             ]);
        //     }
        // }
        foreach ($allBRs as $allBR) {
            if ($allBR->budget_type == 'vendor_payment') {
                \DB::table('budget_requests')
                    ->where('id', $allBR->id)
                    ->update([
                        'budget_type' => '1',
                    ]);
            }
            if ($allBR->invoice_type == 'advance') {
                \DB::table('budget_requests')
                    ->where('id', $allBR->id)
                    ->update([
                        'budget_type' => '2',
                    ]);
            }
            if ($allBR->invoice_type == 'reimbursement') {
                \DB::table('budget_requests')
                    ->where('id', $allBR->id)
                    ->update([
                        'budget_type' => '3',
                    ]);
            }
            if ($allBR->invoice_type == 'funds_receipt') {
                \DB::table('budget_requests')
                    ->where('id', $allBR->id)
                    ->update([
                        'budget_type' => '4',
                    ]);
            }
        }
    }
}
