<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PlotSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        // Get the ID of the demo CAAS user (assuming ID 1 or find by email)
        $caasId = DB::table('datacaas')->first()->id ?? 1;
        $shiftId = DB::table('shifts')->first()->id ?? 1;

        if ($caasId && $shiftId) {
            DB::table('plots')->updateOrInsert(
                ['datacaas_id' => $caasId],
                [
                    'shifts_id' => $shiftId,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]
            );
        }
    }
}
