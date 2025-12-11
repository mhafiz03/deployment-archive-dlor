<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class RolesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        DB::table('roles')->updateOrInsert(
            ['id' => 1],
            [
                'roleName' => 'Mobile Developer',
                'desc' => 'Mobile Developer Description',
                'character_photo' => 'mobile_char.png',
                'profilepic' => 'mobile_profile.png',
                'quota' => 10,
                'created_at' => now(),
                'updated_at' => now(),
            ]
        );
    }
}
