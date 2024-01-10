<?php

namespace Database\Seeders;

use App\BusinessLocation;
use App\Enums\COAEnum;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class BusinessLocationSeeder extends Seeder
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
                "name" => "PT Sekolah Cikal",
                "alias" => "PT-SC",
                "landmark" => "Jl. Lebak Bulus I, RT. 006/RW. 004",
                "sub_district" => "Cilandak Barat",
                "district" => "Cilandak",
                "city" => "Jakarta Selatan",
                "state" => "DKI Jakarta",
                "zip_code" => "12430",
                "country" => "INDONESIA",
                "entity_type" => COAEnum::PT
            ],
            [
                "name" => "PT Cikal Amri",
                "alias" => "PT-CA",
                "landmark" => "Jl. Raya Setu No. 3,  RT. 2/RW. 5",
                "sub_district" => "Setu",
                "district" => "Cipayung",
                "city" => "Jakarta Timur",
                "state" => "DKI Jakarta",
                "zip_code" => "13880",
                "alternate_number" => "(021)  8499-8545",
                "country" => "INDONESIA",
                "entity_type" => COAEnum::PT
            ],
            [
                "name" => "PT Rumah Main Cikal",
                "alias" => "PT-RMC",
                "landmark" => "Jl. Lebak Bulus I, RT. 006/RW. 004",
                "sub_district" => "Cilandak Barat",
                "district" => "Cilandak",
                "city" => "Jakarta Selatan",
                "state" => "DKI Jakarta",
                "zip_code" => "12430",
                "country" => "INDONESIA",
                "entity_type" => COAEnum::PT
            ],
            [
                "name" => "PT Cikal Edukasi Surabaya",
                "alias" => "PT-CES",
                "landmark" => "Jl. Raya Lontar No. 103",
                "sub_district" => "Lontar",
                "district" => "Sambikerep",
                "city" => "Surabaya",
                "state" => "Jawa Timur",
                "zip_code" => "60216",
                "alternate_number" => "(031) 7527-900",
                "country" => "INDONESIA",
                "entity_type" => COAEnum::PT
            ],
            [
                "name" => "Yayasan Cinta Keluarga",
                "alias" => "YCK",
                "landmark" => "Jl. Lebak Bulus I, RT. 006/RW. 004",
                "sub_district" => "Cilandak Barat",
                "district" => "Cilandak",
                "city" => "Jakarta Selatan",
                "state" => "DKI Jakarta",
                "zip_code" => "12430",
                "country" => "INDONESIA",
                "entity_type" => COAEnum::YAYASAN
            ],
            [
                "name" => "Kerja Sama Operasi",
                "alias" => "KSO",
                "landmark" => "Jl. Rangga Malela No. 1",
                "sub_district" => "Taman Sari",
                "district" => "Bandung Wetan",
                "city" => "Bandung",
                "state" => "Jawa Barat",
                "zip_code" => "40114",
                "country" => "INDONESIA",
                "entity_type" => COAEnum::YAYASAN
            ]
        ];

        $default = [
            "invoice_scheme_id" => 1,
            "business_id" => $businessId,
            "sale_invoice_scheme_id" => 1,
            "invoice_layout_id" => 1,
            "sale_invoice_layout_id" => 1,
            "selling_price_group_id" => 0,
            "print_receipt_on_invoice" => 1,
            "receipt_printer_type" => 'browser',
            'is_active' => 1,
            'default_payment_accounts' => json_encode([
                "cash" => [
                    "is_enabled" => "1"
                ],
                "card" => [
                    "is_enabled" => "1"
                ],
                "cheque" => [
                    "is_enabled" => "1"
                ],
                "bank_transfer" => [
                    "is_enabled" => "1"
                ],
                "other" => [
                    "is_enabled" => "1"
                ],
                "custom_pay_1" => [
                    "is_enabled" => "1"
                ],
                "custom_pay_2" => [
                    "is_enabled" => "1"
                ],
                "custom_pay_3" => [
                    "is_enabled" => "1"
                ],
                "custom_pay_4" => [
                    "is_enabled" => "1"
                ],
                "custom_pay_5" => [
                    "is_enabled" => "1"
                ],
                "custom_pay_6" => [
                    "is_enabled" => "1"
                ],
                "custom_pay_7" => [
                    "is_enabled" => "1"
                ]
            ]),
        ];

        try {
            DB::beginTransaction();
            // Create or update business locations
            foreach ($datas as $data) {
                $payload = array_merge($data, $default);
                $data['location_id'] = $payload['alias'];
                $locationAliasSameWithLocationId = BusinessLocation::query()->where('location_id', $payload['alias'])->first();
                $locationWithSameName = BusinessLocation::query()->where('name', $payload['name'])->first();
                if (!blank($locationAliasSameWithLocationId)) {
                    $locationAliasSameWithLocationId->update($data);
                }
                elseif (!blank($locationWithSameName)) {
                    $locationWithSameName->update($data);
                } else{
                    $payload['location_id'] = $payload['alias'];
                    BusinessLocation::create($payload);
                }
            }
            // Clear business locations
            BusinessLocation::query()->whereNull('alias')->orWhere('business_id','!=', $businessId)->delete();
            DB::commit();
        } catch (\Exception $e){
            DB::rollBack();
            dd($e->getMessage());
        }

    }
}
