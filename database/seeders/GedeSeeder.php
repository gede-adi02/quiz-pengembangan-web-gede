<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class GedeSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('biodata')->insert([
            [
                'nim' => '2413231001',
                'nama' => 'Gede Adi Pramana',
                'tempat/tanggal lahir' => 'Denpasar/11 Maret 2005',
                'alamat' => 'Gianyar, Bali, Indonesia',
                'kontak' => '+6281333222000',
                'email' => 'gedeemail@.mailtest',
            ],
        ]);
    }
}