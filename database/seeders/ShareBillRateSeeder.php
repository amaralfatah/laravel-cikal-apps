<?php

namespace Database\Seeders;

use App\BusinessUnits;
use App\Category;
use Faker\Factory;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Modules\Budgeting\Entities\ShareBillRate;

class ShareBillRateSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $BusinessUnits = BusinessUnits::get();
        $categories = Category::query()->get();
        foreach ($BusinessUnits as $businessUnit){
            foreach ($categories as $category){
                ShareBillRate::create([
                        'category_id' => $category->id,
                        'business_unit_id' => $businessUnit->id,
                        'share_rate' => Factory::create()->randomFloat(2, 0.01, 1.00)]
                );
            }
        }
    }
}
