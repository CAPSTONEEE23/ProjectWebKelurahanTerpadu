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
            [
                'name' => 'Administrator Poris Jaya',
                'email' => 'admin@porisjaya.go.id',
                'password' => Hash::make('password123'),
                'role_id' => 1,
                'nik' => '3671010101900001',
                'no_hp' => '081234567890',
                'alamat' => 'Kantor Kelurahan Poris Jaya, Jl. Poris Jaya Raya No. 1, Batuceper, Kota Tangerang',
                'rt' => '001',
                'rw' => '001',
                'is_aktif' => true,
            ],
            [
                'name' => 'Ahmad Fauzi (Petugas Layanan)',
                'email' => 'petugas@porisjaya.go.id',
                'password' => Hash::make('password123'),
                'role_id' => 2,
                'nik' => '3671010202920002',
                'no_hp' => '081298765432',
                'alamat' => 'Jl. Maulana Hasanudin No. 45, Poris Jaya, Batuceper',
                'rt' => '002',
                'rw' => '003',
                'is_aktif' => true,
            ],
            [
                'name' => 'Budi Santoso (Warga)',
                'email' => 'warga@porisjaya.go.id',
                'password' => Hash::make('password123'),
                'role_id' => 3,
                'nik' => '3671010303950003',
                'no_hp' => '081311223344',
                'alamat' => 'Komplek Poris Indah Blok C2 No. 12, Poris Jaya',
                'rt' => '004',
                'rw' => '005',
                'is_aktif' => true,
            ],
            [
                'name' => 'H. Saiful Anwar, S.Sos, M.Si (Lurah)',
                'email' => 'lurah@porisjaya.go.id',
                'password' => Hash::make('password123'),
                'role_id' => 4,
                'nik' => '3671010101760001',
                'no_hp' => '081188990011',
                'alamat' => 'Kantor Kelurahan Poris Jaya, Batuceper, Kota Tangerang',
                'rt' => '001',
                'rw' => '001',
                'is_aktif' => true,
            ],
        ];

        foreach ($users as $userData) {
            User::updateOrCreate(['email' => $userData['email']], $userData);
        }
    }
}
