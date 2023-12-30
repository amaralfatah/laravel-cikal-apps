<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;

class PermissionBudgetPlanSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $permissions = [
            "budgeting.create_budget_plan",
            "budgeting.view_budget_plan",
            "budgeting.approval_budget_plan",
        ];

        foreach ($permissions as $permission) {
            $isExist = Permission::query()
                ->where('name', $permission)
                ->where('guard_name', 'web')
                ->exists();
            if (!$isExist) {
                Permission::create(['guard_name' => 'web', 'name' => $permission]);
            }
        }

    }
}
