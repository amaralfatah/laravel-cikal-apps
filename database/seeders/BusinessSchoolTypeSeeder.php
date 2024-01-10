<?php

namespace Database\Seeders;

use App\BusinessSchoolType;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class BusinessSchoolTypeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $datas = [
        "TK",
        "SD",
        "SMP",
        "SMA",
        "RMC",
        "PIC",
        ];

        foreach ($datas as $data){
            $type = BusinessSchoolType::where('name', $data)->first();
            if(blank($type)){
                BusinessSchoolType::create(['name' => $data, 'business_id' => 1]);
            }
        }
    }
}
