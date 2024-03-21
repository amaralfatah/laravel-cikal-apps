<?php

namespace Modules\EnrollmentManagements\Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Database\Eloquent\Model;

class EnrollmentManagementsDatabaseSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        Model::unguard();

         $this->call([
             EnrollmentStudentGradeTableSeeder::class,
             DiscountTableSeeder::class
         ]);
    }
}
