@extends('layouts.petugas', ['title' => 'Master Sarana & Inventaris Kelurahan'])

@section('content')
<div class="max-w-7xl mx-auto space-y-6">

    {{-- Header & Action Button --}}
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div>
            <nav class="flex items-center gap-2 text-xs text-slate-400 mb-1">
                <a href="{{ route('petugas.dashboard') }}" class="hover:text-teal-700 transition">Dashboard</a>
                <span>/</span>
                <a href="{{ route('petugas.peminjaman.index') }}" class="hover:text-teal-700 transition">Peminjaman Inventaris</a>
                <span>/</span>
                <span class="text-slate-700 font-semibold">Master Barang</span>
            </nav>
            <h1 class="text-xl sm:text-2xl font-extrabold text-[#0a2647] tracking-tight">
                Master Sarana & Prasarana Kelurahan
            </h1>
            <p class="text-xs text-slate-500 mt-0.5">
                Kelola daftar aset barang inventaris, jumlah stok gudang, dan ketersediaan peminjaman untuk warga.
            </p>
        </div>

        <div class="flex items-center gap-2.5">
            <a href="{{ route('petugas.peminjaman.index') }}"
               class="inline-flex items-center gap-1.5 px-3.5 py-2.5 rounded-xl border border-slate-200 bg-white hover:bg-slate-50 text-slate-700 font-bold text-xs shadow-2xs transition">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
                <span>Ke Antrean Peminjaman</span>
            </a>

            <button onclick="document.getElementById('modalTambahBarang').classList.remove('hidden')"
                    class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-teal-700 hover:bg-teal-800 text-white font-bold text-xs shadow-sm transition">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                <span>Tambah Barang Baru</span>
            </button>
        </div>
    </div>

    @include('components.alert')

    {{-- Tabs Aktif vs Arsip (Soft Delete) --}}
    <div class="flex items-center gap-2 border-b border-slate-200">
        <a href="{{ route('petugas.peminjaman.inventaris', ['tab' => 'aktif']) }}"
           class="px-4 py-2.5 text-xs font-extrabold border-b-2 transition flex items-center gap-2 {{ $tab !== 'arsip' ? 'border-teal-600 text-teal-800' : 'border-transparent text-slate-500 hover:text-slate-800' }}">
            <span>📦 Aset & Fasilitas Aktif</span>
            <span class="px-2 py-0.5 rounded-full text-[10px] {{ $tab !== 'arsip' ? 'bg-teal-100 text-teal-800' : 'bg-slate-100 text-slate-600' }}">
                {{ $countAktif }}
            </span>
        </a>
        <a href="{{ route('petugas.peminjaman.inventaris', ['tab' => 'arsip']) }}"
           class="px-4 py-2.5 text-xs font-extrabold border-b-2 transition flex items-center gap-2 {{ $tab === 'arsip' ? 'border-amber-600 text-amber-800' : 'border-transparent text-slate-500 hover:text-slate-800' }}">
            <span>🗄️ Arsip Terhapus (Soft Delete)</span>
            <span class="px-2 py-0.5 rounded-full text-[10px] {{ $tab === 'arsip' ? 'bg-amber-100 text-amber-800' : 'bg-slate-100 text-slate-600' }}">
                {{ $countArsip }}
            </span>
        </a>
    </div>

    {{-- Filter Bar --}}
    <div class="bg-white rounded-2xl border border-slate-200/80 p-4 shadow-xs space-y-3">
        <form method="GET" action="{{ route('petugas.peminjaman.inventaris') }}" class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
            <input type="hidden" name="tab" value="{{ $tab }}">
            <div class="flex flex-wrap items-center gap-2">
                <select name="kategori" onchange="this.form.submit()"
                        class="text-xs px-3 py-2 rounded-xl border border-slate-200 focus:outline-none focus:ring-2 focus:ring-teal-600/30 focus:border-teal-600 bg-white font-medium text-slate-700">
                    <option value="">Semua Kategori</option>
                    @foreach($kategoriList as $k)
                        <option value="{{ $k }}" {{ $kategori === $k ? 'selected' : '' }}>{{ $k }}</option>
                    @endforeach
                </select>

                <select name="kondisi" onchange="this.form.submit()"
                        class="text-xs px-3 py-2 rounded-xl border border-slate-200 focus:outline-none focus:ring-2 focus:ring-teal-600/30 focus:border-teal-600 bg-white font-medium text-slate-700">
                    <option value="">Semua Kondisi</option>
                    <option value="Baik" {{ $kondisi === 'Baik' ? 'selected' : '' }}>Baik</option>
                    <option value="Rusak Ringan" {{ $kondisi === 'Rusak Ringan' ? 'selected' : '' }}>Rusak Ringan</option>
                    <option value="Rusak Berat" {{ $kondisi === 'Rusak Berat' ? 'selected' : '' }}>Rusak Berat</option>
                </select>
            </div>

            <div class="flex items-center gap-2">
                <div class="relative w-full sm:w-64">
                    <input type="text" name="q" value="{{ $search }}"
                           placeholder="Cari kode / nama barang..."
                           class="w-full text-xs pl-8 pr-3 py-2 rounded-xl border border-slate-200 focus:outline-none focus:ring-2 focus:ring-teal-600/30 focus:border-teal-600">
                    <svg class="w-4 h-4 text-slate-400 absolute left-2.5 top-2.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                </div>
                @if($search || $kategori || $kondisi)
                    <a href="{{ route('petugas.peminjaman.inventaris') }}" class="text-xs text-rose-600 hover:underline shrink-0">Reset</a>
                @endif
            </div>
        </form>
    </div>

    {{-- Tabel Master Barang Inventaris --}}
    <div class="bg-white rounded-3xl border border-slate-200/80 shadow-xs overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs border-collapse">
                <thead>
                    <tr class="bg-slate-50/80 text-slate-400 uppercase tracking-wider text-[10px] border-b border-slate-200/80">
                        <th class="py-3 px-4 font-bold">Kode Barang</th>
                        <th class="py-3 px-4 font-bold">Nama Fasilitas & Kategori</th>
                        <th class="py-3 px-4 font-bold text-center">Total Unit</th>
                        <th class="py-3 px-4 font-bold text-center">Tersedia</th>
                        <th class="py-3 px-4 font-bold">Kondisi Fisik</th>
                        <th class="py-3 px-4 font-bold">Lokasi Simpan</th>
                        <th class="py-3 px-4 font-bold text-center">Status Pinjam</th>
                        <th class="py-3 px-4 font-bold text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($barangList as $b)
                        <tr class="hover:bg-slate-50 transition">
                            <td class="py-3.5 px-4 font-mono font-bold text-[#0a2647]">
                                {{ $b->kode_barang }}
                            </td>
                            <td class="py-3.5 px-4">
                                <div class="font-bold text-slate-900">{{ $b->nama_barang }}</div>
                                <span class="text-[10px] text-slate-400">{{ $b->kategori }}</span>
                            </td>
                            <td class="py-3.5 px-4 text-center font-bold text-slate-800">
                                {{ $b->jumlah_total }}
                            </td>
                            <td class="py-3.5 px-4 text-center">
                                <span class="font-extrabold text-xs {{ $b->jumlah_tersedia > 0 ? 'text-emerald-700' : 'text-rose-600' }}">
                                    {{ $b->jumlah_tersedia }}
                                </span>
                            </td>
                            <td class="py-3.5 px-4">
                                <span class="px-2 py-0.5 rounded-md text-[10px] font-bold border {{ $b->kondisi_badge }}">
                                    {{ $b->kondisi }}
                                </span>
                            </td>
                            <td class="py-3.5 px-4 text-slate-600">
                                {{ $b->lokasi_penyimpanan ?? '-' }}
                            </td>
                            <td class="py-3.5 px-4 text-center">
                                @if($b->dapat_dipinjam)
                                    <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-200">
                                        Aktif
                                    </span>
                                @else
                                    <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-bold bg-slate-100 text-slate-500 border border-slate-200">
                                        Nonaktif
                                    </span>
                                @endif
                            </td>
                            <td class="py-3.5 px-4 text-center">
                                @if($tab === 'arsip')
                                    <form action="{{ route('petugas.peminjaman.inventaris.restore', $b->id) }}" method="POST" class="inline"
                                          data-confirm-title="Pulihkan Aset Fasilitas?"
                                          data-confirm-message="Aset {{ $b->nama_barang }} akan dikembalikan ke daftar inventaris aktif dan dapat dipinjam kembali oleh warga."
                                          data-confirm-btn="Ya, Pulihkan Aset"
                                          data-confirm-type="primary">
                                        @csrf
                                        <button type="submit"
                                                class="inline-flex items-center gap-1 px-3 py-1.5 rounded-xl border border-emerald-200 bg-emerald-50 hover:bg-emerald-100 text-emerald-800 font-bold text-xs shadow-2xs transition">
                                            <svg class="w-3.5 h-3.5 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/></svg>
                                            <span>Pulihkan</span>
                                        </button>
                                    </form>
                                @else
                                    <div class="flex items-center justify-center gap-1.5">
                                        <button onclick="bukaModalEdit({{ json_encode($b) }})"
                                                class="inline-flex items-center gap-1 px-2.5 py-1.5 rounded-xl border border-slate-200 bg-white hover:bg-slate-50 text-slate-700 font-bold text-xs shadow-2xs transition">
                                            <svg class="w-3.5 h-3.5 text-teal-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                                            <span>Edit</span>
                                        </button>
                                        <form action="{{ route('petugas.peminjaman.inventaris.destroy', $b->id) }}" method="POST" class="inline"
                                              data-confirm-title="Arsipkan Aset Inventaris?"
                                              data-confirm-message="Aset {{ $b->nama_barang }} akan dipindahkan ke tab arsip dan dinonaktifkan dari katalog peminjaman. Riwayat peminjaman sebelumnya tetap tersimpan."
                                              data-confirm-btn="Ya, Arsipkan Aset"
                                              data-confirm-type="warning">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                    class="inline-flex items-center gap-1 px-2.5 py-1.5 rounded-xl border border-rose-200 bg-white hover:bg-rose-50 text-rose-700 font-bold text-xs shadow-2xs transition"
                                                    title="Arsipkan / Soft Delete">
                                                <svg class="w-3.5 h-3.5 text-rose-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                                <span>Arsip</span>
                                            </button>
                                        </form>
                                    </div>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="py-12 text-center text-slate-400">
                                Belum ada data barang inventaris yang terdaftar.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($barangList->hasPages())
            <div class="p-4 border-t border-slate-100">
                {{ $barangList->links() }}
            </div>
        @endif
    </div>

    {{-- MODAL TAMBAH BARANG INVENTARIS --}}
    <div id="modalTambahBarang" class="hidden fixed inset-0 z-50 overflow-y-auto bg-slate-900/60 backdrop-blur-xs flex items-center justify-center p-4">
        <div class="bg-white rounded-3xl max-w-lg w-full p-6 shadow-2xl border border-slate-200 space-y-5 animate-in fade-in duration-200">
            <div class="flex items-center justify-between pb-3 border-b border-slate-100">
                <h3 class="text-base font-extrabold text-[#0a2647]">Tambah Barang Inventaris Baru</h3>
                <button type="button" onclick="document.getElementById('modalTambahBarang').classList.add('hidden')" class="text-slate-400 hover:text-slate-600">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>

            <form action="{{ route('petugas.peminjaman.inventaris.store') }}" method="POST" class="space-y-4 text-xs">
                @csrf

                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block font-bold text-slate-700 mb-1">Kode Barang <span class="text-rose-500">*</span></label>
                        <input type="text" name="kode_barang" required placeholder="Contoh: INV-TND-005"
                               class="w-full px-3 py-2 rounded-xl border border-slate-200 focus:outline-none focus:ring-2 focus:ring-teal-600/30 focus:border-teal-600 font-mono">
                    </div>
                    <div>
                        <label class="block font-bold text-slate-700 mb-1">Kategori <span class="text-rose-500">*</span></label>
                        <input type="text" name="kategori" required placeholder="Tenda / Mebel / Audio..."
                               class="w-full px-3 py-2 rounded-xl border border-slate-200 focus:outline-none focus:ring-2 focus:ring-teal-600/30 focus:border-teal-600">
                    </div>
                </div>

                <div>
                    <label class="block font-bold text-slate-700 mb-1">Nama Fasilitas / Barang <span class="text-rose-500">*</span></label>
                    <input type="text" name="nama_barang" required placeholder="Contoh: Tenda Sarnafil 3x3 Meter"
                           class="w-full px-3 py-2 rounded-xl border border-slate-200 focus:outline-none focus:ring-2 focus:ring-teal-600/30 focus:border-teal-600">
                </div>

                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block font-bold text-slate-700 mb-1">Jumlah Total Unit <span class="text-rose-500">*</span></label>
                        <input type="number" name="jumlah_total" min="1" value="1" required
                               class="w-full px-3 py-2 rounded-xl border border-slate-200 focus:outline-none focus:ring-2 focus:ring-teal-600/30 focus:border-teal-600">
                    </div>
                    <div>
                        <label class="block font-bold text-slate-700 mb-1">Kondisi Fisik <span class="text-rose-500">*</span></label>
                        <select name="kondisi" required class="w-full px-3 py-2 rounded-xl border border-slate-200 bg-white focus:outline-none focus:ring-2 focus:ring-teal-600/30 focus:border-teal-600">
                            <option value="Baik">Baik</option>
                            <option value="Rusak Ringan">Rusak Ringan</option>
                            <option value="Rusak Berat">Rusak Berat</option>
                        </select>
                    </div>
                </div>

                <div>
                    <label class="block font-bold text-slate-700 mb-1">Lokasi Penyimpanan <span class="text-rose-500">*</span></label>
                    <input type="text" name="lokasi_penyimpanan" required placeholder="Contoh: Gudang Bawah Aula Kelurahan"
                           class="w-full px-3 py-2 rounded-xl border border-slate-200 focus:outline-none focus:ring-2 focus:ring-teal-600/30 focus:border-teal-600">
                </div>

                <div>
                    <label class="block font-bold text-slate-700 mb-1">Deskripsi & Kelengkapan</label>
                    <textarea name="deskripsi" rows="2" placeholder="Keterangan dimensi, aksesoris yang disertakan..."
                              class="w-full px-3 py-2 rounded-xl border border-slate-200 focus:outline-none focus:ring-2 focus:ring-teal-600/30 focus:border-teal-600"></textarea>
                </div>

                <label class="flex items-center gap-2 pt-1 cursor-pointer">
                    <input type="checkbox" name="dapat_dipinjam" value="1" checked class="rounded text-teal-600 focus:ring-teal-500">
                    <span class="font-bold text-slate-700">Aktifkan untuk dapat dipinjam warga di katalog</span>
                </label>

                <div class="flex items-center justify-end gap-2 pt-3 border-t border-slate-100">
                    <button type="button" onclick="document.getElementById('modalTambahBarang').classList.add('hidden')"
                            class="px-4 py-2 rounded-xl border border-slate-200 text-slate-600 font-bold hover:bg-slate-50 transition">
                        Batal
                    </button>
                    <button type="submit"
                            class="px-5 py-2 rounded-xl bg-teal-700 hover:bg-teal-800 text-white font-bold transition">
                        Simpan Barang
                    </button>
                </div>
            </form>
        </div>
    </div>

    {{-- MODAL EDIT BARANG INVENTARIS --}}
    <div id="modalEditBarang" class="hidden fixed inset-0 z-50 overflow-y-auto bg-slate-900/60 backdrop-blur-xs flex items-center justify-center p-4">
        <div class="bg-white rounded-3xl max-w-lg w-full p-6 shadow-2xl border border-slate-200 space-y-5 animate-in fade-in duration-200">
            <div class="flex items-center justify-between pb-3 border-b border-slate-100">
                <h3 class="text-base font-extrabold text-[#0a2647]">Edit Barang Inventaris</h3>
                <button type="button" onclick="document.getElementById('modalEditBarang').classList.add('hidden')" class="text-slate-400 hover:text-slate-600">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>

            <form id="formEditBarang" method="POST" class="space-y-4 text-xs">
                @csrf
                @method('PUT')

                <div>
                    <label class="block font-bold text-slate-700 mb-1">Nama Fasilitas / Barang <span class="text-rose-500">*</span></label>
                    <input type="text" id="edit_nama_barang" name="nama_barang" required
                           class="w-full px-3 py-2 rounded-xl border border-slate-200 focus:outline-none focus:ring-2 focus:ring-teal-600/30 focus:border-teal-600">
                </div>

                <div>
                    <label class="block font-bold text-slate-700 mb-1">Kategori <span class="text-rose-500">*</span></label>
                    <input type="text" id="edit_kategori" name="kategori" required
                           class="w-full px-3 py-2 rounded-xl border border-slate-200 focus:outline-none focus:ring-2 focus:ring-teal-600/30 focus:border-teal-600">
                </div>

                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block font-bold text-slate-700 mb-1">Jumlah Total <span class="text-rose-500">*</span></label>
                        <input type="number" id="edit_jumlah_total" name="jumlah_total" min="1" required
                               class="w-full px-3 py-2 rounded-xl border border-slate-200 focus:outline-none focus:ring-2 focus:ring-teal-600/30 focus:border-teal-600">
                    </div>
                    <div>
                        <label class="block font-bold text-slate-700 mb-1">Jumlah Tersedia <span class="text-rose-500">*</span></label>
                        <input type="number" id="edit_jumlah_tersedia" name="jumlah_tersedia" min="0" required
                               class="w-full px-3 py-2 rounded-xl border border-slate-200 focus:outline-none focus:ring-2 focus:ring-teal-600/30 focus:border-teal-600">
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block font-bold text-slate-700 mb-1">Kondisi Fisik <span class="text-rose-500">*</span></label>
                        <select id="edit_kondisi" name="kondisi" required class="w-full px-3 py-2 rounded-xl border border-slate-200 bg-white focus:outline-none focus:ring-2 focus:ring-teal-600/30 focus:border-teal-600">
                            <option value="Baik">Baik</option>
                            <option value="Rusak Ringan">Rusak Ringan</option>
                            <option value="Rusak Berat">Rusak Berat</option>
                        </select>
                    </div>
                    <div>
                        <label class="block font-bold text-slate-700 mb-1">Lokasi Penyimpanan <span class="text-rose-500">*</span></label>
                        <input type="text" id="edit_lokasi_penyimpanan" name="lokasi_penyimpanan" required
                               class="w-full px-3 py-2 rounded-xl border border-slate-200 focus:outline-none focus:ring-2 focus:ring-teal-600/30 focus:border-teal-600">
                    </div>
                </div>

                <div>
                    <label class="block font-bold text-slate-700 mb-1">Deskripsi</label>
                    <textarea id="edit_deskripsi" name="deskripsi" rows="2"
                              class="w-full px-3 py-2 rounded-xl border border-slate-200 focus:outline-none focus:ring-2 focus:ring-teal-600/30 focus:border-teal-600"></textarea>
                </div>

                <label class="flex items-center gap-2 pt-1 cursor-pointer">
                    <input type="checkbox" id="edit_dapat_dipinjam" name="dapat_dipinjam" value="1" class="rounded text-teal-600 focus:ring-teal-500">
                    <span class="font-bold text-slate-700">Dapat dipinjam warga</span>
                </label>

                <div class="flex items-center justify-end gap-2 pt-3 border-t border-slate-100">
                    <button type="button" onclick="document.getElementById('modalEditBarang').classList.add('hidden')"
                            class="px-4 py-2 rounded-xl border border-slate-200 text-slate-600 font-bold hover:bg-slate-50 transition">
                        Batal
                    </button>
                    <button type="submit"
                            class="px-5 py-2 rounded-xl bg-teal-700 hover:bg-teal-800 text-white font-bold transition">
                        Simpan Perubahan
                    </button>
                </div>
            </form>
        </div>
    </div>

</div>

<script>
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

        document.getElementById('modalEditBarang').classList.remove('hidden');
    }
</script>
@endsection
