@extends('layouts.warga', ['title' => 'Formulir Peminjaman Fasilitas'])

@section('content')
<div class="max-w-4xl mx-auto space-y-6">

    {{-- Breadcrumb --}}
    <nav class="flex items-center gap-2 text-xs text-slate-400">
        <a href="{{ route('warga.dashboard') }}" class="hover:text-emerald-700 transition">Dashboard</a>
        <span>/</span>
        <a href="{{ route('warga.peminjaman.index') }}" class="hover:text-emerald-700 transition">Peminjaman Fasilitas</a>
        <span>/</span>
        <span class="text-slate-700 font-semibold">Formulir Pengajuan</span>
    </nav>

    {{-- Header Banner --}}
    <div class="bg-gradient-to-r from-[#071e3d] via-[#0a2647] to-[#144272] rounded-3xl p-6 sm:p-8 text-white shadow-lg border border-amber-500/20 space-y-2">
        <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-amber-500/20 text-amber-300 text-xs font-bold uppercase tracking-wider border border-amber-500/30">
            <span class="w-1.5 h-1.5 rounded-full bg-amber-400"></span>
            Pelayanan Sarana Prasarana
        </div>
        <h1 class="text-xl sm:text-2xl font-extrabold text-white tracking-tight">
            Formulir Pengajuan Peminjaman Fasilitas & Inventaris
        </h1>
        <p class="text-xs sm:text-sm text-slate-300 leading-relaxed max-w-2xl">
            Lengkapi formulir permohonan peminjaman aset kelurahan untuk keperluan kemasyarakatan, kegiatan RT/RW, posyandu, atau acara warga lainnya.
        </p>
    </div>

    @include('components.alert')

    {{-- Form Body --}}
    <form action="{{ route('warga.peminjaman.store') }}" method="POST" class="space-y-6">
        @csrf

        {{-- Section 1: Pilihan Fasilitas --}}
        <div class="bg-white rounded-3xl border border-slate-200/80 p-6 shadow-xs space-y-5">
            <div class="flex items-center justify-between pb-3 border-b border-slate-100">
                <div class="flex items-center gap-2.5">
                    <span class="w-2.5 h-2.5 rounded-full bg-amber-600"></span>
                    <h2 class="text-sm font-extrabold text-[#0a2647] uppercase tracking-wider">1. Pilih Fasilitas & Jumlah Unit</h2>
                </div>
                <a href="{{ route('warga.peminjaman.katalog') }}" class="text-xs font-bold text-amber-700 hover:text-amber-800 transition">
                    Buka Katalog &rarr;
                </a>
            </div>

            <div class="space-y-4 text-xs">
                <div>
                    <label for="barang_inventaris_id" class="block font-bold text-slate-700 mb-1.5">
                        Barang / Fasilitas yang Ingin Dipinjam <span class="text-rose-500">*</span>
                    </label>
                    <select id="barang_inventaris_id" name="barang_inventaris_id" required
                            onchange="updateStokInfo(this)"
                            class="w-full text-xs px-3.5 py-2.5 rounded-xl border border-slate-200 focus:outline-none focus:ring-2 focus:ring-amber-500/30 focus:border-amber-500 bg-white">
                        <option value="">-- Pilih Barang / Fasilitas --</option>
                        @foreach($barangList as $b)
                            <option value="{{ $b->id }}"
                                    data-stok="{{ $b->jumlah_tersedia }}"
                                    data-total="{{ $b->jumlah_total }}"
                                    data-kategori="{{ $b->kategori }}"
                                    data-kondisi="{{ $b->kondisi }}"
                                    data-lokasi="{{ $b->lokasi_penyimpanan }}"
                                    {{ old('barang_inventaris_id', $barangTerpilih->id ?? '') == $b->id ? 'selected' : '' }}>
                                {{ $b->nama_barang }} (Stok Tersedia: {{ $b->jumlah_tersedia }} Unit • Kondisi: {{ $b->kondisi }})
                            </option>
                        @endforeach
                    </select>
                    @error('barang_inventaris_id')
                        <p class="text-rose-500 text-[11px] mt-1">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Preview Card Fasilitas Terpilih --}}
                <div id="previewCard" class="hidden p-4 rounded-2xl bg-amber-50/50 border border-amber-200/70 space-y-2">
                    <div class="flex items-center justify-between">
                        <span class="text-[10px] font-bold uppercase tracking-wider text-amber-800" id="previewKategori">Kategori</span>
                        <span class="px-2 py-0.5 rounded text-[10px] font-bold bg-white text-slate-700 border border-amber-200" id="previewKondisi">Kondisi</span>
                    </div>
                    <div class="flex flex-wrap items-center justify-between gap-2 text-slate-700">
                        <div>
                            <span class="text-slate-400 text-[10px] block">Lokasi Penyimpanan:</span>
                            <span class="font-bold text-xs" id="previewLokasi">-</span>
                        </div>
                        <div class="text-right">
                            <span class="text-slate-400 text-[10px] block">Maksimal Pinjam:</span>
                            <span class="font-bold text-amber-800 text-xs" id="previewStok">-</span>
                        </div>
                    </div>
                </div>

                <div>
                    <label for="jumlah_pinjam" class="block font-bold text-slate-700 mb-1.5">
                        Jumlah Unit yang Dipinjam <span class="text-rose-500">*</span>
                    </label>
                    <input type="number" id="jumlah_pinjam" name="jumlah_pinjam" value="{{ old('jumlah_pinjam', 1) }}"
                           min="1" required
                           placeholder="Masukkan jumlah unit (misal: 1, 2, 50)"
                           class="w-full text-xs px-3.5 py-2.5 rounded-xl border border-slate-200 focus:outline-none focus:ring-2 focus:ring-amber-500/30 focus:border-amber-500">
                    <p class="text-[10px] text-slate-400 mt-1" id="jumlahHint">Jumlah tidak boleh melebihi stok yang tersedia.</p>
                    @error('jumlah_pinjam')
                        <p class="text-rose-500 text-[11px] mt-1">{{ $message }}</p>
                    @enderror
                </div>
            </div>
        </div>

        {{-- Section 2: Jadwal & Keperluan Peminjaman --}}
        <div class="bg-white rounded-3xl border border-slate-200/80 p-6 shadow-xs space-y-5">
            <div class="flex items-center gap-2.5 pb-3 border-b border-slate-100">
                <span class="w-2.5 h-2.5 rounded-full bg-teal-600"></span>
                <h2 class="text-sm font-extrabold text-[#0a2647] uppercase tracking-wider">2. Jadwal & Tujuan Peminjaman</h2>
            </div>

            <div class="space-y-4 text-xs">
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label for="tanggal_mulai" class="block font-bold text-slate-700 mb-1.5">
                            Tanggal Mulai Peminjaman <span class="text-rose-500">*</span>
                        </label>
                        <input type="date" id="tanggal_mulai" name="tanggal_mulai"
                               value="{{ old('tanggal_mulai', date('Y-m-d')) }}"
                               min="{{ date('Y-m-d') }}" required
                               onchange="recalculateDuration()"
                               class="w-full text-xs px-3.5 py-2.5 rounded-xl border border-slate-200 focus:outline-none focus:ring-2 focus:ring-teal-500/30 focus:border-teal-500">
                        @error('tanggal_mulai')
                            <p class="text-rose-500 text-[11px] mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="tanggal_selesai_rencana" class="block font-bold text-slate-700 mb-1.5">
                            Tanggal Selesai / Rencana Pengembalian <span class="text-rose-500">*</span>
                        </label>
                        <input type="date" id="tanggal_selesai_rencana" name="tanggal_selesai_rencana"
                               value="{{ old('tanggal_selesai_rencana', date('Y-m-d')) }}"
                               min="{{ date('Y-m-d') }}" required
                               onchange="recalculateDuration()"
                               class="w-full text-xs px-3.5 py-2.5 rounded-xl border border-slate-200 focus:outline-none focus:ring-2 focus:ring-teal-500/30 focus:border-teal-500">
                        @error('tanggal_selesai_rencana')
                            <p class="text-rose-500 text-[11px] mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                {{-- Estimasi Durasi --}}
                <div class="p-3.5 rounded-xl bg-slate-50 border border-slate-200 flex items-center justify-between">
                    <span class="text-slate-600 font-medium">Estimasi Durasi Peminjaman:</span>
                    <span class="font-extrabold text-teal-800 text-xs" id="durasiLabel">1 Hari</span>
                </div>

                {{-- Notis Pengecekan Bentrok Jadwal --}}
                <div class="flex items-center gap-2 p-2.5 bg-blue-50/70 border border-blue-200/60 rounded-xl text-[11px] text-blue-800">
                    <svg class="w-4 h-4 text-blue-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    <span><strong>Pencegahan Bentrok Jadwal:</strong> Sistem memvalidasi tanggal pemakaian secara otomatis agar tidak terjadi tabrakan pemakaian fasilitas dengan warga lain.</span>
                </div>

                <div>
                    <label for="tujuan_peminjaman" class="block font-bold text-slate-700 mb-1.5">
                        Tujuan & Rangkaian Acara Peminjaman <span class="text-rose-500">*</span>
                    </label>
                    <textarea id="tujuan_peminjaman" name="tujuan_peminjaman" rows="4" required
                              placeholder="Jelaskan secara rinci untuk acara apa barang dipinjam (contoh: Rapat Koordinasi Warga RT 03 / RW 05, Pemeriksaan Kesehatan Posyandu Cempaka, Acara Maulid Warga, dll)..."
                              class="w-full text-xs px-3.5 py-2.5 rounded-xl border border-slate-200 focus:outline-none focus:ring-2 focus:ring-amber-500/30 focus:border-amber-500 leading-relaxed">{{ old('tujuan_peminjaman') }}</textarea>
                    <p class="text-[10px] text-slate-400 mt-1">Minimal 10 karakter. Jelaskan lokasi kegiatan dan kontak penanggung jawab di lapangan.</p>
                    @error('tujuan_peminjaman')
                        <p class="text-rose-500 text-[11px] mt-1">{{ $message }}</p>
                    @enderror
                </div>
            </div>
        </div>

        {{-- Section 3: Tata Tertib & Komitmen Pemohon --}}
        <div class="bg-slate-50 rounded-3xl border border-slate-200/80 p-5 space-y-3">
            <h3 class="text-xs font-extrabold text-[#0a2647] uppercase tracking-wider flex items-center gap-2">
                <svg class="w-4 h-4 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                <span>Ketentuan & SOP Peminjaman Inventaris Kelurahan</span>
            </h3>
            <ul class="text-[11px] text-slate-600 space-y-1.5 list-disc pl-4 leading-relaxed">
                <li>Peminjaman sarana & prasarana kelurahan untuk kegiatan kemasyarakatan tidak dipungut biaya retribusi.</li>
                <li>Barang inventaris hanya diperuntukkan untuk kegiatan non-komersial dan sosial kemasyarakatan.</li>
                <li>Peminjam bertanggung jawab penuh atas kebersihan, keutuhan, dan keamanan barang selama masa peminjaman.</li>
                <li>Pengambilan dan pengembalian barang dilakukan mandiri di Kantor Kelurahan Poris Jaya pada jam operasional kerja.</li>
            </ul>

            <label class="flex items-start gap-2.5 pt-2 text-xs text-slate-700 cursor-pointer">
                <input type="checkbox" required class="mt-0.5 rounded text-amber-600 focus:ring-amber-500">
                <span class="font-semibold">Saya telah membaca dan menyetujui seluruh ketentuan tata tertib peminjaman aset kelurahan di atas.</span>
            </label>
        </div>

        {{-- Tombol Aksi --}}
        <div class="flex items-center justify-end gap-3 pt-2">
            <a href="{{ route('warga.peminjaman.index') }}"
               class="px-5 py-2.5 rounded-xl border border-slate-300 bg-white hover:bg-slate-50 text-slate-700 font-bold text-xs transition">
                Batal
            </a>
            <button type="submit"
                    class="px-6 py-2.5 rounded-xl bg-amber-600 hover:bg-amber-700 text-white font-bold text-xs shadow-md shadow-amber-600/20 transition flex items-center gap-2">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                <span>Kirim Pengajuan Peminjaman</span>
            </button>
        </div>
    </form>

</div>

<script>
    function updateStokInfo(selectElem) {
        const selected = selectElem.options[selectElem.selectedIndex];
        const preview = document.getElementById('previewCard');
        const jumlahInput = document.getElementById('jumlah_pinjam');
        const jumlahHint = document.getElementById('jumlahHint');

        if (!selected.value) {
            preview.classList.add('hidden');
            jumlahInput.removeAttribute('max');
            jumlahHint.innerText = 'Jumlah tidak boleh melebihi stok yang tersedia.';
            return;
        }

        const stok = parseInt(selected.getAttribute('data-stok') || 0);
        const kategori = selected.getAttribute('data-kategori');
        const kondisi = selected.getAttribute('data-kondisi');
        const lokasi = selected.getAttribute('data-lokasi');

        document.getElementById('previewKategori').innerText = kategori;
        document.getElementById('previewKondisi').innerText = 'Kondisi: ' + kondisi;
        document.getElementById('previewLokasi').innerText = lokasi || 'Kantor Kelurahan';
        document.getElementById('previewStok').innerText = stok + ' Unit Tersedia';

        preview.classList.remove('hidden');
        jumlahInput.setAttribute('max', stok);
        jumlahHint.innerText = 'Stok saat ini: ' + stok + ' unit. Maksimal permohonan: ' + stok + ' unit.';
    }

    function recalculateDuration() {
        const mulaiVal = document.getElementById('tanggal_mulai').value;
        const selesaiVal = document.getElementById('tanggal_selesai_rencana').value;
        const durasiLabel = document.getElementById('durasiLabel');

        if (mulaiVal && selesaiVal) {
            const d1 = new Date(mulaiVal);
            const d2 = new Date(selesaiVal);
            const diffTime = d2 - d1;
            const diffDays = Math.ceil(diffTime / (1000 * 60 * 60 * 24)) + 1;

            if (diffDays > 0) {
                durasiLabel.innerText = diffDays + ' Hari';
            } else {
                durasiLabel.innerText = 'Tanggal selesai harus setelah tanggal mulai!';
            }
        }
    }

    // Run once on load
    document.addEventListener('DOMContentLoaded', function() {
        const select = document.getElementById('barang_inventaris_id');
        if (select && select.value) {
            updateStokInfo(select);
        }
        recalculateDuration();
    });
</script>
@endsection
