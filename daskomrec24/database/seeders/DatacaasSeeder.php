<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class DatacaasSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $caas = [
            [
                'name' => 'Caas Demo',
                'nim' => '12345678',
                'email' => 'caas24@demo.local',
                'major' => 'Teknik Telekomunikasi',
                'class' => 'TT-46-01',
                'password' => Hash::make('12345678'),
            ],
        ];

        foreach ($caas as $c) {
            DB::table('datacaas')->updateOrInsert(
                ['nim' => $c['nim']],
                [
                    'name' => $c['name'],
                    'email' => $c['email'],
                    'major' => $c['major'],
                    'class' => $c['class'],
                    'password' => $c['password'],
                    'created_at' => now(),
                    'updated_at' => now(),
                ]
            );
        }
    }
}
