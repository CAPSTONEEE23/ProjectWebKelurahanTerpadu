<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Surat Resmi {{ $arsip->nomor_surat_resmi }} — {{ $permohonan->jenisLayanan->nama_layanan ?? 'Kelurahan Poris Jaya' }}</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Tinos:ital,wght@0,400;0,700;1,400&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css'])

    <style>
        .font-surat {
            font-family: 'Tinos', 'Times New Roman', Times, serif;
        }
        @page {
            size: A4 portrait;
            margin: 15mm 18mm;
        }
        @media print {
            .no-print { display: none !important; }
            body {
                background: #ffffff !important;
                padding: 0 !important;
                margin: 0 !important;
            }
            .sheet-a4 {
                box-shadow: none !important;
                border: none !important;
                margin: 0 !important;
                padding: 0 !important;
                max-width: 100% !important;
                width: 100% !important;
            }
        }
    </style>
</head>
<body class="bg-slate-200 text-slate-900 py-6 px-4 sm:px-8">

    @php
        $pemohon = $permohonan->pemohon;
        $layanan = $permohonan->jenisLayanan;
        $kodeLayanan = strtoupper($layanan->kode_layanan ?? 'UMUM');
        $urlVerifikasi = route('verifikasi.surat', $arsip->kode_verifikasi);
        $tanggalTerbitFormatted = \Carbon\Carbon::parse($arsip->tanggal_terbit)->translatedFormat('d F Y');
    @endphp

    {{-- Action Toolbar (Disembunyikan saat Print / Save PDF) --}}
    <div class="max-w-4xl mx-auto mb-6 bg-[#0a2647] text-white rounded-2xl p-4 shadow-lg flex flex-col sm:flex-row sm:items-center justify-between gap-4 no-print">
        <div class="flex items-center gap-3">
            <div class="w-10 h-10 rounded-xl bg-emerald-500/20 border border-emerald-400/30 flex items-center justify-center text-emerald-300 shrink-0">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
            </div>
            <div>
                <div class="flex items-center gap-2">
                    <span class="text-xs font-extrabold uppercase tracking-wider text-emerald-300">Dokumen Resmi Kelurahan</span>
                    <span class="px-2 py-0.5 rounded bg-white/10 text-[10px] font-mono">{{ $arsip->nomor_surat_resmi }}</span>
                </div>
                <p class="text-xs text-slate-300 mt-0.5">
                    Gunakan tombol <strong>Cetak / Simpan PDF</strong> untuk mengunduh lembar surat ukuran A4.
                </p>
            </div>
        </div>

        <div class="flex flex-wrap items-center gap-2 shrink-0">
            <a href="{{ $urlVerifikasi }}" target="_blank"
               class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl bg-white/10 hover:bg-white/20 text-white text-xs font-bold border border-white/15 transition">
                <svg class="w-4 h-4 text-emerald-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v1m6 11h2m-6 0h-2v4m0-11v3m0 0h.01M12 12h4.01M16 20h4M4 12h4m12 0h.01M5 8h2a1 1 0 001-1V5a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1zm12 0h2a1 1 0 001-1V5a1 1 0 00-1-1h-2a1 1 0 00-1 1v2a1 1 0 001 1zM5 20h2a1 1 0 001-1v-2a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1z"/></svg>
                <span>Cek Halaman Validasi QR</span>
            </a>

            <button onclick="window.print()"
                    class="inline-flex items-center gap-2 px-4 py-2 rounded-xl bg-emerald-500 hover:bg-emerald-400 text-slate-950 font-extrabold text-xs shadow-md transition cursor-pointer">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/></svg>
                <span>Cetak / Simpan PDF</span>
            </button>
        </div>
    </div>

    {{-- Lembar Kertas A4 Surat Dinas Resmi --}}
    <div class="max-w-4xl mx-auto bg-white rounded-xl border border-slate-300 shadow-xl p-8 sm:p-14 sheet-a4 font-surat text-[13pt] leading-relaxed text-black">

        {{-- 1. KOP SURAT RESMI PEMERINTAH KOTA TANGERANG --}}
        <div class="flex items-center justify-between border-b-4 border-double border-black pb-3.5 mb-6 gap-4">
            <img src="{{ asset('images/logo-kota-tangerang.png') }}" alt="Logo Kota Tangerang" class="w-20 h-20 sm:w-24 sm:h-24 object-contain shrink-0">
            <div class="text-center flex-1 leading-tight">
                <p class="text-[13pt] font-bold uppercase tracking-wider">PEMERINTAH {{ strtoupper($pengaturan->kota ?? 'KOTA TANGERANG') }}</p>
                <p class="text-[13pt] font-bold uppercase tracking-wider">{{ strtoupper($pengaturan->kecamatan ?? 'KECAMATAN BATUCEPER') }}</p>
                <h1 class="text-[17pt] font-bold uppercase tracking-wide mt-0.5">{{ strtoupper($pengaturan->nama_kelurahan ?? 'KELURAHAN PORIS JAYA') }}</h1>
                <p class="text-[10pt] mt-1 font-normal">
                    {{ $pengaturan->alamat_kantor ?? 'Jl. Poris Jaya Raya No. 1, Batuceper, Kota Tangerang, Banten 15122' }}
                </p>
                <p class="text-[9.5pt] font-normal">
                    Telp: {{ $pengaturan->no_telepon ?? '(021) 5579-2810' }} &bull; Email: {{ $pengaturan->email_resmi ?? 'kelurahan.porisjaya@tangerangkota.go.id' }} &bull; Kode Pos: {{ $pengaturan->kode_pos ?? '15122' }}
                </p>
            </div>
            <div class="w-16 hidden sm:block"></div>
        </div>

        {{-- 2. JUDUL SURAT & NOMOR AGENDA RESMI --}}
        <div class="text-center mb-6">
            <h2 class="text-[14pt] font-bold uppercase underline underline-offset-4 tracking-wide">
                {{ strtoupper($layanan->nama_layanan ?? 'SURAT KETERANGAN KELURAHAN') }}
            </h2>
            <p class="text-[11.5pt] mt-1">
                Nomor : <span class="font-bold">{{ $arsip->nomor_surat_resmi }}</span>
            </p>
        </div>

        {{-- 3. PARAGRAF PEMBUKA --}}
        <p class="text-justify indent-10 mb-4 text-[12pt]">
            Yang bertanda tangan di bawah ini Lurah Poris Jaya, Kecamatan Batuceper, Kota Tangerang, Provinsi Banten, menerangkan dengan sebenarnya bahwa:
        </p>

        {{-- 4. BIODATA WARGA PEMOHON --}}
        <table class="w-full text-[12pt] mb-5 ml-2 sm:ml-6">
            <tbody>
                <tr>
                    <td class="py-0.5 w-52 align-top">Nama Lengkap</td>
                    <td class="py-0.5 w-4 align-top">:</td>
                    <td class="py-0.5 font-bold uppercase">{{ $pemohon->name ?? '-' }}</td>
                </tr>
                <tr>
                    <td class="py-0.5 align-top">NIK Kependudukan</td>
                    <td class="py-0.5 align-top">:</td>
                    <td class="py-0.5 font-bold">{{ $pemohon->nik ?? '-' }}</td>
                </tr>
                <tr>
                    <td class="py-0.5 align-top">Kewarganegaraan</td>
                    <td class="py-0.5 align-top">:</td>
                    <td class="py-0.5">Indonesia (WNI)</td>
                </tr>
                <tr>
                    <td class="py-0.5 align-top">Lingkungan RT / RW</td>
                    <td class="py-0.5 align-top">:</td>
                    <td class="py-0.5">
                        RT {{ str_pad($pemohon->rt ?? '001', 3, '0', STR_PAD_LEFT) }} / RW {{ str_pad($pemohon->rw ?? '001', 3, '0', STR_PAD_LEFT) }}
                        @if($pemohon->wilayahRw && $pemohon->wilayahRw->nama_ketua_rw)
                            (Lingkungan Ketua RW: {{ $pemohon->wilayahRw->nama_ketua_rw }})
                        @endif
                    </td>
                </tr>
                <tr>
                    <td class="py-0.5 align-top">Alamat Tempat Tinggal</td>
                    <td class="py-0.5 align-top">:</td>
                    <td class="py-0.5 pr-6">{{ $pemohon->alamat ?? '-' }}, Kelurahan Poris Jaya, Kecamatan Batuceper, Kota Tangerang</td>
                </tr>
                <tr>
                    <td class="py-0.5 align-top">Nomor Kontak / HP</td>
                    <td class="py-0.5 align-top">:</td>
                    <td class="py-0.5">{{ $pemohon->no_hp ?? '-' }}</td>
                </tr>
            </tbody>
        </table>

        {{-- 5. ISI REDAKSI SURAT DINAMIS SESUAI JENIS LAYANAN --}}
        <div class="space-y-3 text-justify text-[12pt] mb-6">
            @if($kodeLayanan === 'SKCK')
                <p class="indent-10">
                    Berdasarkan pemeriksaan berkas administrasi kependudukan serta data yang tercatat pada Kelurahan Poris Jaya, nama tersebut di atas adalah benar warga yang berdomisili di wilayah Kelurahan Poris Jaya dan sepanjang pengetahuan kami berkelakuan baik dalam kehidupan bermasyarakat.
                </p>
                <p class="indent-10">
                    Surat Pengantar ini diberikan kepada yang bersangkutan untuk keperluan: <strong>"{{ $permohonan->catatan_pemohon }}"</strong> (Pengurusan Surat Keterangan Catatan Kepolisian / SKCK pada Kepolisian Republik Indonesia).
                </p>
            @elseif($kodeLayanan === 'DOMISILI')
                <p class="indent-10">
                    Berdasarkan data kependudukan dan pemeriksaan berkas persyaratan yang dilampirkan, nama tersebut di atas adalah benar penduduk yang saat ini bertempat tinggal / berdomisili tetap pada alamat tersebut di wilayah Kelurahan Poris Jaya, Kecamatan Batuceper, Kota Tangerang.
                </p>
                <p class="indent-10">
                    Surat Keterangan Domisili ini diterbitkan untuk memenuhi keperluan: <strong>"{{ $permohonan->catatan_pemohon }}"</strong>.
                </p>
            @elseif($kodeLayanan === 'SKU')
                <p class="indent-10">
                    Berdasarkan pemeriksaan berkas permohonan dan keterangan lingkungan setempat, nama tersebut di atas adalah benar warga Kelurahan Poris Jaya yang memiliki dan menjalankan kegiatan Usaha Mikro/Kecil/Mandiri di wilayah Kelurahan Poris Jaya.
                </p>
                <p class="indent-10">
                    Adapun maksud dan rincian keperluan penerbitan Surat Keterangan Usaha (SKU) ini adalah: <strong>"{{ $permohonan->catatan_pemohon }}"</strong>.
                </p>
            @elseif($kodeLayanan === 'SKTM')
                <p class="indent-10">
                    Berdasarkan verifikasi dokumen persyaratan dan surat pernyataan kondisi sosial ekonomi keluarga, nama tersebut di atas adalah benar warga Kelurahan Poris Jaya yang tergolong keluarga pra-sejahtera / berpenghasilan tidak tetap (kurang mampu).
                </p>
                <p class="indent-10">
                    Surat Keterangan Tidak Mampu (SKTM) ini diberikan untuk dipergunakan sebagaimana mestinya dalam keperluan: <strong>"{{ $permohonan->catatan_pemohon }}"</strong>.
                </p>
            @elseif($kodeLayanan === 'KEMATIAN')
                <p class="indent-10">
                    Berdasarkan laporan resmi pihak keluarga/ahli waris beserta dokumen surat keterangan medis/lingkungan yang telah diverifikasi, laporan peristiwa kematian warga telah tercatat dalam buku register Kelurahan Poris Jaya dengan rincian keperluan/keterangan: <strong>"{{ $permohonan->catatan_pemohon }}"</strong>.
                </p>
            @elseif($kodeLayanan === 'BELUM_NIKAH')
                <p class="indent-10">
                    Berdasarkan dokumen Kartu Keluarga, KTP-el, serta Surat Pernyataan Belum Pernah Menikah bermaterai yang bersangkutan, nama tersebut di atas adalah benar warga Kelurahan Poris Jaya yang hingga saat surat ini diterbitkan berstatus <strong>Belum Kawin / Belum Pernah Menikah</strong>.
                </p>
                <p class="indent-10">
                    Surat Keterangan ini diberikan untuk keperluan: <strong>"{{ $permohonan->catatan_pemohon }}"</strong>.
                </p>
            @else
                <p class="indent-10">
                    Berdasarkan hasil verifikasi berkas persyaratan administrasi pada Sistem Pelayanan Terpadu Kelurahan Poris Jaya, nama tersebut di atas adalah benar warga Kelurahan Poris Jaya, Kecamatan Batuceper, Kota Tangerang.
                </p>
                <p class="indent-10">
                    Surat Keterangan ini diterbitkan untuk keperluan: <strong>"{{ $permohonan->catatan_pemohon }}"</strong>.
                </p>
            @endif

            <p class="indent-10">
                Demikian Surat Keterangan ini dibuat dengan sebenarnya untuk dapat dipergunakan sebagaimana mestinya. Apabila di kemudian hari terdapat kekeliruan dalam data yang disampaikan pemohon, maka akan diadakan perbaikan sesuai ketentuan yang berlaku.
            </p>
        </div>

        {{-- 6. BLOK TANDA TANGAN LURAH & QR CODE KEASLIAN SURAT --}}
        <div class="grid grid-cols-12 items-end pt-4 gap-4">

            {{-- Kiri: Kotak Informasi Verifikasi Elektronik --}}
            <div class="col-span-6 sm:col-span-7">
                <div class="border border-slate-400 rounded-lg p-3 max-w-xs font-sans text-[8.5pt] leading-snug text-slate-700 space-y-1.5 bg-slate-50/60">
                    <div class="flex items-center gap-1.5 font-extrabold text-slate-900 uppercase tracking-wider text-[8pt] border-b border-slate-300 pb-1">
                        <svg class="w-3.5 h-3.5 text-slate-800 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                        </svg>
                        <span>Legalisasi &amp; Verifikasi Digital</span>
                    </div>
                    <p>
                        Nomor Tiket: <strong class="font-mono text-slate-900">{{ $permohonan->nomor_tiket }}</strong><br>
                        Kode Validasi: <strong class="font-mono text-slate-900">{{ $arsip->kode_verifikasi }}</strong>
                    </p>
                    <p class="text-[7.5pt] text-slate-600">
                        Pindai (scan) QR Code di samping kanan atau kunjungi halaman verifikasi resmi kelurahan untuk memeriksa keaslian dokumen ini.
                    </p>
                </div>
            </div>

            {{-- Kanan: Tanda Tangan Lurah + QR Code --}}
            <div class="col-span-6 sm:col-span-5 text-center text-[11.5pt] leading-snug">
                <p>Dikeluarkan di : Kota Tangerang</p>
                <p>Pada Tanggal : {{ $tanggalTerbitFormatted }}</p>
                <p class="font-bold uppercase mt-1">{{ $arsip->jabatan_penandatangan ?? 'LURAH PORIS JAYA' }}</p>

                {{-- QR Code TTE Box --}}
                <div class="my-2.5 flex flex-col items-center justify-center">
                    <a href="{{ $urlVerifikasi }}" target="_blank" title="Klik atau Scan untuk Verifikasi Keaslian Dokumen" class="inline-block p-1.5 bg-white border border-slate-400 rounded-lg shadow-2xs">
                        <img src="https://api.qrserver.com/v1/create-qr-code/?size=110x110&margin=2&data={{ urlencode($urlVerifikasi) }}"
                             alt="QR Verifikasi {{ $arsip->kode_verifikasi }}"
                             class="w-24 h-24 object-contain mx-auto"
                             onerror="this.style.display='none'; document.getElementById('qr-fallback-svg').classList.remove('hidden');">
                        {{-- Fallback SVG jika tanpa internet saat offline --}}
                        <div id="qr-fallback-svg" class="hidden w-24 h-24 flex flex-col items-center justify-center bg-slate-50 text-slate-800 p-1 font-sans">
                            <svg class="w-14 h-14 text-slate-900" viewBox="0 0 24 24" fill="currentColor">
                                <path d="M3 3h8v8H3V3zm2 2v4h4V5H5zm8-2h8v8h-8V3zm2 2v4h4V5h-4zM3 13h8v8H3v-8zm2 2v4h4v-4H5zm13-2h3v2h-3v-2zm-3 0h2v3h-2v-3zm3 3h3v2h-3v-2zm-3 3h2v2h-2v-2zm3 0h3v2h-3v-2z"/>
                            </svg>
                            <span class="text-[6.5pt] font-mono font-bold leading-none mt-0.5">{{ substr($arsip->kode_verifikasi, 0, 10) }}</span>
                        </div>
                    </a>
                    <span class="inline-flex items-center justify-center gap-1 font-sans text-[7.5pt] text-emerald-800 font-bold mt-1">
                        <svg class="w-3 h-3 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/>
                        </svg>
                        <span>Ditandatangani Secara Elektronik</span>
                    </span>
                </div>

                <p class="font-bold underline underline-offset-2 uppercase">{{ $arsip->pejabat_penandatangan }}</p>
                @if($arsip->nip_penandatangan)
                    <p class="text-[10.5pt]">NIP. {{ $arsip->nip_penandatangan }}</p>
                @endif
            </div>

        </div>

        {{-- 7. FOOTER CATATAN UU ITE --}}
        <div class="mt-8 pt-3 border-t border-slate-300 font-sans text-[8pt] text-slate-500 flex flex-col sm:flex-row sm:items-center justify-between gap-2">
            <p>
                Sesuai dengan ketentuan peraturan perundang-undangan yang berlaku, dokumen ini telah disahkan melalui Sistem Informasi Pelayanan Kelurahan Terpadu Poris Jaya dan memiliki kekuatan hukum yang sah.
            </p>
            <span class="font-mono text-[7.5pt] text-slate-400 shrink-0">
                URL Validasi: {{ $urlVerifikasi }}
            </span>
        </div>

    </div>

</body>
</html>

