<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Support\Wilayah;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rules\Password;

class ProfileController extends Controller
{
    /**
     * Tampilkan halaman profil pengguna
     */
    public function show()
    {
        $user = Auth::user()->load('penduduk');
        $roleName = $user->role->nama_role ?? 'warga';
        $penduduk = $user->penduduk;

        return view('auth.profile', compact('user', 'roleName', 'penduduk'));
    }

    /**
     * Perbarui data profil
     */
    public function update(Request $request)
    {
        $user = Auth::user();
        $isWarga = $user->isWarga();

        if ($request->filled('email')) {
            $request->merge(['email' => strtolower(trim((string) $request->input('email')))]);
        }

        $aturan = [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:m_users,email,' . $user->id],
            'no_hp' => [$isWarga ? 'required' : 'nullable', 'string', 'max:15'],
            'alamat' => [$isWarga ? 'required' : 'nullable', 'string', 'max:500'],
        ];

        // RT/RW menentukan cakupan data. Hanya warga yang boleh mengubahnya sendiri (misalnya pindah rumah);
        // akun pengurus dan petugas diatur oleh admin agar cakupan wewenangnya tidak bisa diperluas sendiri.
        if ($isWarga) {
            $aturan['rt'] = ['required', 'string', 'max:5'];
            $aturan['rw'] = ['required', 'string', 'max:5'];
        }

        $validator = Validator::make($request->all(), $aturan, [
            'name.required' => 'Nama lengkap wajib diisi.',
            'email.required' => 'Alamat email wajib diisi.',
            'email.unique' => 'Email sudah digunakan oleh akun lain.',
            'no_hp.required' => 'Nomor HP / WhatsApp wajib diisi.',
            'alamat.required' => 'Alamat domisili wajib diisi.',
            'rt.required' => 'Nomor RT wajib diisi.',
            'rw.required' => 'Nomor RW wajib diisi.',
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
        $emailLama = strtolower((string) $user->email);
        $emailBerubah = isset($validated['email']) && $validated['email'] !== $emailLama;

        $user->update(array_merge($validated, $wilayahBaru));

        if ($emailBerubah) {
            $user->forceFill(['email_verified_at' => null])->save();

            AuditLog::catat(
                'Perubahan Alamat Email',
                'Autentikasi',
                "Pengguna {$user->name} mengubah alamat email dari {$emailLama} menjadi {$user->email} dan diminta verifikasi ulang."
            );

            $pesan = 'Profil diperbarui. Karena alamat email diubah, kami telah mengirim tautan verifikasi ke email baru Anda.';
            try {
                $user->sendEmailVerificationNotification();
            } catch (\Throwable $e) {
                Log::warning('Gagal mengirim email verifikasi perubahan alamat email: ' . $e->getMessage(), [
                    'user_id' => $user->id,
                    'email' => $user->email,
                ]);
                $pesan = 'Profil diperbarui. Silakan verifikasi alamat email baru Anda melalui tombol kirim ulang di bawah ini.';
            }

            return redirect()->route('verification.notice')->with('success', $pesan);
        }

        return back()->with('success', 'Profil Anda berhasil diperbarui.');
    }

    /**
     * Unggah atau perbarui foto profil pengguna.
     */
    public function updatePhoto(Request $request)
    {
        $request->validate([
            'foto_profil' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ], [
            'foto_profil.required' => 'Pilih file gambar foto profil terlebih dahulu.',
            'foto_profil.image'    => 'File yang dipilih harus berupa gambar.',
            'foto_profil.mimes'    => 'Format foto profil harus JPG, JPEG, PNG, atau WEBP.',
            'foto_profil.max'      => 'Ukuran foto profil maksimal 2 MB.',
        ]);

        $user = Auth::user();
        $file = $request->file('foto_profil');
        $ext = $file->guessExtension() ?: 'jpg';
        $filename = 'user_' . $user->id . '_' . time() . '.' . $ext;
        $path = $file->storeAs('profil', $filename, 'public');

        if (!empty($user->foto_profil) && Storage::disk('public')->exists($user->foto_profil)) {
            Storage::disk('public')->delete($user->foto_profil);
        }

        $user->update(['foto_profil' => $path]);

        return back()->with('success', 'Foto profil Anda berhasil diperbarui.');
    }

    /**
     * Hapus foto profil pengguna dan kembali ke avatar bawaan.
     */
    public function destroyPhoto()
    {
        $user = Auth::user();

        if (!empty($user->foto_profil) && Storage::disk('public')->exists($user->foto_profil)) {
            Storage::disk('public')->delete($user->foto_profil);
        }

        $user->update(['foto_profil' => null]);

        return back()->with('success', 'Foto profil berhasil dihapus.');
    }

    /**
     * Perbarui kata sandi
     */
    public function updatePassword(Request $request)
    {
        $user = Auth::user();

        $validated = $request->validate([
            'current_password' => ['required', 'string'],
            'password' => ['required', 'confirmed', 'different:current_password', Password::min(8)->letters()->numbers()],
        ], [
            'current_password.required' => 'Kata sandi saat ini wajib diisi.',
            'password.required' => 'Kata sandi baru wajib diisi.',
            'password.confirmed' => 'Konfirmasi kata sandi baru tidak sesuai.',
            'password.different' => 'Kata sandi baru harus berbeda dari kata sandi saat ini.',
            'password.min' => 'Kata sandi baru minimal 8 karakter.',
            'password.letters' => 'Kata sandi baru harus mengandung huruf.',
            'password.numbers' => 'Kata sandi baru harus mengandung angka.',
        ]);

        if (!Hash::check($validated['current_password'], $user->password)) {
            return back()->withErrors(['current_password' => 'Kata sandi saat ini tidak sesuai.']);
        }

        $user->update([
            'password' => Hash::make($validated['password']),
        ]);

        $request->session()->regenerate();

        AuditLog::catat(
            'Ubah Kata Sandi',
            'Autentikasi',
            "Pengguna {$user->name} ({$user->email}) berhasil memperbarui kata sandi akunnya."
        );

        return back()->with('success', 'Kata sandi Anda berhasil diperbarui.');
    }
}
