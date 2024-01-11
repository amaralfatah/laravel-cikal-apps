<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Modules\Accounting\Entities\ChartOfAccount;

class ChartOfAccountSeederBackup2 extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $datas = [
            [
                "gl_code" => "60-10-01-00",
                "name" => "Program Supplies",
                "entity_type" => "YAYASAN"
            ],
            [
                "gl_code" => "60-10-02-00",
                "name" => "Program Events",
                "entity_type" => "YAYASAN"
            ],
            [
                "gl_code" => "60-10-03-00",
                "name" => "Class Performance",
                "entity_type" => "YAYASAN"
            ],
            [
                "gl_code" => "60-10-04-00",
                "name" => "Student Activities",
                "entity_type" => "YAYASAN"
            ],
            [
                "gl_code" => "60-10-05-00",
                "name" => "Field Trip Program Expenses (Local)",
                "entity_type" => "YAYASAN"
            ],
            [
                "gl_code" => "60-10-06-00",
                "name" => "Field Trip Program Expenses (Overnight Stay)",
                "entity_type" => "YAYASAN"
            ],
            [
                "gl_code" => "60-10-08-00",
                "name" => "Club 3rd Party Expenses",
                "entity_type" => "YAYASAN"
            ],
            [
                "gl_code" => "60-10-07-00",
                "name" => "Club Unit Supplies",
                "entity_type" => "YAYASAN"
            ],
            [
                "gl_code" => "60-10-09-00",
                "name" => "Media Resources Center",
                "entity_type" => "YAYASAN"
            ],
            [
                "gl_code" => "60-10-10-00",
                "name" => "Meals for Students",
                "entity_type" => "YAYASAN"
            ],
            [
                "gl_code" => "60-10-11-00",
                "name" => "Training for Academic",
                "entity_type" => "YAYASAN"
            ],
            [
                "gl_code" => "60-10-12-00",
                "name" => "Academic Travelling Expenses",
                "entity_type" => "YAYASAN"
            ],
            [
                "gl_code" => "60-10-13-00",
                "name" => "Content Creator",
                "entity_type" => "YAYASAN"
            ],
            [
                "gl_code" => "60-10-14-00",
                "name" => "Academic Research",
                "entity_type" => "YAYASAN"
            ],
            [
                "gl_code" => "60-10-15-00",
                "name" => "Academic Meeting",
                "entity_type" => "YAYASAN"
            ],
            [
                "gl_code" => "60-10-16-00",
                "name" => "Knowldedge Management System Expenses",
                "entity_type" => "YAYASAN"
            ],
            [
                "gl_code" => "60-10-17-00",
                "name" => "Classroom Decoration",
                "entity_type" => "YAYASAN"
            ],
            [
                "gl_code" => "60-10-18-00",
                "name" => "Classroom Supplies",
                "entity_type" => "YAYASAN"
            ],
            [
                "gl_code" => "60-10-19-00",
                "name" => "Allocated Teachers Cost",
                "entity_type" => "YAYASAN"
            ],
            [
                "gl_code" => "60-10-20-00",
                "name" => "Medical for Students",
                "entity_type" => "YAYASAN"
            ],
            [
                "gl_code" => "60-10-21-00",
                "name" => "School Ops License",
                "entity_type" => "YAYASAN"
            ],
            [
                "gl_code" => "60-10-22-00",
                "name" => "Other Academic Expenses",
                "entity_type" => "YAYASAN"
            ],
            [
                "gl_code" => "60-10-23-00",
                "name" => "Parents Mandatory Workshops",
                "entity_type" => "YAYASAN"
            ],
            [
                "gl_code" => "60-10-24-00",
                "name" => "School Ops Events",
                "entity_type" => "YAYASAN"
            ],
            [
                "gl_code" => "60-10-25-00",
                "name" => "Merchandise & Uniform",
                "entity_type" => "YAYASAN"
            ],
            [
                "gl_code" => "60-10-26-00",
                "name" => "Management Fee",
                "entity_type" => "YAYASAN"
            ],
            [
                "gl_code" => "60-10-27-00",
                "name" => "School Ops Rental Fee",
                "entity_type" => "YAYASAN"
            ],
            [
                "gl_code" => "60-10-28-00",
                "name" => "Membership Kit Expenses",
                "entity_type" => "YAYASAN"
            ],
            [
                "gl_code" => "70-20-32-00",
                "name" => "Travelling Expenses",
                "entity_type" => "YAYASAN"
            ],
            [
                "gl_code" => "70-20-30-00",
                "name" => "Meeting Expenses",
                "entity_type" => "YAYASAN"
            ],
            [
                "gl_code" => "50-61-00-00",
                "name" => "Other Academic Revenue - Sales of Merchandise & Uniform",
                "entity_type" => "YAYASAN"
            ],
            [
                "gl_code" => "50-62-00-00",
                "name" => "Other Academic Revenue - Late Charges",
                "entity_type" => "YAYASAN"
            ],
            [
                "gl_code" => "50-63-00-00",
                "name" => "Other Academic Revenue - Fieldtrips",
                "entity_type" => "YAYASAN"
            ],
            [
                "gl_code" => "50-64-00-00",
                "name" => "Other Academic Revenue - Psikotest",
                "entity_type" => "YAYASAN"
            ],
            [
                "gl_code" => "50-66-00-00",
                "name" => "Other Academic Revenue - Student Development",
                "entity_type" => "YAYASAN"
            ],
            [
                "gl_code" => "50-67-00-00",
                "name" => "Other Academic Revenue - Others",
                "entity_type" => "YAYASAN"
            ],
            [
                "gl_code" => "50-73-00-00",
                "name" => "Other Revenue - Donation",
                "entity_type" => "YAYASAN"
            ],
            [
                "gl_code" => "12-41-03-01",
                "name" => "Fixed Assets - Acquisition - Program - Equipment 1",
                "entity_type" => "PT"
            ],
            [
                "gl_code" => "70-20-23-00",
                "name" => "Transportation Expenses",
                "entity_type" => "YAYASAN"
            ],
            [
                "gl_code" => "50-56-00-00",
                "name" => "Revenue - Daycare & Pop Up",
                "entity_type" => "YAYASAN"
            ],
            [
                "gl_code" => "50-65-00-00",
                "name" => "Other Academic Revenue - Events",
                "entity_type" => "YAYASAN"
            ]
        ];

        try {
            $businessId = 1;
            DB::beginTransaction();
            ChartOfAccount::query()->whereNotNull('id')->delete();
            foreach ($datas as $data){
                $data['business_id'] = $businessId;
                ChartOfAccount::query()->create($data);
            }
            DB::commit();
        } catch (\Exception $e){
            DB::rollBack();
            dd($e->getMessage());
        }




    }
}
