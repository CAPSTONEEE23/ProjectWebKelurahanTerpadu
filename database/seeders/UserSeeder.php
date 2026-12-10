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
        // Akun demo memakai kata sandi bawaan yang lemah, jadi tidak boleh dibuat di produksi.
        // Buat admin pertama dengan: php artisan pengguna:buat-admin
        if (app()->isProduction()) {
            $this->command?->warn('UserSeeder dilewati di produksi. Gunakan: php artisan pengguna:buat-admin');

            return;
        }

        $users = [
            [
                'name' => 'Administrator Sistem',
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
                'name' => 'Ahmad Fauzi',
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
                'name' => 'Budi Santoso',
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
                'name' => 'Indra Janusubekti, S.STP, M.Si',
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
            [
                'name' => 'H. Hendra Wijaya',
                'email' => 'rtrw@porisjaya.go.id',
                'password' => Hash::make('password123'),
                'role_id' => 5,
                'nik' => '3671010505780005',
                'no_hp' => '081288776655',
                'alamat' => 'Sekretariat RW 005, Komplek Poris Indah Blok C1 No. 1, Poris Jaya',
                'rt' => null,
                'rw' => '005',
                'is_aktif' => true,
            ],
            [
                'name' => 'Bambang Sutrisno',
                'email' => 'rt@porisjaya.go.id',
                'password' => Hash::make('password123'),
                'role_id' => 5,
                'nik' => '3671010404800004',
                'no_hp' => '081299887766',
                'alamat' => 'Pos RT 004 / RW 005, Komplek Poris Indah Blok C4 No. 3, Poris Jaya',
                'rt' => '004',
                'rw' => '005',
                'is_aktif' => true,
            ],
            [
                'name' => 'Siti Rahmawati',
                'email' => 'warga2@porisjaya.go.id',
                'password' => Hash::make('password123'),
                'role_id' => 3,
                'nik' => '3671010202960008',
                'no_hp' => '081355667788',
                'alamat' => 'Komplek Poris Indah Blok A2 No. 8, Poris Jaya',
                'rt' => '002',
                'rw' => '005',
                'is_aktif' => true,
            ],
        ];

        foreach ($users as $userData) {
            $user = User::updateOrCreate(['email' => $userData['email']], $userData);
            if (!$user->email_verified_at) {
                $user->forceFill(['email_verified_at' => now()])->save();
            }
        }
    }
}
