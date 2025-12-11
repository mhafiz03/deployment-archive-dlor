<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $admins = [
            ['name' => 'Admin Demo', 'ascod' => 'ADM'],
        ];

        foreach ($admins as $admin) {
            DB::table('admins')->updateOrInsert(
                ['ascod' => $admin['ascod']],
                [
                    'name' => $admin['name'],
                    'password' => Hash::make('12345678'),
                    'created_at' => now(),
                    'updated_at' => now(),
                ]
            );
        }
    }
}
