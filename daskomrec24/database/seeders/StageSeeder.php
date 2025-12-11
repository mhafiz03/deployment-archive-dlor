<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class StageSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $stages = [
            ['id' => 1, 'stagesName' => 'Administrasi', 'isActive' => 1],
            ['id' => 2, 'stagesName' => 'Tes Tulis & Coding', 'isActive' => 0],
            ['id' => 3, 'stagesName' => 'Wawancara', 'isActive' => 0],
            ['id' => 4, 'stagesName' => 'Tugas Kecil', 'isActive' => 0],
            ['id' => 5, 'stagesName' => 'Teaching', 'isActive' => 0],
            ['id' => 6, 'stagesName' => 'Upgrading', 'isActive' => 0],
        ];

        foreach ($stages as $stage) {
            DB::table('stages')->updateOrInsert(
                ['id' => $stage['id']],
                $stage
            );
        }
    }
}
