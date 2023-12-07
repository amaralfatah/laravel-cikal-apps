<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Category;

class DepartementSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run(){

    $categories = [
        ['business_id'=>'1','category_type' => 'hrm_department', 'name' => 'Top Management', 'description' => 'ok','created_by'=>'1'],
        ['business_id'=>'1','category_type' => 'hrm_department', 'name' => 'Academic', 'description' => 'ok','created_by'=>'1'],
        ['business_id'=>'1','category_type' => 'hrm_department', 'name' => 'Marketing', 'description' => 'ok','created_by'=>'1'],
        ['business_id'=>'1','category_type' => 'hrm_department', 'name' => 'Finance, Tax & Accounting', 'description' => 'ok','created_by'=>'1'],
        ['business_id'=>'1','category_type' => 'hrm_department', 'name' => 'Human Resources', 'description' => 'ok','created_by'=>'1'],
        ['business_id'=>'1','category_type' => 'hrm_department', 'name' => 'General Affairs', 'description' => 'ok','created_by'=>'1'],
        ['business_id'=>'1','category_type' => 'hrm_department', 'name' => 'Information & Technology', 'description' => 'ok','created_by'=>'1'],
        ['business_id'=>'1','category_type' => 'hrm_department', 'name' => 'Legal', 'description' => 'ok','created_by'=>'1'],
        ['business_id'=>'1','category_type' => 'hrm_department', 'name' => 'Business Development', 'description' => 'ok','created_by'=>'1'],
        ['business_id'=>'1','category_type' => 'hrm_department', 'name' => 'School Business & Operation', 'description' => 'ok','created_by'=>'1'],
     
    ];

    foreach ($categories as $departemen) {
        Category::create($departemen);
    }

}
}
