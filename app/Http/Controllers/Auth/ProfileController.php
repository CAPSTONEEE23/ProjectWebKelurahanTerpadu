<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Support\Wilayah;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rules\Password;

class ProfileController extends Controller
{
    /**
     * Tampilkan halaman profil pengguna
     */
    public function show()
    {
        $user = Auth::user();
        $roleName = $user->role->nama_role ?? 'warga';

        return view('auth.profile', compact('user', 'roleName'));
    }

    /**
     * Perbarui data profil
     */
    public function update(Request $request)
    {
        $user = Auth::user();
        $isWarga = $user->isWarga();

        $aturan = [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:m_users,email,' . $user->id],
            'no_hp' => ['nullable', 'string', 'max:15'],
            'alamat' => ['nullable', 'string', 'max:500'],
        ];

        // RT/RW menentukan cakupan data. Hanya warga yang boleh mengubahnya sendiri (misalnya pindah rumah);
        // akun pengurus dan petugas diatur oleh admin agar cakupan wewenangnya tidak bisa diperluas sendiri.
        if ($isWarga) {
            $aturan['rt'] = ['nullable', 'string', 'max:5'];
            $aturan['rw'] = ['nullable', 'string', 'max:5'];
        }

        $validator = Validator::make($request->all(), $aturan, [
            'name.required' => 'Nama lengkap wajib diisi.',
            'email.required' => 'Alamat email wajib diisi.',
            'email.unique' => 'Email sudah digunakan oleh akun lain.',
        ]);

        $wilayahBaru = [];
        $validator->after(function ($v) use ($request, $isWarga, &$wilayahBaru) {
            if (!$isWarga) {
                return;
            }

            $rwInput = trim((string) $request->input('rw'));
            $rtInput = trim((string) $request->input('rt'));

            if ($rwInput === '' && $rtInput === '') {
                return; // tidak ada perubahan wilayah
            }

            if ($rwInput === '') {
                $v->errors()->add('rw', 'Pilih nomor RW terlebih dahulu.');
                return;
            }

            $rw = Wilayah::cariRw($rwInput);
            if (!$rw) {
                $v->errors()->add('rw', 'RW yang Anda masukkan belum terdaftar di Kelurahan Poris Jaya.');
                return;
            }

            $wilayahBaru['rw'] = Wilayah::format($rw->nomor_rw);

            if ($rtInput !== '') {
                $rt = Wilayah::cariRt($rw, $rtInput);
                if (!$rt) {
                    $v->errors()->add('rt', 'RT yang Anda masukkan tidak terdaftar pada RW tersebut.');
                    return;
                }
                $wilayahBaru['rt'] = Wilayah::format($rt->nomor_rt);
            } else {
                $wilayahBaru['rt'] = null;
            }
        });

        $validated = collect($validator->validate())->except(['rt', 'rw'])->all();

        $user->update(array_merge($validated, $wilayahBaru));

        return back()->with('success', 'Profil Anda berhasil diperbarui.');
    }

    /**
     * Perbarui kata sandi
     */
    public function updatePassword(Request $request)
    {
        $user = Auth::user();

        $validated = $request->validate([
            'current_password' => ['required', 'string'],
            'password' => ['required', 'confirmed', Password::min(8)],
        ], [
            'current_password.required' => 'Kata sandi saat ini wajib diisi.',
            'password.required' => 'Kata sandi baru wajib diisi.',
            'password.confirmed' => 'Konfirmasi kata sandi baru tidak sesuai.',
            'password.min' => 'Kata sandi baru minimal 8 karakter.',
        ]);

        if (!Hash::check($validated['current_password'], $user->password)) {
            return back()->withErrors(['current_password' => 'Kata sandi saat ini tidak sesuai.']);
        }

        $user->update([
            'password' => Hash::make($validated['password']),
        ]);

        return back()->with('success', 'Kata sandi Anda berhasil diperbarui.');
    }
}
