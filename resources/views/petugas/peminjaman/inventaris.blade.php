@extends('layouts.petugas', ['title' => 'Master Inventaris'])

@section('content')
@php
    $currentSort = $sort ?? 'nama_barang';
    $currentDir = $dir ?? 'asc';

    $sortUrl = function (string $col) use ($currentSort, $currentDir, $tab, $kategori, $kondisi, $search): string {
        $nextDir = ($currentSort === $col && $currentDir === 'asc') ? 'desc' : 'asc';
        return route('petugas.peminjaman.inventaris', array_filter([
            'tab'      => $tab,
            'kategori' => $kategori,
            'kondisi'  => $kondisi,
            'q'        => $search,
            'sort'     => $col,
            'dir'      => $nextDir,
        ], fn ($v) => $v !== null && $v !== ''));
    };

    $badgeKondisiSolid = function (string $k): string {
        return match ($k) {
            'Baik' => 'bg-emerald-600 text-white',
            'Rusak Ringan' => 'bg-amber-500 text-white',
            'Rusak Berat' => 'bg-rose-600 text-white',
            default => 'bg-slate-600 text-white',
        };
    };

    $hasActiveFilter = !empty($kategori) || !empty($kondisi) || !empty($search);
@endphp

<div class="max-w-7xl mx-auto space-y-5">

    @include('components.alert')

    {{-- Header Halaman Ringkas --}}
    <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-3">
        <div>
            <nav class="flex items-center gap-1.5 text-[11px] font-medium text-slate-500 mb-1">
                <a href="{{ route('petugas.dashboard') }}" class="hover:text-[#0d5c9f] transition-colors">Dashboard</a>
                <span>/</span>
                <a href="{{ route('petugas.peminjaman.index') }}" class="hover:text-[#0d5c9f] transition-colors">Peminjaman Fasilitas</a>
                <span>/</span>
                <span class="text-slate-700 font-semibold">Master Inventaris</span>
            </nav>
            <h1 class="text-xl font-bold text-slate-900 tracking-tight">Master Fasilitas &amp; Inventaris</h1>
            <p class="text-xs text-slate-500 mt-0.5">
                Kelola daftar sarana prasarana kelurahan, stok unit, kondisi fisik, dan status ketersediaan katalog.
            </p>
        </div>

        <div class="flex flex-wrap items-center gap-2 shrink-0">
            <a href="{{ route('petugas.peminjaman.index') }}"
               class="inline-flex items-center px-3.5 py-2 rounded-lg border border-slate-300 bg-white hover:bg-slate-50 text-slate-700 font-semibold text-xs shadow-2xs transition-colors">
                Antrean Peminjaman
            </a>
            <button type="button"
                    onclick="openInventarisModal('modalTambahBarang')"
                    class="inline-flex items-center gap-1.5 px-4 py-2 rounded-lg bg-[#0d5c9f] hover:bg-[#0b4f8a] text-white font-bold text-xs shadow-2xs transition-colors cursor-pointer">
                <svg class="w-3.5 h-3.5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4"/>
                </svg>
                <span>Tambah Inventaris</span>
            </button>
        </div>
    </div>

    {{-- Wadah Kartu Putih Ber-Padding --}}
    <div class="bg-white rounded-2xl border border-slate-200 shadow-xs p-5 sm:p-6 space-y-5">

        {{-- Tab Aset Aktif vs Arsip Terhapus --}}
        <div class="flex flex-wrap items-center gap-2 pb-4 border-b border-slate-100">
            <a href="{{ route('petugas.peminjaman.inventaris', ['tab' => 'aktif']) }}"
               class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full text-xs font-semibold border transition-colors {{ $tab !== 'arsip' ? 'bg-[#0d5c9f] text-white border-[#0d5c9f]' : 'bg-white text-slate-600 border-slate-200 hover:bg-slate-50' }}">
                <span>Aset Aktif</span>
                <span class="px-1.5 py-0.5 rounded text-[10px] font-bold leading-none {{ $tab !== 'arsip' ? 'bg-white/15 text-white' : 'bg-slate-100 text-slate-600' }}">{{ $countAktif }}</span>
            </a>
            <a href="{{ route('petugas.peminjaman.inventaris', ['tab' => 'arsip']) }}"
               class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full text-xs font-semibold border transition-colors {{ $tab === 'arsip' ? 'bg-[#0d5c9f] text-white border-[#0d5c9f]' : 'bg-white text-slate-600 border-slate-200 hover:bg-slate-50' }}">
                <span>Arsip Terhapus</span>
                <span class="px-1.5 py-0.5 rounded text-[10px] font-bold leading-none {{ $tab === 'arsip' ? 'bg-white/15 text-white' : 'bg-slate-100 text-slate-600' }}">{{ $countArsip }}</span>
            </a>
        </div>

        {{-- Toolbar Filter & Pencarian --}}
        <form method="GET" action="{{ route('petugas.peminjaman.inventaris') }}"
              class="flex flex-col xl:flex-row xl:items-center justify-between gap-3">
            <input type="hidden" name="tab" value="{{ $tab }}">
            <input type="hidden" name="sort" value="{{ $currentSort }}">
            <input type="hidden" name="dir" value="{{ $currentDir }}">

            <div class="flex flex-wrap items-center gap-2.5">
                <div class="relative">
                    <select name="kategori" onchange="this.form.submit()" aria-label="Filter kategori inventaris"
                            class="appearance-none bg-white border border-slate-300 hover:border-slate-400 rounded-lg pl-3.5 pr-9 py-2 text-xs font-semibold text-slate-800 focus:outline-none focus:ring-2 focus:ring-[#0d5c9f]/15 focus:border-[#0d5c9f] transition cursor-pointer">
                        <option value="">Semua Kategori</option>
                        @foreach($kategoriList as $k)
                            <option value="{{ $k }}" @selected($kategori === $k)>{{ $k }}</option>
                        @endforeach
                    </select>
                    <svg class="w-3.5 h-3.5 text-slate-500 pointer-events-none absolute right-2.5 top-1/2 -translate-y-1/2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                    </svg>
                </div>

                <div class="relative">
                    <select name="kondisi" onchange="this.form.submit()" aria-label="Filter kondisi fisik"
                            class="appearance-none bg-white border border-slate-300 hover:border-slate-400 rounded-lg pl-3.5 pr-9 py-2 text-xs font-semibold text-slate-800 focus:outline-none focus:ring-2 focus:ring-[#0d5c9f]/15 focus:border-[#0d5c9f] transition cursor-pointer">
                        <option value="">Semua Kondisi</option>
                        <option value="Baik" @selected($kondisi === 'Baik')>Baik</option>
                        <option value="Rusak Ringan" @selected($kondisi === 'Rusak Ringan')>Rusak Ringan</option>
                        <option value="Rusak Berat" @selected($kondisi === 'Rusak Berat')>Rusak Berat</option>
                    </select>
                    <svg class="w-3.5 h-3.5 text-slate-500 pointer-events-none absolute right-2.5 top-1/2 -translate-y-1/2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                    </svg>
                </div>

                @if($hasActiveFilter)
                    <a href="{{ route('petugas.peminjaman.inventaris', ['tab' => $tab]) }}"
                       class="px-3 py-2 rounded-lg border border-slate-300 bg-white hover:bg-slate-50 text-slate-700 font-semibold text-xs transition-colors">
                        Reset
                    </a>
                @endif
            </div>

            <div class="flex items-center gap-2 w-full xl:w-auto">
                <div class="relative flex-1 xl:w-72">
                    <input type="text" name="q" value="{{ $search }}"
                           placeholder="Cari kode, nama barang, lokasi..."
                           class="w-full pl-9 pr-3.5 py-2 bg-white border border-slate-300 hover:border-slate-400 rounded-lg text-xs text-slate-800 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-[#0d5c9f]/15 focus:border-[#0d5c9f] transition">
                    <svg class="w-4 h-4 text-slate-400 absolute left-3 top-1/2 -translate-y-1/2 pointer-events-none" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                    </svg>
                </div>
                <button type="submit"
                        class="px-4 py-2 bg-[#0d5c9f] hover:bg-[#0b4f8a] text-white font-bold text-xs rounded-lg transition-colors cursor-pointer shrink-0">
                    Cari
                </button>
            </div>
        </form>

        {{-- Tabel Terbingkai --}}
        @if($barangList->count() > 0)
            <div class="overflow-x-auto rounded-xl border border-slate-200">
                <table class="w-full text-left border-collapse text-xs">
                    <thead>
                        <tr class="bg-[#f3f5f8] text-slate-700 border-b border-slate-200">
                            <th class="py-3.5 px-4 font-bold text-center w-12">#</th>

                            <th class="py-3.5 px-4 font-bold whitespace-nowrap">
                                <a href="{{ $sortUrl('kode_barang') }}" class="inline-flex items-center gap-1.5 hover:text-[#0d5c9f] transition-colors group">
                                    <span>Kode</span>
                                    <svg class="w-3.5 h-3.5 shrink-0" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                        <path class="{{ $currentSort === 'kode_barang' && $currentDir === 'asc' ? 'text-slate-900' : 'text-slate-400 group-hover:text-slate-600' }}" d="M5.5 12.5V3.5M5.5 3.5L3 6M5.5 3.5L8 6"/>
                                        <path class="{{ $currentSort === 'kode_barang' && $currentDir === 'desc' ? 'text-slate-900' : 'text-slate-400 group-hover:text-slate-600' }}" d="M11 3.5v9M11 12.5L8.5 10M11 12.5L13.5 10"/>
                                    </svg>
                                </a>
                            </th>

                            <th class="py-3.5 px-4 font-bold">
                                <a href="{{ $sortUrl('nama_barang') }}" class="inline-flex items-center gap-1.5 hover:text-[#0d5c9f] transition-colors group">
                                    <span>Nama Fasilitas &amp; Kategori</span>
                                    <svg class="w-3.5 h-3.5 shrink-0" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                        <path class="{{ $currentSort === 'nama_barang' && $currentDir === 'asc' ? 'text-slate-900' : 'text-slate-400 group-hover:text-slate-600' }}" d="M5.5 12.5V3.5M5.5 3.5L3 6M5.5 3.5L8 6"/>
                                        <path class="{{ $currentSort === 'nama_barang' && $currentDir === 'desc' ? 'text-slate-900' : 'text-slate-400 group-hover:text-slate-600' }}" d="M11 3.5v9M11 12.5L8.5 10M11 12.5L13.5 10"/>
                                    </svg>
                                </a>
                            </th>

                            <th class="py-3.5 px-4 font-bold text-center whitespace-nowrap">
                                <a href="{{ $sortUrl('jumlah_total') }}" class="inline-flex items-center justify-center gap-1.5 hover:text-[#0d5c9f] transition-colors group">
                                    <span>Stok</span>
                                    <svg class="w-3.5 h-3.5 shrink-0" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                        <path class="{{ $currentSort === 'jumlah_total' && $currentDir === 'asc' ? 'text-slate-900' : 'text-slate-400 group-hover:text-slate-600' }}" d="M5.5 12.5V3.5M5.5 3.5L3 6M5.5 3.5L8 6"/>
                                        <path class="{{ $currentSort === 'jumlah_total' && $currentDir === 'desc' ? 'text-slate-900' : 'text-slate-400 group-hover:text-slate-600' }}" d="M11 3.5v9M11 12.5L8.5 10M11 12.5L13.5 10"/>
                                    </svg>
                                </a>
                            </th>

                            <th class="py-3.5 px-4 font-bold text-center whitespace-nowrap">Kondisi</th>
                            <th class="py-3.5 px-4 font-bold">Lokasi Simpan</th>
                            <th class="py-3.5 px-4 font-bold text-center whitespace-nowrap">Katalog</th>
                            <th class="py-3.5 px-4 font-bold text-center whitespace-nowrap w-[140px]">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-200/70">
                        @foreach($barangList as $b)
                            <tr class="odd:bg-white even:bg-slate-50/40 hover:bg-slate-100/60 transition-colors">
                                <td class="py-3.5 px-4 text-center font-semibold text-slate-400 whitespace-nowrap">
                                    {{ $barangList->firstItem() + $loop->index }}
                                </td>

                                <td class="py-3.5 px-4 font-mono font-bold text-slate-900 whitespace-nowrap">
                                    {{ $b->kode_barang }}
                                </td>

                                <td class="py-3.5 px-4 min-w-[190px]">
                                    <p class="font-semibold text-slate-900">{{ $b->nama_barang }}</p>
                                    <p class="text-[11px] text-slate-500 mt-0.5">{{ $b->kategori }}</p>
                                </td>

                                <td class="py-3.5 px-4 text-center whitespace-nowrap">
                                    <span class="font-bold {{ $b->jumlah_tersedia > 0 ? 'text-emerald-700' : 'text-rose-600' }}">{{ $b->jumlah_tersedia }}</span>
                                    <span class="text-slate-400">/ {{ $b->jumlah_total }}</span>
                                </td>

                                <td class="py-3.5 px-4 text-center whitespace-nowrap">
                                    <span class="inline-flex items-center px-2.5 py-1 rounded-md text-[10px] font-bold leading-none {{ $badgeKondisiSolid($b->kondisi) }}">
                                        {{ $b->kondisi }}
                                    </span>
                                </td>

                                <td class="py-3.5 px-4 text-slate-600 min-w-[160px]">
                                    {{ $b->lokasi_penyimpanan ?? '-' }}
                                </td>

                                <td class="py-3.5 px-4 text-center whitespace-nowrap">
                                    <span class="inline-flex items-center px-2.5 py-1 rounded-md text-[10px] font-bold leading-none {{ $b->dapat_dipinjam ? 'bg-emerald-600 text-white' : 'bg-slate-500 text-white' }}">
                                        {{ $b->dapat_dipinjam ? 'Aktif' : 'Nonaktif' }}
                                    </span>
                                </td>

                                <td class="py-3.5 px-4 text-center whitespace-nowrap">
                                    @if($tab === 'arsip')
                                        <form action="{{ route('petugas.peminjaman.inventaris.restore', $b->id) }}" method="POST" class="inline"
                                              data-confirm-title="Pulihkan Aset Inventaris?"
                                              data-confirm-message="Aset {{ $b->nama_barang }} akan dikembalikan ke daftar inventaris aktif."
                                              data-confirm-btn="Ya, Pulihkan"
                                              data-confirm-type="primary">
                                            @csrf
                                            <button type="submit"
                                                    class="inline-flex items-center justify-center px-3 py-1.5 rounded-lg border border-emerald-300 bg-white hover:bg-emerald-600 hover:text-white hover:border-emerald-600 text-emerald-700 font-semibold text-xs transition-colors cursor-pointer">
                                                Pulihkan
                                            </button>
                                        </form>
                                    @else
                                        <div class="inline-flex items-center justify-center gap-1.5">
                                            <button type="button"
                                                    data-barang="{{ json_encode($b) }}"
                                                    class="js-edit-inventaris inline-flex items-center justify-center px-3 py-1.5 rounded-lg border border-slate-200 bg-white hover:bg-[#0d5c9f] hover:text-white hover:border-[#0d5c9f] text-slate-700 font-semibold text-xs transition-colors cursor-pointer">
                                                Edit
                                            </button>
                                            <form action="{{ route('petugas.peminjaman.inventaris.destroy', $b->id) }}" method="POST" class="inline"
                                                  data-confirm-title="Arsipkan Aset Inventaris?"
                                                  data-confirm-message="Aset {{ $b->nama_barang }} akan dipindahkan ke arsip terhapus dan dinonaktifkan dari katalog."
                                                  data-confirm-btn="Ya, Arsipkan"
                                                  data-confirm-type="warning">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit"
                                                        class="inline-flex items-center justify-center px-3 py-1.5 rounded-lg border border-rose-200 bg-white hover:bg-rose-600 hover:text-white hover:border-rose-600 text-rose-700 font-semibold text-xs transition-colors cursor-pointer">
                                                    Arsip
                                                </button>
                                            </form>
                                        </div>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <x-pagination :paginator="$barangList" label="inventaris" />
        @else
            <div class="py-12 px-5 text-center rounded-xl border border-dashed border-slate-200 bg-slate-50/50 space-y-2">
                <p class="text-sm font-bold text-slate-700">
                    {{ $tab === 'arsip' ? 'Tidak ada inventaris di arsip' : 'Belum ada data inventaris' }}
                </p>
                <p class="text-xs text-slate-500">
                    {{ $tab === 'arsip' ? 'Aset yang diarsipkan akan tampil di tab ini dan dapat dipulihkan sewaktu-waktu.' : 'Tambahkan fasilitas atau barang inventaris baru melalui tombol di kanan atas.' }}
                </p>
            </div>
        @endif
    </div>

    <datalist id="daftar-kategori-inventaris">
        @foreach($kategoriList as $k)
            <option value="{{ $k }}"></option>
        @endforeach
    </datalist>

</div>

{{-- ========== MODAL TAMBAH BARANG INVENTARIS ========== --}}
<div id="modalTambahBarang"
     role="dialog"
     aria-modal="true"
     class="hidden fixed inset-0 z-50 overflow-y-auto bg-slate-900/50 backdrop-blur-[1px] items-center justify-center p-4">
    <div class="bg-white rounded-2xl max-w-lg w-full p-6 shadow-2xl border border-slate-200 space-y-5">
        <div class="flex items-center justify-between pb-3 border-b border-slate-100">
            <div>
                <p class="text-[10px] font-bold uppercase tracking-[0.16em] text-[#0d5c9f]">Master Inventaris</p>
                <h3 class="text-base font-bold text-slate-900 mt-0.5">Tambah Inventaris Baru</h3>
            </div>
            <button type="button" onclick="closeInventarisModal('modalTambahBarang')" class="p-1.5 rounded-lg text-slate-400 hover:text-slate-700 hover:bg-slate-100 transition-colors cursor-pointer">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
            </button>
        </div>

        <form action="{{ route('petugas.peminjaman.inventaris.store') }}" method="POST" class="space-y-4 text-xs">
            @csrf

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                <div>
                    <label class="block font-bold text-slate-800 mb-1">Kode Barang <span class="text-rose-600">*</span></label>
                    <input type="text" name="kode_barang" required placeholder="Contoh: INV-TND-005"
                           class="w-full px-3 py-2 bg-white rounded-xl border border-slate-300 focus:outline-none focus:ring-2 focus:ring-[#0d5c9f]/15 focus:border-[#0d5c9f] font-mono">
                </div>
                <div>
                    <label class="block font-bold text-slate-800 mb-1">Kategori <span class="text-rose-600">*</span></label>
                    <input type="text" name="kategori" list="daftar-kategori-inventaris" required placeholder="Tenda / Mebel / Audio..."
                           class="w-full px-3 py-2 bg-white rounded-xl border border-slate-300 focus:outline-none focus:ring-2 focus:ring-[#0d5c9f]/15 focus:border-[#0d5c9f]">
                </div>
            </div>

            <div>
                <label class="block font-bold text-slate-800 mb-1">Nama Fasilitas / Barang <span class="text-rose-600">*</span></label>
                <input type="text" name="nama_barang" required placeholder="Contoh: Tenda Sarnafil 3x3 Meter"
                       class="w-full px-3 py-2 bg-white rounded-xl border border-slate-300 focus:outline-none focus:ring-2 focus:ring-[#0d5c9f]/15 focus:border-[#0d5c9f]">
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                <div>
                    <label class="block font-bold text-slate-800 mb-1">Jumlah Total Unit <span class="text-rose-600">*</span></label>
                    <input type="number" name="jumlah_total" min="1" value="1" required
                           class="w-full px-3 py-2 bg-white rounded-xl border border-slate-300 focus:outline-none focus:ring-2 focus:ring-[#0d5c9f]/15 focus:border-[#0d5c9f]">
                </div>
                <div>
                    <label class="block font-bold text-slate-800 mb-1">Kondisi Fisik <span class="text-rose-600">*</span></label>
                    <select name="kondisi" required class="w-full px-3 py-2 bg-white rounded-xl border border-slate-300 focus:outline-none focus:ring-2 focus:ring-[#0d5c9f]/15 focus:border-[#0d5c9f]">
                        <option value="Baik">Baik</option>
                        <option value="Rusak Ringan">Rusak Ringan</option>
                        <option value="Rusak Berat">Rusak Berat</option>
                    </select>
                </div>
            </div>

            <div>
                <label class="block font-bold text-slate-800 mb-1">Lokasi Penyimpanan <span class="text-rose-600">*</span></label>
                <input type="text" name="lokasi_penyimpanan" required placeholder="Contoh: Gudang Bawah Aula Kelurahan"
                       class="w-full px-3 py-2 bg-white rounded-xl border border-slate-300 focus:outline-none focus:ring-2 focus:ring-[#0d5c9f]/15 focus:border-[#0d5c9f]">
            </div>

            <div>
                <label class="block font-bold text-slate-800 mb-1">Deskripsi &amp; Kelengkapan</label>
                <textarea name="deskripsi" rows="2" placeholder="Keterangan dimensi atau kelengkapan aksesoris..."
                          class="w-full px-3 py-2 bg-white rounded-xl border border-slate-300 focus:outline-none focus:ring-2 focus:ring-[#0d5c9f]/15 focus:border-[#0d5c9f]"></textarea>
            </div>

            <label class="flex items-center gap-2 pt-1 cursor-pointer">
                <input type="checkbox" name="dapat_dipinjam" value="1" checked class="rounded accent-[#0d5c9f] w-4 h-4">
                <span class="font-semibold text-slate-700">Aktifkan untuk dapat dipinjam warga di katalog</span>
            </label>

            <div class="flex items-center justify-end gap-2 pt-3 border-t border-slate-100">
                <button type="button" onclick="closeInventarisModal('modalTambahBarang')"
                        class="px-4 py-2 rounded-lg border border-slate-300 bg-white text-slate-700 font-semibold hover:bg-slate-50 transition-colors cursor-pointer">
                    Batal
                </button>
                <button type="submit"
                        class="px-5 py-2 rounded-lg bg-[#0d5c9f] hover:bg-[#0b4f8a] text-white font-bold transition-colors cursor-pointer">
                    Simpan
                </button>
            </div>
        </form>
    </div>
</div>

{{-- ========== MODAL EDIT BARANG INVENTARIS ========== --}}
<div id="modalEditBarang"
     role="dialog"
     aria-modal="true"
     class="hidden fixed inset-0 z-50 overflow-y-auto bg-slate-900/50 backdrop-blur-[1px] items-center justify-center p-4">
    <div class="bg-white rounded-2xl max-w-lg w-full p-6 shadow-2xl border border-slate-200 space-y-5">
        <div class="flex items-center justify-between pb-3 border-b border-slate-100">
            <div>
                <p class="text-[10px] font-bold uppercase tracking-[0.16em] text-[#0d5c9f]">Master Inventaris</p>
                <h3 class="text-base font-bold text-slate-900 mt-0.5">Edit Data Inventaris</h3>
            </div>
            <button type="button" onclick="closeInventarisModal('modalEditBarang')" class="p-1.5 rounded-lg text-slate-400 hover:text-slate-700 hover:bg-slate-100 transition-colors cursor-pointer">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
            </button>
        </div>

        <form id="formEditBarang" method="POST" class="space-y-4 text-xs">
            @csrf
            @method('PUT')

            <div>
                <label class="block font-bold text-slate-800 mb-1">Nama Fasilitas / Barang <span class="text-rose-600">*</span></label>
                <input type="text" id="edit_nama_barang" name="nama_barang" required
                       class="w-full px-3 py-2 bg-white rounded-xl border border-slate-300 focus:outline-none focus:ring-2 focus:ring-[#0d5c9f]/15 focus:border-[#0d5c9f]">
            </div>

            <div>
                <label class="block font-bold text-slate-800 mb-1">Kategori <span class="text-rose-600">*</span></label>
                <input type="text" id="edit_kategori" name="kategori" list="daftar-kategori-inventaris" required
                       class="w-full px-3 py-2 bg-white rounded-xl border border-slate-300 focus:outline-none focus:ring-2 focus:ring-[#0d5c9f]/15 focus:border-[#0d5c9f]">
            </div>

            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block font-bold text-slate-800 mb-1">Jumlah Total <span class="text-rose-600">*</span></label>
                    <input type="number" id="edit_jumlah_total" name="jumlah_total" min="1" required
                           class="w-full px-3 py-2 bg-white rounded-xl border border-slate-300 focus:outline-none focus:ring-2 focus:ring-[#0d5c9f]/15 focus:border-[#0d5c9f]">
                </div>
                <div>
                    <label class="block font-bold text-slate-800 mb-1">Jumlah Tersedia <span class="text-rose-600">*</span></label>
                    <input type="number" id="edit_jumlah_tersedia" name="jumlah_tersedia" min="0" required
                           class="w-full px-3 py-2 bg-white rounded-xl border border-slate-300 focus:outline-none focus:ring-2 focus:ring-[#0d5c9f]/15 focus:border-[#0d5c9f]">
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                <div>
                    <label class="block font-bold text-slate-800 mb-1">Kondisi Fisik <span class="text-rose-600">*</span></label>
                    <select id="edit_kondisi" name="kondisi" required class="w-full px-3 py-2 bg-white rounded-xl border border-slate-300 focus:outline-none focus:ring-2 focus:ring-[#0d5c9f]/15 focus:border-[#0d5c9f]">
                        <option value="Baik">Baik</option>
                        <option value="Rusak Ringan">Rusak Ringan</option>
                        <option value="Rusak Berat">Rusak Berat</option>
                    </select>
                </div>
                <div>
                    <label class="block font-bold text-slate-800 mb-1">Lokasi Penyimpanan <span class="text-rose-600">*</span></label>
                    <input type="text" id="edit_lokasi_penyimpanan" name="lokasi_penyimpanan" required
                           class="w-full px-3 py-2 bg-white rounded-xl border border-slate-300 focus:outline-none focus:ring-2 focus:ring-[#0d5c9f]/15 focus:border-[#0d5c9f]">
                </div>
            </div>

            <div>
                <label class="block font-bold text-slate-800 mb-1">Deskripsi</label>
                <textarea id="edit_deskripsi" name="deskripsi" rows="2"
                          class="w-full px-3 py-2 bg-white rounded-xl border border-slate-300 focus:outline-none focus:ring-2 focus:ring-[#0d5c9f]/15 focus:border-[#0d5c9f]"></textarea>
            </div>

            <label class="flex items-center gap-2 pt-1 cursor-pointer">
                <input type="checkbox" id="edit_dapat_dipinjam" name="dapat_dipinjam" value="1" class="rounded accent-[#0d5c9f] w-4 h-4">
                <span class="font-semibold text-slate-700">Dapat dipinjam warga di katalog</span>
            </label>

            <div class="flex items-center justify-end gap-2 pt-3 border-t border-slate-100">
                <button type="button" onclick="closeInventarisModal('modalEditBarang')"
                        class="px-4 py-2 rounded-lg border border-slate-300 bg-white text-slate-700 font-semibold hover:bg-slate-50 transition-colors cursor-pointer">
                    Batal
                </button>
                <button type="submit"
                        class="px-5 py-2 rounded-lg bg-[#0d5c9f] hover:bg-[#0b4f8a] text-white font-bold transition-colors cursor-pointer">
                    Simpan
                </button>
            </div>
        </form>
    </div>
</div>

<script>
    function openInventarisModal(id) {
        const el = document.getElementById(id);
        if (!el) return;
        el.classList.remove('hidden');
        el.classList.add('flex');
    }

    function closeInventarisModal(id) {
        const el = document.getElementById(id);
        if (!el) return;
        el.classList.add('hidden');
        el.classList.remove('flex');
    }

    function bukaModalEdit(barang) {
        const form = document.getElementById('formEditBarang');
        form.action = '/petugas/inventaris/' + barang.id;

        document.getElementById('edit_nama_barang').value = barang.nama_barang || '';
        document.getElementById('edit_kategori').value = barang.kategori || '';
        document.getElementById('edit_jumlah_total').value = barang.jumlah_total || 1;
        document.getElementById('edit_jumlah_tersedia').value = barang.jumlah_tersedia || 0;
        document.getElementById('edit_kondisi').value = barang.kondisi || 'Baik';
        document.getElementById('edit_lokasi_penyimpanan').value = barang.lokasi_penyimpanan || '';
        document.getElementById('edit_deskripsi').value = barang.deskripsi || '';
        document.getElementById('edit_dapat_dipinjam').checked = !!barang.dapat_dipinjam;

        openInventarisModal('modalEditBarang');
    }

    document.addEventListener('DOMContentLoaded', function () {
        document.querySelectorAll('.js-edit-inventaris').forEach(function (btn) {
            btn.addEventListener('click', function () {
                try {
                    const barang = JSON.parse(this.getAttribute('data-barang') || '{}');
                    bukaModalEdit(barang);
                } catch (e) {}
            });
        });
        ['modalTambahBarang', 'modalEditBarang'].forEach(function (id) {
            const modal = document.getElementById(id);
            modal?.addEventListener('click', function (e) {
                if (e.target === modal) closeInventarisModal(id);
            });
        });

        document.addEventListener('keydown', function (e) {
            if (e.key === 'Escape') {
                closeInventarisModal('modalTambahBarang');
                closeInventarisModal('modalEditBarang');
            }
        });
    });
</script>
@endsection
