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
        [
            'business_id' => '1', 'category_type' => 'hrm_department', 'name' => 'Top Management', 'description' => '',
            'created_by'  => '1'
        ],
        [
            'business_id' => '1', 'category_type' => 'hrm_department', 'name' => 'Academic', 'description' => '',
            'created_by'  => '1'
        ],
        [
            'business_id' => '1', 'category_type' => 'hrm_department', 'name' => 'Marketing', 'description' => '',
            'created_by'  => '1'
        ],
        [
            'business_id' => '1', 'category_type' => 'hrm_department', 'name' => 'Finance, Tax & Accounting',
            'description' => '', 'created_by' => '1'
        ],
        [
            'business_id' => '1', 'category_type' => 'hrm_department', 'name' => 'Human Resources', 'description' => '',
            'created_by'  => '1'
        ],
        [
            'business_id' => '1', 'category_type' => 'hrm_department', 'name' => 'General Affairs', 'description' => '',
            'created_by'  => '1'
        ],
        [
            'business_id' => '1', 'category_type' => 'hrm_department', 'name' => 'Information & Technology',
            'description' => '', 'created_by' => '1'
        ],
        [
            'business_id' => '1', 'category_type' => 'hrm_department', 'name' => 'Legal', 'description' => '',
            'created_by'  => '1'
        ],
        [
            'business_id' => '1', 'category_type' => 'hrm_department', 'name' => 'Business Development',
            'description' => '', 'created_by' => '1'
        ],
        [
            'business_id' => '1', 'category_type' => 'hrm_department', 'name' => 'School Business & Operation',
            'description' => '', 'created_by' => '1'
        ],
     
    ];

    foreach ($categories as $departemen) {
        Category::create($departemen);
    }

}
}
