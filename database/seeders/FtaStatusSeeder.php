<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class FtaStatusSeeder extends Seeder
{
    public function run(): void
    {
        // $ftaStatuses = [
        //     ['status_id' => \Str::uuid(), 'name' => 'Unverified', 'color' => '#ff0000', 'is_show' => '1', 'created_at' => now(), 'updated_at' => now()],
        //     ['status_id' => \Str::uuid(), 'name' => 'Processing', 'color' => '#ff0000', 'is_show' => '0', 'created_at' => now(), 'updated_at' => now()],
        //     ['status_id' => \Str::uuid(), 'name' => 'Received By FTA', 'color' => '#ff0000', 'is_show' => '1', 'created_at' => now(), 'updated_at' => now()],
        //     ['status_id' => \Str::uuid(), 'name' => 'Verified', 'color' => '#00ff00', 'is_show' => '1', 'created_at' => now(), 'updated_at' => now()],
        //     ['status_id' => \Str::uuid(), 'name' => 'Verify To Payment', 'color' => '#00ff00', 'is_show' => '1', 'created_at' => now(), 'updated_at' => now()],
        //     ['status_id' => \Str::uuid(), 'name' => 'Completed', 'color' => '#00ff00', 'is_show' => '0', 'created_at' => now(), 'updated_at' => now()],
        // ];
        // \DB::table('fta_status')->insert($ftaStatus);

        // $ftaStatuses = [
        //     ['status_id' => 'aabbd9a6-91f6-4890-ad3b-9e6c86cd30ad', 'name' => 'Uploaded', 'color' => '#ff0000', 'is_show' => '1', 'created_at' => now(), 'updated_at' => now()],
        //     // ['status_id' => \Str::uuid(), 'name' => 'Processing', 'color' => '#ff0000', 'is_show' => '0', 'created_at' => now(), 'updated_at' => now()],
        //     ['status_id' => 'c245a1b8-649b-4b31-9049-daa8378fda99', 'name' => 'Incomplete', 'color' => '#ff0000', 'is_show' => '1', 'created_at' => now(), 'updated_at' => now()],
        //     ['status_id' => 'd8c67038-080c-4dfd-b1bd-0951d08e2e22', 'name' => 'Verified', 'color' => '#00ff00', 'is_show' => '1', 'created_at' => now(), 'updated_at' => now()],
        //     ['status_id' => '50351e76-85f0-4749-ae5f-f50ba402808b', 'name' => 'Verify To Payment', 'color' => '#00ff00', 'is_show' => '1', 'created_at' => now(), 'updated_at' => now()],
        //     ['status_id' => 'ea8d7e07-31ba-4c54-be19-fffb588db142', 'name' => 'Completed', 'color' => '#00ff00', 'is_show' => '1', 'created_at' => now(), 'updated_at' => now()],
        // ];

        // foreach ($ftaStatuses as $ftaStatus) {
        //     \DB::table('fta_status')
        //         ->where('status_id', $ftaStatus['status_id'])
        //         ->update([
        //             'name' => $ftaStatus['name'],
        //             'is_show' => $ftaStatus['is_show'],
        //         ]);
        // }

        // $ftaStatuses = [
        //     ['name' => 'Incomplete', 'color' => '#ff0000', 'is_show' => '0', 'created_at' => now(), 'updated_at' => now()],
        // ];

        // foreach ($ftaStatuses as $ftaStatus) {
        //     \DB::table('fta_status')
        //         ->where('name', $ftaStatus['name'])
        //         ->update([
        //             'is_show' => $ftaStatus['is_show'],
        //         ]);
        // }

        // $ftaStatuses = [
        //     // ['status_id' => 'aabbd9a6-91f6-4890-ad3b-9e6c86cd30ad', 'name' => 'Uploaded', 'color' => '#ff0000', 'is_show' => '1', 'created_at' => now(), 'updated_at' => now()],
        //     // ['status_id' => \Str::uuid(), 'name' => 'Processing', 'color' => '#ff0000', 'is_show' => '0', 'created_at' => now(), 'updated_at' => now()],
        //     ['status_id' => 'c245a1b8-649b-4b31-9049-daa8378fda99', 'name' => 'Incomplete', 'color' => '#ff0000', 'is_show' => '1', 'created_at' => now(), 'updated_at' => now()],
        //     // ['status_id' => 'c18d9ab8-2d58-11ef-835c-1a3bd88c3255', 'name' => 'Needs Correction', 'color' => '#ff0000', 'is_show' => '1', 'created_at' => now(), 'updated_at' => now()],
        //     // ['status_id' => 'd8c67038-080c-4dfd-b1bd-0951d08e2e22', 'name' => 'Verified', 'color' => '#00ff00', 'is_show' => '1', 'created_at' => now(), 'updated_at' => now()],
        //     // ['status_id' => '50351e76-85f0-4749-ae5f-f50ba402808b', 'name' => 'Verify To Payment', 'color' => '#00ff00', 'is_show' => '1', 'created_at' => now(), 'updated_at' => now()],
        //     // ['status_id' => 'ea8d7e07-31ba-4c54-be19-fffb588db142', 'name' => 'Completed', 'color' => '#00ff00', 'is_show' => '1', 'created_at' => now(), 'updated_at' => now()],
        // ];

        // foreach ($ftaStatuses as $ftaStatus) {
        //     \DB::table('fta_status')
        //         ->where('status_id', $ftaStatus['status_id'])
        //         ->update([
        //             // 'status_id' => $ftaStatus['status_id'],
        //             'name' => $ftaStatus['name'],
        //             // 'color' => $ftaStatus['color'],
        //             // 'is_show' => $ftaStatus['is_show'],
        //         ]);
        // }

        // $ftaStatuses = [
        //     // ['status_id' => 'aabbd9a6-91f6-4890-ad3b-9e6c86cd30ad', 'name' => 'Uploaded', 'color' => '#ff0000', 'is_show' => '1', 'created_at' => now(), 'updated_at' => now()],
        //     // ['status_id' => \Str::uuid(), 'name' => 'Processing', 'color' => '#ff0000', 'is_show' => '0', 'created_at' => now(), 'updated_at' => now()],
        //     // ['status_id' => 'c245a1b8-649b-4b31-9049-daa8378fda99', 'name' => 'Incomplete', 'color' => '#ff0000', 'is_show' => '1', 'created_at' => now(), 'updated_at' => now()],
        //     ['status_id' => 'c18d9ab8-2d58-11ef-835c-1a3bd88c3255', 'name' => 'Needs Correction', 'color' => '#ff0000', 'is_show' => '1', 'created_at' => now(), 'updated_at' => now()],
        //     // ['status_id' => 'd8c67038-080c-4dfd-b1bd-0951d08e2e22', 'name' => 'Verified', 'color' => '#00ff00', 'is_show' => '1', 'created_at' => now(), 'updated_at' => now()],
        //     // ['status_id' => '50351e76-85f0-4749-ae5f-f50ba402808b', 'name' => 'Verify To Payment', 'color' => '#00ff00', 'is_show' => '1', 'created_at' => now(), 'updated_at' => now()],
        //     // ['status_id' => 'ea8d7e07-31ba-4c54-be19-fffb588db142', 'name' => 'Completed', 'color' => '#00ff00', 'is_show' => '1', 'created_at' => now(), 'updated_at' => now()],
        // ];

        // foreach ($ftaStatuses as $ftaStatus) {
        //     \DB::table('fta_status')
        //         // ->where('status_id', $ftaStatus['status_id'])
        //         ->insert([
        //             'status_id' => $ftaStatus['status_id'],
        //             'name' => $ftaStatus['name'],
        //             'color' => $ftaStatus['color'],
        //             'is_show' => $ftaStatus['is_show'],
        //             'created_at' => $ftaStatus['created_at'],
        //             'updated_at' => $ftaStatus['updated_at'],
        //         ]);
        // }

        $ftaStatuses = [
            ['status_id' => 'aabbd9a6-91f6-4890-ad3b-9e6c86cd30ad', 'name' => 'Uploaded', 'color' => '#ff0000', 'is_show' => '1', 'type' => null, 'created_at' => now(), 'updated_at' => now()],
            ['status_id' => 'c245a1b8-649b-4b31-9049-daa8378fda99', 'name' => 'Incomplete', 'color' => '#ff0000', 'is_show' => '1', 'type' => 'data_verification', 'created_at' => now(), 'updated_at' => now()],
            ['status_id' => 'c18d9ab8-2d58-11ef-835c-1a3bd88c3255', 'name' => 'Needs Correction', 'color' => '#ff0000', 'is_show' => '1', 'type' => 'tax_system', 'created_at' => now(), 'updated_at' => now()],
            ['status_id' => 'd8c67038-080c-4dfd-b1bd-0951d08e2e22', 'name' => 'Verified', 'color' => '#00ff00', 'is_show' => '1', 'type' => 'data_verification', 'created_at' => now(), 'updated_at' => now()],
            ['status_id' => '50351e76-85f0-4749-ae5f-f50ba402808b', 'name' => 'Verify To Payment', 'color' => '#00ff00', 'is_show' => '1', 'type' => 'tax_system', 'created_at' => now(), 'updated_at' => now()],
            ['status_id' => 'ea8d7e07-31ba-4c54-be19-fffb588db142', 'name' => 'Completed', 'color' => '#00ff00', 'is_show' => '1', 'type' => null, 'created_at' => now(), 'updated_at' => now()],
        ];

        foreach ($ftaStatuses as $ftaStatus) {
            \DB::table('fta_status')
                ->where('status_id', $ftaStatus['status_id'])
                ->update([
                    'type' => $ftaStatus['type'],
                    'is_show' => $ftaStatus['is_show'],
                ]);
        }
    }
}
