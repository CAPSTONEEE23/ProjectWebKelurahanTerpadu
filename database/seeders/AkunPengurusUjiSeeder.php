<?php

namespace Database\Seeders;

use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

/**
 * Akun pengurus tambahan agar setiap wilayah warga uji punya verifikator RT dan RW.
 *
 * Aman dijalankan pada database yang sudah berisi data: hanya menambah akun yang belum ada,
 * tidak mengubah akun lama.
 *
 *     php artisan db:seed --class=AkunPengurusUjiSeeder
 */
class AkunPengurusUjiSeeder extends Seeder
{
    public function run(): void
    {
        if (app()->isProduction()) {
            $this->command?->warn('AkunPengurusUjiSeeder dilewati di produksi.');

            return;
        }

        $idPeran = Role::where('nama_role', 'rt_rw')->value('id');

        $pengurus = [
            // email => [nama, NIK, no HP, RT (null = Ketua RW), RW, alamat]
            'rt002@porisjaya.go.id'     => ['Agus Setiawan', '3671010606810006', '081200000206', '002', '005', 'Pos RT 002 / RW 005, Poris Jaya'],
            'rw004@porisjaya.go.id'     => ['H. Syamsul Maarif', '3671010707790007', '081200000407', null, '004', 'Sekretariat RW 004, Poris Jaya'],
            'rt001rw004@porisjaya.go.id' => ['Dedi Kurniawan', '3671010909830009', '081200000109', '001', '004', 'Pos RT 001 / RW 004, Poris Jaya'],
        ];

        foreach ($pengurus as $email => [$nama, $nik, $hp, $rt, $rw, $alamat]) {
            $user = User::firstOrCreate(['email' => $email], [
                'name'     => $nama,
                'password' => Hash::make('password123'),
                'role_id'  => $idPeran,
                'nik'      => $nik,
                'no_hp'    => $hp,
                'alamat'   => $alamat,
                'rt'       => $rt,
                'rw'       => $rw,
                'is_aktif' => true,
            ]);
            if (!$user->email_verified_at) {
                $user->forceFill(['email_verified_at' => now()])->save();
            }
        }
    }
}
