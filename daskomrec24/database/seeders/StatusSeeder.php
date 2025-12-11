<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class StatusSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $caas = DB::table('datacaas')->where('nim', '12345678')->first();
        // Assuming stage 1 is 'Administrasi' or initial stage
        $stage = DB::table('stages')->where('id', 1)->first();

        if ($caas && $stage) {
            DB::table('statuses')->updateOrInsert(
                ['caas_id' => $caas->id, 'stages_id' => $stage->id],
                [
                    'isPass' => 1, // Set to pass initially so they can proceed
                    'created_at' => now(),
                    'updated_at' => now(),
                ]
            );
        }
    }
}
