<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class BudgetTypeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $budgetTypes = [
            [
                "id" => 1,
                "code" => "vendor_payment",
                "name" => "Vendor Payment",
                "is_active" => 1,
                "description" => null,
                "created_at" => "2024-07-17 14:35:09",
                "updated_at" => "2024-07-17 14:35:09"
            ],
            [
                "id" => 2,
                "code" => "advance",
                "name" => "Advance",
                "is_active" => 1,
                "description" => null,
                "created_at" => "2024-07-17 14:35:09",
                "updated_at" => "2024-07-17 14:35:09"
            ],
            [
                "id" => 3,
                "code" => "reimbursement",
                "name" => "Reimbursement",
                "is_active" => 1,
                "description" => null,
                "created_at" => "2024-07-17 14:35:09",
                "updated_at" => "2024-07-17 14:35:09"
            ],
            [
                "id" => 4,
                "code" => "funds_receipt",
                "name" => "Funds Receipt",
                "is_active" => 1,
                "description" => null,
                "created_at" => "2024-07-17 14:35:09",
                "updated_at" => "2024-07-17 14:35:09"
            ]
        ];

        \DB::table('budget_types')->insert($budgetTypes);
    }
}
