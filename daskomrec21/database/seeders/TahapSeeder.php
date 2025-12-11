<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class TahapSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        // Seed tahaos (Stage Indices)
        $tahaps = [1, 2, 3, 4, 5, 6, 7];
        foreach ($tahaps as $tahap) {
            DB::table('tahaps')->updateOrInsert(
                ['id' => $tahap],
                [
                    'urut_tahap' => $tahap,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]
            );
        }

        // Seed namatahaps (Stage Name for the current status)
        // Linking to statustahaps id=1 which is seeded in DatabaseSeeder
        DB::table('namatahaps')->updateOrInsert(
            ['nama' => 'Administrasi', 'statustahaps_id' => 1],
            [
                'created_at' => now(),
                'updated_at' => now(),
            ]
        );
    }
}
