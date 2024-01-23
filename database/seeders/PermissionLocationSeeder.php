<?php

namespace Database\Seeders;

use App\BusinessLocation;
use App\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Artisan;
use Spatie\Permission\Models\Permission;

class PermissionLocationSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * php artisan cache:forget spatie.permission.cache
     *  php artisan cache:clear
     * @return void
     */
    public function run()
    {
        $users = User::get();
        $businessLocations = BusinessLocation::query()
            ->select(['id', 'alias', 'name'])
            ->with([
            'businessEntities:id,business_sites_id,alias,name',
            'businessEntities.businessUnits:id,business_sites_id,alias,name'
        ])->get();

        Artisan::call('cache:forget spatie.permission.cache');
        Artisan::call('cache:clear');

        $this->command->info('----------------------------------------------');
        $this->command->info('Seeder Permission Location');
        foreach ($users as $user) {
            $this->command->info('Seed Permission Location for, ' . $user->first_name);
            $this->command->info('----------------------------------------------');
            foreach ($businessLocations as $businessLocation) {
                $permissionName = 'location.' . $businessLocation->id;
                $this->checkOrCreatePermission($permissionName);
                if (!($user->hasPermissionTo($permissionName))){
                    $user->givePermissionTo($permissionName);
                    $this->command->info('Seed User with permitted location, ' . $businessLocation->alias);
                }
                foreach (($businessLocation->businessEntities??[]) as $businessEntity){
                    $permissionName = 'location_entities.' . $businessEntity->id;
                    $this->checkOrCreatePermission($permissionName);

                    if (!($user->hasPermissionTo($permissionName))){
                        $user->givePermissionTo($permissionName);
                        $this->command->info('Seed User with permitted site, ' . $businessEntity->alias);
                    }
                    foreach (($businessEntity->businessUnits)??[] as $businessUnit){
                        $permissionName = 'location_units.' . $businessUnit->id;
                        $this->checkOrCreatePermission($permissionName);
                        if (!($user->hasPermissionTo($permissionName))){
                            $user->givePermissionTo($permissionName);
                            $this->command->info('Seed User with permitted unit, ' . $businessUnit->name);
                        }
                    }
                }
            }
            $this->command->info('Done');
            $this->command->info('----------------------------------------------');
        }
    }

    public function checkOrCreatePermission($permission){
        $permissionData = Permission::query()->where('name', $permission)->first();
        if(blank($permissionData)){
            Permission::create(['guard_name' => 'web', 'name' => $permission]);
        }
    }
}
