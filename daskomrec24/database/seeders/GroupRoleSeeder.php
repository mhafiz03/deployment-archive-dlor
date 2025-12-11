<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class GroupRoleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        // Assuming CAAS with NIM 12345678 has ID 1 (based on previous seeder execution)
        // Adjust if necessary by looking up ID
        $caas = DB::table('datacaas')->where('nim', '12345678')->first();
        $role = DB::table('roles')->where('id', 1)->first();

        if ($caas && $role) {
            DB::table('grouproles')->updateOrInsert(
                ['caas_id' => $caas->id, 'roles_id' => $role->id],
                [
                    'created_at' => now(),
                    'updated_at' => now(),
                ]
            );
        }
    }
}
