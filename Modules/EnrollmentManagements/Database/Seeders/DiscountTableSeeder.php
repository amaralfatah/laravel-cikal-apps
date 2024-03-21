<?php

namespace Modules\EnrollmentManagements\Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Database\Eloquent\Model;
use Modules\Accounting\Entities\Category;
use Modules\Accounting\Entities\Discount;

class DiscountTableSeeder extends Seeder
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
            [
                'name' => 'MKT Discount 1',
                'business_id' => 1,
                'parent_id' => 0,
                'created_by' => 1,
                'category_type' => 'enrollment',
                'subs' => [
                    [
                        'name' => 'Member Benefit Discount',
                        'business_id' => 1,
                        'parent_id' => 0,
                        'created_by' => 1,
                        'category_type' => 'enrollment',
                    ],
                    [
                        'name' => 'Early Bird',
                        'business_id' => 1,
                        'parent_id' => 0,
                        'created_by' => 1,
                        'category_type' => 'enrollment',
                    ],
                    [
                        'name' => 'Early Bird 2',
                        'business_id' => 1,
                        'parent_id' => 0,
                        'created_by' => 1,
                        'category_type' => 'enrollment',
                    ],
                    [
                        'name' => 'Endorsement	Partnership',
                        'business_id' => 1,
                        'parent_id' => 0,
                        'created_by' => 1,
                        'category_type' => 'enrollment',
                    ],
                    [
                        'name' => 'new Year Promo',
                        'business_id' => 1,
                        'parent_id' => 0,
                        'created_by' => 1,
                        'category_type' => 'enrollment',
                    ],
                    [
                        'name' => 'Enrollment 15 % SMP Setu',
                        'business_id' => 1,
                        'parent_id' => 0,
                        'created_by' => 1,
                        'category_type' => 'enrollment',
                    ],
                    [
                        'name' => 'Promo TJ Setu(new)',
                        'business_id' => 1,
                        'parent_id' => 0,
                        'created_by' => 1,
                        'category_type' => 'enrollment',
                    ],
                    [
                        'name' => 'Promo TJ Setu(Sibling)',
                        'business_id' => 1,
                        'parent_id' => 0,
                        'created_by' => 1,
                        'category_type' => 'enrollment',
                    ],
                ]
            ],
            [
                'name' => 'MKT Discount 2',
                'business_id' => 1,
                'parent_id' => 'fixed',
                'created_by' => 1,
                'category_type' => 'enrollment',
                'subs' => [
                    [
                        'name' => 'MGM',
                        'business_id' => 1,
                        'parent_id' => 0,
                        'created_by' => 1,
                        'category_type' => 'enrollment',
                    ],
                    [
                        'name' => 'Event Promo',
                        'business_id' => 1,
                        'parent_id' => 0,
                        'created_by' => 1,
                        'category_type' => 'enrollment',
                    ],
                    [
                        'name' => 'Study Award 2 LB',
                        'business_id' => 1,
                        'parent_id' => 0,
                        'created_by' => 1,
                        'category_type' => 'enrollment',
                    ],
                    [
                        'name' => 'Study Award Serpong',
                        'business_id' => 1,
                        'parent_id' => 0,
                        'created_by' => 1,
                        'category_type' => 'enrollment',
                    ],
                ]
            ],
            [
                'name' => 'BD Discount',
                'business_id' => 1,
                'parent_id' => 0,
                'created_by' => 1,
                'category_type' => 'enrollment',
                'subs' => [
                    [
                        'name' => 'BD - Member Benefit Discount',
                        'business_id' => 1,
                        'parent_id' => 0,
                        'created_by' => 1,
                        'category_type' => 'enrollment',
                    ],
                    [
                        'name' => 'BD - Early Bird',
                        'business_id' => 1,
                        'parent_id' => 0,
                        'created_by' => 1,
                        'category_type' => 'enrollment',
                    ],
                    [
                        'name' => 'BD - Paket RJ - Y6',
                        'business_id' => 1,
                        'parent_id' => 0,
                        'created_by' => 1,
                        'category_type' => 'enrollment',
                    ],
                    [
                        'name' => 'BD - Partnership',
                        'business_id' => 1,
                        'parent_id' => 0,
                        'created_by' => 1,
                        'category_type' => 'enrollment',
                    ],
                    [
                        'name' => 'BD - MGM',
                        'business_id' => 1,
                        'parent_id' => 0,
                        'created_by' => 1,
                        'category_type' => 'enrollment',
                    ],
                ]
            ],
            [
                'name' => 'Special Discount',
                'business_id' => 1,
                'parent_id' => 0,
                'created_by' => 1,
                'category_type' => 'enrollment',
                'subs' => [
                    [
                        'name' => 'Special Discount',
                        'business_id' => 1,
                        'parent_id' => 0,
                        'created_by' => 1,
                        'category_type' => 'enrollment',
                    ],
                    [
                        'name' => 'BD new Year Promo',
                        'business_id' => 1,
                        'parent_id' => 0,
                        'created_by' => 1,
                        'category_type' => 'enrollment',
                    ],
                ]
            ]
        ];


        $this->command->info('Seeding Enrollment Category Discount...');
        $this->command->getOutput()->progressStart(count($datas));
        foreach ($datas as $key => $data) {
            try {
                \DB::beginTransaction();
                $this->command->getOutput()->progressAdvance();
                $categoryData = collect($data)->except('subs')->toArray();
                $subs = $data['subs'] ?? [];

                $isCategoryExist = Category::query()->where('name', $categoryData['name'])->exists();
                if (!$isCategoryExist) {
                    Category::query()->create($categoryData);
                }

                foreach ($subs as $sub) {
                    $sub['parent_id'] = Category::query()->where('name', $categoryData['name'])->first()->id;
                    $isCategoryExist = Category::query()->where('name', $sub['name'])->where('parent_id', $sub['parent_id'])->exists();
                    if (!$isCategoryExist) {
                        Category::query()->create($sub);
                    }
                }
                \DB::commit();
            } catch (\Exception $exception) {
                \DB::rollBack();
                $this->command->info('Error: Create ' . $data['name'] . ' ' . $exception->getMessage());
            }
        }

        $this->command->getOutput()->progressFinish();
    }
}
