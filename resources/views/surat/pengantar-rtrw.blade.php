@php
    $userAktif = auth()->user();
    $kembaliUrl = match (true) {
        $userAktif && $userAktif->isPetugas() => route('petugas.permohonan.show', $permohonan->nomor_tiket),
        $userAktif && $userAktif->isLurah()   => route('lurah.permohonan.show', $permohonan->nomor_tiket),
        $userAktif && $userAktif->isRtRw()    => route('rtrw.permohonan.show', $permohonan->nomor_tiket),
        $userAktif && $userAktif->isAdmin()   => route('admin.laporan.permohonan'),
        default                               => route('warga.permohonan.show', $permohonan->nomor_tiket),
    };

    $keperluanTeks = trim(
        ($permohonan->jenisLayanan->nama_layanan ?? 'Administrasi Kelurahan')
        . ($permohonan->catatan_pemohon ? ' (' . $permohonan->catatan_pemohon . ')' : '')
    );
@endphp
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Surat Pengantar RT {{ $rtNomor }}/RW {{ $rwNomor }} — {{ $permohonan->nomor_tiket }}</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css'])

    <style>
        @page {
            size: A4 portrait;
            margin: 16mm 18mm;
        }
        @media print {
            .no-print { display: none !important; }
            body { background: #ffffff !important; padding: 0 !important; }
            .print-sheet { border: none !important; box-shadow: none !important; padding: 0 !important; max-width: 100% !important; }
        }
    </style>
</head>
<body class="bg-slate-100 text-slate-900 p-4 sm:p-8 font-sans" style="font-family: 'Plus Jakarta Sans', sans-serif;">

    {{-- Bar Navigasi Cetak / Simpan PDF (Disembunyikan saat cetak) --}}
    <div class="max-w-3xl mx-auto mb-5 flex flex-wrap items-center justify-between gap-3 no-print">
        <a href="{{ $kembaliUrl }}"
           class="inline-flex items-center gap-1.5 px-4 py-2 rounded-lg bg-white border border-slate-300 text-xs font-semibold text-slate-700 hover:bg-slate-50 transition-colors">
            <span>Kembali</span>
        </a>
        <div class="flex items-center gap-2">
            <span class="hidden sm:inline text-[11px] text-slate-500">Pilih <strong>Simpan sebagai PDF</strong> di dialog cetak untuk mengunduh PDF</span>
            <button type="button"
                    onclick="window.print()"
                    class="inline-flex items-center gap-2 px-4 py-2 rounded-lg bg-[#0d5c9f] hover:bg-[#0b4f8a] text-white font-semibold text-xs transition-colors cursor-pointer">
                <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/>
                </svg>
                <span>Cetak / Simpan PDF</span>
            </button>
        </div>
    </div>

    {{-- Lembar Surat Pengantar RT (Mengacu Format Resmi Kelurahan Poris Jaya) --}}
    <article class="max-w-3xl mx-auto bg-white rounded-xl border border-slate-300 px-8 py-10 sm:px-14 sm:py-12 shadow-2xs print-sheet space-y-6 text-[13px] leading-relaxed text-slate-900">

        {{-- KOP SURAT PENGURUS RT / RW KELURAHAN PORIS JAYA --}}
        <header class="text-center pb-3.5 border-b-[3px] border-double border-slate-900 space-y-0.5">
            <p class="text-xs sm:text-[13px] font-semibold uppercase tracking-wide text-slate-800">
                PEMERINTAH {{ strtoupper($pengaturan->nama_kelurahan ?? 'KELURAHAN PORIS JAYA') }}
            </p>
            <h1 class="text-xl sm:text-2xl font-bold uppercase tracking-wide text-slate-950">
                KETUA RT. {{ $rtNomor }} RW. {{ $rwNomor }}
            </h1>
            <p class="text-xs sm:text-[13px] text-slate-800">
                {{ $pengaturan->nama_kelurahan ?? 'Kelurahan Poris Jaya' }}, Kecamatan {{ strtoupper(str_replace('Kecamatan ', '', $pengaturan->kecamatan ?? 'BATUCEPER')) }}, {{ $pengaturan->kota ?? 'Kota Tangerang' }}
            </p>
        </header>

        {{-- JUDUL & NOMOR SURAT --}}
        <div class="text-center space-y-0.5 pt-1">
            <h2 class="text-sm sm:text-[15px] font-bold uppercase tracking-wide text-slate-950 underline underline-offset-4">
                SURAT PENGANTAR RT
            </h2>
            <p class="text-xs sm:text-[13px] font-medium text-slate-800">
                Nomor : {{ $nomorPengantar }}
            </p>
        </div>

        {{-- PARAGRAF PEMBUKA --}}
        <p class="text-xs sm:text-[13px] text-slate-800 leading-relaxed pt-1">
            Yang bertanda tangan di bawah ini, <strong>Ketua RT. {{ $rtNomor }} / RW. {{ $rwNomor }}</strong>, {{ $pengaturan->nama_kelurahan ?? 'Kelurahan Poris Jaya' }}, Kecamatan {{ strtoupper(str_replace('Kecamatan ', '', $pengaturan->kecamatan ?? 'BATUCEPER')) }}, {{ $pengaturan->kota ?? 'Kota Tangerang' }}, Provinsi Banten menyatakan bahwa :
        </p>

        {{-- DATA IDENTITAS WARGA --}}
        <table class="w-full text-xs sm:text-[13px] text-slate-900">
            <tbody>
                <tr>
                    <td class="py-1 w-48 align-top text-slate-700">Nama</td>
                    <td class="py-1 w-4 align-top">:</td>
                    <td class="py-1 font-semibold text-slate-950">{{ $permohonan->pemohon->name ?? '-' }}</td>
                </tr>
                <tr>
                    <td class="py-1 align-top text-slate-700">NIK{{ $penduduk?->no_kk ? ' / No. KK' : '' }}</td>
                    <td class="py-1 align-top">:</td>
                    <td class="py-1 font-mono text-slate-900">
                        {{ $permohonan->pemohon->nik ?? '-' }}@if($penduduk?->no_kk) / {{ $penduduk->no_kk }}@endif
                    </td>
                </tr>
                @php
                    $ttlTeks = trim(implode(', ', array_filter([
                        $penduduk?->tempat_lahir,
                        $penduduk?->tanggal_lahir?->translatedFormat('d F Y'),
                    ])));
                    $wnAgama = trim(implode(' / ', array_filter([
                        $penduduk?->kewarganegaraan ?: 'WNI',
                        $penduduk?->agama,
                    ])));
                @endphp
                @if($ttlTeks !== '')
                    <tr>
                        <td class="py-1 align-top text-slate-700">Tempat / Tanggal Lahir</td>
                        <td class="py-1 align-top">:</td>
                        <td class="py-1">{{ $ttlTeks }}</td>
                    </tr>
                @endif
                <tr>
                    <td class="py-1 align-top text-slate-700">Jenis Kelamin</td>
                    <td class="py-1 align-top">:</td>
                    <td class="py-1">{{ $jenisKelamin }}</td>
                </tr>
                <tr>
                    <td class="py-1 align-top text-slate-700">Kewarganegaraan / Agama</td>
                    <td class="py-1 align-top">:</td>
                    <td class="py-1">{{ $wnAgama }}</td>
                </tr>
                @if($penduduk?->status_perkawinan)
                    <tr>
                        <td class="py-1 align-top text-slate-700">Status Perkawinan</td>
                        <td class="py-1 align-top">:</td>
                        <td class="py-1">{{ $penduduk->status_perkawinan }}</td>
                    </tr>
                @endif
                @if($penduduk?->pekerjaan)
                    <tr>
                        <td class="py-1 align-top text-slate-700">Pekerjaan</td>
                        <td class="py-1 align-top">:</td>
                        <td class="py-1">{{ $penduduk->pekerjaan }}</td>
                    </tr>
                @endif
                <tr>
                    <td class="py-1 align-top text-slate-700">Alamat</td>
                    <td class="py-1 align-top">:</td>
                    <td class="py-1 leading-relaxed">
                        {{ $permohonan->pemohon->alamat ?? '-' }}, RT {{ $rtNomor }} / RW {{ $rwNomor }}, {{ $pengaturan->nama_kelurahan ?? 'Kelurahan Poris Jaya' }}, {{ $pengaturan->kecamatan ?? 'Kecamatan Batuceper' }}, {{ $pengaturan->kota ?? 'Kota Tangerang' }}
                    </td>
                </tr>
            </tbody>
        </table>

        {{-- PERNYATAAN KEPERLUAN --}}
        <p class="text-xs sm:text-[13px] text-slate-900 leading-relaxed pt-1">
            <strong>benar telah meminta keterangan/pengantar dari RT</strong> untuk keperluan : <strong>{{ $keperluanTeks }}</strong>.
        </p>

        {{-- KOLOM TANDA TANGAN & PENGESAHAN ELEKTRONIK BERJENJANG (KIRI: RW, KANAN: RT) --}}
        <div class="pt-6 text-xs sm:text-[13px]">
            <p class="text-slate-800 mb-2">Tangerang, {{ $tanggalSah->translatedFormat('d F Y') }}</p>

            <div class="grid grid-cols-2 gap-8 items-start">
                {{-- Kiri: Mengetahui Ketua RW --}}
                <div class="space-y-3">
                    <div>
                        <p class="text-slate-700">Mengetahui,</p>
                        <p class="font-semibold text-slate-950">Ketua RW. {{ $rwNomor }}</p>
                    </div>

                    <div class="inline-block px-3 py-2 rounded-lg border border-slate-300 bg-slate-50 text-[10px] text-slate-600 leading-snug">
                        <p class="font-bold uppercase tracking-wider text-slate-800">RUKUN WARGA {{ $rwNomor }}</p>
                        <p class="uppercase text-slate-600">{{ $pengaturan->nama_kelurahan ?? 'KELURAHAN PORIS JAYA' }}</p>
                        <p class="mt-1 text-[9.5px] text-slate-500">
                            Disahkan elektronik{{ $logRw ? ' · ' . $logRw->created_at->translatedFormat('d M Y, H:i') . ' WIB' : '' }}
                        </p>
                    </div>

                    <p class="font-semibold text-slate-950 pt-1">({{ $namaKetuaRw }})</p>
                </div>

                {{-- Kanan: Ketua RT --}}
                <div class="space-y-3 text-right">
                    <div>
                        <p class="text-transparent select-none">Mengetahui,</p>
                        <p class="font-semibold text-slate-950">Ketua RT. {{ $rtNomor }} / RW. {{ $rwNomor }}</p>
                    </div>

                    <div class="inline-block text-left px-3 py-2 rounded-lg border border-slate-300 bg-slate-50 text-[10px] text-slate-600 leading-snug">
                        <p class="font-bold uppercase tracking-wider text-slate-800">RUKUN TETANGGA {{ $rtNomor }} / RW {{ $rwNomor }}</p>
                        <p class="uppercase text-slate-600">{{ $pengaturan->nama_kelurahan ?? 'KELURAHAN PORIS JAYA' }}</p>
                        <p class="mt-1 text-[9.5px] text-slate-500">
                            Diverifikasi elektronik{{ $logRt ? ' · ' . $logRt->created_at->translatedFormat('d M Y, H:i') . ' WIB' : '' }}
                        </p>
                    </div>

                    <p class="font-semibold text-slate-950 pt-1">({{ $namaKetuaRt }})</p>
                </div>
            </div>
        </div>

        {{-- FOOTER REFERENSI ARSIP DIGITAL --}}
        <footer class="pt-5 border-t border-slate-200 flex flex-wrap items-center justify-between gap-2 text-[10px] text-slate-500">
            <span>Ref. Tiket Permohonan: <strong class="font-mono text-slate-700">{{ $permohonan->nomor_tiket }}</strong></span>
            <span>Diterbitkan elektronik melalui Sistem Pelayanan Terpadu {{ $pengaturan->nama_kelurahan ?? 'Kelurahan Poris Jaya' }}</span>
        </footer>

    </article>

</body>
</html>
