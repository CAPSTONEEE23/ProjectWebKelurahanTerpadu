@extends('layouts.admin', ['title' => 'Manajemen Pengguna'])

@section('content')
@php
    $sortUrl = function (string $col) use ($sort, $dir) {
        $nextDir = ($sort === $col && $dir === 'asc') ? 'desc' : 'asc';
        return route('admin.users.index', array_merge(request()->query(), [
            'sort' => $col,
            'dir'  => $nextDir,
            'page' => null,
        ]));
    };

    $roleBadge = fn (?string $role) => match ($role) {
        'admin'   => 'bg-[#0a2647] text-white',
        'lurah'   => 'bg-[#b58942] text-white',
        'petugas' => 'bg-blue-600 text-white',
        'rt_rw', 'rt', 'rw' => 'bg-indigo-600 text-white',
        'warga'   => 'bg-slate-600 text-white',
        default   => 'bg-slate-500 text-white',
    };

    $roleLabel = fn (?object $roleObj) => $roleObj?->label_role ?: match ($roleObj?->nama_role) {
        'admin'   => 'Administrator',
        'lurah'   => 'Lurah',
        'petugas' => 'Petugas',
        'rt_rw'   => 'Pengurus RT/RW',
        'warga'   => 'Warga',
        default   => ucfirst($roleObj?->nama_role ?? '-'),
    };
@endphp

<div class="max-w-7xl mx-auto space-y-5">

    @include('components.alert')

    {{-- Header Ringkas --}}
    <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-3">
        <div>
            <nav class="flex items-center gap-1.5 text-[11px] font-medium text-slate-500 mb-1">
                <a href="{{ route('admin.dashboard') }}" class="hover:text-[#0a2647] transition-colors">Dashboard</a>
                <span>/</span>
                <span class="text-slate-700 font-semibold">Manajemen Pengguna</span>
            </nav>
            <h1 class="text-xl font-extrabold text-[#0a2647] tracking-tight">Manajemen Pengguna & Petugas</h1>
            <p class="text-xs text-slate-500 mt-0.5">
                Kelola hak akses pengguna, daftarkan aparatur kelurahan baru, atur ulang kata sandi, dan pantau keaktifan akun.
            </p>
        </div>

        <a href="{{ route('admin.users.create') }}"
           class="inline-flex items-center gap-1.5 px-4 py-2 rounded-lg bg-[#0a2647] hover:bg-[#144272] text-white text-xs font-bold shadow-2xs transition-colors shrink-0 self-start sm:self-auto">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
            </svg>
            <span>Tambah Pengguna</span>
        </a>
    </div>

    {{-- 4 Kartu Ringkasan Pengguna --}}
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="bg-white rounded-2xl p-4 border border-slate-200/80 shadow-xs">
            <p class="text-[11px] font-semibold text-slate-500">Total Akun</p>
            <p class="text-2xl font-extrabold text-[#0a2647] mt-1">{{ $stats['total'] }}</p>
        </div>
        <div class="bg-white rounded-2xl p-4 border border-slate-200/80 shadow-xs">
            <p class="text-[11px] font-semibold text-slate-500">Warga Terdaftar</p>
            <p class="text-2xl font-extrabold text-[#0a2647] mt-1">{{ $stats['warga'] }}</p>
        </div>
        <div class="bg-white rounded-2xl p-4 border border-slate-200/80 shadow-xs">
            <p class="text-[11px] font-semibold text-slate-500">Staf Petugas</p>
            <p class="text-2xl font-extrabold text-blue-700 mt-1">{{ $stats['petugas'] }}</p>
        </div>
        <div class="bg-white rounded-2xl p-4 border border-slate-200/80 shadow-xs">
            <p class="text-[11px] font-semibold text-slate-500">Administrator</p>
            <p class="text-2xl font-extrabold text-[#b58942] mt-1">{{ $stats['admin'] }}</p>
        </div>
    </div>

    {{-- Kartu Filter & Tabel Pengguna --}}
    <section class="bg-white rounded-2xl border border-slate-200/80 shadow-xs p-5 sm:p-6 space-y-5">

        <form method="GET" action="{{ route('admin.users.index') }}" class="flex flex-col sm:flex-row gap-3">
            <div class="sm:w-52">
                <select name="role_id"
                        onchange="this.form.submit()"
                        class="w-full h-9 px-3 rounded-lg bg-white border border-slate-300 text-xs text-slate-700 focus:outline-none focus:border-[#0a2647] focus:ring-2 focus:ring-[#0a2647]/15">
                    <option value="">Semua Peran</option>
                    @foreach($roles as $r)
                        <option value="{{ $r->id }}" {{ (string) request('role_id') === (string) $r->id ? 'selected' : '' }}>
                            {{ $roleLabel($r) }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="flex-1 relative">
                <input type="text" name="search" value="{{ request('search') }}"
                       placeholder="Cari nama, NIK, email, atau nomor HP..."
                       class="w-full h-9 pl-9 pr-3 rounded-lg bg-white border border-slate-300 text-xs text-slate-700 focus:outline-none focus:border-[#0a2647] focus:ring-2 focus:ring-[#0a2647]/15">
                <svg class="w-4 h-4 text-slate-400 absolute left-3 top-2.5 pointer-events-none" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                </svg>
            </div>

            <div class="flex items-center gap-2 shrink-0">
                <button type="submit"
                        class="h-9 px-4 rounded-lg bg-[#0a2647] hover:bg-[#144272] text-white text-xs font-bold transition-colors cursor-pointer">
                    Cari
                </button>
                @if(request()->hasAny(['search', 'role_id']))
                    <a href="{{ route('admin.users.index') }}"
                       class="inline-flex items-center justify-center h-9 px-3 rounded-lg bg-white hover:bg-slate-50 border border-slate-300 text-slate-600 text-xs font-semibold transition-colors">
                        Reset
                    </a>
                @endif
            </div>
        </form>

        {{-- Tabel Berbingkai --}}
        <div class="overflow-x-auto rounded-xl border border-slate-200/90">
            <table class="w-full text-left text-xs border-collapse">
                <thead>
                    <tr class="bg-[#f3f5f8] text-slate-600 uppercase tracking-wider text-[10px] border-b border-slate-200/90">
                        <th class="py-3 px-4 font-bold text-center w-12">#</th>
                        <th class="py-3 px-4 font-bold">
                            <a href="{{ $sortUrl('name') }}" class="inline-flex items-center gap-1 hover:text-[#0a2647]">
                                <span>Nama & NIK</span>
                                <span class="inline-flex text-[10px] leading-none">
                                    <span class="{{ $sort === 'name' && $dir === 'asc' ? 'text-[#0a2647]' : 'text-slate-300' }}">↑</span>
                                    <span class="{{ $sort === 'name' && $dir === 'desc' ? 'text-[#0a2647]' : 'text-slate-300' }}">↓</span>
                                </span>
                            </a>
                        </th>
                        <th class="py-3 px-4 font-bold">
                            <a href="{{ $sortUrl('email') }}" class="inline-flex items-center gap-1 hover:text-[#0a2647]">
                                <span>Kontak</span>
                                <span class="inline-flex text-[10px] leading-none">
                                    <span class="{{ $sort === 'email' && $dir === 'asc' ? 'text-[#0a2647]' : 'text-slate-300' }}">↑</span>
                                    <span class="{{ $sort === 'email' && $dir === 'desc' ? 'text-[#0a2647]' : 'text-slate-300' }}">↓</span>
                                </span>
                            </a>
                        </th>
                        <th class="py-3 px-4 font-bold whitespace-nowrap">
                            <a href="{{ $sortUrl('role_id') }}" class="inline-flex items-center gap-1 hover:text-[#0a2647]">
                                <span>Peran</span>
                                <span class="inline-flex text-[10px] leading-none">
                                    <span class="{{ $sort === 'role_id' && $dir === 'asc' ? 'text-[#0a2647]' : 'text-slate-300' }}">↑</span>
                                    <span class="{{ $sort === 'role_id' && $dir === 'desc' ? 'text-[#0a2647]' : 'text-slate-300' }}">↓</span>
                                </span>
                            </a>
                        </th>
                        <th class="py-3 px-4 font-bold">Wilayah</th>
                        <th class="py-3 px-4 font-bold text-center whitespace-nowrap">
                            <a href="{{ $sortUrl('is_aktif') }}" class="inline-flex items-center gap-1 hover:text-[#0a2647]">
                                <span>Status</span>
                                <span class="inline-flex text-[10px] leading-none">
                                    <span class="{{ $sort === 'is_aktif' && $dir === 'asc' ? 'text-[#0a2647]' : 'text-slate-300' }}">↑</span>
                                    <span class="{{ $sort === 'is_aktif' && $dir === 'desc' ? 'text-[#0a2647]' : 'text-slate-300' }}">↓</span>
                                </span>
                            </a>
                        </th>
                        <th class="py-3 px-4 font-bold text-center whitespace-nowrap">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200/70">
                    @forelse($users as $idx => $u)
                        <tr class="odd:bg-white even:bg-slate-50/40 hover:bg-slate-100/60 transition-colors">
                            <td class="py-3.5 px-4 text-center text-slate-400 font-semibold">
                                {{ ($users->firstItem() ?? 1) + $idx }}
                            </td>
                            <td class="py-3.5 px-4 min-w-[180px]">
                                <div class="flex items-center gap-2.5">
                                    <x-user-avatar :user="$u" size="w-8 h-8" ring="ring-1 ring-slate-200" />
                                    <div class="min-w-0">
                                        <p class="font-semibold text-slate-900 truncate">{{ $u->name }}</p>
                                        <p class="text-[11px] text-slate-500 font-mono mt-0.5">{{ $u->nik ?: '-' }}</p>
                                    </div>
                                </div>
                            </td>
                            <td class="py-3.5 px-4 min-w-[170px]">
                                <p class="text-slate-800 truncate">{{ $u->email }}</p>
                                <p class="text-[11px] text-slate-500 font-mono mt-0.5">{{ $u->no_hp ?: '-' }}</p>
                            </td>
                            <td class="py-3.5 px-4 whitespace-nowrap">
                                <span class="inline-flex items-center px-2.5 py-1 rounded-md text-[11px] font-bold {{ $roleBadge($u->role->nama_role ?? null) }}">
                                    {{ $roleLabel($u->role) }}
                                </span>
                            </td>
                            <td class="py-3.5 px-4 min-w-[150px] max-w-[200px]">
                                <p class="text-slate-700 truncate" title="{{ $u->alamat }}">{{ $u->alamat ?: '-' }}</p>
                                <p class="text-[11px] text-slate-500 font-mono mt-0.5">RT {{ $u->rt ?: '-' }} / RW {{ $u->rw ?: '-' }}</p>
                            </td>
                            <td class="py-3.5 px-4 text-center whitespace-nowrap">
                                @if($u->is_aktif)
                                    <span class="inline-flex items-center px-2.5 py-1 rounded-md text-[11px] font-bold bg-emerald-600 text-white">
                                        Aktif
                                    </span>
                                @else
                                    <span class="inline-flex items-center px-2.5 py-1 rounded-md text-[11px] font-bold bg-rose-600 text-white">
                                        Nonaktif
                                    </span>
                                @endif
                            </td>
                            <td class="py-3.5 px-4 text-center whitespace-nowrap">
                                <div class="inline-flex items-center justify-center gap-1.5">
                                    <a href="{{ route('admin.users.edit', $u) }}"
                                       class="inline-flex items-center justify-center h-8 px-3 rounded-lg border border-slate-300 bg-white hover:bg-[#0a2647] hover:text-white hover:border-[#0a2647] text-slate-700 font-semibold text-[11px] transition-colors">
                                        Ubah
                                    </a>

                                    <button type="button"
                                            data-reset-user-id="{{ $u->id }}"
                                            data-reset-user-name="{{ $u->name }}"
                                            class="btn-open-reset inline-flex items-center justify-center w-8 h-8 rounded-lg border border-slate-300 bg-white hover:bg-amber-600 hover:text-white hover:border-amber-600 text-slate-600 transition-colors cursor-pointer"
                                            title="Reset Kata Sandi"
                                            aria-label="Reset Kata Sandi">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 7a2 2 0 012 2m4 0a6 6 0 01-7.743 5.743L11 17H9v2H7v2H4a1 1 0 01-1-1v-2.586a1 1 0 01.293-.707l5.964-5.964A6 6 0 1121 9z"/>
                                        </svg>
                                    </button>

                                    @if($u->id !== auth()->id())
                                        <form action="{{ route('admin.users.destroy', $u) }}" method="POST" class="inline"
                                              data-confirm-title="Hapus Akun Pengguna?"
                                              data-confirm-message="Akun pengguna '{{ $u->name }}' ({{ $u->email }}) akan dihapus dari sistem."
                                              data-confirm-btn="Ya, Hapus Akun"
                                              data-confirm-type="danger">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                    class="inline-flex items-center justify-center w-8 h-8 rounded-lg border border-slate-300 bg-white hover:bg-rose-600 hover:text-white hover:border-rose-600 text-slate-500 transition-colors cursor-pointer"
                                                    title="Hapus Pengguna"
                                                    aria-label="Hapus Pengguna">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                                </svg>
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="py-12 px-4 text-center text-xs text-slate-500 bg-white">
                                Tidak ditemukan data pengguna yang cocok dengan filter yang dipilih.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="pt-1">
            <x-pagination :paginator="$users" label="pengguna" />
        </div>
    </section>

</div>

{{-- Modal Reset Kata Sandi (Tailwind v4 Safe: hanya hidden saat tertutup) --}}
<div id="resetModal" class="hidden fixed inset-0 z-50 bg-slate-900/50 backdrop-blur-[1px] items-center justify-center p-4">
    <div class="bg-white rounded-2xl border border-slate-200 max-w-md w-full p-5 sm:p-6 shadow-2xl space-y-4">
        <div class="flex items-center justify-between pb-3 border-b border-slate-100">
            <div>
                <p class="text-[10px] font-bold uppercase tracking-[0.16em] text-[#b58942]">Keamanan Akun</p>
                <h3 class="text-sm font-extrabold text-[#0a2647] mt-0.5">Reset Kata Sandi Pengguna</h3>
            </div>
            <button type="button" id="btnCloseResetModal"
                    class="w-8 h-8 rounded-lg inline-flex items-center justify-center text-slate-400 hover:text-slate-700 hover:bg-slate-100 transition cursor-pointer"
                    aria-label="Tutup modal">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>
        </div>

        <p class="text-xs text-slate-600 leading-relaxed">
            Masukkan kata sandi baru untuk akun <strong id="resetUserName" class="text-[#0a2647]"></strong>. Minimal 8 karakter serta mengandung huruf dan angka.
        </p>

        <form id="resetForm" method="POST" action="" class="space-y-4">
            @csrf
            @method('PUT')
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1.5">Kata Sandi Baru</label>
                <input type="password" name="new_password" required minlength="8" placeholder="Minimal 8 karakter (huruf & angka)"
                       class="w-full h-10 px-3.5 rounded-lg bg-white border border-slate-300 text-xs text-slate-800 focus:outline-none focus:border-[#0a2647] focus:ring-2 focus:ring-[#0a2647]/15">
            </div>
            <div class="flex justify-end gap-2 pt-2 border-t border-slate-100">
                <button type="button" id="btnCancelResetModal"
                        class="px-4 py-2 rounded-lg bg-white hover:bg-slate-50 border border-slate-300 text-slate-700 text-xs font-semibold transition-colors cursor-pointer">
                    Batal
                </button>
                <button type="submit"
                        class="px-4 py-2 rounded-lg bg-[#0a2647] hover:bg-[#144272] text-white text-xs font-bold transition-colors cursor-pointer">
                    Simpan
                </button>
            </div>
        </form>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const modal = document.getElementById('resetModal');
    const nameEl = document.getElementById('resetUserName');
    const formEl = document.getElementById('resetForm');

    function openResetModal(userId, userName) {
        if (!modal || !nameEl || !formEl) return;
        nameEl.textContent = userName || '';
        formEl.action = '/admin/users/' + encodeURIComponent(userId) + '/reset-password';
        modal.classList.remove('hidden');
        modal.classList.add('flex');
    }

    function closeResetModal() {
        if (!modal) return;
        modal.classList.add('hidden');
        modal.classList.remove('flex');
    }

    document.querySelectorAll('.btn-open-reset').forEach(function (btn) {
        btn.addEventListener('click', function () {
            openResetModal(btn.dataset.resetUserId, btn.dataset.resetUserName);
        });
    });

    document.getElementById('btnCloseResetModal')?.addEventListener('click', closeResetModal);
    document.getElementById('btnCancelResetModal')?.addEventListener('click', closeResetModal);

    modal?.addEventListener('click', function (e) {
        if (e.target === modal) closeResetModal();
    });

    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape' && modal && !modal.classList.contains('hidden')) {
            closeResetModal();
        }
    });
});
</script>
@endsection
