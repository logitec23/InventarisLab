<?php

namespace Database\Seeders;

use App\Models\KategoriBarang;
use Illuminate\Database\Seeder;

class KategoriBarangSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $kategoris = [
            [
                'nama_kategori' => 'Alat Laboratorium',
                'deskripsi' => 'Perlengkapan dan peralatan laboratorium',
            ],
            [
                'nama_kategori' => 'Alat Elektronik',
                'deskripsi' => 'Peralatan elektronik dan digital',
            ],
            [
                'nama_kategori' => 'Alat Tulis Kantor',
                'deskripsi' => 'Perlengkapan ATK dan administrasi',
            ],
            [
                'nama_kategori' => 'Furniture',
                'deskripsi' => 'Meja, kursi, dan perabotan lainnya',
            ],
            [
                'nama_kategori' => 'Kendaraan',
                'deskripsi' => 'Kendaraan operasional',
            ],
            [
                'nama_kategori' => 'Komputer & Laptop',
                'deskripsi' => 'Perangkat komputer, laptop, dan aksesoris',
            ],
            [
                'nama_kategori' => 'Perlengkapan Olahraga',
                'deskripsi' => 'Alat-alat olahraga',
            ],
            [
                'nama_kategori' => 'Buku & Referensi',
                'deskripsi' => 'Buku pelajaran dan referensi',
            ],
        ];

        foreach ($kategoris as $kategori) {
            KategoriBarang::updateOrCreate(
                ['nama_kategori' => $kategori['nama_kategori']],
                $kategori
            );
        }

        $this->command->info('KategoriBarang seeder completed. Total: ' . count($kategoris) . ' categories created.');
    }
}