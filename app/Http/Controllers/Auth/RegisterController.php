<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\Role;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;

class RegisterController extends Controller
{
    /**
     * Tampilkan form registrasi warga
     */
    public function showRegistrationForm()
    {
        if (Auth::check()) {
            return redirect()->route('warga.dashboard');
        }

        return view('auth.register');
    }

    /**
     * Proses registrasi akun warga baru
     */
    public function register(Request $request)
    {
        $validated = $request->validate([
            'nik' => ['required', 'string', 'digits:16', 'unique:m_users,nik'],
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:m_users,email'],
            'no_hp' => ['required', 'string', 'min:10', 'max:15'],
            'alamat' => ['required', 'string', 'max:500'],
            'rt' => ['required', 'string', 'max:5'],
            'rw' => ['required', 'string', 'max:5'],
            'password' => ['required', 'confirmed', Password::min(8)],
        ], [
            'nik.required' => 'NIK 16 digit wajib diisi.',
            'nik.digits' => 'NIK harus berjumlah tepat 16 digit angka.',
            'nik.unique' => 'NIK ini sudah terdaftar di sistem.',
            'name.required' => 'Nama lengkap wajib diisi sesuai KTP.',
            'email.required' => 'Alamat email wajib diisi.',
            'email.unique' => 'Email ini sudah terdaftar.',
            'no_hp.required' => 'Nomor WhatsApp/HP aktif wajib diisi.',
            'alamat.required' => 'Alamat domisili lengkap wajib diisi.',
            'rt.required' => 'RT wajib diisi.',
            'rw.required' => 'RW wajib diisi.',
            'password.required' => 'Kata sandi wajib diisi.',
            'password.confirmed' => 'Konfirmasi kata sandi tidak cocok.',
            'password.min' => 'Kata sandi minimal terdiri dari 8 karakter.',
        ]);

        // Role warga selalu otomatis ID role warga (3)
        $wargaRole = Role::where('nama_role', 'warga')->first();

        $user = User::create([
            'role_id' => $wargaRole ? $wargaRole->id : 3,
            'nik' => $validated['nik'],
            'name' => $validated['name'],
            'email' => strtolower($validated['email']),
            'no_hp' => $validated['no_hp'],
            'alamat' => $validated['alamat'],
            'rt' => str_pad($validated['rt'], 3, '0', STR_PAD_LEFT),
            'rw' => str_pad($validated['rw'], 3, '0', STR_PAD_LEFT),
            'password' => Hash::make($validated['password']),
            'is_aktif' => true,
        ]);

        Auth::login($user);

        return redirect()->route('warga.dashboard')
            ->with('success', 'Registrasi berhasil! Selamat datang di Portal Pelayanan Kelurahan Poris Jaya.');
    }
}
