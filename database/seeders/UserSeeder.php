<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $users = [
            // Mahasiswa Aktif
            [
                'nim' => '202001001',
                'nama' => 'Ahmad Fauzi',
                'no_wa' => '081234567801',
                'alamat' => 'Jl. Merdeka No. 1, Jakarta',
                'email' => 'ahmad.fauzi@student.ac.id',
                'password' => Hash::make('user123'),
                'status_aktif' => 'aktif',
                'foto_profil' => null,
            ],
            [
                'nim' => '202001002',
                'nama' => 'Budi Santoso',
                'no_wa' => '081234567802',
                'alamat' => 'Jl. Sudirman No. 2, Bandung',
                'email' => 'budi.santoso@student.ac.id',
                'password' => Hash::make('user123'),
                'status_aktif' => 'aktif',
                'foto_profil' => null,
            ],
            [
                'nim' => '202001003',
                'nama' => 'Citra Dewi',
                'no_wa' => '081234567803',
                'alamat' => 'Jl. Gatot Subroto No. 3, Surabaya',
                'email' => 'citra.dewi@student.ac.id',
                'password' => Hash::make('user123'),
                'status_aktif' => 'aktif',
                'foto_profil' => null,
            ],
            [
                'nim' => '202001004',
                'nama' => 'Dian Permata',
                'no_wa' => '081234567804',
                'alamat' => 'Jl. Thamrin No. 4, Medan',
                'email' => 'dian.permata@student.ac.id',
                'password' => Hash::make('user123'),
                'status_aktif' => 'aktif',
                'foto_profil' => null,
            ],
            [
                'nim' => '202001005',
                'nama' => 'Eka Pratama',
                'no_wa' => '081234567805',
                'alamat' => 'Jl. Diponegoro No. 5, Semarang',
                'email' => 'eka.pratama@student.ac.id',
                'password' => Hash::make('user123'),
                'status_aktif' => 'aktif',
                'foto_profil' => null,
            ],
            [
                'nim' => '202001006',
                'nama' => 'Fani Aulia',
                'no_wa' => '081234567806',
                'alamat' => 'Jl. Pahlawan No. 6, Yogyakarta',
                'email' => 'fani.aulia@student.ac.id',
                'password' => Hash::make('user123'),
                'status_aktif' => 'aktif',
                'foto_profil' => null,
            ],
            [
                'nim' => '202001007',
                'nama' => 'Gilang Ramadhan',
                'no_wa' => '081234567807',
                'alamat' => 'Jl. Imam Bonjol No. 7, Makassar',
                'email' => 'gilang.ramadhan@student.ac.id',
                'password' => Hash::make('user123'),
                'status_aktif' => 'aktif',
                'foto_profil' => null,
            ],
            [
                'nim' => '202001008',
                'nama' => 'Hani Khairunnisa',
                'no_wa' => '081234567808',
                'alamat' => 'Jl. Ahmad Yani No. 8, Palembang',
                'email' => 'hani.khairunnisa@student.ac.id',
                'password' => Hash::make('user123'),
                'status_aktif' => 'aktif',
                'foto_profil' => null,
            ],
            [
                'nim' => '202001009',
                'nama' => 'Iqbal Firdaus',
                'no_wa' => '081234567809',
                'alamat' => 'Jl. HOS Cokroaminoto No. 9, Denpasar',
                'email' => 'iqbal.firdaus@student.ac.id',
                'password' => Hash::make('user123'),
                'status_aktif' => 'aktif',
                'foto_profil' => null,
            ],
            [
                'nim' => '202001010',
                'nama' => 'Jihan Anindya',
                'no_wa' => '081234567810',
                'alamat' => 'Jl. Veteran No. 10, Banjarmasin',
                'email' => 'jihan.anindya@student.ac.id',
                'password' => Hash::make('user123'),
                'status_aktif' => 'aktif',
                'foto_profil' => null,
            ],

            // User Nonaktif (contoh)
            [
                'nim' => '201901001',
                'nama' => 'Rizki Maulana',
                'no_wa' => '081234567811',
                'alamat' => 'Jl. Alumnus No. 1, Jakarta',
                'email' => 'rizki.maulana@student.ac.id',
                'password' => Hash::make('user123'),
                'status_aktif' => 'nonaktif',
                'foto_profil' => null,
            ],
            [
                'nim' => '201901002',
                'nama' => 'Sarah Amelia',
                'no_wa' => '081234567812',
                'alamat' => 'Jl. Lulusan No. 2, Bandung',
                'email' => 'sarah.amelia@student.ac.id',
                'password' => Hash::make('user123'),
                'status_aktif' => 'nonaktif',
                'foto_profil' => null,
            ],
        ];

        foreach ($users as $user) {
            User::updateOrCreate(
                ['nim' => $user['nim']],
                $user
            );
        }

        $this->command->info('User seeder completed. Total: ' . count($users) . ' user accounts created.');
        $this->command->info('Active users: ' . collect($users)->where('status_aktif', 'aktif')->count());
        $this->command->info('Inactive users: ' . collect($users)->where('status_aktif', 'nonaktif')->count());
    }
}