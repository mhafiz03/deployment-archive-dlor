<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $admins = [
            ['name' => 'Adam Wisnu Pradana', 'ascod' => 'AWP'],
            ['name' => 'Vincentius Antu', 'ascod' => 'CEN'],
            ['name' => 'M. Alfitra Zulfikar', 'ascod' => 'MAI'],
            ['name' => 'Riska Nur Aina', 'ascod' => 'RIS'],
            ['name' => 'Nabila', 'ascod' => 'NAB'],
            ['name' => 'Zahira', 'ascod' => 'JHS'],
            ['name' => '#', 'ascod' => 'QIA'],
            ['name' => 'Zaidan Fitra B', 'ascod' => 'ZAQ'],
            ['name' => 'Marshaniswah', 'ascod' => 'MNS'],
            ['name' => 'Admin Demo', 'ascod' => 'ADM'],
        ];

        foreach ($admins as $admin) {
            DB::table('admins')->updateOrInsert(
                ['ascod' => $admin['ascod']],
                [
                    'name' => $admin['name'],
                    'password' => Hash::make('12345678'),
                ]
            );
        }
    }
}
