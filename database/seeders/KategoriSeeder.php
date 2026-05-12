<?php

namespace Database\Seeders;

use App\Models\Kategori;
use Illuminate\Database\Seeder;

class KategoriSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $kategoris = [
            ['nama_kategori' => 'Ayam', 'deskripsi' => 'Olahan daging ayam beku'],
            ['nama_kategori' => 'Seafood', 'deskripsi' => 'Olahan makanan laut beku'],
            ['nama_kategori' => 'Sapi', 'deskripsi' => 'Olahan daging sapi beku'],
            ['nama_kategori' => 'Sayuran', 'deskripsi' => 'Sayuran beku pilihan'],
            ['nama_kategori' => 'Siap saji', 'deskripsi' => 'Makanan siap saji beku'],
        ];

        foreach ($kategoris as $kategori) {
            Kategori::create($kategori);
        }
    }
}
