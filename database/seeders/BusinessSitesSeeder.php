<?php

namespace Database\Seeders;
use App\BusinessEntities;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class BusinessSitesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $business_locations = [

            ['1','business_id' => '1', 'name' => 'LEBAK BULUS', 'business_sites_id'=>'2'],
            ['2','business_id' => '1', 'name' => 'SERPONG', 'business_sites_id'=>'5'],
            ['3','business_id' => '1', 'name' => 'BANDUNG', 'business_sites_id'=>'3'],
            ['4','business_id' => '1', 'name' => 'SETU', 'business_sites_id'=>'6'],
            ['5','business_id' => '1', 'name' => 'SURABAYA', 'business_sites_id'=>'7']
           
        ];
        foreach ($business_locations as $location) {
            BusinessEntities::create($location);
        }
    }
}
