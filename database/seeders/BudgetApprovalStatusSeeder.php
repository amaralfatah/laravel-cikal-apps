<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Modules\Budgeting\Entities\BudgetApprovalStatus;

class BudgetApprovalStatusSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $data = [
            [
                'status_id' => '1',
                'name' => 'Waiting',
                'color' => '#FEA431',
            ],
            [
                'status_id' => '2',
                'name' => 'On checking',
                'color' => '#05696B',
            ],
            [
                'status_id' => '3',
                'name' => 'Approved',
                'color' => '#006400',
            ],
            [
                'status_id' => '4',
                'name' => 'Rejected',
                'color' => '#FF0000',
            ],
        ];

        collect($data)->pluck('name');
        $budgetApprovalStatus = BudgetApprovalStatus::get();

        if (blank($budgetApprovalStatus)) {
            BudgetApprovalStatus::insert($data);
        } else {
            foreach ($data as $item) {
                $checkData = collect($budgetApprovalStatus)->where('name', $item['name'])->first();
                if (blank($checkData)) {
                    BudgetApprovalStatus::create($item);
                } else{
                    BudgetApprovalStatus::where('id', $checkData->id)->update($item);
                }
            }
        }

    }
}
