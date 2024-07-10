<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class UsersTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $editUsers = [
            [
                "id" => 19,
                "user_type" => "user",
                "surname" => null,
                "first_name" => "Christian",
                "last_name" => "Sagala",
                "username" => 'christian.sagala@cikal.co.id',
                "email" => "christian.sagala@cikal.co.id",
                "password" => '$2y$10$cTbMYl50gOZgKGzQw6PZG.2/8BEsLDcvqjRfZIvCm6HH3S5bG.WV6',
                "language" => "en",
                "contact_no" => null,
                "address" => null,
                "remember_token" => '2BQIMeCpPVObTolHfMYh7CLcPwRfFHTSYwYxO8yrQtKd3FcqJ5fUurRyr3Ce',
                "business_id" => 1,
                "business_sites_id" => null,
                "business_units_id" => null,
                "business_entities_id" => null,
                "essentials_department_id" => null,
                "essentials_designation_id" => null,
                "essentials_salary" => null,
                "essentials_pay_period" => "month",
                "essentials_pay_cycle" => null,
                "available_at" => null,
                "paused_at" => null,
                "max_sales_discount_percent" => null,
                "allow_login" => 1,
                "status" => "active",
                "crm_contact_id" => null,
                "is_cmmsn_agnt" => 0,
                "cmmsn_percent" => 0.0,
                "selected_contacts" => 0,
                "dob" => null,
                "gender" => null,
                "marital_status" => null,
                "blood_group" => null,
                "contact_number" => null,
                "alt_number" => null,
                "family_number" => null,
                "fb_link" => null,
                "twitter_link" => null,
                "social_media_1" => null,
                "social_media_2" => null,
                "permanent_address" => null,
                "current_address" => null,
                "guardian_name" => null,
                "custom_field_1" => null,
                "custom_field_2" => null,
                "custom_field_3" => null,
                "custom_field_4" => null,
                "bank_details" => "[\"account_holder_name\"=>null,\"account_number\"=>null,\"bank_name\"=>null,\"bank_code\"=>null,\"branch\"=>null,\"tax_payer_id\"=>null]",
                "id_proof_name" => null,
                "id_proof_number" => null,
                "crm_department" => null,
                "crm_designation" => null,
                "location_id" => null,
                "deleted_at" => "22/4/2024 11=>18=>06",
                "created_at" => "5/1/2024 13=>47=>15",
                "updated_at" => "22/4/2024 11=>18=>06"
            ],
            [
                "id" => 48,
                "user_type" => "user",
                "surname" => null,
                "first_name" => "Christian",
                "last_name" => "Sagala",
                "username" => "chritiansagala",
                "email" => "christian.sagala@cikal.co.id",
                "password" => '$2y$10$UU9JGniPqJAzk3L0gL6RrOCX5zqowXrBAXGSzo6eQAriwDRIxb6ta',
                "language" => "en",
                "contact_no" => null,
                "address" => null,
                "remember_token" => null,
                "business_id" => 1,
                "business_sites_id" => null,
                "business_units_id" => null,
                "business_entities_id" => null,
                "essentials_department_id" => null,
                "essentials_designation_id" => null,
                "essentials_salary" => null,
                "essentials_pay_period" => "month",
                "essentials_pay_cycle" => null,
                "available_at" => null,
                "paused_at" => null,
                "max_sales_discount_percent" => null,
                "allow_login" => 1,
                "status" => "active",
                "crm_contact_id" => null,
                "is_cmmsn_agnt" => 0,
                "cmmsn_percent" => 0.0,
                "selected_contacts" => 0,
                "dob" => null,
                "gender" => null,
                "marital_status" => null,
                "blood_group" => null,
                "contact_number" => null,
                "alt_number" => null,
                "family_number" => null,
                "fb_link" => null,
                "twitter_link" => null,
                "social_media_1" => null,
                "social_media_2" => null,
                "permanent_address" => null,
                "current_address" => null,
                "guardian_name" => null,
                "custom_field_1" => null,
                "custom_field_2" => null,
                "custom_field_3" => null,
                "custom_field_4" => null,
                "bank_details" => "[\"account_holder_name\"=>null,\"account_number\"=>null,\"bank_name\"=>null,\"bank_code\"=>null,\"branch\"=>null,\"tax_payer_id\"=>null]",
                "id_proof_name" => null,
                "id_proof_number" => null,
                "crm_department" => null,
                "crm_designation" => null,
                "location_id" => null,
                "deleted_at" => "22/4/2024 11=>25=>50",
                "created_at" => "22/4/2024 11=>19=>34",
                "updated_at" => "22/4/2024 11=>25=>50"
            ],
            [
                "id" => 59,
                "user_type" => "user",
                "surname" => null,
                "first_name" => "Christian",
                "last_name" => "Sagala",
                "username" => "christiansagala",
                "email" => "christian.sagala@cikal.id",
                "password" => '$2y$10$U1lLgRzSrxczmbfI8WEYzOZDzwS9HcbbjbuAy7eNAOe7rGvccDx.6',
                "language" => "en",
                "contact_no" => null,
                "address" => null,
                "remember_token" => 'GFE63NSXHdie3inW9TDeEqTYCUnM1ireKOAXoC1jislVFL4bWpe2Vwevq2Pg',
                "business_id" => 1,
                "business_sites_id" => null,
                "business_units_id" => null,
                "business_entities_id" => null,
                "essentials_department_id" => null,
                "essentials_designation_id" => null,
                "essentials_salary" => null,
                "essentials_pay_period" => "month",
                "essentials_pay_cycle" => null,
                "available_at" => null,
                "paused_at" => null,
                "max_sales_discount_percent" => null,
                "allow_login" => 1,
                "status" => "active",
                "crm_contact_id" => null,
                "is_cmmsn_agnt" => 0,
                "cmmsn_percent" => 0.0,
                "selected_contacts" => 0,
                "dob" => null,
                "gender" => null,
                "marital_status" => null,
                "blood_group" => null,
                "contact_number" => null,
                "alt_number" => null,
                "family_number" => null,
                "fb_link" => null,
                "twitter_link" => null,
                "social_media_1" => null,
                "social_media_2" => null,
                "permanent_address" => null,
                "current_address" => null,
                "guardian_name" => null,
                "custom_field_1" => null,
                "custom_field_2" => null,
                "custom_field_3" => null,
                "custom_field_4" => null,
                "bank_details" => "[\"account_holder_name\"=>null,\"account_number\"=>null,\"bank_name\"=>null,\"bank_code\"=>null,\"branch\"=>null,\"tax_payer_id\"=>null]",
                "id_proof_name" => null,
                "id_proof_number" => null,
                "crm_department" => null,
                "crm_designation" => null,
                "location_id" => null,
                "deleted_at" => "26/4/2024 13=>33=>39",
                "created_at" => "22/4/2024 11=>33=>05",
                "updated_at" => "26/4/2024 13=>33=>39"
            ]
        ];

        foreach ($editUsers as $user) {
            \DB::table('users')
                ->where('id', 48)
                ->update([
                    'deleted_at' => null,
                ]);
        }

        foreach ($editUsers as $user) {
            \DB::table('asset_transactions')
                ->where('receiver', $user['id'])
                ->delete();
            \DB::table('users')
                ->whereIn('id', [19, 59])
                ->delete();
        }
    }
}
