<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Surat Resmi {{ $arsip->nomor_surat_resmi }} — {{ $permohonan->jenisLayanan->nama_layanan ?? 'Kelurahan Poris Jaya' }}</title>

    <link rel="icon" type="image/png" href="{{ asset('images/logo-kota-tangerang.png') }}?v=2">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700&family=Tinos:ital,wght@0,400;0,700;1,400&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css'])

    <style>
        .font-surat {
            font-family: 'Times New Roman', 'Tinos', Times, serif;
        }
        .kop-divider {
            border-top: 3px solid #000000;
            border-bottom: 1px solid #000000;
            height: 5px;
        }
        @page {
            size: A4 portrait;
            margin: 18mm 20mm 16mm 22mm;
        }
        @media print {
            .no-print { display: none !important; }
            html, body {
                background: #ffffff !important;
                padding: 0 !important;
                margin: 0 !important;
                color: #000000 !important;
            }
            .sheet-a4 {
                box-shadow: none !important;
                border: none !important;
                margin: 0 !important;
                padding: 0 !important;
                max-width: 100% !important;
                width: 100% !important;
                min-height: auto !important;
            }
        }
    </style>
</head>
<body class="bg-slate-200 text-black py-6 px-4 sm:px-8">

    @php
        $pemohon = $permohonan->pemohon;
        $layanan = $permohonan->jenisLayanan;
        $kodeLayanan = strtoupper($layanan->kode_layanan ?? 'UMUM');
        $urlVerifikasi = route('verifikasi.surat', $arsip->kode_verifikasi);
        $tanggalTerbitFormatted = \Carbon\Carbon::parse($arsip->tanggal_terbit)->translatedFormat('d F Y');
        $rtPad = str_pad((string) ($pemohon->rt ?? '001'), 3, '0', STR_PAD_LEFT);
        $rwPad = str_pad((string) ($pemohon->rw ?? '001'), 3, '0', STR_PAD_LEFT);
        $namaKelurahan = $pengaturan->nama_kelurahan ?? 'Kelurahan Poris Jaya';
        $namaKecamatan = $pengaturan->kecamatan ?? 'Kecamatan Batuceper';
        $namaKota = $pengaturan->kota ?? 'Kota Tangerang';
        $namaProvinsi = $pengaturan->provinsi ?? 'Banten';

        $judulResmi = match ($kodeLayanan) {
            'SKCK'        => 'SURAT PENGANTAR SKCK',
            'DOMISILI'    => 'SURAT KETERANGAN DOMISILI',
            'SKU'         => 'SURAT KETERANGAN USAHA',
            'SKTM'        => 'SURAT KETERANGAN TIDAK MAMPU',
            'KEMATIAN'    => 'SURAT KETERANGAN KEMATIAN',
            'BELUM_NIKAH' => 'SURAT KETERANGAN BELUM MENIKAH',
            default       => strtoupper($layanan->nama_layanan ?? 'SURAT KETERANGAN'),
        };
    @endphp

    {{-- Toolbar Aksi Cetak (Disembunyikan saat Print / Save PDF) --}}
    <div class="max-w-[210mm] mx-auto mb-5 bg-white border border-slate-300 rounded-xl px-4 py-3 shadow-xs flex flex-col sm:flex-row sm:items-center justify-between gap-3 no-print" style="font-family: 'Plus Jakarta Sans', sans-serif;">
        <div class="min-w-0">
            <p class="text-xs font-bold text-[#0a2647] truncate">
                {{ $layanan->nama_layanan ?? 'Surat Keterangan Resmi' }}
                <span class="font-mono font-semibold text-slate-500 ml-1">({{ $arsip->nomor_surat_resmi }})</span>
            </p>
            <p class="text-[11px] text-slate-500 mt-0.5">
                Format standar kertas A4. Gunakan tombol Cetak / Simpan PDF untuk mengunduh dokumen.
            </p>
        </div>

        <div class="flex flex-wrap items-center gap-2 shrink-0">
            <a href="{{ $urlVerifikasi }}" target="_blank"
               class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg border border-slate-300 bg-white hover:bg-slate-50 text-slate-700 text-xs font-semibold transition-colors">
                Verifikasi QR
            </a>
            <button type="button" onclick="window.print()"
                    class="inline-flex items-center gap-1.5 px-4 py-1.5 rounded-lg bg-[#0a2647] hover:bg-[#144272] text-white text-xs font-bold transition-colors cursor-pointer">
                <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/>
                </svg>
                <span>Cetak / Simpan PDF</span>
            </button>
        </div>
    </div>

    {{-- ========== LEMBAR A4 SURAT DINAS RESMI (TATA NASKAH DINAS HITAM-PUTIH) ========== --}}
    <div class="max-w-[210mm] min-h-[297mm] mx-auto bg-white border border-slate-400 shadow-lg px-8 sm:px-14 py-10 sm:py-12 sheet-a4 font-surat text-[12pt] leading-[1.6] text-black flex flex-col justify-between">

        <div>
            {{-- 1. KOP NASKAH DINAS RESMI --}}
            <header class="mb-6">
                <div class="flex items-center gap-4 pb-2.5">
                    <img src="{{ asset('images/logo-kota-tangerang.png') }}"
                         alt="Logo Kota Tangerang"
                         class="w-[72px] h-[72px] sm:w-[82px] sm:h-[82px] object-contain shrink-0">
                    <div class="text-center flex-1 leading-tight">
                        <p class="text-[13pt] font-bold uppercase tracking-wide">PEMERINTAH {{ strtoupper($namaKota) }}</p>
                        <p class="text-[13pt] font-bold uppercase tracking-wide">{{ strtoupper($namaKecamatan) }}</p>
                        <h1 class="text-[16pt] font-bold uppercase tracking-wider mt-0.5">{{ strtoupper($namaKelurahan) }}</h1>
                        <p class="text-[9.5pt] mt-1">
                            {{ $pengaturan->alamat_kantor ?? 'Jl. Poris Jaya Raya No. 1, Batuceper, Kota Tangerang, Banten 15122' }}
                        </p>
                        <p class="text-[9pt]">
                            Telepon: {{ $pengaturan->no_telepon ?? '(021) 5579-2810' }} &middot; Pos-el: {{ $pengaturan->email_resmi ?? 'kelurahan.porisjaya@tangerangkota.go.id' }} &middot; Kode Pos: {{ $pengaturan->kode_pos ?? '15122' }}
                        </p>
                    </div>
                    <div class="w-[72px] sm:w-[82px] hidden sm:block shrink-0" aria-hidden="true"></div>
                </div>
                <div class="kop-divider"></div>
            </header>

            {{-- 2. JUDUL SURAT & NOMOR --}}
            <div class="text-center mb-6">
                <h2 class="text-[13.5pt] font-bold uppercase underline underline-offset-4 tracking-wide">
                    {{ $judulResmi }}
                </h2>
                <p class="text-[11.5pt] mt-1">
                    Nomor : {{ $arsip->nomor_surat_resmi }}
                </p>
            </div>

            {{-- 3. PARAGRAF PEMBUKA --}}
            <p class="text-justify indent-10 mb-4">
                Yang bertanda tangan di bawah ini Lurah {{ str_ireplace('Kelurahan ', '', $namaKelurahan) }}, {{ $namaKecamatan }}, {{ $namaKota }}, Provinsi {{ $namaProvinsi }}, menerangkan dengan sebenarnya bahwa:
            </p>

            {{-- 4. DATA IDENTITAS PEMOHON --}}
            <table class="w-full text-[12pt] mb-5 ml-4 sm:ml-8 border-collapse">
                <tbody>
                    <tr>
                        <td class="py-0.5 w-48 align-top">Nama Lengkap</td>
                        <td class="py-0.5 w-4 align-top text-center">:</td>
                        <td class="py-0.5 font-bold uppercase">{{ $pemohon->name ?? '-' }}</td>
                    </tr>
                    <tr>
                        <td class="py-0.5 align-top">NIK</td>
                        <td class="py-0.5 align-top text-center">:</td>
                        <td class="py-0.5 font-bold">{{ $pemohon->nik ?? '-' }}</td>
                    </tr>
                    <tr>
                        <td class="py-0.5 align-top">Kewarganegaraan</td>
                        <td class="py-0.5 align-top text-center">:</td>
                        <td class="py-0.5">Indonesia (WNI)</td>
                    </tr>
                    <tr>
                        <td class="py-0.5 align-top">RT / RW</td>
                        <td class="py-0.5 align-top text-center">:</td>
                        <td class="py-0.5">RT {{ $rtPad }} / RW {{ $rwPad }}</td>
                    </tr>
                    <tr>
                        <td class="py-0.5 align-top">Alamat</td>
                        <td class="py-0.5 align-top text-center">:</td>
                        <td class="py-0.5 pr-8">{{ $pemohon->alamat ?? '-' }}, {{ $namaKelurahan }}, {{ $namaKecamatan }}, {{ $namaKota }}</td>
                    </tr>
                    <tr>
                        <td class="py-0.5 align-top">Nomor Telepon / HP</td>
                        <td class="py-0.5 align-top text-center">:</td>
                        <td class="py-0.5">{{ $pemohon->no_hp ?? '-' }}</td>
                    </tr>
                </tbody>
            </table>

            {{-- 5. ISI REDAKSI BAKU PER JENIS SURAT --}}
            <div class="space-y-3 text-justify mb-6">
                @if($kodeLayanan === 'SKCK')
                    <p class="indent-10">
                        Berdasarkan data kependudukan dan pengantar lingkungan RT {{ $rtPad }} / RW {{ $rwPad }} setempat, nama tersebut di atas adalah benar penduduk yang berdomisili di wilayah {{ $namaKelurahan }}, {{ $namaKecamatan }}, {{ $namaKota }}, dan sepanjang pengetahuan kami yang bersangkutan berkelakuan baik serta tidak sedang terlibat perkara tindak pidana.
                    </p>
                    <p class="indent-10">
                        Surat pengantar ini diberikan kepada yang bersangkutan untuk melengkapi persyaratan pengurusan Surat Keterangan Catatan Kepolisian (SKCK) dengan keperluan: <strong>{{ $permohonan->catatan_pemohon }}</strong>.
                    </p>
                @elseif($kodeLayanan === 'DOMISILI')
                    <p class="indent-10">
                        Berdasarkan data kependudukan dan verifikasi pengantar RT {{ $rtPad }} / RW {{ $rwPad }} setempat, nama tersebut di atas adalah benar bertempat tinggal dan berdomisili pada alamat tersebut di wilayah {{ $namaKelurahan }}, {{ $namaKecamatan }}, {{ $namaKota }}.
                    </p>
                    <p class="indent-10">
                        Surat Keterangan Domisili ini diberikan kepada yang bersangkutan untuk keperluan: <strong>{{ $permohonan->catatan_pemohon }}</strong>.
                    </p>
                @elseif($kodeLayanan === 'SKU')
                    <p class="indent-10">
                        Berdasarkan pemeriksaan berkas permohonan dan verifikasi lingkungan RT {{ $rtPad }} / RW {{ $rwPad }} setempat, nama tersebut di atas adalah benar warga {{ $namaKelurahan }} yang memiliki dan menjalankan kegiatan usaha secara aktif di wilayah {{ $namaKelurahan }}, {{ $namaKecamatan }}, {{ $namaKota }}.
                    </p>
                    <p class="indent-10">
                        Surat Keterangan Usaha (SKU) ini diterbitkan atas permohonan yang bersangkutan untuk keperluan: <strong>{{ $permohonan->catatan_pemohon }}</strong>.
                    </p>
                @elseif($kodeLayanan === 'SKTM')
                    <p class="indent-10">
                        Berdasarkan surat pernyataan keluarga, pemeriksaan berkas persyaratan, serta verifikasi lingkungan RT {{ $rtPad }} / RW {{ $rwPad }} setempat, nama tersebut di atas adalah benar warga {{ $namaKelurahan }} yang termasuk dalam kategori keluarga kurang mampu / berpenghasilan rendah.
                    </p>
                    <p class="indent-10">
                        Surat Keterangan Tidak Mampu (SKTM) ini diberikan kepada yang bersangkutan untuk keperluan: <strong>{{ $permohonan->catatan_pemohon }}</strong>.
                    </p>
                @elseif($kodeLayanan === 'KEMATIAN')
                    <p class="indent-10">
                        Berdasarkan laporan resmi pihak keluarga/pelapor tersebut di atas, surat keterangan medis/lingkungan, serta verifikasi RT {{ $rtPad }} / RW {{ $rwPad }} setempat, peristiwa kematian warga yang dilaporkan telah tercatat pada buku register {{ $namaKelurahan }}, {{ $namaKecamatan }}, {{ $namaKota }}.
                    </p>
                    <p class="indent-10">
                        Surat Keterangan Kematian ini diterbitkan untuk keperluan administrasi: <strong>{{ $permohonan->catatan_pemohon }}</strong>.
                    </p>
                @elseif($kodeLayanan === 'BELUM_NIKAH')
                    <p class="indent-10">
                        Berdasarkan dokumen Kartu Keluarga, KTP-el, Surat Pernyataan Belum Pernah Menikah bermaterai, serta verifikasi RT {{ $rtPad }} / RW {{ $rwPad }} setempat, nama tersebut di atas adalah benar warga {{ $namaKelurahan }} yang sampai dengan tanggal diterbitkannya surat ini berstatus <strong>Belum Kawin / Belum Pernah Menikah</strong>.
                    </p>
                    <p class="indent-10">
                        Surat Keterangan ini diberikan kepada yang bersangkutan untuk keperluan: <strong>{{ $permohonan->catatan_pemohon }}</strong>.
                    </p>
                @else
                    <p class="indent-10">
                        Berdasarkan data kependudukan dan hasil verifikasi berkas administrasi pada {{ $namaKelurahan }}, nama tersebut di atas adalah benar warga yang berdomisili di wilayah {{ $namaKelurahan }}, {{ $namaKecamatan }}, {{ $namaKota }}.
                    </p>
                    <p class="indent-10">
                        Surat Keterangan ini diberikan kepada yang bersangkutan untuk keperluan: <strong>{{ $permohonan->catatan_pemohon }}</strong>.
                    </p>
                @endif

                <p class="indent-10">
                    Demikian surat ini dibuat dengan sebenarnya untuk dapat dipergunakan sebagaimana mestinya. Apabila di kemudian hari terdapat kekeliruan dalam data yang disampaikan pemohon, maka akan diadakan perbaikan sebagaimana mestinya.
                </p>
            </div>

            {{-- 6. BLOK TANDA TANGAN PEJABAT (STANDAR TATA NASKAH DINAS) --}}
            <div class="flex justify-end pt-4">
                <div class="w-72 text-center leading-snug">
                    <p>Tangerang, {{ $tanggalTerbitFormatted }}</p>
                    <p class="font-bold uppercase mt-1">{{ $arsip->jabatan_penandatangan ?? 'LURAH PORIS JAYA' }}</p>

                    {{-- QR Code Tanda Tangan Elektronik (Hitam-Putih Bersih, Tailwind v4 Safe) --}}
                    <div class="my-3 flex flex-col items-center justify-center">
                        <a href="{{ $urlVerifikasi }}" target="_blank" title="Pindai atau klik untuk verifikasi keaslian dokumen" class="inline-block p-1 border border-black bg-white">
                            <img src="https://api.qrserver.com/v1/create-qr-code/?size=104x104&margin=2&data={{ urlencode($urlVerifikasi) }}"
                                 alt="QR Verifikasi {{ $arsip->kode_verifikasi }}"
                                 class="w-24 h-24 object-contain block"
                                 onerror="this.classList.add('hidden'); var fb = document.getElementById('qr-fallback-svg'); if (fb) { fb.classList.remove('hidden'); fb.classList.add('flex'); }">
                            <div id="qr-fallback-svg" class="hidden w-24 h-24 flex-col items-center justify-center bg-white text-black p-1">
                                <svg class="w-14 h-14 text-black" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                                    <path d="M3 3h8v8H3V3zm2 2v4h4V5H5zm8-2h8v8h-8V3zm2 2v4h4V5h-4zM3 13h8v8H3v-8zm2 2v4h4v-4H5zm13-2h3v2h-3v-2zm-3 0h2v3h-2v-3zm3 3h3v2h-3v-2zm-3 3h2v2h-2v-2zm3 0h3v2h-3v-2z"/>
                                </svg>
                                <span class="text-[7pt] font-mono font-bold leading-none mt-1">{{ substr($arsip->kode_verifikasi, 0, 10) }}</span>
                            </div>
                        </a>
                        <p class="text-[8.5pt] italic mt-1">Ditandatangani secara elektronik</p>
                    </div>

                    <p class="font-bold underline underline-offset-2 uppercase">{{ $arsip->pejabat_penandatangan }}</p>
                    @if($arsip->nip_penandatangan)
                        <p class="text-[11pt]">NIP. {{ $arsip->nip_penandatangan }}</p>
                    @endif
                </div>
            </div>
        </div>

        {{-- 7. CATATAN KAKI VERIFIKASI ELEKTRONIK (POLOS HITAM-PUTIH STANDAR DINAS) --}}
        <footer class="mt-8 pt-2.5 border-t border-black text-[8.5pt] leading-snug text-black">
            <p>
                <strong>Catatan Verifikasi Elektronik:</strong>
                Dokumen ini diterbitkan secara resmi melalui Sistem Informasi Pelayanan {{ $namaKelurahan }} dan sah tanpa tanda tangan basah.
                Nomor Tiket: <span class="font-mono">{{ $permohonan->nomor_tiket }}</span> &middot;
                Kode Verifikasi: <span class="font-mono font-bold">{{ $arsip->kode_verifikasi }}</span> &middot;
                Tautan Validasi: <span class="font-mono">{{ $urlVerifikasi }}</span>
            </p>
        </footer>

    </div>

</body>
</html>
