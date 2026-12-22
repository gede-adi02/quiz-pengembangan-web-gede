<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ProdiSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $now = now();

        $dataProdi = [
            [
                'slug' => 'informatika',
                'nama_prodi' => 'Informatika',
                'jenjang' => 'S1',
                'gelar' => 'S.Kom.',
                'fakultas' => 'Fakultas Sains dan Teknologi',
                'deskripsi' => 'Berfokus pada pengembangan ilmu komputasi, teknologi informasi, pemrograman, sistem cerdas, pengolahan data, serta solusi digital berbasis kebutuhan masyarakat.',
                'visi' => 'Menjadi program studi yang inovatif, unggul, dan adaptif dalam budaya pada pengembangan komputasi, perangkat lunak, dan sistem cerdas yang berkelanjutan pada tahun 2045.',
                'kompetensi' => 'Software Engineering, Artificial Intelligence, Data Science, Information Systems, Computer Networks, Digital Entrepreneurship',
                'website' => 'https://informatika.uhnsugriwa.ac.id',
                'periode_akreditasi' => '2023-2029',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'slug' => 'desain-komunikasi-visual',
                'nama_prodi' => 'Desain Komunikasi Visual',
                'jenjang' => 'S1',
                'gelar' => 'S.Ds.',
                'fakultas' => 'Fakultas Sains dan Teknologi',
                'deskripsi' => 'Program studi jenjang S1 di bawah Fakultas Sains dan Teknologi UHN I Gusti Bagus Sugriwa Denpasar.',
                'visi' => null, // Lengkapi sesuai data resmi prodi
                'kompetensi' => null,
                'website' => null,
                'periode_akreditasi' => null,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'slug' => 'sains-informasi',
                'nama_prodi' => 'Sains Informasi',
                'jenjang' => 'S1',
                'gelar' => 'S.S.I.',
                'fakultas' => 'Fakultas Sains dan Teknologi',
                'deskripsi' => 'Program studi jenjang S1 di bawah Fakultas Sains dan Teknologi UHN I Gusti Bagus Sugriwa Denpasar.',
                'visi' => null, // Lengkapi sesuai data resmi prodi
                'kompetensi' => null,
                'website' => null,
                'periode_akreditasi' => null,
                'created_at' => $now,
                'updated_at' => $now,
            ],
        ];

        DB::table('prodi')->upsert(
            $dataProdi,
            ['slug'],
            [
                'nama_prodi',
                'jenjang',
                'gelar',
                'fakultas',
                'deskripsi',
                'visi',
                'kompetensi',
                'website',
                'periode_akreditasi',
                'updated_at',
            ]
        );
    }
}