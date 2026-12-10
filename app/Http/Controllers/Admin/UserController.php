<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Support\Wilayah;
use App\Models\AuditLog;
use App\Models\Role;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

class UserController extends Controller
{
    /**
     * Tampilkan daftar seluruh pengguna dengan filter role dan pencarian
     */
    public function index(Request $request)
    {
        $roles = Role::all();

        $allowedSorts = ['name', 'email', 'role_id', 'is_aktif', 'created_at'];
        $sort         = in_array($request->query('sort'), $allowedSorts, true) ? $request->query('sort') : 'created_at';
        $dir          = $request->query('dir') === 'asc' ? 'asc' : 'desc';

        $query = User::with('role');

        // Filter berdasarkan role
        if ($request->filled('role_id')) {
            $query->where('role_id', $request->role_id);
        }

        // Pencarian nama, NIK, email, no_hp
        if ($request->filled('search')) {
            $search = trim((string) $request->search);
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('nik', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhere('no_hp', 'like', "%{$search}%");
            });
        }

        $query->orderBy($sort, $dir);

        $users = $query->paginate(10)->withQueryString();

        $stats = [
            'total'   => User::count(),
            'warga'   => User::whereHas('role', fn ($q) => $q->where('nama_role', 'warga'))->count(),
            'petugas' => User::whereHas('role', fn ($q) => $q->where('nama_role', 'petugas'))->count(),
            'admin'   => User::whereHas('role', fn ($q) => $q->where('nama_role', 'admin'))->count(),
        ];

        return view('admin.users.index', compact('users', 'roles', 'stats', 'sort', 'dir'));
    }

    /**
     * Form tambah petugas kelurahan / pengguna baru
     */
    public function create()
    {
        $roles = Role::all();
        return view('admin.users.create', compact('roles'));
    }

    /**
     * Aturan isian bersama untuk tambah dan ubah pengguna.
     */
    protected function aturanIsian(Request $request, ?User $user = null): array
    {
        $idPeranPengurus = Role::where('nama_role', 'rt_rw')->value('id');

        return [
            'name' => ['required', 'string', 'max:255'],
            'nik' => ['nullable', 'regex:/^[0-9]{16}$/', $user ? Rule::unique('m_users')->ignore($user->id) : 'unique:m_users,nik'],
            'email' => ['required', 'string', 'email', 'max:255', $user ? Rule::unique('m_users')->ignore($user->id) : 'unique:m_users,email'],
            'no_hp' => ['nullable', 'string', 'max:20'],
            'role_id' => ['required', 'exists:m_roles,id'],
            'alamat' => ['nullable', 'string'],
            'rt' => ['nullable', 'regex:/^[0-9]{1,3}$/'],
            // Pengurus RT/RW wajib punya RW: tanpa itu cakupan datanya tidak diketahui.
            'rw' => [Rule::requiredIf(fn () => $idPeranPengurus && (int) $request->input('role_id') === (int) $idPeranPengurus), 'nullable', 'regex:/^[0-9]{1,3}$/'],
            'is_aktif' => ['nullable', 'boolean'],
        ];
    }

    protected function pesanIsian(): array
    {
        return [
            'nik.regex' => 'NIK harus terdiri dari 16 digit angka.',
            'nik.unique' => 'NIK ini sudah terdaftar pada akun lain.',
            'email.unique' => 'Email ini sudah digunakan oleh akun lain.',
            'rt.regex' => 'Nomor RT hanya boleh berisi angka (maksimal 3 digit).',
            'rw.regex' => 'Nomor RW hanya boleh berisi angka (maksimal 3 digit).',
            'rw.required' => 'Akun pengurus RT/RW wajib diisi nomor RW-nya agar cakupan wilayahnya jelas.',
        ];
    }

    /**
     * Simpan pengguna baru
     */
    public function store(Request $request)
    {
        $validated = $request->validate(array_merge($this->aturanIsian($request), [
            'password' => ['required', 'confirmed', Password::min(8)->letters()->numbers()],
        ]), $this->pesanIsian() + [
            'password.min' => 'Kata sandi minimal 8 karakter.',
            'password.confirmed' => 'Konfirmasi kata sandi tidak sesuai.',
            'password.letters' => 'Kata sandi harus mengandung huruf.',
            'password.numbers' => 'Kata sandi harus mengandung angka.',
        ]);

        $validated['password'] = Hash::make($validated['password']);
        $validated['is_aktif'] = $request->has('is_aktif');
        $validated['rw'] = Wilayah::format($validated['rw'] ?? null);
        $validated['rt'] = Wilayah::format($validated['rt'] ?? null);

        $user = User::create($validated);
        $user->forceFill(['email_verified_at' => now()])->save();

        AuditLog::catat('Tambah Pengguna', 'Manajemen Pengguna', "Akun {$user->email} ({$user->role->nama_role}) dibuat oleh " . auth()->user()->name);

        return redirect()->route('admin.users.index')->with('success', 'Akun pengguna berhasil didaftarkan ke sistem.');
    }

    /**
     * Form edit data pengguna
     */
    public function edit(User $user)
    {
        $roles = Role::all();
        return view('admin.users.edit', compact('user', 'roles'));
    }

    /**
     * Update data pengguna
     */
    public function update(Request $request, User $user)
    {
        $validated = $request->validate($this->aturanIsian($request, $user), $this->pesanIsian());

        $validated['is_aktif'] = $request->has('is_aktif');
        $validated['rw'] = Wilayah::format($validated['rw'] ?? null);
        $validated['rt'] = Wilayah::format($validated['rt'] ?? null);

        $peranBaru = Role::find($validated['role_id']);
        $keluarDariAdmin = $user->isAdmin() && $peranBaru?->nama_role !== 'admin';
        $menonaktifkan = $user->is_aktif && !$validated['is_aktif'];

        // Admin tidak boleh mengubah peran atau menonaktifkan akunnya sendiri (risiko terkunci dari sistem).
        if ($user->id === auth()->id() && ($keluarDariAdmin || $menonaktifkan || (int) $validated['role_id'] !== (int) $user->role_id)) {
            return back()->withInput()->with('error', 'Anda tidak dapat mengubah peran atau menonaktifkan akun Anda sendiri.');
        }

        if (($keluarDariAdmin || $menonaktifkan) && User::adalahAdminAktifTerakhir($user)) {
            return back()->withInput()->with('error', 'Akun ini adalah satu-satunya administrator aktif, sehingga tidak dapat diturunkan atau dinonaktifkan.');
        }

        $user->update($validated);

        AuditLog::catat('Ubah Pengguna', 'Manajemen Pengguna', "Data akun {$user->email} diperbarui oleh " . auth()->user()->name);

        return redirect()->route('admin.users.index')->with('success', "Data pengguna {$user->name} berhasil diperbarui.");
    }

    /**
     * Reset kata sandi pengguna oleh administrator
     */
    public function resetPassword(Request $request, User $user)
    {
        $request->validate([
            'new_password' => ['required', 'string', Password::min(8)->letters()->numbers()],
        ], [
            'new_password.required' => 'Kata sandi baru wajib diisi.',
            'new_password.min' => 'Kata sandi baru minimal 8 karakter.',
            'new_password.letters' => 'Kata sandi baru harus mengandung huruf.',
            'new_password.numbers' => 'Kata sandi baru harus mengandung angka.',
        ]);

        $user->update([
            'password' => Hash::make($request->new_password),
        ]);

        AuditLog::catat('Reset Kata Sandi', 'Manajemen Pengguna', "Kata sandi akun {$user->email} direset oleh " . auth()->user()->name);

        return back()->with('success', "Kata sandi untuk {$user->name} berhasil direset.");
    }

    /**
     * Hapus pengguna
     */
    public function destroy(User $user)
    {
        if ($user->id === auth()->id()) {
            return back()->with('error', 'Anda tidak dapat menghapus akun Anda sendiri.');
        }

        if (User::adalahAdminAktifTerakhir($user)) {
            return back()->with('error', 'Akun ini adalah satu-satunya administrator aktif dan tidak dapat dihapus.');
        }

        // Menghapus pemohon akan ikut menghapus permohonan, pengaduan, dan riwayat peminjamannya.
        if ($user->permohonanLayanan()->exists() || $user->pengaduanMasyarakat()->exists() || $user->peminjamanInventaris()->exists()) {
            return back()->with('error', "Akun {$user->name} memiliki riwayat layanan, sehingga tidak dapat dihapus permanen. Nonaktifkan akun ini sebagai gantinya.");
        }

        $nama = $user->name;
        $email = $user->email;
        $user->delete();

        AuditLog::catat('Hapus Pengguna', 'Manajemen Pengguna', "Akun {$email} dihapus oleh " . auth()->user()->name);

        return redirect()->route('admin.users.index')->with('success', "Pengguna {$nama} berhasil dihapus dari sistem.");
    }
}
