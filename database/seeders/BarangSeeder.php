<?php

namespace Database\Seeders;

use App\Models\Barang;
use App\Models\KategoriBarang;
use Illuminate\Database\Seeder;

class BarangSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Ambil ID kategori
        $kategoriAlatLab = KategoriBarang::where('nama_kategori', 'Alat Laboratorium')->first();
        $kategoriElektronik = KategoriBarang::where('nama_kategori', 'Alat Elektronik')->first();
        $kategoriKomputer = KategoriBarang::where('nama_kategori', 'Komputer & Laptop')->first();
        $kategoriAtk = KategoriBarang::where('nama_kategori', 'Alat Tulis Kantor')->first();

        $barangs = [
            [
                'id_barang' => 'BRG001',
                'nama_barang' => 'Mikroskop Binokuler',
                'jumlah' => 5,
                'jumlah_awal' => 5,
                'jenis' => 'Alat',
                'id_kategori' => $kategoriAlatLab ? $kategoriAlatLab->id : null,
                'kondisi' => 'Baik',
                'deskripsi' => 'Mikroskop untuk praktikum biologi dengan perbesaran 1000x',
                'denda' => 50000,
                'lokasi' => 'Lab Biologi - Rak A1',
                'foto' => null,
            ],
            [
                'id_barang' => 'BRG002',
                'nama_barang' => 'Proyektor LCD',
                'jumlah' => 3,
                'jumlah_awal' => 3,
                'jenis' => 'Alat',
                'id_kategori' => $kategoriElektronik ? $kategoriElektronik->id : null,
                'kondisi' => 'Baik',
                'deskripsi' => 'Proyektor LCD untuk presentasi, resolusi 1080p',
                'denda' => 75000,
                'lokasi' => 'Ruang AV - Rak B2',
                'foto' => null,
            ],
            [
                'id_barang' => 'BRG003',
                'nama_barang' => 'Laptop ASUS ROG',
                'jumlah' => 2,
                'jumlah_awal' => 2,
                'jenis' => 'Alat',
                'id_kategori' => $kategoriKomputer ? $kategoriKomputer->id : null,
                'kondisi' => 'Baik',
                'deskripsi' => 'Laptop gaming untuk keperluan desain dan programming',
                'denda' => 100000,
                'lokasi' => 'Lab Komputer - Rak C1',
                'foto' => null,
            ],
            [
                'id_barang' => 'BRG004',
                'nama_barang' => 'Whiteboard',
                'jumlah' => 10,
                'jumlah_awal' => 10,
                'jenis' => 'Bahan',
                'id_kategori' => $kategoriAtk ? $kategoriAtk->id : null,
                'kondisi' => 'Baik',
                'deskripsi' => 'Whiteboard ukuran 120x90cm dengan kaki',
                'denda' => 25000,
                'lokasi' => 'Gudang ATK - Rak D3',
                'foto' => null,
            ],
            [
                'id_barang' => 'BRG005',
                'nama_barang' => 'Kamera DSLR Canon',
                'jumlah' => 1,
                'jumlah_awal' => 1,
                'jenis' => 'Alat',
                'id_kategori' => $kategoriElektronik ? $kategoriElektronik->id : null,
                'kondisi' => 'Baik',
                'deskripsi' => 'Kamera DSLR untuk dokumentasi kegiatan',
                'denda' => 125000,
                'lokasi' => 'Ruang Multimedia - Rak E1',
                'foto' => null,
            ],
            [
                'id_barang' => 'BRG006',
                'nama_barang' => 'Printer Laserjet',
                'jumlah' => 2,
                'jumlah_awal' => 2,
                'jenis' => 'Alat',
                'id_kategori' => $kategoriKomputer ? $kategoriKomputer->id : null,
                'kondisi' => 'Rusak Ringan',
                'deskripsi' => 'Printer laser hitam putih, perlu perbaikan minor',
                'denda' => 30000,
                'lokasi' => 'Ruang Admin - Rak F2',
                'foto' => null,
            ],
        ];

        foreach ($barangs as $barang) {
            Barang::updateOrCreate(
                ['id_barang' => $barang['id_barang']],
                $barang
            );
        }

        $this->command->info('Barang seeder completed. Total: ' . count($barangs) . ' items created.');
    }
}