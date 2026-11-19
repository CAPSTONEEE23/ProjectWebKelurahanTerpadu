@extends('layouts.admin', ['title' => 'Master Kategori, Dokumen, & RBAC'])

@section('content')
<div class="max-w-7xl mx-auto space-y-6">

    {{-- Header --}}
    <div>
        <span class="text-[11px] font-bold uppercase tracking-wider text-teal-700">Tata Kelola Master Data & Konfigurasi Hak Akses (m_* & c_*)</span>
        <h1 class="text-xl sm:text-2xl font-extrabold text-slate-900 tracking-tight mt-0.5">
            Master Kategori Referensi, Kamus Dokumen, & Matriks RBAC
        </h1>
        <p class="text-xs text-slate-500 mt-1">
            Pusat pengaturan tabel referensi master (`m_kategori_*`, `m_jenis_dokumen`) serta matriks otorisasi hak akses peran (`c_hak_akses` & `c_role_hak_akses`).
        </p>
    </div>

    @include('components.alert')

    {{-- Navigation Tabs --}}
    <div class="bg-white rounded-2xl border border-slate-200/90 p-2 shadow-2xs flex flex-wrap items-center gap-1.5 text-xs font-bold">
        <a href="{{ route('admin.referensi.index', ['tab' => 'pengaduan']) }}"
           class="px-4 py-2.5 rounded-xl transition flex items-center gap-2 {{ $tab === 'pengaduan' ? 'bg-teal-600 text-white shadow-xs' : 'text-slate-600 hover:bg-slate-100' }}">
            <span>📢 Kategori Pengaduan</span>
            <span class="px-1.5 py-0.5 rounded-full text-[10px] {{ $tab === 'pengaduan' ? 'bg-teal-800 text-teal-100' : 'bg-slate-200 text-slate-700' }}">{{ $kategoriPengaduan->count() }}</span>
        </a>
        <a href="{{ route('admin.referensi.index', ['tab' => 'inventaris']) }}"
           class="px-4 py-2.5 rounded-xl transition flex items-center gap-2 {{ $tab === 'inventaris' ? 'bg-teal-600 text-white shadow-xs' : 'text-slate-600 hover:bg-slate-100' }}">
            <span>📦 Kategori Inventaris</span>
            <span class="px-1.5 py-0.5 rounded-full text-[10px] {{ $tab === 'inventaris' ? 'bg-teal-800 text-teal-100' : 'bg-slate-200 text-slate-700' }}">{{ $kategoriInventaris->count() }}</span>
        </a>
        <a href="{{ route('admin.referensi.index', ['tab' => 'kegiatan']) }}"
           class="px-4 py-2.5 rounded-xl transition flex items-center gap-2 {{ $tab === 'kegiatan' ? 'bg-teal-600 text-white shadow-xs' : 'text-slate-600 hover:bg-slate-100' }}">
            <span>📅 Kategori Kegiatan</span>
            <span class="px-1.5 py-0.5 rounded-full text-[10px] {{ $tab === 'kegiatan' ? 'bg-teal-800 text-teal-100' : 'bg-slate-200 text-slate-700' }}">{{ $kategoriKegiatan->count() }}</span>
        </a>
        <a href="{{ route('admin.referensi.index', ['tab' => 'berita']) }}"
           class="px-4 py-2.5 rounded-xl transition flex items-center gap-2 {{ $tab === 'berita' ? 'bg-teal-600 text-white shadow-xs' : 'text-slate-600 hover:bg-slate-100' }}">
            <span>📰 Kategori Berita</span>
            <span class="px-1.5 py-0.5 rounded-full text-[10px] {{ $tab === 'berita' ? 'bg-teal-800 text-teal-100' : 'bg-slate-200 text-slate-700' }}">{{ $kategoriBerita->count() }}</span>
        </a>
        <a href="{{ route('admin.referensi.index', ['tab' => 'dokumen']) }}"
           class="px-4 py-2.5 rounded-xl transition flex items-center gap-2 {{ $tab === 'dokumen' ? 'bg-teal-600 text-white shadow-xs' : 'text-slate-600 hover:bg-slate-100' }}">
            <span>🗂️ Kamus Jenis Dokumen</span>
            <span class="px-1.5 py-0.5 rounded-full text-[10px] {{ $tab === 'dokumen' ? 'bg-teal-800 text-teal-100' : 'bg-slate-200 text-slate-700' }}">{{ $jenisDokumen->count() }}</span>
        </a>
        <a href="{{ route('admin.referensi.index', ['tab' => 'rbac']) }}"
           class="px-4 py-2.5 rounded-xl transition flex items-center gap-2 {{ $tab === 'rbac' ? 'bg-slate-900 text-white shadow-xs' : 'text-slate-600 hover:bg-slate-100' }}">
            <span>🛡️ Matriks Hak Akses (RBAC)</span>
            <span class="px-1.5 py-0.5 rounded-full text-[10px] {{ $tab === 'rbac' ? 'bg-teal-500 text-slate-950' : 'bg-slate-200 text-slate-700' }}">{{ $hakAksesList->count() }}</span>
        </a>
    </div>

    {{-- ================= TAB 1: KATEGORI PENGADUAN ================= --}}
    @if($tab === 'pengaduan')
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
            <div class="lg:col-span-4 bg-white rounded-2xl border border-slate-200/90 p-5 shadow-2xs space-y-4">
                <div>
                    <h2 class="text-sm font-extrabold text-slate-900">Tambah Kategori Pengaduan</h2>
                    <p class="text-[11px] text-slate-400 font-mono">Tabel: m_kategori_pengaduan</p>
                </div>
                <form action="{{ route('admin.referensi.pengaduan.store') }}" method="POST" class="space-y-3 text-xs">
                    @csrf
                    <div>
                        <label class="block font-bold text-slate-700 mb-1">Kode Kategori <span class="text-rose-500">*</span></label>
                        <input type="text" name="kode_kategori" placeholder="Misal: KAT-INFRA" required
                               class="w-full px-3 py-2 rounded-xl border border-slate-300 font-mono uppercase">
                    </div>
                    <div>
                        <label class="block font-bold text-slate-700 mb-1">Nama Kategori <span class="text-rose-500">*</span></label>
                        <input type="text" name="nama_kategori" placeholder="Misal: Infrastruktur & Jalan" required
                               class="w-full px-3 py-2 rounded-xl border border-slate-300">
                    </div>
                    <div>
                        <label class="block font-bold text-slate-700 mb-1">Target SLA Tindak Lanjut (Hari) <span class="text-rose-500">*</span></label>
                        <input type="number" name="estimasi_tl_hari" value="3" min="1" max="30" required
                               class="w-full px-3 py-2 rounded-xl border border-slate-300">
                    </div>
                    <div>
                        <label class="block font-bold text-slate-700 mb-1">Deskripsi</label>
                        <textarea name="deskripsi" rows="2" placeholder="Penjelasan singkat lingkup laporan..."
                                  class="w-full px-3 py-2 rounded-xl border border-slate-300"></textarea>
                    </div>
                    <label class="inline-flex items-center gap-2">
                        <input type="checkbox" name="is_aktif" value="1" checked class="rounded text-teal-600">
                        <span class="font-semibold text-slate-700">Status Aktif</span>
                    </label>
                    <button type="submit" class="w-full py-2.5 rounded-xl bg-teal-600 hover:bg-teal-700 text-white font-bold shadow-xs transition cursor-pointer">
                        + Simpan Kategori Pengaduan
                    </button>
                </form>
            </div>

            <div class="lg:col-span-8 bg-white rounded-2xl border border-slate-200/90 shadow-2xs overflow-hidden">
                <div class="px-5 py-4 border-b border-slate-100 flex items-center justify-between">
                    <h3 class="text-sm font-extrabold text-slate-900">Daftar Master Kategori Pengaduan Masyarakat</h3>
                    <span class="text-xs text-slate-400">{{ $kategoriPengaduan->count() }} Kategori</span>
                </div>
                <div class="divide-y divide-slate-100">
                    @foreach($kategoriPengaduan as $item)
                        <div class="p-4 space-y-2 hover:bg-slate-50/70 transition">
                            <div class="flex items-start justify-between gap-3">
                                <div>
                                    <div class="flex items-center gap-2">
                                        <span class="font-mono text-[11px] font-bold px-2 py-0.5 rounded bg-slate-100 text-slate-700 border border-slate-200">{{ $item->kode_kategori }}</span>
                                        <span class="font-extrabold text-sm text-slate-900">{{ $item->nama_kategori }}</span>
                                        <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-blue-50 text-blue-800 border border-blue-200">SLA: {{ $item->estimasi_tl_hari }} Hari</span>
                                        <span class="px-2 py-0.5 rounded-full text-[10px] font-bold {{ $item->is_aktif ? 'bg-emerald-100 text-emerald-800' : 'bg-slate-200 text-slate-600' }}">{{ $item->is_aktif ? 'Aktif' : 'Nonaktif' }}</span>
                                    </div>
                                    <p class="text-xs text-slate-500 mt-1">{{ $item->deskripsi ?: 'Tidak ada deskripsi.' }} &bull; <strong class="text-slate-700">{{ $item->pengaduan_count }} laporan terkait</strong></p>
                                </div>
                                <div class="flex items-center gap-1.5 shrink-0 text-xs">
                                    <button type="button" onclick="document.getElementById('edit-pengaduan-{{ $item->id }}').classList.toggle('hidden')"
                                            class="px-2.5 py-1 rounded-lg bg-amber-50 hover:bg-amber-100 text-amber-800 border border-amber-200 font-bold text-[11px]">Edit</button>
                                    @if($item->pengaduan_count === 0)
                                        <form action="{{ route('admin.referensi.pengaduan.destroy', $item->id) }}" method="POST"
                                              data-confirm-title="Hapus Kategori Pengaduan?"
                                              data-confirm-message="Kategori '{{ $item->nama_kategori }}' akan dihapus dari daftar referensi pengaduan."
                                              data-confirm-btn="Ya, Hapus Kategori"
                                              data-confirm-type="danger">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="px-2 py-1 rounded-lg bg-rose-50 hover:bg-rose-100 text-rose-700 border border-rose-200 font-bold text-[11px]">Hapus</button>
                                        </form>
                                    @endif
                                </div>
                            </div>
                            <div id="edit-pengaduan-{{ $item->id }}" class="hidden pt-2 border-t border-slate-100">
                                <form action="{{ route('admin.referensi.pengaduan.update', $item->id) }}" method="POST" class="bg-slate-50 p-3 rounded-xl border border-slate-200 space-y-2.5 text-xs">
                                    @csrf
                                    @method('PUT')
                                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-2">
                                        <div>
                                            <label class="block text-[10px] font-bold text-slate-600">Kode</label>
                                            <input type="text" name="kode_kategori" value="{{ $item->kode_kategori }}" required class="w-full px-2.5 py-1.5 bg-white rounded-lg border border-slate-300 font-mono">
                                        </div>
                                        <div>
                                            <label class="block text-[10px] font-bold text-slate-600">Nama Kategori</label>
                                            <input type="text" name="nama_kategori" value="{{ $item->nama_kategori }}" required class="w-full px-2.5 py-1.5 bg-white rounded-lg border border-slate-300">
                                        </div>
                                        <div>
                                            <label class="block text-[10px] font-bold text-slate-600">SLA (Hari)</label>
                                            <input type="number" name="estimasi_tl_hari" value="{{ $item->estimasi_tl_hari }}" required class="w-full px-2.5 py-1.5 bg-white rounded-lg border border-slate-300">
                                        </div>
                                    </div>
                                    <div>
                                        <label class="block text-[10px] font-bold text-slate-600">Deskripsi</label>
                                        <input type="text" name="deskripsi" value="{{ $item->deskripsi }}" class="w-full px-2.5 py-1.5 bg-white rounded-lg border border-slate-300">
                                    </div>
                                    <div class="flex items-center justify-between">
                                        <label class="inline-flex items-center gap-2">
                                            <input type="checkbox" name="is_aktif" value="1" {{ $item->is_aktif ? 'checked' : '' }} class="rounded text-teal-600">
                                            <span class="font-semibold">Aktif</span>
                                        </label>
                                        <button type="submit" class="px-3 py-1 rounded-lg bg-teal-600 text-white font-bold">Simpan</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>

    {{-- ================= TAB 2: KATEGORI INVENTARIS ================= --}}
    @elseif($tab === 'inventaris')
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
            <div class="lg:col-span-4 bg-white rounded-2xl border border-slate-200/90 p-5 shadow-2xs space-y-4">
                <div>
                    <h2 class="text-sm font-extrabold text-slate-900">Tambah Kategori Inventaris</h2>
                    <p class="text-[11px] text-slate-400 font-mono">Tabel: m_kategori_inventaris</p>
                </div>
                <form action="{{ route('admin.referensi.inventaris.store') }}" method="POST" class="space-y-3 text-xs">
                    @csrf
                    <div>
                        <label class="block font-bold text-slate-700 mb-1">Kode Kategori <span class="text-rose-500">*</span></label>
                        <input type="text" name="kode_kategori" placeholder="Misal: INV-TENDA" required class="w-full px-3 py-2 rounded-xl border border-slate-300 font-mono uppercase">
                    </div>
                    <div>
                        <label class="block font-bold text-slate-700 mb-1">Nama Kategori <span class="text-rose-500">*</span></label>
                        <input type="text" name="nama_kategori" placeholder="Misal: Perlengkapan Acara" required class="w-full px-3 py-2 rounded-xl border border-slate-300">
                    </div>
                    <div>
                        <label class="block font-bold text-slate-700 mb-1">Deskripsi</label>
                        <textarea name="deskripsi" rows="2" class="w-full px-3 py-2 rounded-xl border border-slate-300"></textarea>
                    </div>
                    <label class="inline-flex items-center gap-2">
                        <input type="checkbox" name="is_aktif" value="1" checked class="rounded text-teal-600">
                        <span class="font-semibold text-slate-700">Status Aktif</span>
                    </label>
                    <button type="submit" class="w-full py-2.5 rounded-xl bg-teal-600 hover:bg-teal-700 text-white font-bold shadow-xs transition cursor-pointer">
                        + Simpan Kategori Inventaris
                    </button>
                </form>
            </div>

            <div class="lg:col-span-8 bg-white rounded-2xl border border-slate-200/90 shadow-2xs overflow-hidden">
                <div class="px-5 py-4 border-b border-slate-100 flex items-center justify-between">
                    <h3 class="text-sm font-extrabold text-slate-900">Daftar Master Kategori Sarana & Inventaris</h3>
                    <span class="text-xs text-slate-400">{{ $kategoriInventaris->count() }} Kategori</span>
                </div>
                <div class="divide-y divide-slate-100">
                    @foreach($kategoriInventaris as $item)
                        <div class="p-4 space-y-2 hover:bg-slate-50/70 transition">
                            <div class="flex items-start justify-between gap-3">
                                <div>
                                    <div class="flex items-center gap-2">
                                        <span class="font-mono text-[11px] font-bold px-2 py-0.5 rounded bg-slate-100 text-slate-700 border border-slate-200">{{ $item->kode_kategori }}</span>
                                        <span class="font-extrabold text-sm text-slate-900">{{ $item->nama_kategori }}</span>
                                        <span class="px-2 py-0.5 rounded-full text-[10px] font-bold {{ $item->is_aktif ? 'bg-emerald-100 text-emerald-800' : 'bg-slate-200 text-slate-600' }}">{{ $item->is_aktif ? 'Aktif' : 'Nonaktif' }}</span>
                                    </div>
                                    <p class="text-xs text-slate-500 mt-1">{{ $item->deskripsi ?: '-' }} &bull; <strong class="text-slate-700">{{ $item->barang_count }} barang inventaris</strong></p>
                                </div>
                                <div class="flex items-center gap-1.5 shrink-0">
                                    <button type="button" onclick="document.getElementById('edit-inv-{{ $item->id }}').classList.toggle('hidden')"
                                            class="px-2.5 py-1 rounded-lg bg-amber-50 hover:bg-amber-100 text-amber-800 border border-amber-200 font-bold text-[11px]">Edit</button>
                                    @if($item->barang_count === 0)
                                        <form action="{{ route('admin.referensi.inventaris.destroy', $item->id) }}" method="POST"
                                              data-confirm-title="Hapus Kategori Inventaris?"
                                              data-confirm-message="Kategori inventaris '{{ $item->nama_kategori }}' akan dihapus dari referensi sistem."
                                              data-confirm-btn="Ya, Hapus Kategori"
                                              data-confirm-type="danger">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="px-2 py-1 rounded-lg bg-rose-50 hover:bg-rose-100 text-rose-700 border border-rose-200 font-bold text-[11px]">Hapus</button>
                                        </form>
                                    @endif
                                </div>
                            </div>
                            <div id="edit-inv-{{ $item->id }}" class="hidden pt-2 border-t border-slate-100">
                                <form action="{{ route('admin.referensi.inventaris.update', $item->id) }}" method="POST" class="bg-slate-50 p-3 rounded-xl border border-slate-200 space-y-2.5 text-xs">
                                    @csrf
                                    @method('PUT')
                                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-2">
                                        <div>
                                            <label class="block text-[10px] font-bold text-slate-600">Kode</label>
                                            <input type="text" name="kode_kategori" value="{{ $item->kode_kategori }}" required class="w-full px-2.5 py-1.5 bg-white rounded-lg border border-slate-300 font-mono">
                                        </div>
                                        <div>
                                            <label class="block text-[10px] font-bold text-slate-600">Nama Kategori</label>
                                            <input type="text" name="nama_kategori" value="{{ $item->nama_kategori }}" required class="w-full px-2.5 py-1.5 bg-white rounded-lg border border-slate-300">
                                        </div>
                                    </div>
                                    <div>
                                        <label class="block text-[10px] font-bold text-slate-600">Deskripsi</label>
                                        <input type="text" name="deskripsi" value="{{ $item->deskripsi }}" class="w-full px-2.5 py-1.5 bg-white rounded-lg border border-slate-300">
                                    </div>
                                    <div class="flex items-center justify-between">
                                        <label class="inline-flex items-center gap-2">
                                            <input type="checkbox" name="is_aktif" value="1" {{ $item->is_aktif ? 'checked' : '' }} class="rounded text-teal-600">
                                            <span class="font-semibold">Aktif</span>
                                        </label>
                                        <button type="submit" class="px-3 py-1 rounded-lg bg-teal-600 text-white font-bold">Simpan</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>

    {{-- ================= TAB 3: KATEGORI KEGIATAN ================= --}}
    @elseif($tab === 'kegiatan')
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
            <div class="lg:col-span-4 bg-white rounded-2xl border border-slate-200/90 p-5 shadow-2xs space-y-4">
                <div>
                    <h2 class="text-sm font-extrabold text-slate-900">Tambah Kategori Kegiatan</h2>
                    <p class="text-[11px] text-slate-400 font-mono">Tabel: m_kategori_kegiatan</p>
                </div>
                <form action="{{ route('admin.referensi.kegiatan.store') }}" method="POST" class="space-y-3 text-xs">
                    @csrf
                    <div>
                        <label class="block font-bold text-slate-700 mb-1">Kode Kategori <span class="text-rose-500">*</span></label>
                        <input type="text" name="kode_kategori" placeholder="Misal: KEG-SOSIAL" required class="w-full px-3 py-2 rounded-xl border border-slate-300 font-mono uppercase">
                    </div>
                    <div>
                        <label class="block font-bold text-slate-700 mb-1">Nama Kategori <span class="text-rose-500">*</span></label>
                        <input type="text" name="nama_kategori" placeholder="Misal: Sosial Kemasyarakatan" required class="w-full px-3 py-2 rounded-xl border border-slate-300">
                    </div>
                    <div>
                        <label class="block font-bold text-slate-700 mb-1">Tema Warna Lencana</label>
                        <select name="warna_badge" class="w-full px-3 py-2 rounded-xl border border-slate-300">
                            <option value="emerald">Hijau (Emerald)</option>
                            <option value="blue">Biru (Blue)</option>
                            <option value="amber">Kuning (Amber)</option>
                            <option value="purple">Ungu (Purple)</option>
                            <option value="rose">Merah Muda (Rose)</option>
                            <option value="teal">Toska (Teal)</option>
                        </select>
                    </div>
                    <label class="inline-flex items-center gap-2">
                        <input type="checkbox" name="is_aktif" value="1" checked class="rounded text-teal-600">
                        <span class="font-semibold text-slate-700">Status Aktif</span>
                    </label>
                    <button type="submit" class="w-full py-2.5 rounded-xl bg-teal-600 hover:bg-teal-700 text-white font-bold shadow-xs transition cursor-pointer">
                        + Simpan Kategori Kegiatan
                    </button>
                </form>
            </div>

            <div class="lg:col-span-8 bg-white rounded-2xl border border-slate-200/90 shadow-2xs overflow-hidden">
                <div class="px-5 py-4 border-b border-slate-100 flex items-center justify-between">
                    <h3 class="text-sm font-extrabold text-slate-900">Daftar Master Kategori Agenda Kegiatan</h3>
                    <span class="text-xs text-slate-400">{{ $kategoriKegiatan->count() }} Kategori</span>
                </div>
                <div class="divide-y divide-slate-100">
                    @foreach($kategoriKegiatan as $item)
                        <div class="p-4 space-y-2 hover:bg-slate-50/70 transition">
                            <div class="flex items-center justify-between gap-3">
                                <div>
                                    <div class="flex items-center gap-2">
                                        <span class="font-mono text-[11px] font-bold px-2 py-0.5 rounded bg-slate-100 text-slate-700 border border-slate-200">{{ $item->kode_kategori }}</span>
                                        <span class="font-extrabold text-sm text-slate-900">{{ $item->nama_kategori }}</span>
                                        <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-slate-100 text-slate-700">Warna: {{ $item->warna_badge }}</span>
                                        <span class="px-2 py-0.5 rounded-full text-[10px] font-bold {{ $item->is_aktif ? 'bg-emerald-100 text-emerald-800' : 'bg-slate-200 text-slate-600' }}">{{ $item->is_aktif ? 'Aktif' : 'Nonaktif' }}</span>
                                    </div>
                                    <p class="text-xs text-slate-500 mt-1"><strong class="text-slate-700">{{ $item->kegiatan_count }} agenda kegiatan</strong> terdaftar</p>
                                </div>
                                <div class="flex items-center gap-1.5">
                                    <button type="button" onclick="document.getElementById('edit-keg-{{ $item->id }}').classList.toggle('hidden')"
                                            class="px-2.5 py-1 rounded-lg bg-amber-50 hover:bg-amber-100 text-amber-800 border border-amber-200 font-bold text-[11px]">Edit</button>
                                    @if($item->kegiatan_count === 0)
                                        <form action="{{ route('admin.referensi.kegiatan.destroy', $item->id) }}" method="POST"
                                              data-confirm-title="Hapus Kategori Kegiatan?"
                                              data-confirm-message="Kategori kegiatan '{{ $item->nama_kategori }}' akan dihapus dari referensi sistem."
                                              data-confirm-btn="Ya, Hapus Kategori"
                                              data-confirm-type="danger">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="px-2 py-1 rounded-lg bg-rose-50 hover:bg-rose-100 text-rose-700 border border-rose-200 font-bold text-[11px]">Hapus</button>
                                        </form>
                                    @endif
                                </div>
                            </div>
                            <div id="edit-keg-{{ $item->id }}" class="hidden pt-2 border-t border-slate-100">
                                <form action="{{ route('admin.referensi.kegiatan.update', $item->id) }}" method="POST" class="bg-slate-50 p-3 rounded-xl border border-slate-200 space-y-2.5 text-xs">
                                    @csrf
                                    @method('PUT')
                                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-2">
                                        <div>
                                            <label class="block text-[10px] font-bold text-slate-600">Kode</label>
                                            <input type="text" name="kode_kategori" value="{{ $item->kode_kategori }}" required class="w-full px-2.5 py-1.5 bg-white rounded-lg border border-slate-300 font-mono">
                                        </div>
                                        <div>
                                            <label class="block text-[10px] font-bold text-slate-600">Nama Kategori</label>
                                            <input type="text" name="nama_kategori" value="{{ $item->nama_kategori }}" required class="w-full px-2.5 py-1.5 bg-white rounded-lg border border-slate-300">
                                        </div>
                                        <div>
                                            <label class="block text-[10px] font-bold text-slate-600">Warna Badge</label>
                                            <input type="text" name="warna_badge" value="{{ $item->warna_badge }}" class="w-full px-2.5 py-1.5 bg-white rounded-lg border border-slate-300">
                                        </div>
                                    </div>
                                    <div class="flex items-center justify-between">
                                        <label class="inline-flex items-center gap-2">
                                            <input type="checkbox" name="is_aktif" value="1" {{ $item->is_aktif ? 'checked' : '' }} class="rounded text-teal-600">
                                            <span class="font-semibold">Aktif</span>
                                        </label>
                                        <button type="submit" class="px-3 py-1 rounded-lg bg-teal-600 text-white font-bold">Simpan</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>

    {{-- ================= TAB 4: KATEGORI BERITA ================= --}}
    @elseif($tab === 'berita')
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
            <div class="lg:col-span-4 bg-white rounded-2xl border border-slate-200/90 p-5 shadow-2xs space-y-4">
                <div>
                    <h2 class="text-sm font-extrabold text-slate-900">Tambah Kategori Berita</h2>
                    <p class="text-[11px] text-slate-400 font-mono">Tabel: m_kategori_berita</p>
                </div>
                <form action="{{ route('admin.referensi.berita.store') }}" method="POST" class="space-y-3 text-xs">
                    @csrf
                    <div>
                        <label class="block font-bold text-slate-700 mb-1">Kode Kategori <span class="text-rose-500">*</span></label>
                        <input type="text" name="kode_kategori" placeholder="Misal: BER-LAYANAN" required class="w-full px-3 py-2 rounded-xl border border-slate-300 font-mono uppercase">
                    </div>
                    <div>
                        <label class="block font-bold text-slate-700 mb-1">Nama Kategori <span class="text-rose-500">*</span></label>
                        <input type="text" name="nama_kategori" placeholder="Misal: Pelayanan Publik" required class="w-full px-3 py-2 rounded-xl border border-slate-300">
                    </div>
                    <label class="inline-flex items-center gap-2">
                        <input type="checkbox" name="is_aktif" value="1" checked class="rounded text-teal-600">
                        <span class="font-semibold text-slate-700">Status Aktif</span>
                    </label>
                    <button type="submit" class="w-full py-2.5 rounded-xl bg-teal-600 hover:bg-teal-700 text-white font-bold shadow-xs transition cursor-pointer">
                        + Simpan Kategori Berita
                    </button>
                </form>
            </div>

            <div class="lg:col-span-8 bg-white rounded-2xl border border-slate-200/90 shadow-2xs overflow-hidden">
                <div class="px-5 py-4 border-b border-slate-100 flex items-center justify-between">
                    <h3 class="text-sm font-extrabold text-slate-900">Daftar Master Kategori Berita & Pengumuman</h3>
                    <span class="text-xs text-slate-400">{{ $kategoriBerita->count() }} Kategori</span>
                </div>
                <div class="divide-y divide-slate-100">
                    @foreach($kategoriBerita as $item)
                        <div class="p-4 space-y-2 hover:bg-slate-50/70 transition">
                            <div class="flex items-center justify-between gap-3">
                                <div>
                                    <div class="flex items-center gap-2">
                                        <span class="font-mono text-[11px] font-bold px-2 py-0.5 rounded bg-slate-100 text-slate-700 border border-slate-200">{{ $item->kode_kategori }}</span>
                                        <span class="font-extrabold text-sm text-slate-900">{{ $item->nama_kategori }}</span>
                                        <span class="px-2 py-0.5 rounded-full text-[10px] font-bold {{ $item->is_aktif ? 'bg-emerald-100 text-emerald-800' : 'bg-slate-200 text-slate-600' }}">{{ $item->is_aktif ? 'Aktif' : 'Nonaktif' }}</span>
                                    </div>
                                    <p class="text-xs text-slate-500 mt-1">Slug: <code class="font-mono">{{ $item->slug }}</code> &bull; <strong class="text-slate-700">{{ $item->berita_count }} artikel berita</strong></p>
                                </div>
                                <div class="flex items-center gap-1.5">
                                    <button type="button" onclick="document.getElementById('edit-ber-{{ $item->id }}').classList.toggle('hidden')"
                                            class="px-2.5 py-1 rounded-lg bg-amber-50 hover:bg-amber-100 text-amber-800 border border-amber-200 font-bold text-[11px]">Edit</button>
                                    @if($item->berita_count === 0)
                                        <form action="{{ route('admin.referensi.berita.destroy', $item->id) }}" method="POST"
                                              data-confirm-title="Hapus Kategori Berita?"
                                              data-confirm-message="Kategori berita '{{ $item->nama_kategori }}' akan dihapus dari referensi sistem."
                                              data-confirm-btn="Ya, Hapus Kategori"
                                              data-confirm-type="danger">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="px-2 py-1 rounded-lg bg-rose-50 hover:bg-rose-100 text-rose-700 border border-rose-200 font-bold text-[11px]">Hapus</button>
                                        </form>
                                    @endif
                                </div>
                            </div>
                            <div id="edit-ber-{{ $item->id }}" class="hidden pt-2 border-t border-slate-100">
                                <form action="{{ route('admin.referensi.berita.update', $item->id) }}" method="POST" class="bg-slate-50 p-3 rounded-xl border border-slate-200 space-y-2.5 text-xs">
                                    @csrf
                                    @method('PUT')
                                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-2">
                                        <div>
                                            <label class="block text-[10px] font-bold text-slate-600">Kode</label>
                                            <input type="text" name="kode_kategori" value="{{ $item->kode_kategori }}" required class="w-full px-2.5 py-1.5 bg-white rounded-lg border border-slate-300 font-mono">
                                        </div>
                                        <div>
                                            <label class="block text-[10px] font-bold text-slate-600">Nama Kategori</label>
                                            <input type="text" name="nama_kategori" value="{{ $item->nama_kategori }}" required class="w-full px-2.5 py-1.5 bg-white rounded-lg border border-slate-300">
                                        </div>
                                    </div>
                                    <div class="flex items-center justify-between">
                                        <label class="inline-flex items-center gap-2">
                                            <input type="checkbox" name="is_aktif" value="1" {{ $item->is_aktif ? 'checked' : '' }} class="rounded text-teal-600">
                                            <span class="font-semibold">Aktif</span>
                                        </label>
                                        <button type="submit" class="px-3 py-1 rounded-lg bg-teal-600 text-white font-bold">Simpan</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>

    {{-- ================= TAB 5: KAMUS MASTER JENIS DOKUMEN ================= --}}
    @elseif($tab === 'dokumen')
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
            <div class="lg:col-span-4 bg-white rounded-2xl border border-slate-200/90 p-5 shadow-2xs space-y-4">
                <div>
                    <h2 class="text-sm font-extrabold text-slate-900">Tambah Jenis Dokumen</h2>
                    <p class="text-[11px] text-slate-400 font-mono">Tabel: m_jenis_dokumen</p>
                </div>
                <form action="{{ route('admin.referensi.dokumen.store') }}" method="POST" class="space-y-3 text-xs">
                    @csrf
                    <div>
                        <label class="block font-bold text-slate-700 mb-1">Kode Dokumen <span class="text-rose-500">*</span></label>
                        <input type="text" name="kode_dokumen" placeholder="Misal: DOC-NPWP" required class="w-full px-3 py-2 rounded-xl border border-slate-300 font-mono uppercase">
                    </div>
                    <div>
                        <label class="block font-bold text-slate-700 mb-1">Nama Dokumen Standar <span class="text-rose-500">*</span></label>
                        <input type="text" name="nama_dokumen" placeholder="Misal: Kartu NPWP Pemohon" required class="w-full px-3 py-2 rounded-xl border border-slate-300">
                    </div>
                    <div class="grid grid-cols-2 gap-2.5">
                        <div>
                            <label class="block font-bold text-slate-700 mb-1">Format File</label>
                            <input type="text" name="tipe_file_default" value="pdf,jpg,jpeg,png" required class="w-full px-3 py-2 rounded-xl border border-slate-300 font-mono">
                        </div>
                        <div>
                            <label class="block font-bold text-slate-700 mb-1">Maks Ukuran (KB)</label>
                            <input type="number" name="max_size_kb_default" value="2048" required class="w-full px-3 py-2 rounded-xl border border-slate-300 font-mono">
                        </div>
                    </div>
                    <div>
                        <label class="block font-bold text-slate-700 mb-1">Deskripsi / Ketentuan</label>
                        <textarea name="deskripsi" rows="2" class="w-full px-3 py-2 rounded-xl border border-slate-300"></textarea>
                    </div>
                    <label class="inline-flex items-center gap-2">
                        <input type="checkbox" name="is_aktif" value="1" checked class="rounded text-teal-600">
                        <span class="font-semibold text-slate-700">Status Aktif</span>
                    </label>
                    <button type="submit" class="w-full py-2.5 rounded-xl bg-teal-600 hover:bg-teal-700 text-white font-bold shadow-xs transition cursor-pointer">
                        + Simpan Jenis Dokumen
                    </button>
                </form>
            </div>

            <div class="lg:col-span-8 bg-white rounded-2xl border border-slate-200/90 shadow-2xs overflow-hidden">
                <div class="px-5 py-4 border-b border-slate-100 flex items-center justify-between">
                    <div>
                        <h3 class="text-sm font-extrabold text-slate-900">Kamus Standar Jenis Dokumen Persyaratan (`m_jenis_dokumen`)</h3>
                        <p class="text-[11px] text-slate-400">Digunakan sebagai referensi baku syarat berkas pada berbagai jenis layanan surat</p>
                    </div>
                    <span class="text-xs text-slate-400">{{ $jenisDokumen->count() }} Dokumen</span>
                </div>
                <div class="divide-y divide-slate-100">
                    @foreach($jenisDokumen as $dok)
                        <div class="p-4 space-y-2 hover:bg-slate-50/70 transition">
                            <div class="flex items-start justify-between gap-3">
                                <div>
                                    <div class="flex items-center gap-2 flex-wrap">
                                        <span class="font-mono text-[11px] font-bold px-2 py-0.5 rounded bg-blue-50 text-blue-900 border border-blue-200">{{ $dok->kode_dokumen }}</span>
                                        <span class="font-extrabold text-sm text-slate-900">{{ $dok->nama_dokumen }}</span>
                                        <span class="font-mono text-[10px] px-2 py-0.5 rounded bg-slate-100 text-slate-700 uppercase">{{ $dok->tipe_file_default }} (Maks {{ $dok->max_size_kb_default }} KB)</span>
                                        <span class="px-2 py-0.5 rounded-full text-[10px] font-bold {{ $dok->is_aktif ? 'bg-emerald-100 text-emerald-800' : 'bg-slate-200 text-slate-600' }}">{{ $dok->is_aktif ? 'Aktif' : 'Nonaktif' }}</span>
                                    </div>
                                    <p class="text-xs text-slate-500 mt-1">{{ $dok->deskripsi ?: '-' }} &bull; Dipakai di <strong class="text-slate-700">{{ $dok->syarat_layanan_count }} syarat layanan</strong></p>
                                </div>
                                <div class="flex items-center gap-1.5 shrink-0">
                                    <button type="button" onclick="document.getElementById('edit-dok-{{ $dok->id }}').classList.toggle('hidden')"
                                            class="px-2.5 py-1 rounded-lg bg-amber-50 hover:bg-amber-100 text-amber-800 border border-amber-200 font-bold text-[11px]">Edit</button>
                                    @if($dok->syarat_layanan_count === 0)
                                        <form action="{{ route('admin.referensi.dokumen.destroy', $dok->id) }}" method="POST"
                                              data-confirm-title="Hapus Jenis Dokumen?"
                                              data-confirm-message="Master dokumen '{{ $dok->nama_dokumen }}' akan dihapus dari referensi persyaratan."
                                              data-confirm-btn="Ya, Hapus Dokumen"
                                              data-confirm-type="danger">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="px-2 py-1 rounded-lg bg-rose-50 hover:bg-rose-100 text-rose-700 border border-rose-200 font-bold text-[11px]">Hapus</button>
                                        </form>
                                    @endif
                                </div>
                            </div>
                            <div id="edit-dok-{{ $dok->id }}" class="hidden pt-2 border-t border-slate-100">
                                <form action="{{ route('admin.referensi.dokumen.update', $dok->id) }}" method="POST" class="bg-slate-50 p-3 rounded-xl border border-slate-200 space-y-2.5 text-xs">
                                    @csrf
                                    @method('PUT')
                                    <div class="grid grid-cols-1 sm:grid-cols-4 gap-2">
                                        <div>
                                            <label class="block text-[10px] font-bold text-slate-600">Kode</label>
                                            <input type="text" name="kode_dokumen" value="{{ $dok->kode_dokumen }}" required class="w-full px-2.5 py-1.5 bg-white rounded-lg border border-slate-300 font-mono">
                                        </div>
                                        <div>
                                            <label class="block text-[10px] font-bold text-slate-600">Nama Dokumen</label>
                                            <input type="text" name="nama_dokumen" value="{{ $dok->nama_dokumen }}" required class="w-full px-2.5 py-1.5 bg-white rounded-lg border border-slate-300">
                                        </div>
                                        <div>
                                            <label class="block text-[10px] font-bold text-slate-600">Format File</label>
                                            <input type="text" name="tipe_file_default" value="{{ $dok->tipe_file_default }}" required class="w-full px-2.5 py-1.5 bg-white rounded-lg border border-slate-300 font-mono">
                                        </div>
                                        <div>
                                            <label class="block text-[10px] font-bold text-slate-600">Maks KB</label>
                                            <input type="number" name="max_size_kb_default" value="{{ $dok->max_size_kb_default }}" required class="w-full px-2.5 py-1.5 bg-white rounded-lg border border-slate-300 font-mono">
                                        </div>
                                    </div>
                                    <div>
                                        <label class="block text-[10px] font-bold text-slate-600">Deskripsi</label>
                                        <input type="text" name="deskripsi" value="{{ $dok->deskripsi }}" class="w-full px-2.5 py-1.5 bg-white rounded-lg border border-slate-300">
                                    </div>
                                    <div class="flex items-center justify-between">
                                        <label class="inline-flex items-center gap-2">
                                            <input type="checkbox" name="is_aktif" value="1" {{ $dok->is_aktif ? 'checked' : '' }} class="rounded text-teal-600">
                                            <span class="font-semibold">Aktif</span>
                                        </label>
                                        <button type="submit" class="px-3 py-1 rounded-lg bg-teal-600 text-white font-bold">Simpan</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>

    {{-- ================= TAB 6: MATRIKS KONFIGURASI HAK AKSES ROLE (RBAC) ================= --}}
    @elseif($tab === 'rbac')
        <form action="{{ route('admin.referensi.rbac.update') }}" method="POST" class="bg-white rounded-2xl border border-slate-200/90 shadow-2xs overflow-hidden">
            @csrf
            @method('PUT')

            <div class="p-5 border-b border-slate-100 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                <div>
                    <h2 class="text-sm font-extrabold text-slate-900">Matriks Konfigurasi Hak Akses Role (`c_hak_akses` & `c_role_hak_akses`)</h2>
                    <p class="text-xs text-slate-500 mt-0.5">
                        Atur kewenangan granular (<strong class="text-slate-700">V</strong>=View, <strong class="text-slate-700">C</strong>=Create, <strong class="text-slate-700">U</strong>=Update, <strong class="text-slate-700">D</strong>=Delete, <strong class="text-slate-700">A</strong>=Approve) untuk masing-masing peran pengguna.
                    </p>
                </div>
                <button type="submit" class="px-5 py-2.5 rounded-xl bg-teal-600 hover:bg-teal-700 text-white font-extrabold text-xs shadow-sm transition shrink-0 cursor-pointer">
                    💾 Simpan Matriks RBAC
                </button>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse text-xs">
                    <thead>
                        <tr class="bg-slate-900 text-white">
                            <th class="py-3.5 px-4 font-bold uppercase tracking-wider text-[10px]">Modul Sistem (`c_hak_akses`)</th>
                            @foreach($roles as $role)
                                <th class="py-3.5 px-4 font-bold uppercase tracking-wider text-[10px] text-center border-l border-slate-700">
                                    <span class="block text-teal-300">{{ strtoupper($role->nama_role) }}</span>
                                    <span class="text-[9px] text-slate-400 font-normal">V / C / U / D / A</span>
                                </th>
                            @endforeach
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-200">
                        @foreach($hakAksesList as $hak)
                            <tr class="hover:bg-slate-50/80 transition">
                                <td class="py-3.5 px-4">
                                    <div class="flex items-center gap-2">
                                        <span class="font-mono text-[10px] font-bold px-2 py-0.5 rounded bg-slate-100 text-slate-700 border border-slate-200">{{ $hak->kode_akses }}</span>
                                        <span class="font-extrabold text-slate-900">{{ $hak->nama_modul }}</span>
                                    </div>
                                    <p class="text-[11px] text-slate-500 mt-0.5">{{ $hak->grup_menu }} &bull; <code class="font-mono text-[10px] text-teal-700">{{ $hak->url_path }}</code></p>
                                </td>

                                @foreach($roles as $role)
                                    @php
                                        $pivot = $hak->roleHakAkses->firstWhere('role_id', $role->id);
                                    @endphp
                                    <td class="py-3 px-3 text-center border-l border-slate-100">
                                        <div class="inline-flex items-center justify-center gap-2 bg-slate-50 px-2.5 py-1.5 rounded-xl border border-slate-200/80">
                                            <label class="flex flex-col items-center gap-0.5 cursor-pointer" title="View (Lihat)">
                                                <span class="text-[9px] font-bold text-slate-500">V</span>
                                                <input type="checkbox" name="akses[{{ $role->id }}][{{ $hak->id }}][can_view]" value="1"
                                                       {{ ($pivot && $pivot->can_view) ? 'checked' : '' }} class="rounded text-teal-600">
                                            </label>
                                            <label class="flex flex-col items-center gap-0.5 cursor-pointer" title="Create (Tambah)">
                                                <span class="text-[9px] font-bold text-slate-500">C</span>
                                                <input type="checkbox" name="akses[{{ $role->id }}][{{ $hak->id }}][can_create]" value="1"
                                                       {{ ($pivot && $pivot->can_create) ? 'checked' : '' }} class="rounded text-blue-600">
                                            </label>
                                            <label class="flex flex-col items-center gap-0.5 cursor-pointer" title="Update (Ubah)">
                                                <span class="text-[9px] font-bold text-slate-500">U</span>
                                                <input type="checkbox" name="akses[{{ $role->id }}][{{ $hak->id }}][can_update]" value="1"
                                                       {{ ($pivot && $pivot->can_update) ? 'checked' : '' }} class="rounded text-amber-600">
                                            </label>
                                            <label class="flex flex-col items-center gap-0.5 cursor-pointer" title="Delete (Hapus)">
                                                <span class="text-[9px] font-bold text-slate-500">D</span>
                                                <input type="checkbox" name="akses[{{ $role->id }}][{{ $hak->id }}][can_delete]" value="1"
                                                       {{ ($pivot && $pivot->can_delete) ? 'checked' : '' }} class="rounded text-rose-600">
                                            </label>
                                            <label class="flex flex-col items-center gap-0.5 cursor-pointer" title="Approve (Otorisasi)">
                                                <span class="text-[9px] font-bold text-slate-500">A</span>
                                                <input type="checkbox" name="akses[{{ $role->id }}][{{ $hak->id }}][can_approve]" value="1"
                                                       {{ ($pivot && $pivot->can_approve) ? 'checked' : '' }} class="rounded text-purple-600">
                                            </label>
                                        </div>
                                    </td>
                                @endforeach
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </form>
    @endif

</div>
@endsection

