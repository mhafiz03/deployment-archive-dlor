<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     *
     * @return void
     */
    public function run()
    {
        $this->call([
            AdminSeeder::class,
            DatacaasSeeder::class,
            StageSeeder::class,
            AnnounceCheckSeeder::class,
            MessageSeeder::class,
            RolesSeeder::class,
            GroupRoleSeeder::class,
            StatusSeeder::class,
        ]);
    }
}
