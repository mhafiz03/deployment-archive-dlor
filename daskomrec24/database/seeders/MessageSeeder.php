<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class MessageSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        DB::table('messages')->updateOrInsert(
            ['id' => 1],
            [
                'pass_msg' => 'Selamat, Anda Lolos ke Tahap Selanjutnya!',
                'failed_msg' => 'Maaf, Anda Belum Lolos. Jangan Menyerah!',
                'link' => 'https://t.me/recruitmen_daskom',
                'created_at' => now(),
                'updated_at' => now(),
            ]
        );
    }
}
