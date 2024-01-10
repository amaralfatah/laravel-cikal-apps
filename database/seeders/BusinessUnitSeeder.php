<?php

namespace Database\Seeders;

use App\BusinessEntities;
use App\BusinessSchoolType;
use App\BusinessUnits;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Modules\Accounting\Entities\BusinessLocation;

class BusinessUnitSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $mapLocations = [
            ['location' => 'PT-CA', 'site' => 'SC-SETU', 'name' => ['SD Cikal Amri Setu', 'SMP Cikal Amri Setu', 'SMA Cikal Amri Setu', 'PIC Jakarta']],
            ['location' => 'PT-CES', 'site' => 'RMC-SBY', 'name' => ['RMC Surabaya', 'SD Cikal Surabaya', 'SMP Cikal Surabaya', 'SMA Cikal Surabaya', 'PIC Surabaya']],
            ['location' => 'PT-CES', 'site' => 'SC-SBY', 'name' => ['TK Cikal Surabaya', 'SD Cikal Surabaya', 'SMP Cikal Surabaya', 'SMA Cikal Surabaya', 'PIC Surabaya']],
            ['location' => 'PT-RMC', 'site' => 'RMC-BDG', 'name' => ['RMC Bandung', 'SD Cikal Bandung', 'TK Cikal Bandung', 'SMA Cikal Bandung']],
            ['location' => 'PT-RMC', 'site' => 'SC-BDG', 'name' => ['SD Cikal Bandung', 'RMC Bandung', 'PIC Bandung', 'SMA Cikal Bandung']],
            ['location' => 'PT-SC', 'site' => 'RMC-BDG', 'name' => ['RMC Bandung', 'SD Cikal Bandung', 'SMA Cikal Bandung']],
            ['location' => 'PT-SC', 'site' => 'SC-BDG', 'name' => ['SD Cikal Bandung', 'TK Cikal Bandung', 'PIC Bandung', 'SMA Cikal Bandung']],
            ['location' => 'PT-SC', 'site' => 'RMC-SBY', 'name' => ['RMC Surabaya', 'SD Cikal Surabaya', 'SMP Cikal Surabaya', 'SMA Cikal Surabaya', 'PIC Surabaya']],
            ['location' => 'PT-SC', 'site' => 'SC-SBY', 'name' => ['TK Cikal Surabaya', 'SD Cikal Surabaya', 'SMP Cikal Surabaya', 'SMA Cikal Surabaya', 'PIC Surabaya']],
            ['location' => 'PT-SC', 'site' => 'RMC-LB', 'name' => ['RMC Jakarta', 'TK Cikal Lebak Bulus', 'SMP Cikal Lebak Bulus', 'SMA Cikal Lebak Bulus']],
            ['location' => 'PT-SC', 'site' => 'SC-LB', 'name' => ['SD Cikal Lebak Bulus', 'TK Cikal Lebak Bulus', 'SMA Cikal Lebak Bulus']],
            ['location' => 'PT-SC', 'site' => 'RMC-SER', 'name' => ['RMC Jakarta', 'SMP Cikal Serpong', 'TK Cikal Serpong', 'SMA Cikal Serpong', 'PIC Surabaya']],
            ['location' => 'PT-SC', 'site' => 'SC-SER', 'name' => ['SD Cikal Serpong', 'TK Cikal Serpong', 'SMA Cikal Serpong']],
            ['location' => 'KSO', 'site' => 'RMC-BDG', 'name' => ['RMC Bandung', 'TK Cikal Bandung', 'PIC Bandung', 'SMA Cikal Bandung']],
            ['location' => 'KSO', 'site' => 'SC-BDG', 'name' => ['SD Cikal Bandung', 'RMC Bandung', 'SMA Cikal Bandung']],
            ['location' => 'YCK', 'site' => 'RMC-LB', 'name' => ['RMC Jakarta', 'TK Cikal Lebak Bulus', 'TK Cikal Serpong', 'SMA Cikal Lebak Bulus']],
            ['location' => 'YCK', 'site' => 'RMC-SER', 'name' => ['RMC Jakarta', 'TK Cikal Serpong', 'SMA Cikal Serpong']],
            ['location' => 'YCK', 'site' => 'RMC-SBY', 'name' => ['RMC Surabaya', 'SMP Cikal Amri Setu', 'SMA Cikal Surabaya', 'PIC Surabaya']],
            ['location' => 'YCK', 'site' => 'SC-SETU', 'name' => ['SD Cikal Amri Setu', 'SMP Cikal Amri Setu', 'SMA Cikal Amri Setu', 'PIC Jakarta']],
            ['location' => 'YCK', 'site' => 'SC-LB', 'name' => ['SD Cikal Lebak Bulus', 'SMP Cikal Lebak Bulus', 'SMA Cikal Lebak Bulus']],
            ['location' => 'YCK', 'site' => 'SC-SER', 'name' => ['SD Cikal Serpong', 'TK Cikal Serpong', 'SMA Cikal Serpong', 'PIC Surabaya']],
            ['location' => 'YCK', 'site' => 'SC-SBY', 'name' => ['TK Cikal Surabaya', 'SD Cikal Surabaya', 'SMP Cikal Surabaya', 'SMA Cikal Surabaya', 'PIC Surabaya']],
        ];


        try {
            DB::beginTransaction();
            foreach ($mapLocations as $map) {
                $businessLocation = BusinessLocation::query()->where('alias', $map['location'])->first();
                $businessSite = BusinessEntities::query()->where('alias', $map['site'])->where('business_sites_id', $businessLocation->id)->first();

                if (!blank($businessSite)) {
                    foreach ($map['name'] as $name) {
                        $businessUnit = BusinessUnits::query()->where('business_sites_id', $businessSite->id)->where('name', $name)->first();
                        $parts = explode(" ", $name);
                        $beforeSpace = $parts[0];
                        $schoolType = BusinessSchoolType::query()->where('name', $beforeSpace)->first();

                        if(blank($businessUnit)){
                            BusinessUnits::create([
                                'name' => $name,
                                'business_sites_id' => $businessSite->id,
                                'unit_school_type' => $schoolType,
                                'invoice_scheme_id' => 1,
                                'business_id' => 1,
                                'sale_invoice_scheme_id' =>1,
                                'invoice_layout_id' =>1,
                                'sale_invoice_layout_id' => 1,
                                'is_active' => 1,
                                'default_payment_accounts' => 0
                            ]);
                        }
                    }
                }

            }


            $businessUnitIds = [];
            foreach ($mapLocations as $map) {
                $businessLocation = BusinessLocation::query()->where('alias', $map['location'])->first();
                $businessSite = BusinessEntities::query()->where('alias', $map['site'])->where('business_sites_id', $businessLocation->id)->first();

                if (!blank($businessSite)) {
                    foreach ($map['name'] as $name) {
                        $businessUnit = BusinessUnits::query()->where('business_sites_id', $businessSite->id)->where('name', $name)->first();
                        $businessUnitIds[] = $businessUnit->id;
                    }
                }
            }

            BusinessUnits::query()->whereNotIn('id', $businessUnitIds)->delete();
            DB::commit();
        } catch (\Exception $e) {
            DB::rollBack();
            dd($e->getMessage());
        }
    }
}
