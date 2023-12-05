<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Contact;
class ContactSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $contacts = [
            ['business_id'=>'1','type' => 'supplier', 'name' => 'PT SEKOLAH CIKAL', 'mobile' => '019119031016000','created_by'=>'1'],
            ['business_id'=>'1','type' => 'supplier', 'name' => 'PT CIKAL INFORMATIKA', 'mobile' => '019119031016000','created_by'=>'1'],
            ['business_id'=>'1','type' => 'supplier', 'name' => 'PT CIKAL AMRI', 'mobile' => '313237976009000','created_by'=>'1'],
            ['business_id'=>'1','type' => 'supplier', 'name' => 'IDA FEISAL TANJUNG', 'mobile' => '801155474067000','created_by'=>'1'],
            ['business_id'=>'1','type' => 'supplier', 'name' => 'PT LINK NET TBK', 'mobile' => '313270225607000','created_by'=>'1'],
            ['business_id'=>'1','type' => 'supplier', 'name' => 'PT BIZNET GIO NUSANTARA', 'mobile' => '721830271022000','created_by'=>'1'],
            ['business_id'=>'1','type' => 'supplier', 'name' => 'PT IRON MOUNTAIN INDONESIA', 'mobile' => '031990492403000','created_by'=>'1'],
            ['business_id'=>'1','type' => 'supplier', 'name' => 'PT LINK NET TBK', 'mobile' => '017701145054000','created_by'=>'1'],
            ['business_id'=>'1','type' => 'supplier', 'name' => 'PT MITRA COPIERINDO MANDIRI', 'mobile' => '023463359029000','created_by'=>'1'],
            ['business_id'=>'1','type' => 'supplier', 'name' => 'PT OASIS WATERS INTERNATIONAL', 'mobile' => '013702980431000','created_by'=>'1'],
            ['business_id'=>'1','type' => 'supplier', 'name' => 'PT BAHANA SOLUSI INDOKARYA	', 'mobile' => '030895585032000','created_by'=>'1'],
            ['business_id'=>'1','type' => 'supplier', 'name' => 'PT IRON MOUNTAIN INDONESIA', 'mobile' => '031990492403000','created_by'=>'1'],
            ['business_id'=>'1','type' => 'supplier', 'name' => 'UNIVERSITAS PADJAJARAN', 'mobile' => '808060990446000','created_by'=>'1'],
            ['business_id'=>'1','type' => 'supplier', 'name' => 'PT TEKNOLOGI TERAPAN INDONESIA', 'mobile' => '032721037064000','created_by'=>'1'],
            ['business_id'=>'1','type' => 'supplier', 'name' => 'PT BIZNET GIO NUSANTARA', 'mobile' => '721830271022000','created_by'=>'1'],
            ['business_id'=>'1','type' => 'supplier', 'name' => 'PT MITRA COPIERINDO MANDIRI', 'mobile' => '023463359029000','created_by'=>'1'],
            ['business_id'=>'1','type' => 'supplier', 'name' => 'PT ARISTA ADHI PERSONA', 'mobile' => '742564750423000','created_by'=>'1'],
            ['business_id'=>'1','type' => 'supplier', 'name' => 'PT BIZNET GIO NUSANTARA', 'mobile' => '721830271022000','created_by'=>'1'],
            ['business_id'=>'1','type' => 'supplier', 'name' => 'PT GEO MITRASAMAYA', 'mobile' => '016739278432000','created_by'=>'1'],
            ['business_id'=>'1','type' => 'supplier', 'name' => 'PT LINK NET TBK', 'mobile' => '017701145054000','created_by'=>'1'],
            ['business_id'=>'1','type' => 'supplier', 'name' => 'PT LIMA TITIK SATU	 ', 'mobile' => '024905622012000','created_by'=>'1'],
            ['business_id'=>'1','type' => 'supplier', 'name' => 'NAJELAA SHIHAB	 ', 'mobile' => '071582621017000','created_by'=>'1'],
            ['business_id'=>'1','type' => 'supplier', 'name' => 'PT IRON MOUNTAIN INDONESIA ', 'mobile' => '031990492403000','created_by'=>'1'],
            ['business_id'=>'1','type' => 'supplier', 'name' => 'TONY SURJANTO ', 'mobile' => '060642063003000','created_by'=>'1'],
            ['business_id'=>'1','type' => 'supplier', 'name' => 'PT TRIE INSANLESTARI ', 'mobile' => '019969534031000','created_by'=>'1'],
            ['business_id'=>'1','type' => 'supplier', 'name' => 'NAJELAA SHIHAB	 ', 'mobile' => '071582621017000','created_by'=>'1'],
            ['business_id'=>'1','type' => 'supplier', 'name' => 'PT PAKIS SARANA BOGA ', 'mobile' => '709196299086000','created_by'=>'1'],
            ['business_id'=>'1','type' => 'supplier', 'name' => 'PT LINK NET TBK ', 'mobile' => '017701145054000','created_by'=>'1'],
            ['business_id'=>'1','type' => 'supplier', 'name' => 'PT DAYA CIPTA SEJATI ', 'mobile' => '033439662013000','created_by'=>'1'],

        ];

        foreach ($contacts as $contact) {
            Contact::create($contact);
        }
    }
}
