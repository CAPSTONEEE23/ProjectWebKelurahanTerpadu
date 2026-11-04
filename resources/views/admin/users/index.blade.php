@extends('layouts.admin', ['title' => 'Manajemen Pengguna & Petugas'])

@section('content')
<div class="max-w-7xl mx-auto space-y-6">

    <!-- Header Section -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl font-extrabold text-slate-900 tracking-tight">Manajemen Pengguna & Petugas</h1>
            <p class="text-xs sm:text-sm text-slate-500 mt-1">
                Kelola hak akses pengguna, daftarkan staf petugas kelurahan baru, dan pantau status akun warga.
            </p>
        </div>
        <a href="{{ route('admin.users.create') }}" 
           class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-teal-600 hover:bg-teal-700 text-white text-xs font-bold shadow-xs hover:shadow-md transition">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
            <span>Tambah Pengguna / Petugas</span>
        </a>
    </div>

    @include('components.alert')

    <!-- Mini Stats -->
    <div class="grid grid-cols-2 sm:grid-cols-4 gap-4">
        <div class="bg-white p-4 rounded-2xl border border-slate-200/80 shadow-2xs">
            <div class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Total Pengguna</div>
            <div class="text-2xl font-extrabold text-slate-900 mt-1">{{ $stats['total'] }}</div>
        </div>
        <div class="bg-white p-4 rounded-2xl border border-slate-200/80 shadow-2xs">
            <div class="text-[11px] font-bold uppercase tracking-wider text-blue-600">Warga Terdaftar</div>
            <div class="text-2xl font-extrabold text-blue-900 mt-1">{{ $stats['warga'] }}</div>
        </div>
        <div class="bg-white p-4 rounded-2xl border border-slate-200/80 shadow-2xs">
            <div class="text-[11px] font-bold uppercase tracking-wider text-teal-600">Staf Petugas</div>
            <div class="text-2xl font-extrabold text-teal-800 mt-1">{{ $stats['petugas'] }}</div>
        </div>
        <div class="bg-white p-4 rounded-2xl border border-slate-200/80 shadow-2xs">
            <div class="text-[11px] font-bold uppercase tracking-wider text-purple-600">Administrator</div>
            <div class="text-2xl font-extrabold text-purple-900 mt-1">{{ $stats['admin'] }}</div>
        </div>
    </div>

    <!-- Filters & Search Bar -->
    <div class="bg-white rounded-2xl p-4 border border-slate-200/80 shadow-2xs">
        <form method="GET" action="{{ route('admin.users.index') }}" class="flex flex-col sm:flex-row gap-3">
            <div class="flex-1 relative">
                <input type="text" name="search" value="{{ request('search') }}" 
                       placeholder="Cari berdasarkan nama, NIK, email, atau nomor HP..."
                       class="w-full pl-10 pr-4 py-2 text-xs rounded-xl border border-slate-200 focus:outline-hidden focus:ring-2 focus:ring-teal-500 focus:border-teal-500 transition">
                <svg class="w-4 h-4 text-slate-400 absolute left-3.5 top-2.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
            </div>
            <div class="sm:w-48">
                <select name="role_id" class="w-full py-2 px-3 text-xs rounded-xl border border-slate-200 focus:outline-hidden focus:ring-2 focus:ring-teal-500 focus:border-teal-500 transition">
                    <option value="">Semua Peran (Role)</option>
                    @foreach($roles as $r)
                    <option value="{{ $r->id }}" {{ request('role_id') == $r->id ? 'selected' : '' }}>
                        {{ ucfirst($r->nama_role) }}
                    </option>
                    @endforeach
                </select>
            </div>
            <div class="flex gap-2">
                <button type="submit" class="px-4 py-2 bg-slate-900 hover:bg-slate-800 text-white rounded-xl text-xs font-bold transition">
                    Filter
                </button>
                @if(request()->hasAny(['search', 'role_id']))
                <a href="{{ route('admin.users.index') }}" class="px-3 py-2 bg-slate-100 hover:bg-slate-200 text-slate-600 rounded-xl text-xs font-medium transition">
                    Reset
                </a>
                @endif
            </div>
        </form>
    </div>

    <!-- Users Table -->
    <div class="bg-white rounded-3xl border border-slate-200/80 shadow-2xs overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="bg-slate-50 border-b border-slate-200 text-slate-500 uppercase tracking-wider font-bold">
                    <tr>
                        <th class="px-6 py-3.5">Nama & Identitas</th>
                        <th class="px-6 py-3.5">Kontak</th>
                        <th class="px-6 py-3.5">Peran (Role)</th>
                        <th class="px-6 py-3.5">Alamat / Lingkungan</th>
                        <th class="px-6 py-3.5 text-center">Status</th>
                        <th class="px-6 py-3.5 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 font-medium text-slate-700">
                    @forelse($users as $u)
                    <tr class="hover:bg-slate-50/80 transition">
                        <td class="px-6 py-4">
                            <div class="font-bold text-slate-900 text-sm">{{ $u->name }}</div>
                            <div class="text-[11px] text-slate-400 font-mono mt-0.5">NIK: {{ $u->nik ?? '-' }}</div>
                        </td>
                        <td class="px-6 py-4">
                            <div>{{ $u->email }}</div>
                            <div class="text-[11px] text-slate-400">{{ $u->no_hp ?? '-' }}</div>
                        </td>
                        <td class="px-6 py-4">
                            <span class="px-2.5 py-1 text-[11px] font-bold rounded-full
                                {{ $u->role->nama_role === 'admin' ? 'bg-purple-100 text-purple-800' : '' }}
                                {{ $u->role->nama_role === 'petugas' ? 'bg-teal-100 text-teal-800' : '' }}
                                {{ $u->role->nama_role === 'warga' ? 'bg-blue-100 text-blue-800' : '' }}">
                                {{ ucfirst($u->role->nama_role ?? '-') }}
                            </span>
                        </td>
                        <td class="px-6 py-4">
                            <div class="truncate max-w-[200px]" title="{{ $u->alamat }}">{{ $u->alamat ?? '-' }}</div>
                            <div class="text-[11px] text-slate-400">RT {{ $u->rt ?? '-' }} / RW {{ $u->rw ?? '-' }}</div>
                        </td>
                        <td class="px-6 py-4 text-center">
                            @if($u->is_aktif)
                            <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-[10px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-200">
                                <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span> Aktif
                            </span>
                            @else
                            <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-[10px] font-bold bg-rose-50 text-rose-700 border border-rose-200">
                                <span class="w-1.5 h-1.5 rounded-full bg-rose-500"></span> Nonaktif
                            </span>
                            @endif
                        </td>
                        <td class="px-6 py-4 text-right space-x-1 whitespace-nowrap">
                            <a href="{{ route('admin.users.edit', $u) }}" class="p-1.5 text-slate-600 hover:text-teal-700 hover:bg-teal-50 rounded-lg inline-block transition" title="Edit Akun">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                            </a>
                            
                            <!-- Reset Password Button -->
                            <button type="button" onclick="openResetModal('{{ $u->id }}', '{{ $u->name }}')" class="p-1.5 text-slate-600 hover:text-amber-700 hover:bg-amber-50 rounded-lg inline-block transition" title="Reset Kata Sandi">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 7a2 2 0 012 2m4 0a6 6 0 01-7.743 5.743L11 17H9v2H7v2H4a1 1 0 01-1-1v-2.586a1 1 0 01.293-.707l5.964-5.964A6 6 0 1121 9z"/></svg>
                            </button>

                            @if($u->id !== auth()->id())
                            <form action="{{ route('admin.users.destroy', $u) }}" method="POST" class="inline"
                                  data-confirm-title="Hapus Akun Pengguna?"
                                  data-confirm-message="Akun pengguna '{{ $u->name }}' ({{ $u->email }}) akan dihapus dari sistem."
                                  data-confirm-btn="Ya, Hapus Akun"
                                  data-confirm-type="danger">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="p-1.5 text-slate-400 hover:text-rose-600 hover:bg-rose-50 rounded-lg inline-block transition" title="Hapus Pengguna">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                </button>
                            </form>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="px-6 py-12 text-center text-slate-400">
                            Tidak ditemukan data pengguna yang cocok dengan kriteria pencarian.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($users->hasPages())
        <div class="p-4 border-t border-slate-100">
            {{ $users->links() }}
        </div>
        @endif
    </div>

</div>

<!-- Modal Reset Password -->
<div id="resetModal" class="fixed inset-0 bg-slate-900/60 backdrop-blur-xs hidden z-50 flex items-center justify-center p-4">
    <div class="bg-white rounded-3xl max-w-md w-full p-6 shadow-2xl border border-slate-100 space-y-4">
        <div class="flex items-center justify-between pb-3 border-b border-slate-100">
            <h3 class="text-sm font-bold text-slate-900">Reset Kata Sandi Pengguna</h3>
            <button type="button" onclick="closeResetModal()" class="text-slate-400 hover:text-slate-600 text-xl font-bold">&times;</button>
        </div>
        <p class="text-xs text-slate-500">
            Masukkan kata sandi baru untuk akun <strong id="resetUserName" class="text-slate-800"></strong>:
        </p>
        <form id="resetForm" method="POST" action="" class="space-y-4">
            @csrf
            @method('PUT')
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Kata Sandi Baru (Min. 8 Karakter)</label>
                <input type="password" name="new_password" required minlength="8" placeholder="Masukkan kata sandi baru..."
                       class="w-full text-xs px-3.5 py-2.5 rounded-xl border border-slate-200 focus:outline-hidden focus:ring-2 focus:ring-teal-500">
            </div>
            <div class="flex justify-end gap-2 pt-2">
                <button type="button" onclick="closeResetModal()" class="px-4 py-2 text-xs font-semibold rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-600">
                    Batal
                </button>
                <button type="submit" class="px-4 py-2 text-xs font-bold rounded-xl bg-amber-600 hover:bg-amber-700 text-white">
                    Simpan Kata Sandi Baru
                </button>
            </div>
        </form>
    </div>
</div>

<script>
function openResetModal(userId, userName) {
    document.getElementById('resetUserName').innerText = userName;
    document.getElementById('resetForm').action = '/admin/users/' + userId + '/reset-password';
    document.getElementById('resetModal').classList.remove('hidden');
}
function closeResetModal() {
    document.getElementById('resetModal').classList.add('hidden');
}
</script>
@endsection
