@extends('layouts.admin', ['title' => 'Master Wilayah RW & RT'])

@section('content')
@php
    $selectedRw = $selectedRwId ? $rwAll->firstWhere('id', (int) $selectedRwId) : null;
@endphp

<div class="max-w-7xl mx-auto space-y-5">

    @include('components.alert')

    {{-- Header Ringkas --}}
    <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-3">
        <div>
            <nav class="flex items-center gap-1.5 text-[11px] font-medium text-slate-500 mb-1">
                <a href="{{ route('admin.dashboard') }}" class="hover:text-[#0a2647] transition-colors">Dashboard</a>
                <span>/</span>
                <span class="text-slate-700 font-semibold">Master Wilayah RW/RT</span>
            </nav>
            <h1 class="text-xl font-extrabold text-[#0a2647] tracking-tight">Master Wilayah Administratif RW & RT</h1>
            <p class="text-xs text-slate-500 mt-0.5">
                Kelola daftar Rukun Warga (RW) sebagai induk wilayah dan Rukun Tetangga (RT) yang berada di bawah masing-masing RW.
            </p>
        </div>

        <div class="flex flex-wrap items-center gap-2 shrink-0">
            <button type="button" id="btnOpenTambahRw"
                    class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-lg bg-[#0a2647] hover:bg-[#144272] text-white text-xs font-bold shadow-2xs transition-colors cursor-pointer">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                </svg>
                <span>Tambah RW</span>
            </button>
            <button type="button" id="btnOpenTambahRt"
                    class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-lg bg-white hover:bg-slate-50 border border-slate-300 text-[#0a2647] text-xs font-bold transition-colors cursor-pointer">
                <svg class="w-4 h-4 text-[#b58942]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                </svg>
                <span>Tambah RT</span>
            </button>
        </div>
    </div>

    {{-- 3 Kartu Ringkasan Wilayah --}}
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
        <div class="bg-white rounded-2xl p-4 border border-slate-200/80 shadow-xs">
            <p class="text-[11px] font-semibold text-slate-500">Total Rukun Warga (RW)</p>
            <p class="text-2xl font-extrabold text-[#0a2647] mt-1">{{ $totalRw }} <span class="text-xs font-semibold text-slate-400">RW</span></p>
        </div>
        <div class="bg-white rounded-2xl p-4 border border-slate-200/80 shadow-xs">
            <p class="text-[11px] font-semibold text-slate-500">Total Rukun Tetangga (RT)</p>
            <p class="text-2xl font-extrabold text-[#b58942] mt-1">{{ $totalRt }} <span class="text-xs font-semibold text-slate-400">RT</span></p>
        </div>
        <div class="bg-white rounded-2xl p-4 border border-slate-200/80 shadow-xs">
            <p class="text-[11px] font-semibold text-slate-500">Akun Warga Terdata</p>
            <p class="text-2xl font-extrabold text-emerald-700 mt-1">{{ $totalWargaTerdata }} <span class="text-xs font-semibold text-slate-400">akun</span></p>
        </div>
    </div>

    {{-- Kartu Utama 1 Kolom Penuh dengan 2 Tab (Daftar RW | Daftar RT) --}}
    <section class="bg-white rounded-2xl border border-slate-200/80 shadow-xs p-5 sm:p-6 space-y-5">

        {{-- Bar Tab + Filter --}}
        <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-3 pb-4 border-b border-slate-100">
            <div class="inline-flex items-center p-1 rounded-xl bg-slate-100 border border-slate-200/70 self-start">
                <a href="{{ route('admin.wilayah.index', ['tab' => 'rw']) }}"
                   class="px-4 py-2 rounded-lg text-xs transition-colors {{ $tab === 'rw' ? 'bg-[#0a2647] text-white font-bold shadow-2xs' : 'text-slate-600 hover:text-[#0a2647] font-semibold' }}">
                    Daftar RW ({{ $totalRw }})
                </a>
                <a href="{{ route('admin.wilayah.index', ['tab' => 'rt']) }}"
                   class="px-4 py-2 rounded-lg text-xs transition-colors {{ $tab === 'rt' ? 'bg-[#0a2647] text-white font-bold shadow-2xs' : 'text-slate-600 hover:text-[#0a2647] font-semibold' }}">
                    Daftar RT ({{ $totalRt }})
                </a>
            </div>

            <form method="GET" action="{{ route('admin.wilayah.index') }}" class="flex flex-col sm:flex-row items-stretch sm:items-center gap-2.5">
                <input type="hidden" name="tab" value="{{ $tab }}">

                @if($tab === 'rt')
                    <select name="rw_id"
                            onchange="this.form.submit()"
                            class="h-9 px-3 rounded-lg bg-white border border-slate-300 text-xs text-slate-700 focus:outline-none focus:border-[#0a2647] focus:ring-2 focus:ring-[#0a2647]/15 sm:w-44">
                        <option value="">Semua RW</option>
                        @foreach($rwAll as $rwOpt)
                            <option value="{{ $rwOpt->id }}" {{ (string) $selectedRwId === (string) $rwOpt->id ? 'selected' : '' }}>
                                RW {{ $rwOpt->nomor_rw }}
                            </option>
                        @endforeach
                    </select>
                @endif

                <div class="relative sm:w-64">
                    <input type="text" name="q" value="{{ $search }}"
                           placeholder="{{ $tab === 'rw' ? 'Cari nomor RW, ketua, alamat...' : 'Cari nomor RT, nama ketua, HP...' }}"
                           class="w-full h-9 pl-9 pr-3 rounded-lg bg-white border border-slate-300 text-xs text-slate-700 focus:outline-none focus:border-[#0a2647] focus:ring-2 focus:ring-[#0a2647]/15">
                    <svg class="w-4 h-4 text-slate-400 absolute left-3 top-2.5 pointer-events-none" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                    </svg>
                </div>

                <div class="flex items-center gap-2">
                    <button type="submit"
                            class="h-9 px-4 rounded-lg bg-[#0a2647] hover:bg-[#144272] text-white text-xs font-bold transition-colors cursor-pointer">
                        Cari
                    </button>
                    @if($search !== '' || !empty($selectedRwId))
                        <a href="{{ route('admin.wilayah.index', ['tab' => $tab]) }}"
                           class="inline-flex items-center justify-center h-9 px-3 rounded-lg bg-white hover:bg-slate-50 border border-slate-300 text-slate-600 text-xs font-semibold transition-colors">
                            Reset
                        </a>
                    @endif
                </div>
            </form>
        </div>

        {{-- ================= TAB 1: TABEL MASTER RW ================= --}}
        @if($tab === 'rw')
            <div class="overflow-x-auto rounded-xl border border-slate-200/90">
                <table class="w-full text-left text-xs border-collapse">
                    <thead>
                        <tr class="bg-[#f3f5f8] text-slate-600 uppercase tracking-wider text-[10px] border-b border-slate-200/90">
                            <th class="py-3 px-4 font-bold text-center w-12">#</th>
                            <th class="py-3 px-4 font-bold whitespace-nowrap">Nomor RW</th>
                            <th class="py-3 px-4 font-bold">Ketua RW & Kontak</th>
                            <th class="py-3 px-4 font-bold">Alamat Sekretariat</th>
                            <th class="py-3 px-4 font-bold text-center whitespace-nowrap">Jumlah RT</th>
                            <th class="py-3 px-4 font-bold text-center whitespace-nowrap">Akun Warga</th>
                            <th class="py-3 px-4 font-bold text-center whitespace-nowrap">Status</th>
                            <th class="py-3 px-4 font-bold text-center whitespace-nowrap">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-200/70">
                        @forelse($rwList as $idx => $rw)
                            <tr class="odd:bg-white even:bg-slate-50/40 hover:bg-slate-100/60 transition-colors">
                                <td class="py-3.5 px-4 text-center text-slate-400 font-semibold">{{ $idx + 1 }}</td>
                                <td class="py-3.5 px-4 whitespace-nowrap">
                                    <span class="inline-flex items-center px-2.5 py-1 rounded-md bg-slate-100 border border-slate-200 font-mono font-extrabold text-xs text-[#0a2647]">
                                        RW {{ $rw->nomor_rw }}
                                    </span>
                                </td>
                                <td class="py-3.5 px-4 min-w-[180px]">
                                    <p class="font-semibold text-slate-900">{{ $rw->nama_ketua_rw ?: 'Belum diatur' }}</p>
                                    <p class="text-[11px] text-slate-500 font-mono mt-0.5">{{ $rw->no_hp_ketua_rw ?: '-' }}</p>
                                </td>
                                <td class="py-3.5 px-4 min-w-[200px] max-w-[280px] text-slate-600">
                                    <p class="truncate" title="{{ $rw->alamat_sekretariat }}">{{ $rw->alamat_sekretariat ?: '-' }}</p>
                                </td>
                                <td class="py-3.5 px-4 text-center font-bold text-[#0a2647] whitespace-nowrap">
                                    {{ $rw->rt_list_count }} RT
                                </td>
                                <td class="py-3.5 px-4 text-center font-semibold text-slate-700 whitespace-nowrap">
                                    {{ $rw->warga_count }}
                                </td>
                                <td class="py-3.5 px-4 text-center whitespace-nowrap">
                                    <span class="inline-flex items-center px-2.5 py-1 rounded-md text-[11px] font-bold {{ $rw->is_aktif ? 'bg-emerald-600 text-white' : 'bg-slate-500 text-white' }}">
                                        {{ $rw->is_aktif ? 'Aktif' : 'Nonaktif' }}
                                    </span>
                                </td>
                                <td class="py-3.5 px-4 text-center whitespace-nowrap">
                                    <div class="inline-flex items-center justify-center gap-1.5">
                                        <a href="{{ route('admin.wilayah.index', ['tab' => 'rt', 'rw_id' => $rw->id]) }}"
                                           class="inline-flex items-center justify-center h-8 px-3 rounded-lg border border-slate-300 bg-white hover:bg-[#0a2647] hover:text-white hover:border-[#0a2647] text-slate-700 font-semibold text-[11px] transition-colors">
                                            Lihat RT
                                        </a>
                                        <button type="button"
                                                class="btn-edit-rw inline-flex items-center justify-center h-8 px-3 rounded-lg border border-slate-300 bg-white hover:bg-[#0a2647] hover:text-white hover:border-[#0a2647] text-slate-700 font-semibold text-[11px] transition-colors cursor-pointer"
                                                data-id="{{ $rw->id }}"
                                                data-nomor="{{ $rw->nomor_rw }}"
                                                data-ketua="{{ $rw->nama_ketua_rw }}"
                                                data-hp="{{ $rw->no_hp_ketua_rw }}"
                                                data-alamat="{{ $rw->alamat_sekretariat }}"
                                                data-lat="{{ $rw->latitude }}"
                                                data-lng="{{ $rw->longitude }}"
                                                data-aktif="{{ $rw->is_aktif ? '1' : '0' }}">
                                            Ubah
                                        </button>
                                        @if($rw->warga_count === 0)
                                            <form action="{{ route('admin.wilayah.rw.destroy', $rw->id) }}" method="POST" class="inline"
                                                  data-confirm-title="Hapus Wilayah RW {{ $rw->nomor_rw }}?"
                                                  data-confirm-message="Data wilayah RW {{ $rw->nomor_rw }} beserta daftar RT yang kosong di dalamnya akan dihapus."
                                                  data-confirm-btn="Ya, Hapus RW"
                                                  data-confirm-type="danger">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit"
                                                        class="inline-flex items-center justify-center w-8 h-8 rounded-lg border border-slate-300 bg-white hover:bg-rose-600 hover:text-white hover:border-rose-600 text-slate-500 transition-colors cursor-pointer"
                                                        title="Hapus RW" aria-label="Hapus RW">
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
                                <td colspan="8" class="py-12 px-4 text-center text-xs text-slate-500 bg-white">
                                    Tidak ditemukan data wilayah RW yang sesuai.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        @else
        {{-- ================= TAB 2: TABEL MASTER RT ================= --}}
            @if($selectedRw)
                <div class="flex flex-wrap items-center justify-between gap-2 px-4 py-2.5 rounded-xl bg-slate-50 border border-slate-200/80 text-xs">
                    <p class="text-slate-700">
                        Menampilkan daftar RT di bawah <strong class="text-[#0a2647]">RW {{ $selectedRw->nomor_rw }}</strong>
                        @if($selectedRw->nama_ketua_rw)
                            <span class="text-slate-500">(Ketua RW: {{ $selectedRw->nama_ketua_rw }})</span>
                        @endif
                    </p>
                    <a href="{{ route('admin.wilayah.index', ['tab' => 'rt']) }}" class="font-semibold text-[#0a2647] hover:text-[#b58942] transition-colors">
                        Tampilkan Semua RW
                    </a>
                </div>
            @endif

            <div class="overflow-x-auto rounded-xl border border-slate-200/90">
                <table class="w-full text-left text-xs border-collapse">
                    <thead>
                        <tr class="bg-[#f3f5f8] text-slate-600 uppercase tracking-wider text-[10px] border-b border-slate-200/90">
                            <th class="py-3 px-4 font-bold text-center w-12">#</th>
                            <th class="py-3 px-4 font-bold whitespace-nowrap">Nomor RT</th>
                            <th class="py-3 px-4 font-bold whitespace-nowrap">Induk RW</th>
                            <th class="py-3 px-4 font-bold">Ketua RT & Kontak</th>
                            <th class="py-3 px-4 font-bold text-center whitespace-nowrap">Akun Warga</th>
                            <th class="py-3 px-4 font-bold text-center whitespace-nowrap">Status</th>
                            <th class="py-3 px-4 font-bold text-center whitespace-nowrap">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-200/70">
                        @forelse($rtList as $idx => $rt)
                            <tr class="odd:bg-white even:bg-slate-50/40 hover:bg-slate-100/60 transition-colors">
                                <td class="py-3.5 px-4 text-center text-slate-400 font-semibold">
                                    {{ ($rtList->firstItem() ?? 1) + $idx }}
                                </td>
                                <td class="py-3.5 px-4 whitespace-nowrap">
                                    <span class="inline-flex items-center px-2.5 py-1 rounded-md bg-slate-100 border border-slate-200 font-mono font-extrabold text-xs text-[#0a2647]">
                                        RT {{ $rt->nomor_rt }}
                                    </span>
                                </td>
                                <td class="py-3.5 px-4 whitespace-nowrap font-mono font-semibold text-slate-700">
                                    RW {{ $rt->rw->nomor_rw ?? '-' }}
                                </td>
                                <td class="py-3.5 px-4 min-w-[200px]">
                                    <p class="font-semibold text-slate-900">{{ $rt->nama_ketua_rt ?: 'Belum diatur' }}</p>
                                    <p class="text-[11px] text-slate-500 font-mono mt-0.5">{{ $rt->no_hp_ketua_rt ?: '-' }}</p>
                                </td>
                                <td class="py-3.5 px-4 text-center font-semibold text-slate-700 whitespace-nowrap">
                                    {{ $rt->warga_count }}
                                </td>
                                <td class="py-3.5 px-4 text-center whitespace-nowrap">
                                    <span class="inline-flex items-center px-2.5 py-1 rounded-md text-[11px] font-bold {{ $rt->is_aktif ? 'bg-emerald-600 text-white' : 'bg-slate-500 text-white' }}">
                                        {{ $rt->is_aktif ? 'Aktif' : 'Nonaktif' }}
                                    </span>
                                </td>
                                <td class="py-3.5 px-4 text-center whitespace-nowrap">
                                    <div class="inline-flex items-center justify-center gap-1.5">
                                        <button type="button"
                                                class="btn-edit-rt inline-flex items-center justify-center h-8 px-3 rounded-lg border border-slate-300 bg-white hover:bg-[#0a2647] hover:text-white hover:border-[#0a2647] text-slate-700 font-semibold text-[11px] transition-colors cursor-pointer"
                                                data-id="{{ $rt->id }}"
                                                data-rw-id="{{ $rt->wilayah_rw_id }}"
                                                data-nomor="{{ $rt->nomor_rt }}"
                                                data-ketua="{{ $rt->nama_ketua_rt }}"
                                                data-hp="{{ $rt->no_hp_ketua_rt }}"
                                                data-aktif="{{ $rt->is_aktif ? '1' : '0' }}">
                                            Ubah
                                        </button>
                                        @if($rt->warga_count === 0)
                                            <form action="{{ route('admin.wilayah.rt.destroy', $rt->id) }}" method="POST" class="inline"
                                                  data-confirm-title="Hapus Wilayah RT {{ $rt->nomor_rt }}?"
                                                  data-confirm-message="Data wilayah RT {{ $rt->nomor_rt }} akan dihapus dari struktur Rukun Warga ini."
                                                  data-confirm-btn="Ya, Hapus RT"
                                                  data-confirm-type="danger">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit"
                                                        class="inline-flex items-center justify-center w-8 h-8 rounded-lg border border-slate-300 bg-white hover:bg-rose-600 hover:text-white hover:border-rose-600 text-slate-500 transition-colors cursor-pointer"
                                                        title="Hapus RT" aria-label="Hapus RT">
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
                                    Tidak ditemukan data wilayah RT pada filter yang dipilih.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="pt-1">
                <x-pagination :paginator="$rtList" label="wilayah RT" />
            </div>
        @endif

    </section>

</div>

{{-- ================= MODAL TAMBAH RW ================= --}}
<div id="modalTambahRw" class="hidden fixed inset-0 z-50 bg-slate-900/50 backdrop-blur-[1px] items-center justify-center p-4">
    <div class="bg-white rounded-2xl border border-slate-200 w-full max-w-lg shadow-2xl overflow-hidden">
        <div class="px-5 py-4 border-b border-slate-100 flex items-center justify-between">
            <div>
                <p class="text-[10px] font-bold uppercase tracking-[0.16em] text-[#b58942]">Master Wilayah</p>
                <h3 class="text-sm font-extrabold text-[#0a2647] mt-0.5">Tambah Wilayah RW Baru</h3>
            </div>
            <button type="button" data-close-modal="modalTambahRw" class="w-8 h-8 rounded-lg inline-flex items-center justify-center text-slate-400 hover:text-slate-700 hover:bg-slate-100 cursor-pointer" aria-label="Tutup">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
            </button>
        </div>
        <form action="{{ route('admin.wilayah.rw.store') }}" method="POST" class="p-5 space-y-4 text-xs">
            @csrf
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                <div>
                    <label class="block font-bold text-slate-700 mb-1">Nomor RW <span class="text-rose-500">*</span></label>
                    <input type="text" name="nomor_rw" placeholder="011" required maxlength="5"
                           class="w-full h-9 px-3 rounded-lg bg-white border border-slate-300 font-mono font-bold focus:outline-none focus:border-[#0a2647] focus:ring-2 focus:ring-[#0a2647]/15">
                </div>
                <div class="sm:col-span-2">
                    <label class="block font-bold text-slate-700 mb-1">Nama Ketua RW</label>
                    <input type="text" name="nama_ketua_rw" placeholder="Nama lengkap Ketua RW"
                           class="w-full h-9 px-3 rounded-lg bg-white border border-slate-300 focus:outline-none focus:border-[#0a2647] focus:ring-2 focus:ring-[#0a2647]/15">
                </div>
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                <div>
                    <label class="block font-bold text-slate-700 mb-1">No. HP / WhatsApp</label>
                    <input type="text" name="no_hp_ketua_rw" placeholder="0812xxxxxxxx"
                           class="w-full h-9 px-3 rounded-lg bg-white border border-slate-300 font-mono focus:outline-none focus:border-[#0a2647] focus:ring-2 focus:ring-[#0a2647]/15">
                </div>
                <div>
                    <label class="block font-bold text-slate-700 mb-1">Alamat Sekretariat</label>
                    <input type="text" name="alamat_sekretariat" placeholder="Jl. Poris Indah Blok..."
                           class="w-full h-9 px-3 rounded-lg bg-white border border-slate-300 focus:outline-none focus:border-[#0a2647] focus:ring-2 focus:ring-[#0a2647]/15">
                </div>
            </div>
            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block font-bold text-slate-700 mb-1">Latitude (GIS)</label>
                    <input type="text" name="latitude" placeholder="-6.1715000"
                           class="w-full h-9 px-3 rounded-lg bg-white border border-slate-300 font-mono focus:outline-none focus:border-[#0a2647] focus:ring-2 focus:ring-[#0a2647]/15">
                </div>
                <div>
                    <label class="block font-bold text-slate-700 mb-1">Longitude (GIS)</label>
                    <input type="text" name="longitude" placeholder="106.6665000"
                           class="w-full h-9 px-3 rounded-lg bg-white border border-slate-300 font-mono focus:outline-none focus:border-[#0a2647] focus:ring-2 focus:ring-[#0a2647]/15">
                </div>
            </div>
            <div class="flex items-center justify-between pt-3 border-t border-slate-100">
                <label class="inline-flex items-center gap-2 cursor-pointer">
                    <input type="checkbox" name="is_aktif" value="1" checked class="w-4 h-4 rounded-sm border-slate-300 text-[#0a2647]">
                    <span class="font-bold text-slate-700">Status RW Aktif</span>
                </label>
                <div class="flex items-center gap-2">
                    <button type="button" data-close-modal="modalTambahRw" class="px-4 py-2 rounded-lg bg-white hover:bg-slate-50 border border-slate-300 text-slate-700 font-semibold cursor-pointer">Batal</button>
                    <button type="submit" class="px-5 py-2 rounded-lg bg-[#0a2647] hover:bg-[#144272] text-white font-bold cursor-pointer">Simpan</button>
                </div>
            </div>
        </form>
    </div>
</div>

{{-- ================= MODAL EDIT RW ================= --}}
<div id="modalEditRw" class="hidden fixed inset-0 z-50 bg-slate-900/50 backdrop-blur-[1px] items-center justify-center p-4">
    <div class="bg-white rounded-2xl border border-slate-200 w-full max-w-lg shadow-2xl overflow-hidden">
        <div class="px-5 py-4 border-b border-slate-100 flex items-center justify-between">
            <div>
                <p class="text-[10px] font-bold uppercase tracking-[0.16em] text-[#b58942]">Master Wilayah</p>
                <h3 class="text-sm font-extrabold text-[#0a2647] mt-0.5">Ubah Data Wilayah RW</h3>
            </div>
            <button type="button" data-close-modal="modalEditRw" class="w-8 h-8 rounded-lg inline-flex items-center justify-center text-slate-400 hover:text-slate-700 hover:bg-slate-100 cursor-pointer" aria-label="Tutup">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
            </button>
        </div>
        <form id="formEditRw" method="POST" action="" class="p-5 space-y-4 text-xs">
            @csrf
            @method('PUT')
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                <div>
                    <label class="block font-bold text-slate-700 mb-1">Nomor RW <span class="text-rose-500">*</span></label>
                    <input type="text" id="editRwNomor" name="nomor_rw" required maxlength="5"
                           class="w-full h-9 px-3 rounded-lg bg-white border border-slate-300 font-mono font-bold focus:outline-none focus:border-[#0a2647] focus:ring-2 focus:ring-[#0a2647]/15">
                </div>
                <div class="sm:col-span-2">
                    <label class="block font-bold text-slate-700 mb-1">Nama Ketua RW</label>
                    <input type="text" id="editRwKetua" name="nama_ketua_rw"
                           class="w-full h-9 px-3 rounded-lg bg-white border border-slate-300 focus:outline-none focus:border-[#0a2647] focus:ring-2 focus:ring-[#0a2647]/15">
                </div>
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                <div>
                    <label class="block font-bold text-slate-700 mb-1">No. HP / WhatsApp</label>
                    <input type="text" id="editRwHp" name="no_hp_ketua_rw"
                           class="w-full h-9 px-3 rounded-lg bg-white border border-slate-300 font-mono focus:outline-none focus:border-[#0a2647] focus:ring-2 focus:ring-[#0a2647]/15">
                </div>
                <div>
                    <label class="block font-bold text-slate-700 mb-1">Alamat Sekretariat</label>
                    <input type="text" id="editRwAlamat" name="alamat_sekretariat"
                           class="w-full h-9 px-3 rounded-lg bg-white border border-slate-300 focus:outline-none focus:border-[#0a2647] focus:ring-2 focus:ring-[#0a2647]/15">
                </div>
            </div>
            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block font-bold text-slate-700 mb-1">Latitude (GIS)</label>
                    <input type="text" id="editRwLat" name="latitude"
                           class="w-full h-9 px-3 rounded-lg bg-white border border-slate-300 font-mono focus:outline-none focus:border-[#0a2647] focus:ring-2 focus:ring-[#0a2647]/15">
                </div>
                <div>
                    <label class="block font-bold text-slate-700 mb-1">Longitude (GIS)</label>
                    <input type="text" id="editRwLng" name="longitude"
                           class="w-full h-9 px-3 rounded-lg bg-white border border-slate-300 font-mono focus:outline-none focus:border-[#0a2647] focus:ring-2 focus:ring-[#0a2647]/15">
                </div>
            </div>
            <div class="flex items-center justify-between pt-3 border-t border-slate-100">
                <label class="inline-flex items-center gap-2 cursor-pointer">
                    <input type="checkbox" id="editRwAktif" name="is_aktif" value="1" class="w-4 h-4 rounded-sm border-slate-300 text-[#0a2647]">
                    <span class="font-bold text-slate-700">Status RW Aktif</span>
                </label>
                <div class="flex items-center gap-2">
                    <button type="button" data-close-modal="modalEditRw" class="px-4 py-2 rounded-lg bg-white hover:bg-slate-50 border border-slate-300 text-slate-700 font-semibold cursor-pointer">Batal</button>
                    <button type="submit" class="px-5 py-2 rounded-lg bg-[#0a2647] hover:bg-[#144272] text-white font-bold cursor-pointer">Simpan</button>
                </div>
            </div>
        </form>
    </div>
</div>

{{-- ================= MODAL TAMBAH RT ================= --}}
<div id="modalTambahRt" class="hidden fixed inset-0 z-50 bg-slate-900/50 backdrop-blur-[1px] items-center justify-center p-4">
    <div class="bg-white rounded-2xl border border-slate-200 w-full max-w-md shadow-2xl overflow-hidden">
        <div class="px-5 py-4 border-b border-slate-100 flex items-center justify-between">
            <div>
                <p class="text-[10px] font-bold uppercase tracking-[0.16em] text-[#b58942]">Master Wilayah</p>
                <h3 class="text-sm font-extrabold text-[#0a2647] mt-0.5">Tambah Wilayah RT Baru</h3>
            </div>
            <button type="button" data-close-modal="modalTambahRt" class="w-8 h-8 rounded-lg inline-flex items-center justify-center text-slate-400 hover:text-slate-700 hover:bg-slate-100 cursor-pointer" aria-label="Tutup">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
            </button>
        </div>
        <form action="{{ route('admin.wilayah.rt.store') }}" method="POST" class="p-5 space-y-4 text-xs">
            @csrf
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                <div>
                    <label class="block font-bold text-slate-700 mb-1">Induk RW <span class="text-rose-500">*</span></label>
                    <select name="wilayah_rw_id" required
                            class="w-full h-9 px-3 rounded-lg bg-white border border-slate-300 font-semibold focus:outline-none focus:border-[#0a2647] focus:ring-2 focus:ring-[#0a2647]/15">
                        @foreach($rwAll as $rwOpt)
                            <option value="{{ $rwOpt->id }}" {{ (string) $selectedRwId === (string) $rwOpt->id ? 'selected' : '' }}>
                                RW {{ $rwOpt->nomor_rw }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block font-bold text-slate-700 mb-1">Nomor RT <span class="text-rose-500">*</span></label>
                    <input type="text" name="nomor_rt" placeholder="006" required maxlength="5"
                           class="w-full h-9 px-3 rounded-lg bg-white border border-slate-300 font-mono font-bold focus:outline-none focus:border-[#0a2647] focus:ring-2 focus:ring-[#0a2647]/15">
                </div>
            </div>
            <div>
                <label class="block font-bold text-slate-700 mb-1">Nama Ketua RT</label>
                <input type="text" name="nama_ketua_rt" placeholder="Nama lengkap Ketua RT"
                       class="w-full h-9 px-3 rounded-lg bg-white border border-slate-300 focus:outline-none focus:border-[#0a2647] focus:ring-2 focus:ring-[#0a2647]/15">
            </div>
            <div>
                <label class="block font-bold text-slate-700 mb-1">No. HP / WhatsApp Ketua RT</label>
                <input type="text" name="no_hp_ketua_rt" placeholder="0813xxxxxxxx"
                       class="w-full h-9 px-3 rounded-lg bg-white border border-slate-300 font-mono focus:outline-none focus:border-[#0a2647] focus:ring-2 focus:ring-[#0a2647]/15">
            </div>
            <div class="flex items-center justify-between pt-3 border-t border-slate-100">
                <label class="inline-flex items-center gap-2 cursor-pointer">
                    <input type="checkbox" name="is_aktif" value="1" checked class="w-4 h-4 rounded-sm border-slate-300 text-[#0a2647]">
                    <span class="font-bold text-slate-700">Status RT Aktif</span>
                </label>
                <div class="flex items-center gap-2">
                    <button type="button" data-close-modal="modalTambahRt" class="px-4 py-2 rounded-lg bg-white hover:bg-slate-50 border border-slate-300 text-slate-700 font-semibold cursor-pointer">Batal</button>
                    <button type="submit" class="px-5 py-2 rounded-lg bg-[#0a2647] hover:bg-[#144272] text-white font-bold cursor-pointer">Simpan</button>
                </div>
            </div>
        </form>
    </div>
</div>

{{-- ================= MODAL EDIT RT ================= --}}
<div id="modalEditRt" class="hidden fixed inset-0 z-50 bg-slate-900/50 backdrop-blur-[1px] items-center justify-center p-4">
    <div class="bg-white rounded-2xl border border-slate-200 w-full max-w-md shadow-2xl overflow-hidden">
        <div class="px-5 py-4 border-b border-slate-100 flex items-center justify-between">
            <div>
                <p class="text-[10px] font-bold uppercase tracking-[0.16em] text-[#b58942]">Master Wilayah</p>
                <h3 class="text-sm font-extrabold text-[#0a2647] mt-0.5">Ubah Data Wilayah RT</h3>
            </div>
            <button type="button" data-close-modal="modalEditRt" class="w-8 h-8 rounded-lg inline-flex items-center justify-center text-slate-400 hover:text-slate-700 hover:bg-slate-100 cursor-pointer" aria-label="Tutup">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
            </button>
        </div>
        <form id="formEditRt" method="POST" action="" class="p-5 space-y-4 text-xs">
            @csrf
            @method('PUT')
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                <div>
                    <label class="block font-bold text-slate-700 mb-1">Induk RW <span class="text-rose-500">*</span></label>
                    <select id="editRtRwId" name="wilayah_rw_id" required
                            class="w-full h-9 px-3 rounded-lg bg-white border border-slate-300 font-semibold focus:outline-none focus:border-[#0a2647] focus:ring-2 focus:ring-[#0a2647]/15">
                        @foreach($rwAll as $rwOpt)
                            <option value="{{ $rwOpt->id }}">RW {{ $rwOpt->nomor_rw }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block font-bold text-slate-700 mb-1">Nomor RT <span class="text-rose-500">*</span></label>
                    <input type="text" id="editRtNomor" name="nomor_rt" required maxlength="5"
                           class="w-full h-9 px-3 rounded-lg bg-white border border-slate-300 font-mono font-bold focus:outline-none focus:border-[#0a2647] focus:ring-2 focus:ring-[#0a2647]/15">
                </div>
            </div>
            <div>
                <label class="block font-bold text-slate-700 mb-1">Nama Ketua RT</label>
                <input type="text" id="editRtKetua" name="nama_ketua_rt"
                       class="w-full h-9 px-3 rounded-lg bg-white border border-slate-300 focus:outline-none focus:border-[#0a2647] focus:ring-2 focus:ring-[#0a2647]/15">
            </div>
            <div>
                <label class="block font-bold text-slate-700 mb-1">No. HP / WhatsApp Ketua RT</label>
                <input type="text" id="editRtHp" name="no_hp_ketua_rt"
                       class="w-full h-9 px-3 rounded-lg bg-white border border-slate-300 font-mono focus:outline-none focus:border-[#0a2647] focus:ring-2 focus:ring-[#0a2647]/15">
            </div>
            <div class="flex items-center justify-between pt-3 border-t border-slate-100">
                <label class="inline-flex items-center gap-2 cursor-pointer">
                    <input type="checkbox" id="editRtAktif" name="is_aktif" value="1" class="w-4 h-4 rounded-sm border-slate-300 text-[#0a2647]">
                    <span class="font-bold text-slate-700">Status RT Aktif</span>
                </label>
                <div class="flex items-center gap-2">
                    <button type="button" data-close-modal="modalEditRt" class="px-4 py-2 rounded-lg bg-white hover:bg-slate-50 border border-slate-300 text-slate-700 font-semibold cursor-pointer">Batal</button>
                    <button type="submit" class="px-5 py-2 rounded-lg bg-[#0a2647] hover:bg-[#144272] text-white font-bold cursor-pointer">Simpan</button>
                </div>
            </div>
        </form>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const modalIds = ['modalTambahRw', 'modalEditRw', 'modalTambahRt', 'modalEditRt'];

    function openModal(id) {
        const el = document.getElementById(id);
        if (!el) return;
        el.classList.remove('hidden');
        el.classList.add('flex');
    }

    function closeModal(id) {
        const el = document.getElementById(id);
        if (!el) return;
        el.classList.add('hidden');
        el.classList.remove('flex');
    }

    document.getElementById('btnOpenTambahRw')?.addEventListener('click', () => openModal('modalTambahRw'));
    document.getElementById('btnOpenTambahRt')?.addEventListener('click', () => openModal('modalTambahRt'));

    document.querySelectorAll('[data-close-modal]').forEach(function (btn) {
        btn.addEventListener('click', () => closeModal(btn.dataset.closeModal));
    });

    modalIds.forEach(function (id) {
        const el = document.getElementById(id);
        el?.addEventListener('click', function (e) {
            if (e.target === el) closeModal(id);
        });
    });

    document.querySelectorAll('.btn-edit-rw').forEach(function (btn) {
        btn.addEventListener('click', function () {
            document.getElementById('formEditRw').action = '/admin/wilayah/rw/' + encodeURIComponent(btn.dataset.id);
            document.getElementById('editRwNomor').value = btn.dataset.nomor || '';
            document.getElementById('editRwKetua').value = btn.dataset.ketua || '';
            document.getElementById('editRwHp').value = btn.dataset.hp || '';
            document.getElementById('editRwAlamat').value = btn.dataset.alamat || '';
            document.getElementById('editRwLat').value = btn.dataset.lat || '';
            document.getElementById('editRwLng').value = btn.dataset.lng || '';
            document.getElementById('editRwAktif').checked = btn.dataset.aktif === '1';
            openModal('modalEditRw');
        });
    });

    document.querySelectorAll('.btn-edit-rt').forEach(function (btn) {
        btn.addEventListener('click', function () {
            document.getElementById('formEditRt').action = '/admin/wilayah/rt/' + encodeURIComponent(btn.dataset.id);
            document.getElementById('editRtRwId').value = btn.dataset.rwId || '';
            document.getElementById('editRtNomor').value = btn.dataset.nomor || '';
            document.getElementById('editRtKetua').value = btn.dataset.ketua || '';
            document.getElementById('editRtHp').value = btn.dataset.hp || '';
            document.getElementById('editRtAktif').checked = btn.dataset.aktif === '1';
            openModal('modalEditRt');
        });
    });

    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape') {
            modalIds.forEach(closeModal);
        }
    });
});
</script>
@endsection
