<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ShiftSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $shifts = [
            [
                'namashift' => 'Shift 1',
                'hari' => now()->addDays(1)->format('Y-m-d'),
                'jam_start' => '08:00:00',
                'jam_end' => '10:00:00',
                'kuota' => 10,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'namashift' => 'Shift 2',
                'hari' => now()->addDays(1)->format('Y-m-d'),
                'jam_start' => '10:00:00',
                'jam_end' => '12:00:00',
                'kuota' => 10,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ];

        foreach ($shifts as $shift) {
            DB::table('shifts')->updateOrInsert(
                ['namashift' => $shift['namashift']],
                $shift
            );
        }
    }
}
