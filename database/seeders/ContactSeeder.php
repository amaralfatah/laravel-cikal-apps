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
            ['business_id'=>'1','type' => 'supplier', 'supplier_business_name' => 'PT SEKOLAH CIKAL', 'tax_number' => '019119031016000','created_by'=>'1'],
            ['business_id'=>'1','type' => 'supplier', 'supplier_business_name' => 'PT CIKAL INFORMATIKA', 'tax_number' => '019119031016000','created_by'=>'1'],
            ['business_id'=>'1','type' => 'supplier', 'supplier_business_name' => 'PT CIKAL AMRI', 'tax_number' => '313237976009000','created_by'=>'1'],
            ['business_id'=>'1','type' => 'supplier', 'supplier_business_name' => 'IDA FEISAL TANJUNG', 'tax_number' => '801155474067000','created_by'=>'1'],
            ['business_id'=>'1','type' => 'supplier', 'supplier_business_name' => 'PT LINK NET TBK', 'tax_number' => '313270225607000','created_by'=>'1'],
            ['business_id'=>'1','type' => 'supplier', 'supplier_business_name' => 'PT BIZNET GIO NUSANTARA', 'tax_number' => '721830271022000','created_by'=>'1'],
            ['business_id'=>'1','type' => 'supplier', 'supplier_business_name' => 'PT IRON MOUNTAIN INDONESIA', 'tax_number' => '031990492403000','created_by'=>'1'],
            ['business_id'=>'1','type' => 'supplier', 'supplier_business_name' => 'PT LINK NET TBK', 'tax_number' => '017701145054000','created_by'=>'1'],
            ['business_id'=>'1','type' => 'supplier', 'supplier_business_name' => 'PT MITRA COPIERINDO MANDIRI', 'tax_number' => '023463359029000','created_by'=>'1'],
            ['business_id'=>'1','type' => 'supplier', 'supplier_business_name' => 'PT OASIS WATERS INTERNATIONAL', 'tax_number' => '013702980431000','created_by'=>'1'],
            ['business_id'=>'1','type' => 'supplier', 'supplier_business_name' => 'PT BAHANA SOLUSI INDOKARYA	', 'tax_number' => '030895585032000','created_by'=>'1'],
            ['business_id'=>'1','type' => 'supplier', 'supplier_business_name' => 'PT IRON MOUNTAIN INDONESIA', 'tax_number' => '031990492403000','created_by'=>'1'],
            ['business_id'=>'1','type' => 'supplier', 'supplier_business_name' => 'UNIVERSITAS PADJAJARAN', 'tax_number' => '808060990446000','created_by'=>'1'],
            ['business_id'=>'1','type' => 'supplier', 'supplier_business_name' => 'PT TEKNOLOGI TERAPAN INDONESIA', 'tax_number' => '032721037064000','created_by'=>'1'],
            ['business_id'=>'1','type' => 'supplier', 'supplier_business_name' => 'PT BIZNET GIO NUSANTARA', 'tax_number' => '721830271022000','created_by'=>'1'],
            ['business_id'=>'1','type' => 'supplier', 'supplier_business_name' => 'PT MITRA COPIERINDO MANDIRI', 'tax_number' => '023463359029000','created_by'=>'1'],
            ['business_id'=>'1','type' => 'supplier', 'supplier_business_name' => 'PT ARISTA ADHI PERSONA', 'tax_number' => '742564750423000','created_by'=>'1'],
            ['business_id'=>'1','type' => 'supplier', 'supplier_business_name' => 'PT BIZNET GIO NUSANTARA', 'tax_number' => '721830271022000','created_by'=>'1'],
            ['business_id'=>'1','type' => 'supplier', 'supplier_business_name' => 'PT GEO MITRASAMAYA', 'tax_number' => '016739278432000','created_by'=>'1'],
            ['business_id'=>'1','type' => 'supplier', 'supplier_business_name' => 'PT LINK NET TBK', 'tax_number' => '017701145054000','created_by'=>'1'],
            ['business_id'=>'1','type' => 'supplier', 'supplier_business_name' => 'PT LIMA TITIK SATU	 ', 'tax_number' => '024905622012000','created_by'=>'1'],
            ['business_id'=>'1','type' => 'supplier', 'supplier_business_name' => 'NAJELAA SHIHAB	 ', 'tax_number' => '071582621017000','created_by'=>'1'],
            ['business_id'=>'1','type' => 'supplier', 'supplier_business_name' => 'PT IRON MOUNTAIN INDONESIA ', 'tax_number' => '031990492403000','created_by'=>'1'],
            ['business_id'=>'1','type' => 'supplier', 'supplier_business_name' => 'TONY SURJANTO ', 'tax_number' => '060642063003000','created_by'=>'1'],
            ['business_id'=>'1','type' => 'supplier', 'supplier_business_name' => 'PT TRIE INSANLESTARI ', 'tax_number' => '019969534031000','created_by'=>'1'],
            ['business_id'=>'1','type' => 'supplier', 'supplier_business_name' => 'NAJELAA SHIHAB	 ', 'tax_number' => '071582621017000','created_by'=>'1'],
            ['business_id'=>'1','type' => 'supplier', 'supplier_business_name' => 'PT PAKIS SARANA BOGA ', 'tax_number' => '709196299086000','created_by'=>'1'],
            ['business_id'=>'1','type' => 'supplier', 'supplier_business_name' => 'PT LINK NET TBK ', 'tax_number' => '017701145054000','created_by'=>'1'],
            ['business_id'=>'1','type' => 'supplier', 'supplier_business_name' => 'PT DAYA CIPTA SEJATI ', 'tax_number' => '033439662013000','created_by'=>'1'],

        ];

        foreach ($contacts as $contact) {
            Contact::create($contact);
        }
    }
}
