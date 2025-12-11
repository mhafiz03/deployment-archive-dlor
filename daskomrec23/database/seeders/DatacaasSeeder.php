<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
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
        // // Mendapatkan path dari foto
        // $path = storage_path('app/public/mai.png');

        // // Membaca foto sebagai string biner
        // $blob = file_get_contents($path);
        $caas = [
            [
                'name' => 'Adam Wisnu Pradana',
                'email' => 'adam@gmail.com', // Fixed email for idempotency/login
                'nim' => '1101213133',
                'major' => 'Teknik Telekomunikasi',
                'class' => 'TT-46-09',
                'photo' => Str::random(15),
                'password' => Hash::make('12345678'), // Fixed password
            ],
            [
                'name' => 'Rifky Agung',
                'email' => 'rifky@gmail.com',
                'nim' => '1101218090',
                'major' => 'Teknik Telekomunikasi',
                'class' => 'TT-46-10',
                'photo' => Str::random(15),
                'password' => Hash::make('12345678'),
            ],
            [
                'name' => 'Niluh Putu',
                'email' => 'niluh@gmail.com',
                'nim' => '1104216788',
                'major' => 'Teknik Biomedis',
                'class' => 'TB-46-02',
                'photo' => Str::random(15),
                'password' => Hash::make('12345678'),
            ],
            [
                'name' => 'Andini Windy',
                'email' => 'andini@gmail.com',
                'nim' => '1103218378',
                'major' => 'Teknik Biomedis',
                'class' => 'TB-46-01',
                'photo' => Str::random(15),
                'password' => Hash::make('12345678'),
            ],
            [
                'name' => 'Nyimas Anggun',
                'email' => 'nyimas@gmail.com',
                'nim' => '1102210978',
                'major' => 'Teknik Fisika',
                'class' => 'TF-46-02',
                'photo' => Str::random(15),
                'password' => Hash::make('12345678'),
            ],
            [
                'name' => 'Zahira',
                'email' => 'zahira@gmail.com',
                'nim' => '1104217634',
                'major' => 'Teknik Fisika',
                'class' => 'TF-46-04',
                'photo' => Str::random(15),
                'password' => Hash::make('12345678'),
            ],
            [
                'name' => 'Caas Demo',
                'email' => 'caas23@demo.local',
                'nim' => '12345678',
                'major' => 'Teknik Telekomunikasi',
                'class' => 'TT-45-01',
                'photo' => Str::random(15),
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
                    'photo' => $c['photo'],
                    'password' => $c['password'],
                    'created_at' => now(),
                    'updated_at' => now(),
                ]
            );
        }
    }
}
