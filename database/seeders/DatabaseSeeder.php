<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        DB::table('kategori')->upsert([
            [
                'id_kategori' => 1,
                'ket_kategori' => 'fasilitas',
            ],
            [
                'id_kategori' => 2,
                'ket_kategori' => 'alat elektronik dan digital',
            ],
            [
                'id_kategori' => 3,
                'ket_kategori' => 'kebersihan',
            ],
            [
                'id_kategori' => 4,
                'ket_kategori' => 'olahraga dan kesenian',
            ],
        ], ['id_kategori'], ['ket_kategori']);
    }
}
