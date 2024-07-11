<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class BudgetStatusApprovalSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $statusNames = [
            [
                "id" => 1,
                "status_id" => 1,
                "status_approval_id" => null,
                "name" => "Waiting",
                "color" => "#FEA431",
                "created_at" => null,
                "updated_at" => "14/12/2023 15=>19=>41",
                "deleted_at" => null
            ],
            [
                "id" => 2,
                "status_id" => 2,
                "status_approval_id" => null,
                "name" => "On checking",
                "color" => "#05696B",
                "created_at" => null,
                "updated_at" => "14/12/2023 15=>19=>41",
                "deleted_at" => null
            ],
            [
                "id" => 3,
                "status_id" => 3,
                "status_approval_id" => null,
                "name" => "Approved",
                "color" => "#006400",
                "created_at" => null,
                "updated_at" => "14/12/2023 15=>19=>41",
                "deleted_at" => null
            ],
            [
                "id" => 4,
                "status_id" => 4,
                "status_approval_id" => null,
                "name" => "Rejected",
                "color" => "#FF0000",
                "created_at" => "14/12/2023 15=>19=>41",
                "updated_at" => "14/12/2023 15=>19=>41",
                "deleted_at" => null
            ]
        ];

        foreach ($statusNames as $status) {
            \DB::table('budget_approval_statuses')
                ->where('status_id', 1)
                ->update([
                    'name' => 'Waiting for Approval',
                ]);
        }
    }
}
