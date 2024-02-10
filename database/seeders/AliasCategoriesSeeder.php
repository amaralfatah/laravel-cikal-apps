<?php

namespace Database\Seeders;

use App\Category;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class AliasCategoriesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $GA = Category::query()->where('name', 'General Affairs')->first();
        $GA->short_code = 'GA';
        $GA->save();

        $HRD = Category::query()->where('name', 'Human Resources')->first();
        $HRD->short_code = 'HRD';
        $HRD->save();

        $MKT = Category::query()->where('name', 'Marketing')->first();
        $MKT->short_code = 'MKT';
        $MKT->save();

        $IT = Category::query()->where('name', 'Information & Technology')->first();
        $IT->short_code = 'IT';
        $IT->save();

        $LEGAL = Category::query()->where('name', 'Legal')->first();
        $LEGAL->short_code = 'LEGAL';
        $LEGAL->save();

        $BD = Category::query()->where('name', 'Business Development')->first();
        $BD->short_code = 'BD';
        $BD->save();

        $FTA = Category::query()->where('name', 'Finance, Tax & Accounting')->first();
        $FTA->short_code = 'FTA';
        $FTA->save();
    }
}
