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
        $caasId = DB::table('datacaas')->where('email', 'caas23@demo.local')->value('id'); // Using 23 email for generic check, or check for specific 21 email if different? Wait, created user in SQL was 'caas23' for 23, but for 21/22?
        // Let's check seed_demo_users.sql content again for 21.
        // Actually, better to just pick first user.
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
