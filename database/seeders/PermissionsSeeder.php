<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;

class PermissionsSeeder extends Seeder
{
    public function run(): void
    {
        $permissions = [
            'access_all_locations_entities',
            'access_all_locations_units',
            'payment.view',
            'payment.edit.modal'
         ];

         foreach ($permissions as $permission) {
              Permission::create(['guard_name' => 'web', 'name' => $permission]);
         }
    }
}
