<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Role;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class UserController extends Controller
{
    /**
     * Tampilkan daftar seluruh pengguna dengan filter role dan pencarian
     */
    public function index(Request $request)
    {
        $roles = Role::all();
        $query = User::with('role')->latest();

        // Filter berdasarkan role
        if ($request->filled('role_id')) {
            $query->where('role_id', $request->role_id);
        }

        // Pencarian nama, NIK, email, no_hp
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('nik', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhere('no_hp', 'like', "%{$search}%");
            });
        }

        $users = $query->paginate(10)->withQueryString();

        $stats = [
            'total' => User::count(),
            'warga' => User::whereHas('role', fn($q) => $q->where('nama_role', 'warga'))->count(),
            'petugas' => User::whereHas('role', fn($q) => $q->where('nama_role', 'petugas'))->count(),
            'admin' => User::whereHas('role', fn($q) => $q->where('nama_role', 'admin'))->count(),
        ];

        return view('admin.users.index', compact('users', 'roles', 'stats'));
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
     * Simpan pengguna baru
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'nik' => ['nullable', 'string', 'size:16', 'unique:m_users,nik'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:m_users,email'],
            'no_hp' => ['nullable', 'string', 'max:20'],
            'role_id' => ['required', 'exists:m_roles,id'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
            'alamat' => ['nullable', 'string'],
            'rt' => ['nullable', 'string', 'max:5'],
            'rw' => ['nullable', 'string', 'max:5'],
            'is_aktif' => ['nullable', 'boolean'],
        ]);

        $validated['password'] = Hash::make($validated['password']);
        $validated['is_aktif'] = $request->has('is_aktif');

        User::create($validated);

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
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'nik' => ['nullable', 'string', 'size:16', Rule::unique('m_users')->ignore($user->id)],
            'email' => ['required', 'string', 'email', 'max:255', Rule::unique('m_users')->ignore($user->id)],
            'no_hp' => ['nullable', 'string', 'max:20'],
            'role_id' => ['required', 'exists:m_roles,id'],
            'alamat' => ['nullable', 'string'],
            'rt' => ['nullable', 'string', 'max:5'],
            'rw' => ['nullable', 'string', 'max:5'],
            'is_aktif' => ['nullable', 'boolean'],
        ]);

        $validated['is_aktif'] = $request->has('is_aktif');

        $user->update($validated);

        return redirect()->route('admin.users.index')->with('success', "Data pengguna {$user->name} berhasil diperbarui.");
    }

    /**
     * Reset kata sandi pengguna oleh administrator
     */
    public function resetPassword(Request $request, User $user)
    {
        $request->validate([
            'new_password' => ['required', 'string', 'min:8'],
        ]);

        $user->update([
            'password' => Hash::make($request->new_password),
        ]);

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

        $nama = $user->name;
        $user->delete();

        return redirect()->route('admin.users.index')->with('success', "Pengguna {$nama} berhasil dihapus dari sistem.");
    }
}
