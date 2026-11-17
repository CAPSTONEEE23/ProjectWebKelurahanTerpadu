@extends('layouts.warga', ['title' => 'Ajukan Peminjaman Fasilitas'])

@section('content')
<div class="max-w-4xl mx-auto space-y-6">

    {{-- Page Header Standar --}}
    <x-page-header
        :breadcrumbs="[
            ['label' => 'Dashboard', 'url' => route('warga.dashboard')],
            ['label' => 'Peminjaman Fasilitas', 'url' => route('warga.peminjaman.index')],
            ['label' => 'Ajukan Peminjaman'],
        ]"
        title="Formulir Peminjaman Fasilitas"
        description="Lengkapi permohonan peminjaman sarana dan prasarana kelurahan serta pastikan ketersediaan jadwal sebelum mengirim."
    >
        <x-slot:actions>
            <a href="{{ route('warga.peminjaman.katalog') }}"
               class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-lg border border-slate-200 bg-white hover:bg-slate-50 text-slate-700 font-semibold text-xs transition-colors">
                <span>Katalog &amp; Jadwal</span>
            </a>
            <a href="{{ route('warga.peminjaman.index') }}"
               class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-lg border border-slate-200 bg-white hover:bg-slate-50 text-slate-700 font-semibold text-xs transition-colors">
                <span>Kembali</span>
            </a>
        </x-slot:actions>
    </x-page-header>

    @include('components.alert')

    <form action="{{ route('warga.peminjaman.store') }}" method="POST" class="space-y-6">
        @csrf

        {{-- Bagian 1: Identitas Peminjam --}}
        <div class="bg-white rounded-xl border border-slate-200 p-5 sm:p-6 space-y-4">
            <div class="pb-3 border-b border-slate-200 flex items-center justify-between gap-2">
                <div>
                    <h2 class="text-sm font-bold text-slate-900">1. Identitas Peminjam</h2>
                    <p class="text-xs text-slate-500 mt-0.5">Data pemohon diambil dari profil akun warga terverifikasi.</p>
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 text-xs">
                <div>
                    <span class="text-slate-500 block">Nama Lengkap</span>
                    <p class="font-semibold text-slate-900 mt-0.5">{{ $user->name }}</p>
                </div>
                <div>
                    <span class="text-slate-500 block">Nomor Induk Kependudukan (NIK)</span>
                    <p class="font-semibold text-slate-900 mt-0.5">{{ $user->masked_nik }}</p>
                </div>
                <div>
                    <span class="text-slate-500 block">Nomor HP / WhatsApp</span>
                    <p class="font-semibold text-slate-900 mt-0.5">{{ $user->no_hp ?? '-' }}</p>
                </div>
                <div>
                    <span class="text-slate-500 block">Wilayah Domisili</span>
                    <p class="font-semibold text-slate-900 mt-0.5">RT {{ $user->rt ?? '001' }} / RW {{ $user->rw ?? '001' }}, Kel. Poris Jaya</p>
                </div>
            </div>
        </div>

        {{-- Bagian 2: Pilihan Fasilitas & Ketersediaan --}}
        <div class="bg-white rounded-xl border border-slate-200 p-5 sm:p-6 space-y-5">
            <div class="pb-3 border-b border-slate-200 flex flex-wrap items-center justify-between gap-2">
                <div>
                    <h2 class="text-sm font-bold text-slate-900">2. Pilih Fasilitas &amp; Jumlah Unit</h2>
                    <p class="text-xs text-slate-500 mt-0.5">Pilih sarana yang tersedia dan tentukan jumlah unit yang dibutuhkan.</p>
                </div>
                <a href="{{ route('warga.peminjaman.katalog') }}" class="text-xs font-semibold text-[#0a2647] hover:text-[#b58942] transition-colors">
                    Lihat Katalog Lengkap
                </a>
            </div>

            <div class="space-y-4 text-xs">
                <div>
                    <label for="barang_inventaris_id" class="block font-semibold text-slate-700 mb-1.5">
                        Fasilitas / Barang Inventaris <span class="text-rose-600">*</span>
                    </label>
                    <select id="barang_inventaris_id" name="barang_inventaris_id" required
                            onchange="updateFacilityAndAvailability()"
                            class="w-full text-xs px-3.5 py-2.5 rounded-lg border border-slate-300 bg-white text-slate-800 focus:outline-none focus:ring-2 focus:ring-[#144272]/20 focus:border-[#144272]">
                        <option value="">-- Pilih Fasilitas / Barang Inventaris --</option>
                        @foreach($barangList as $b)
                            <option value="{{ $b->id }}"
                                    data-stok="{{ $b->jumlah_tersedia }}"
                                    data-total="{{ $b->jumlah_total }}"
                                    data-kategori="{{ $b->kategori }}"
                                    data-kondisi="{{ $b->kondisi }}"
                                    data-lokasi="{{ $b->lokasi_penyimpanan ?? 'Kantor Kelurahan Poris Jaya' }}"
                                    {{ old('barang_inventaris_id', $barangTerpilih->id ?? '') == $b->id ? 'selected' : '' }}>
                                {{ $b->nama_barang }} — Tersedia {{ $b->jumlah_tersedia }} dari {{ $b->jumlah_total }} unit ({{ $b->kondisi }})
                            </option>
                        @endforeach
                    </select>
                    <p class="text-[11px] text-slate-500 mt-1">Hanya menampilkan fasilitas aktif yang memiliki stok tersedia di sistem.</p>
                    @error('barang_inventaris_id')
                        <p class="text-rose-600 text-[11px] mt-1 font-medium">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Informasi Fasilitas Terpilih & Jadwal Terpakai --}}
                <div id="previewCard" class="hidden p-4 rounded-lg bg-slate-50 border border-slate-200 space-y-3">
                    <div class="grid grid-cols-2 sm:grid-cols-4 gap-3 text-xs">
                        <div>
                            <span class="text-slate-500 block text-[11px]">Kategori</span>
                            <span class="font-semibold text-slate-800 mt-0.5 block" id="previewKategori">-</span>
                        </div>
                        <div>
                            <span class="text-slate-500 block text-[11px]">Kondisi Fisik</span>
                            <span class="font-semibold text-slate-800 mt-0.5 block" id="previewKondisi">-</span>
                        </div>
                        <div>
                            <span class="text-slate-500 block text-[11px]">Stok Tersedia</span>
                            <span class="font-bold text-emerald-700 mt-0.5 block" id="previewStok">-</span>
                        </div>
                        <div>
                            <span class="text-slate-500 block text-[11px]">Lokasi Pengambilan</span>
                            <span class="font-semibold text-slate-800 mt-0.5 block" id="previewLokasi">-</span>
                        </div>
                    </div>

                    <div id="previewSchedulesWrap" class="pt-3 border-t border-slate-200/80 space-y-1.5">
                        <span class="text-[11px] font-semibold text-slate-700 block">Jadwal Peminjaman Terdaftar pada Fasilitas Ini:</span>
                        <div id="previewSchedulesList" class="text-[11px] text-slate-600 space-y-1"></div>
                    </div>
                </div>

                <div>
                    <label for="jumlah_pinjam" class="block font-semibold text-slate-700 mb-1.5">
                        Jumlah Unit yang Dipinjam <span class="text-rose-600">*</span>
                    </label>
                    <input type="number" id="jumlah_pinjam" name="jumlah_pinjam" value="{{ old('jumlah_pinjam', 1) }}"
                           min="1" required
                           oninput="updateFacilityAndAvailability()"
                           placeholder="Masukkan jumlah unit yang dibutuhkan"
                           class="w-full text-xs px-3.5 py-2.5 rounded-lg border border-slate-300 bg-white text-slate-800 focus:outline-none focus:ring-2 focus:ring-[#144272]/20 focus:border-[#144272]">
                    <p class="text-[11px] text-slate-500 mt-1" id="jumlahHint">Jumlah unit tidak boleh melebihi sisa stok yang tersedia.</p>
                    @error('jumlah_pinjam')
                        <p class="text-rose-600 text-[11px] mt-1 font-medium">{{ $message }}</p>
                    @enderror
                </div>
            </div>
        </div>

        {{-- Bagian 3: Jadwal & Tujuan Peminjaman --}}
        <div class="bg-white rounded-xl border border-slate-200 p-5 sm:p-6 shadow-2xs space-y-5">
            <div class="pb-3 border-b border-slate-200">
                <h2 class="text-sm font-bold text-[#0a2647]">3. Jadwal &amp; Tujuan Peminjaman</h2>
                <p class="text-xs text-slate-500 mt-0.5">Tentukan tanggal pemakaian, tanggal pengembalian, serta keperluan acara.</p>
            </div>

            <div class="space-y-4 text-xs">
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label for="tanggal_mulai" class="block font-semibold text-slate-700 mb-1.5">
                            Tanggal Mulai Peminjaman <span class="text-rose-600">*</span>
                        </label>
                        <input type="date" id="tanggal_mulai" name="tanggal_mulai"
                               value="{{ old('tanggal_mulai', date('Y-m-d')) }}"
                               min="{{ date('Y-m-d') }}" required
                               onchange="updateFacilityAndAvailability()"
                               class="w-full text-xs px-3.5 py-2.5 rounded-lg border border-slate-300 bg-white text-slate-800 focus:outline-none focus:ring-2 focus:ring-[#144272]/20 focus:border-[#144272]">
                        @error('tanggal_mulai')
                            <p class="text-rose-600 text-[11px] mt-1 font-medium">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="tanggal_selesai_rencana" class="block font-semibold text-slate-700 mb-1.5">
                            Tanggal Rencana Pengembalian <span class="text-rose-600">*</span>
                        </label>
                        <input type="date" id="tanggal_selesai_rencana" name="tanggal_selesai_rencana"
                               value="{{ old('tanggal_selesai_rencana', date('Y-m-d')) }}"
                               min="{{ date('Y-m-d') }}" required
                               onchange="updateFacilityAndAvailability()"
                               class="w-full text-xs px-3.5 py-2.5 rounded-lg border border-slate-300 bg-white text-slate-800 focus:outline-none focus:ring-2 focus:ring-[#144272]/20 focus:border-[#144272]">
                        @error('tanggal_selesai_rencana')
                            <p class="text-rose-600 text-[11px] mt-1 font-medium">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                {{-- Ringkasan Durasi & Status Ketersediaan pada Tanggal Terpilih --}}
                <div id="availabilityBox" class="p-3.5 rounded-lg bg-slate-50 border border-slate-200 flex flex-col sm:flex-row sm:items-center justify-between gap-2">
                    <div class="space-y-0.5">
                        <span class="text-slate-600 font-medium block">Durasi Peminjaman: <strong class="text-slate-900" id="durasiLabel">1 Hari</strong></span>
                        <span class="text-[11px] text-slate-500 block" id="slotAvailabilityText">Pilih fasilitas di atas untuk memeriksa sisa unit pada tanggal terpilih.</span>
                    </div>
                </div>

                <div>
                    <label for="tujuan_peminjaman" class="block font-semibold text-slate-700 mb-1.5">
                        Tujuan Peminjaman &amp; Lokasi Kegiatan <span class="text-rose-600">*</span>
                    </label>
                    <textarea id="tujuan_peminjaman" name="tujuan_peminjaman" rows="4" required
                              placeholder="Jelaskan nama kegiatan, lokasi penggunaan, serta penanggung jawab lapangan (contoh: Kegiatan Posyandu RW 005 di Balai Warga RT 004)..."
                              class="w-full text-xs px-3.5 py-2.5 rounded-lg border border-slate-300 bg-white text-slate-800 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-[#144272]/20 focus:border-[#144272] leading-relaxed">{{ old('tujuan_peminjaman') }}</textarea>
                    <p class="text-[11px] text-slate-500 mt-1">Minimal 10 karakter. Sertakan lokasi pemakaian agar mudah diverifikasi petugas.</p>
                    @error('tujuan_peminjaman')
                        <p class="text-rose-600 text-[11px] mt-1 font-medium">{{ $message }}</p>
                    @enderror
                </div>
            </div>
        </div>

        {{-- Bagian 4: Ketentuan & Persetujuan --}}
        <div class="bg-white rounded-xl border border-slate-200 p-5 sm:p-6 shadow-2xs space-y-4">
            <h3 class="text-sm font-bold text-[#0a2647]">Ketentuan Peminjaman Sarana Kelurahan</h3>
            <ul class="text-xs text-slate-600 space-y-1.5 list-disc pl-4 leading-relaxed">
                <li>Sarana dan prasarana kelurahan diperuntukkan bagi kegiatan sosial kemasyarakatan warga dan bersifat non-komersial.</li>
                <li>Peminjam bertanggung jawab menjaga kebersihan, kelengkapan, dan keutuhan barang selama masa peminjaman.</li>
                <li>Pengambilan dan pengembalian fasilitas dilakukan di Kantor Kelurahan Poris Jaya sesuai jadwal yang telah disetujui.</li>
            </ul>

            <label class="flex items-start gap-2.5 pt-3 border-t border-slate-100 text-xs text-slate-700 cursor-pointer">
                <input type="checkbox" required class="mt-0.5 rounded border-slate-300 text-[#0a2647] focus:ring-[#144272]">
                <span class="font-medium leading-relaxed">Saya telah memeriksa ketersediaan jadwal serta menyetujui ketentuan tanggung jawab peminjaman fasilitas Kelurahan Poris Jaya.</span>
            </label>
        </div>

        {{-- Tombol Aksi --}}
        <div class="flex items-center justify-end gap-3">
            <a href="{{ route('warga.peminjaman.index') }}"
               class="px-4 py-2.5 rounded-lg border border-slate-200 bg-white hover:bg-slate-50 text-slate-700 font-semibold text-xs transition-colors">
                Batal
            </a>
            <button type="submit"
                    class="px-5 py-2.5 rounded-lg bg-[#0a2647] hover:bg-[#144272] text-white font-semibold text-xs transition-colors inline-flex items-center gap-2 cursor-pointer">
                <span>Kirim Pengajuan Peminjaman</span>
            </button>
        </div>
    </form>

</div>

<script>
    const jadwalAktifMap = @json($jadwalAktifMap ?? []);

    function updateFacilityAndAvailability() {
        const selectElem = document.getElementById('barang_inventaris_id');
        const selected = selectElem.options[selectElem.selectedIndex];
        const preview = document.getElementById('previewCard');
        const jumlahInput = document.getElementById('jumlah_pinjam');
        const jumlahHint = document.getElementById('jumlahHint');
        const mulaiVal = document.getElementById('tanggal_mulai').value;
        const selesaiVal = document.getElementById('tanggal_selesai_rencana').value;
        const durasiLabel = document.getElementById('durasiLabel');
        const slotText = document.getElementById('slotAvailabilityText');
        const availabilityBox = document.getElementById('availabilityBox');
        const schedulesList = document.getElementById('previewSchedulesList');

        // Hitung durasi hari
        let validDates = false;
        if (mulaiVal && selesaiVal) {
            const d1 = new Date(mulaiVal);
            const d2 = new Date(selesaiVal);
            const diffDays = Math.ceil((d2 - d1) / (1000 * 60 * 60 * 24)) + 1;
            if (diffDays > 0) {
                durasiLabel.innerText = diffDays + ' Hari';
                validDates = true;
            } else {
                durasiLabel.innerText = 'Tanggal pengembalian harus sama atau setelah tanggal mulai';
            }
        }

        if (!selected || !selected.value) {
            preview.classList.add('hidden');
            jumlahInput.removeAttribute('max');
            jumlahHint.innerText = 'Jumlah unit tidak boleh melebihi sisa stok yang tersedia.';
            availabilityBox.className = 'p-3.5 rounded-lg bg-slate-50 border border-slate-200 flex flex-col sm:flex-row sm:items-center justify-between gap-2';
            slotText.className = 'text-[11px] text-slate-500 block';
            slotText.innerText = 'Pilih fasilitas di atas untuk memeriksa sisa unit pada tanggal terpilih.';
            return;
        }

        const barangId = selected.value;
        const stokSistem = parseInt(selected.getAttribute('data-stok') || '0', 10);
        const totalUnit = parseInt(selected.getAttribute('data-total') || '0', 10);
        const kategori = selected.getAttribute('data-kategori') || '-';
        const kondisi = selected.getAttribute('data-kondisi') || '-';
        const lokasi = selected.getAttribute('data-lokasi') || 'Kantor Kelurahan Poris Jaya';

        document.getElementById('previewKategori').innerText = kategori;
        document.getElementById('previewKondisi').innerText = kondisi;
        document.getElementById('previewStok').innerText = stokSistem + ' dari ' + totalUnit + ' Unit';
        document.getElementById('previewLokasi').innerText = lokasi;
        preview.classList.remove('hidden');

        // Tampilkan daftar jadwal terdaftar untuk barang ini
        const jadwalBarang = jadwalAktifMap[barangId] || [];
        schedulesList.innerHTML = '';
        if (jadwalBarang.length === 0) {
            const p = document.createElement('p');
            p.className = 'text-emerald-700 font-medium';
            p.textContent = 'Belum ada jadwal peminjaman mendatang pada fasilitas ini.';
            schedulesList.appendChild(p);
        } else {
            jadwalBarang.forEach(function (j) {
                const row = document.createElement('div');
                row.className = 'flex flex-wrap items-center justify-between gap-2 py-1 px-2.5 rounded bg-white border border-slate-200';
                const left = document.createElement('span');
                left.textContent = j.mulai_label + ' – ' + j.selesai_label + ' (' + j.jumlah + ' unit)';
                const right = document.createElement('span');
                right.className = 'font-semibold text-slate-700';
                right.textContent = j.status;
                row.appendChild(left);
                row.appendChild(right);
                schedulesList.appendChild(row);
            });
        }

        // Cek ketersediaan pada rentang tanggal terpilih
        let bookedInRange = 0;
        if (validDates) {
            jadwalBarang.forEach(function (j) {
                if (j.mulai <= selesaiVal && j.selesai >= mulaiVal) {
                    bookedInRange += j.jumlah;
                }
            });
        }

        const sisaPadaTanggal = Math.max(0, Math.min(stokSistem, totalUnit - bookedInRange));
        jumlahInput.setAttribute('max', Math.max(1, sisaPadaTanggal));
        jumlahHint.innerText = 'Maksimal unit yang dapat diajukan pada jadwal terpilih: ' + sisaPadaTanggal + ' unit.';

        const requested = parseInt(jumlahInput.value || '1', 10);
        if (!validDates) {
            availabilityBox.className = 'p-3.5 rounded-lg bg-rose-50 border border-rose-200 flex flex-col sm:flex-row sm:items-center justify-between gap-2';
            slotText.className = 'text-[11px] text-rose-800 font-medium block';
            slotText.innerText = 'Periksa kembali tanggal mulai dan tanggal rencana pengembalian.';
        } else if (sisaPadaTanggal <= 0 || requested > sisaPadaTanggal) {
            availabilityBox.className = 'p-3.5 rounded-lg bg-rose-50 border border-rose-200 flex flex-col sm:flex-row sm:items-center justify-between gap-2';
            slotText.className = 'text-[11px] text-rose-800 font-medium block';
            slotText.innerText = 'Pada tanggal terpilih tersisa ' + sisaPadaTanggal + ' dari ' + totalUnit + ' unit (terpakai ' + bookedInRange + ' unit). Sesuaikan tanggal atau jumlah unit.';
        } else {
            availabilityBox.className = 'p-3.5 rounded-lg bg-emerald-50/60 border border-emerald-200 flex flex-col sm:flex-row sm:items-center justify-between gap-2';
            slotText.className = 'text-[11px] text-emerald-800 font-medium block';
            slotText.innerText = 'Fasilitas tersedia pada tanggal terpilih (' + sisaPadaTanggal + ' dari ' + totalUnit + ' unit dapat dipinjam).';
        }
    }

    document.addEventListener('DOMContentLoaded', function () {
        updateFacilityAndAvailability();
    });
</script>
@endsection
