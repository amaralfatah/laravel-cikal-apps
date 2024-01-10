<?php

namespace Database\Seeders;

use App\BusinessEntities;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Modules\Accounting\Entities\BusinessLocation;

class BusinessLocationSiteSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $businessId = 1;
        $datas = [
            [
                "name" => "Rumah Main Cikal Bandung",
                "alias" => "RMC-BDG",
                "code" => "09",
                "landmark" => "Jl. Rangga Malela No. 1",
                "sub_district" => "Taman Sari",
                "district" => "Bandung Wetan",
                "city" => "Bandung",
                "state" => "Jawa Barat",
                "zip_code" => "40114",
                "alternate_number" => "(022) 4266-935",
                "mobile" => "0811-8601-027",
                "email" => "info.rmcbandung@cikal.co.id"
            ],
            [
                "name" => "Rumah Main Cikal Lebak Bulus",
                "alias" => "RMC-LB",
                "code" => "12",
                "landmark" => "Jl. Lebak Bulus II No. 16, RT. 006/RW. 004",
                "sub_district" => "Cilandak Barat",
                "district" => "Cilandak",
                "city" => "Jakarta Selatan",
                "state" => "DKI Jakarta",
                "zip_code" => "12430",
                "alternate_number" => "(021) 2276-1136",
                "mobile" => "0811-8601-023",
                "email" => "info.rmclebakbulus@cikal.co.id"
            ],
            [
                "name" => "Rumah Main Cikal Serpong",
                "alias" => "RMC-SER",
                "code" => "08",
                "landmark" => "Jl. Ciater",
                "sub_district" => "Rawa Mekar Jaya",
                "district" => "Serpong",
                "city" => "Tangerang Selatan",
                "state" => "Banten",
                "zip_code" => "15310",
                "alternate_number" => "(021) 7587-5675 ",
                "mobile" => "0811-8601-027",
                "email" => "info.rmcserpong@cikal.co.id"
            ],
            [
                "name" => "Rumah Main Cikal Surabaya",
                "alias" => "RMC-SBY",
                "code" => "11",
                "landmark" => "Jl. Raya Lontar No. 103",
                "sub_district" => "Lontar",
                "district" => "Sambikerep",
                "city" => "Surabaya",
                "state" => "Jawa Timur",
                "zip_code" => "60216",
                "alternate_number" => "(031) 7527-900",
                "mobile" => "0812-3445-1335",
                "email" => "info.surabaya@cikal.co.id"
            ],
            [
                "name" => "Sekolah Cikal Amri Setu",
                "alias" => "SC-SETU",
                "code" => "02",
                "landmark" => "Jl. Raya Setu No. 3,  RT. 2/RW. 5",
                "sub_district" => "Setu",
                "district" => "Cipayung",
                "city" => "Jakarta Timur",
                "state" => "DKI Jakarta",
                "zip_code" => "13880",
                "alternate_number" => "(021)  8499-8545",
                "mobile" => "0811-8456-599",
                "email" => "info.setu@cikal.co.id"
            ],
            [
                "name" => "Sekolah Cikal Bandung",
                "alias" => "SC-BDG",
                "code" => "17",
                "landmark" => "Jl. Rangga Malela No. 1",
                "sub_district" => "Taman Sari",
                "district" => "Bandung Wetan",
                "city" => "Bandung",
                "state" => "Jawa Barat",
                "zip_code" => "40114",
                "alternate_number" => "(022) 4266-935",
                "mobile" => "0811-8601-027",
                "email" => "info.bandung@cikal.co.id"
            ],
            [
                "name" => "Sekolah Cikal Lebak Bulus",
                "alias" => "SC-LB",
                "code" => "16",
                "landmark" => "Jl. Lebak Bulus I, RT. 006/RW. 004",
                "sub_district" => "Cilandak Barat",
                "district" => "Cilandak",
                "city" => "Jakarta Selatan",
                "state" => "DKI Jakarta",
                "zip_code" => "12430",
                "alternate_number" => "(021) 2276-1136",
                "mobile" => "0811-8601-023",
                "email" => "info.lebakbulus@cikal.co.id"
            ],
            [
                "name" => "Sekolah Cikal Serpong",
                "alias" => "SC-SER",
                "code" => "05",
                "landmark" => "Jl. Ciater",
                "sub_district" => "Rawa Mekar Jaya",
                "district" => "Serpong",
                "city" => "Tangerang Selatan",
                "state" => "Banten",
                "zip_code" => "15310",
                "alternate_number" => "(021) 7587-5675 ",
                "mobile" => "0811-8601-027",
                "email" => "info.serpong@cikal.co.id"
            ],
            [
                "name" => "Sekolah Cikal Surabaya",
                "alias" => "SC-SBY",
                "code" => "03",
                "landmark" => "Jl. Raya Lontar No. 103",
                "sub_district" => "Lontar",
                "district" => "Sambikerep",
                "city" => "Surabaya",
                "state" => "Jawa Timur",
                "zip_code" => "60216",
                "alternate_number" => "(031) 7527-900",
                "mobile" => "0812-3445-1335",
                "email" => "info.surabaya@cikal.co.id"
            ]
        ];
        $default = [
            'invoice_scheme_id' => 1,
            'business_id' => $businessId,
            'sale_invoice_scheme_id' => 1,
            'invoice_layout_id' => 1,
            'sale_invoice_layout_id' => 1,
            'selling_price_group_id' => 0,
            'default_payment_accounts' => 1,
            'is_active' => 1,
        ];

        $mapLocations =  [
            [
                'location' => 'PT-CA',
                'site' => 'SC-SETU'
            ],
            [
                'location' => 'PT-CES',
                'site' => 'RMC-SBY'
            ],
            [
                'location' => 'PT-CES',
                'site' => 'SC-SBY'
            ],
            [
                'location' => 'PT-RMC',
                'site' => 'RMC-BDG'
            ],
            [
                'location' => 'PT-RMC',
                'site' => 'SC-BDG'
            ],
            [
                'location' => 'PT-SC',
                'site' => 'RMC-BDG'
            ],
            [
                'location' => 'PT-SC',
                'site' => 'SC-BDG'
            ],
            [
                'location' => 'PT-SC',
                'site' => 'RMC-SBY'
            ],
            [
                'location' => 'PT-SC',
                'site' => 'SC-SBY'
            ],
            [
                'location' => 'PT-SC',
                'site' => 'RMC-LB'
            ],
            [
                'location' => 'PT-SC',
                'site' => 'SC-LB'
            ],
            [
                'location' => 'PT-SC',
                'site' => 'RMC-SER'
            ],
            [
                'location' => 'PT-SC',
                'site' => 'SC-SER'
            ],
            [
                'location' => 'KSO',
                'site' => 'RMC-BDG'
            ],
            [
                'location' => 'KSO',
                'site' => 'SC-BDG'
            ],
            [
                'location' => 'YCK',
                'site' => 'RMC-LB'
            ],
            [
                'location' => 'YCK',
                'site' => 'RMC-SER'
            ],
            [
                'location' => 'YCK',
                'site' => 'RMC-SBY'
            ],
            [
                'location' => 'YCK',
                'site' => 'SC-SETU'
            ],
            [
                'location' => 'YCK',
                'site' => 'SC-LB'
            ],
            [
                'location' => 'YCK',
                'site' => 'SC-SER'
            ],
            [
                'location' => 'YCK',
                'site' => 'SC-SBY'
            ]
        ];

        try {
            DB::beginTransaction();
            foreach ($mapLocations as $map){
                $businessLocation = BusinessLocation::query()->where('alias', $map['location'])->first();

                foreach ($datas as $data){
                    $data['business_id'] = $businessId;
                    $data['business_sites_id'] = $businessLocation->id;
                    $payload = array_merge($data, $default);
                    if($payload['alias'] == $map['site']){
                        $entityWithSameAlias = BusinessEntities::query()
                            ->where('alias', $map['site'])
                            ->where('business_sites_id', $payload['business_sites_id'])
                            ->first();
                        if(!blank($entityWithSameAlias)){
                            $entityWithSameAlias->update($data);
                        } else{
                            BusinessEntities::create($payload);
                        }
                    }
                };

            }
            $inputIds = [];
            foreach ($mapLocations as $map) {
                $businessLocation = BusinessLocation::query()->where('alias', $map['location'])->first();
                $entityWithSameAlias = BusinessEntities::query()
                    ->where('alias', $map['site'])
                    ->where('business_sites_id', $businessLocation->id)
                    ->first();
                $inputIds[]= $entityWithSameAlias->id;
            }

            BusinessEntities::query()->whereNotIn('id', $inputIds)->delete();
            BusinessEntities::query()->whereNull('alias')->orWhere('business_id','!=', $businessId)->delete();
            DB::commit();
        }catch (\Exception $e){
            DB::rollBack();
            dd($e->getMessage());
        }

    }
}
