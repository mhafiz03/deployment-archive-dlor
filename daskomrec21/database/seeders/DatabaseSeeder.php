<?php

namespace Database\Seeders;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\Seeder;
use Database\Seeders\TahapSeeder;
use Database\Seeders\MessageceklulusSeeder;
use Database\Seeders\ShiftSeeder;
use Database\Seeders\PlotSeeder;
use Database\Seeders\FirstmeetSeeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     *
     * @return void
     */
    public function run()
    {
        DB::table('cekluluses')->updateOrInsert(
            ['id' => 1],
            [
                'isActiveCek' => 0,
                'isPlotRun' => 0,
            ]
        );

        DB::table('statustahaps')->updateOrInsert(
            ['id' => 1],
            [
                'current_tahap' => 1,
            ]
        );

        $this->call([
            TahapSeeder::class,
            MessageceklulusSeeder::class,
            ShiftSeeder::class, // Enabling if content is added later
            PlotSeeder::class,
            FirstmeetSeeder::class,
        ]);
    }
}
