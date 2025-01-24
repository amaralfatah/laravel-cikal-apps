<?php

namespace Database\Seeders;

use App\CoaMappingTuition;
use Illuminate\Database\Seeder;

class CoaMappingTuitionSeeder extends Seeder
{
    public function run()
    {
        $mappings = [
            [
                'invoice_type' => 'Annual Fee',
                'grade' => 'Y10',
                'payment_term' => 'Annual',
                'discount_type' => 'Discounts CTM',
                'category' => 'When uploading Billing',
                'billing_type' => 'Credit',
                'coa_id' => 317
            ],
            [
                'invoice_type' => 'Tuition Fee',
                'grade' => 'Y11',
                'payment_term' => 'Monthly',
                'discount_type' => 'Discounts Siblings',
                'category' => 'When uploading Billing',
                'billing_type' => 'Credit',
                'coa_id' => 148
            ],
            [
                'invoice_type' => 'Events',
                'grade' => 'Y12',
                'payment_term' => 'Term',
                'discount_type' => 'Discounts Marketing',
                'category' => 'When revenue is formed (end of month)',
                'billing_type' => 'Credit',
                'coa_id' => 40
            ],
        ];

        foreach ($mappings as $mapping) {
            CoaMappingTuition::create($mapping);
        }
    }
}