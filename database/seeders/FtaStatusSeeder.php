<?php

namespace Database\Seeders;

use DB;
use Illuminate\Database\Seeder;
use Str;

class FtaStatusSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('fta_status')->insert([
            [
                'status_id'  => Str::uuid(),
                'name'       => 'Unverified',
                'color'      => '#ff0000',
                'is_show'    => '1',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'status_id'  => Str::uuid(),
                'name'       => 'Processing',
                'color'      => '#ff0000',
                'is_show'    => '0',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'status_id'  => Str::uuid(),
                'name'       => 'Received By FTA',
                'color'      => '#ff0000',
                'is_show'    => '1',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'status_id'  => Str::uuid(),
                'name'       => 'Verified',
                'color'      => '#00ff00',
                'is_show'    => '1',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'status_id'  => Str::uuid(),
                'name'       => 'Verify To Payment',
                'color'      => '#00ff00',
                'is_show'    => '1',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'status_id'  => Str::uuid(),
                'name'       => 'Completed',
                'color'      => '#00ff00',
                'is_show'    => '0',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
