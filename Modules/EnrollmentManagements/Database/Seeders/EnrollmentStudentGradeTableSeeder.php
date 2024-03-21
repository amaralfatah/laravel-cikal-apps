<?php

namespace Modules\EnrollmentManagements\Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Database\Eloquent\Model;
use Modules\EnrollmentManagements\Entities\EnrollmentStudentGrades;

class EnrollmentStudentGradeTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        Model::unguard();

        $datas = [
            ['name' => 1],
            ['name' => 10],
            ['name' => 2],
            ['name' => 3],
            ['name' => 4],
            ['name' => 5],
            ['name' => 6],
            ['name' => 7],
            ['name' => 'RJ'],
            ['name' => 'RS'],
        ];

        $this->command->info('Seeding Enrollment Student Grades...');
        $this->command->getOutput()->progressStart(count($datas));
        foreach ($datas as $key => $data){
            try {
                $this->command->getOutput()->progressAdvance();
                $isGradeExist = EnrollmentStudentGrades::query()->where('name', $data['name'])->exists();
                if(!$isGradeExist){
                    EnrollmentStudentGrades::query()->create($data);
                }
            } catch (\Exception $exception){
                $this->command->info('Error: Create '. $data['name'] . ' '. $exception->getMessage());
            }
        }

        $this->command->getOutput()->progressFinish();

    }
}
