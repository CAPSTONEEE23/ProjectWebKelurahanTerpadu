<?php

namespace App\Console\Commands;

use App\Models\Role;
use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rules\Password;

class BuatAdmin extends Command
{
    protected $signature = 'pengguna:buat-admin
                            {email : Alamat email admin}
                            {--nama=Administrator Sistem : Nama lengkap admin}
                            {--password= : Kata sandi (jika dikosongkan, akan ditanyakan tanpa tampil di layar)}';

    protected $description = 'Buat akun administrator (mis. admin pertama di produksi, tanpa akun demo berkata sandi bawaan)';

    public function handle(): int
    {
        $password = $this->option('password') ?: $this->secret('Kata sandi (min. 8 karakter, huruf dan angka)');

        $validator = Validator::make(
            ['email' => $this->argument('email'), 'password' => $password],
            [
                'email' => ['required', 'email', 'unique:m_users,email'],
                'password' => ['required', Password::min(8)->letters()->numbers()],
            ]
        );

        if ($validator->fails()) {
            foreach ($validator->errors()->all() as $pesan) {
                $this->error($pesan);
            }

            return self::FAILURE;
        }

        $peran = Role::firstOrCreate(['nama_role' => 'admin'], ['display_name' => 'Administrator']);

        $admin = User::create([
            'name' => $this->option('nama'),
            'email' => $this->argument('email'),
            'password' => $password,
            'role_id' => $peran->id,
            'is_aktif' => true,
        ]);
        $admin->forceFill(['email_verified_at' => now()])->save();

        $this->info("Akun administrator {$this->argument('email')} berhasil dibuat.");

        return self::SUCCESS;
    }
}
