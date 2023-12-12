<?php
namespace Database\Seeders;
use App\BusinessUnits;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;


class BusinessUnitsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $business_units = [

            ['business_id' => '1', 'name' => 'TK CIKAL LEBAK BULUS', 'business_sites_id'=>'1','unit_school_type'=>'1'],
            ['business_id' => '1', 'name' => 'TK CIKAL SERPONG', 'business_sites_id'=>'2','unit_school_type'=>'1'],
            ['business_id' => '1', 'name' => 'TK CIKAL  BANDUNG', 'business_sites_id'=>'3','unit_school_type'=>'1'],
            ['business_id' => '1', 'name' => 'TK CIKAL AMRI SETU', 'business_sites_id'=>'4','unit_school_type'=>'1'],
            ['business_id' => '1', 'name' => 'TK CIKAL SURBAYA', 'business_sites_id'=>'5','unit_school_type'=>'1'],
            ['business_id' => '1', 'name' => 'SD CIKAL LEBAK BULUS', 'business_sites_id'=>'1','unit_school_type'=>'2'],
            ['business_id' => '1', 'name' => 'SD CIKAL SERPONG', 'business_sites_id'=>'2','unit_school_type'=>'2'],
            ['business_id' => '1', 'name' => 'SD CIKAL  BANDUNG', 'business_sites_id'=>'3','unit_school_type'=>'2'],
            ['business_id' => '1', 'name' => 'SD CIKAL AMRI SETU', 'business_sites_id'=>'4','unit_school_type'=>'2'],
            ['business_id' => '1', 'name' => 'SD CIKAL SURBAYA', 'business_sites_id'=>'5','unit_school_type'=>'2'],
            ['business_id' => '1', 'name' => 'SMP CIKAL LEBAK BULUS', 'business_sites_id'=>'1','unit_school_type'=>'3'],
            ['business_id' => '1', 'name' => 'SMP CIKAL SERPONG', 'business_sites_id'=>'2','unit_school_type'=>'3'],
            ['business_id' => '1', 'name' => 'SMP CIKAL  BANDUNG', 'business_sites_id'=>'3','unit_school_type'=>'3'],
            ['business_id' => '1', 'name' => 'SMP CIKAL AMRI SETU', 'business_sites_id'=>'4','unit_school_type'=>'3'],
            ['business_id' => '1', 'name' => 'SMP CIKAL SURBAYA', 'business_sites_id'=>'5','unit_school_type'=>'3'],
            ['business_id' => '1', 'name' => 'SMA CIKAL LEBAK BULUS', 'business_sites_id'=>'1','unit_school_type'=>'4'],
            ['business_id' => '1', 'name' => 'SMA CIKAL SERPONG', 'business_sites_id'=>'2','unit_school_type'=>'4'],
            ['business_id' => '1', 'name' => 'SMA CIKAL  BANDUNG', 'business_sites_id'=>'3','unit_school_type'=>'4'],
            ['business_id' => '1', 'name' => 'SMA CIKAL AMRI SETU', 'business_sites_id'=>'4','unit_school_type'=>'4'],
            ['business_id' => '1', 'name' => 'SMA CIKAL SURBAYA', 'business_sites_id'=>'5','unit_school_type'=>'4'],
            ['business_id' => '1', 'name' => 'PENDIDIKAN INKLUSI CIKAL LEBAK BULUS', 'business_sites_id'=>'1','unit_school_type'=>'5'],
            ['business_id' => '1', 'name' => 'PENDIDIKAN INKLUSI CIKAL SERPONG', 'business_sites_id'=>'2','unit_school_type'=>'5'],
            ['business_id' => '1', 'name' => 'PENDIDIKAN INKLUSI CIKAL  BANDUNG', 'business_sites_id'=>'3','unit_school_type'=>'5'],
            ['business_id' => '1', 'name' => 'PENDIDIKAN INKLUSI CIKAL AMRI SETU', 'business_sites_id'=>'4','unit_school_type'=>'5'],
            ['business_id' => '1', 'name' => 'PENDIDIKAN INKLUSI CIKAL SURBAYA', 'business_sites_id'=>'5','unit_school_type'=>'5'],
            ['business_id' => '1', 'name' => 'RUMAH MAIN CIKAL LEBAK BULUS', 'business_sites_id'=>'1','unit_school_type'=>'6'],
            ['business_id' => '1', 'name' => 'RUMAH MAIN CIKAL SERPONG', 'business_sites_id'=>'2','unit_school_type'=>'6'],
            ['business_id' => '1', 'name' => 'RUMAH MAIN CIKAL  BANDUNG', 'business_sites_id'=>'3','unit_school_type'=>'6'],
            ['business_id' => '1', 'name' => 'RUMAH MAIN CIKAL AMRI SETU', 'business_sites_id'=>'4','unit_school_type'=>'6'],
            ['business_id' => '1', 'name' => 'RUMAH MAIN CIKAL SURBAYA', 'business_sites_id'=>'5','unit_school_type'=>'6'],
        ];
        foreach ($business_units as $location) {
            BusinessUnits::create($location);
        }
    }
}
