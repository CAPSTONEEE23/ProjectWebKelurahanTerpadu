<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\Role;
use App\Models\User;
use App\Models\WilayahRw;
use App\Rules\Turnstile;
use App\Support\Wilayah;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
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

        $wilayahRw = collect();
        try {
            $wilayahRw = WilayahRw::with(['rtList' => function ($q) {
                $q->where('is_aktif', true)->orderBy('nomor_rt');
            }])
                ->where('is_aktif', true)
                ->orderBy('nomor_rw')
                ->get();
        } catch (\Throwable $e) {
            $wilayahRw = collect();
        }

        return view('auth.register', compact('wilayahRw'));
    }

    /**
     * Proses registrasi akun warga baru
     */
    public function register(Request $request)
    {
        $rules = [
            'nik' => ['required', 'string', 'digits:16', 'unique:m_users,nik'],
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:m_users,email'],
            'no_hp' => ['required', 'string', 'min:10', 'max:16', 'regex:/^[0-9+\-\s]{10,16}$/'],
            'alamat' => ['required', 'string', 'max:500'],
            'rw' => ['required', 'regex:/^\s*[0-9]{1,3}\s*$/'],
            'rt' => ['required', 'regex:/^\s*[0-9]{1,3}\s*$/'],
            'password' => ['required', 'confirmed', Password::min(8)->letters()->numbers()],
        ];

        if (config('services.turnstile.secret_key')) {
            $rules['cf-turnstile-response'] = ['required', new Turnstile];
        }

        $validator = Validator::make($request->all(), $rules, [
            'nik.required' => 'NIK wajib diisi.',
            'nik.digits' => 'NIK harus terdiri dari 16 digit angka sesuai KTP-el.',
            'nik.unique' => 'NIK ini sudah terdaftar. Silakan masuk ke akun Anda atau hubungi petugas loket kelurahan.',
            'name.required' => 'Nama lengkap sesuai KTP-el wajib diisi.',
            'email.required' => 'Alamat email wajib diisi.',
            'email.email' => 'Format alamat email tidak valid.',
            'email.unique' => 'Alamat email ini sudah digunakan pada akun lain.',
            'no_hp.required' => 'Nomor HP atau WhatsApp aktif wajib diisi.',
            'no_hp.min' => 'Nomor HP minimal terdiri dari 10 digit angka.',
            'no_hp.max' => 'Nomor HP maksimal terdiri dari 16 karakter.',
            'no_hp.regex' => 'Format nomor HP tidak valid. Gunakan angka saja, contoh: 081234567890.',
            'alamat.required' => 'Alamat lengkap domisili wajib diisi.',
            'rw.required' => 'Nomor RW wajib dipilih atau diisi.',
            'rt.required' => 'Nomor RT wajib dipilih atau diisi.',
            'password.required' => 'Kata sandi wajib diisi.',
            'password.confirmed' => 'Konfirmasi kata sandi tidak sama dengan kata sandi yang dibuat.',
            'password.min' => 'Kata sandi minimal terdiri dari 8 karakter.',
            'password.letters' => 'Kata sandi harus mengandung huruf.',
            'password.numbers' => 'Kata sandi harus mengandung angka.',
            'rw.regex' => 'Nomor RW hanya berisi angka, contoh: 005.',
            'rt.regex' => 'Nomor RT hanya berisi angka, contoh: 004.',
            'cf-turnstile-response.required' => 'Verifikasi keamanan (CAPTCHA) wajib diselesaikan.',
        ]);

        // Bila data master wilayah tersedia, RT/RW harus terdaftar dan aktif agar warga
        // masuk ke cakupan pengurus RT/RW yang benar.
        $validator->after(function ($v) use ($request) {
            if ($v->errors()->hasAny(['rw', 'rt']) || !WilayahRw::where('is_aktif', true)->exists()) {
                return;
            }

            $rw = Wilayah::cariRw($request->input('rw'));
            if (!$rw || !$rw->is_aktif) {
                $v->errors()->add('rw', 'RW yang Anda pilih tidak terdaftar di Kelurahan Poris Jaya.');
                return;
            }

            $rt = Wilayah::cariRt($rw, $request->input('rt'));
            if (!$rt || !$rt->is_aktif) {
                $v->errors()->add('rt', 'RT yang Anda pilih tidak terdaftar pada RW tersebut.');
            }
        });

        $validated = $validator->validate();

        // Role warga selalu otomatis ID role warga (3)
        $wargaRole = Role::where('nama_role', 'warga')->first();
        $cleanPhone = preg_replace('/\s+/', '', trim($validated['no_hp']));

        $user = User::create([
            'role_id' => $wargaRole ? $wargaRole->id : 3,
            'nik' => trim($validated['nik']),
            'name' => trim($validated['name']),
            'email' => strtolower(trim($validated['email'])),
            'no_hp' => $cleanPhone,
            'alamat' => trim($validated['alamat']),
            'rt' => Wilayah::format($validated['rt']),
            'rw' => Wilayah::format($validated['rw']),
            'password' => Hash::make($validated['password']),
            'is_aktif' => true,
        ]);

        AuditLog::catat(
            'Pendaftaran Akun Warga',
            'Autentikasi',
            "Warga baru {$user->name} ({$user->email}) berhasil mendaftarkan akun mandiri (RT {$user->rt} / RW {$user->rw}).",
            $user->id
        );

        return redirect()->route('login')
            ->with('success', 'Pendaftaran akun berhasil! Silakan masuk menggunakan alamat email dan kata sandi yang baru Anda buat.')
            ->with('registered_email', $user->email);
    }
}
