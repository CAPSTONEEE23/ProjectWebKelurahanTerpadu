@php
    $pengaturan = $pengaturan ?? \App\Models\PengaturanKelurahan::getAktif();
    $userAktif = auth()->user();
    $kembaliUrl = match (true) {
        $userAktif && $userAktif->isPetugas() => route('petugas.permohonan.show', $permohonan->nomor_tiket),
        $userAktif && $userAktif->isLurah()   => route('lurah.permohonan.show', $permohonan->nomor_tiket),
        $userAktif && $userAktif->isRtRw()    => route('rtrw.permohonan.show', $permohonan->nomor_tiket),
        $userAktif && $userAktif->isAdmin()   => route('admin.laporan.permohonan'),
        default                               => route('warga.permohonan.show', $permohonan->nomor_tiket),
    };
    $namaKelurahan = $pengaturan->nama_kelurahan ?? 'Kelurahan Poris Jaya';
    $namaKecamatan = preg_replace('/^kecamatan\s+/i', '', (string) ($pengaturan->kecamatan ?? 'Batuceper'));
    $namaKota = preg_replace('/^pemerintah\s+/i', '', (string) ($pengaturan->kota ?? 'Kota Tangerang'));
@endphp
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tanda Terima {{ $permohonan->nomor_tiket }} — {{ $namaKelurahan }}</title>

    @vite(['resources/css/app.css'])

    <style>
        @page {
            size: A4 portrait;
            margin: 16mm 18mm;
        }
        body {
            background: #f1f5f9;
            color: #000000;
            margin: 0;
            padding: 24px 16px;
        }
        .toolbar-cetak {
            max-width: 210mm;
            margin: 0 auto 20px auto;
            background: #ffffff;
            border: 1px solid #cbd5e1;
            border-radius: 12px;
            padding: 12px 16px;
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            font-family: 'Plus Jakarta Sans', system-ui, -apple-system, sans-serif;
        }
        .sheet-a4 {
            max-width: 210mm;
            min-height: 297mm;
            margin: 0 auto;
            background: #ffffff;
            border: 1px solid #94a3b8;
            box-shadow: 0 10px 25px rgba(15, 23, 42, 0.08);
            padding: 18mm 22mm;
            font-family: 'Times New Roman', Times, Georgia, serif;
            font-size: 11.5pt;
            line-height: 1.5;
            color: #000000;
            box-sizing: border-box;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }
        .kop-surat {
            display: flex;
            align-items: center;
            gap: 14px;
            padding-bottom: 10px;
            border-bottom: 3px double #000000;
            margin-bottom: 18px;
        }
        .kop-logo {
            width: 66px;
            height: 66px;
            object-fit: contain;
            flex-shrink: 0;
        }
        .kop-teks {
            flex: 1;
            text-align: center;
            line-height: 1.3;
        }
        .kop-spacer {
            width: 66px;
            flex-shrink: 0;
        }
        .judul-dokumen {
            text-align: center;
            margin: 4px 0 18px 0;
        }
        .judul-dokumen h2 {
            margin: 0;
            font-size: 13pt;
            font-weight: 700;
            text-transform: uppercase;
            text-decoration: underline;
            text-underline-offset: 4px;
            letter-spacing: 0.4px;
        }
        .judul-dokumen p {
            margin: 4px 0 0 0;
            font-size: 11pt;
        }
        .seksi-judul {
            font-size: 11.5pt;
            font-weight: 700;
            margin: 14px 0 6px 0;
            padding-bottom: 3px;
            border-bottom: 1px solid #000000;
        }
        .data-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 10px;
        }
        .data-table td {
            vertical-align: top;
            padding: 2.5px 0;
        }
        .berkas-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 6px;
            font-size: 10.5pt;
        }
        .berkas-table th,
        .berkas-table td {
            border: 1px solid #000000;
            padding: 5px 8px;
            vertical-align: top;
        }
        .berkas-table th {
            background: #f3f4f6;
            font-weight: 700;
            text-align: left;
        }
        .ketentuan-box {
            margin-top: 14px;
            padding: 10px 14px;
            border: 1px solid #000000;
            font-size: 10pt;
            line-height: 1.45;
        }
        .ketentuan-box ol {
            margin: 4px 0 0 18px;
            padding: 0;
        }
        .ketentuan-box li {
            margin-bottom: 2px;
        }
        .ttd-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 28px;
            margin-top: 26px;
            text-align: center;
        }
        .ttd-space {
            height: 68px;
        }
        .arsip-footer {
            margin-top: 20px;
            padding-top: 8px;
            border-top: 1px solid #999999;
            display: flex;
            flex-wrap: wrap;
            justify-content: space-between;
            gap: 8px;
            font-size: 8.5pt;
            color: #444444;
        }
        @media print {
            .no-print { display: none !important; }
            body { background: #ffffff !important; padding: 0 !important; }
            .sheet-a4 {
                border: none !important;
                box-shadow: none !important;
                padding: 0 !important;
                margin: 0 !important;
                max-width: 100% !important;
                min-height: 262mm !important;
            }
        }
    </style>
</head>
<body>

    {{-- Toolbar Aksi Cetak (Disembunyikan saat Print / Save PDF) --}}
    <div class="toolbar-cetak no-print">
        <div style="min-width: 0;">
            <p style="margin: 0; font-size: 12px; font-weight: 700; color: #0f172a;">
                Bukti Tanda Terima Pengajuan Surat
                <span style="font-family: monospace; font-weight: 600; color: #64748b; margin-left: 4px;">({{ $permohonan->nomor_tiket }})</span>
            </p>
            <p style="margin: 2px 0 0 0; font-size: 11px; color: #64748b;">
                Format standar dokumen A4. Gunakan tombol Cetak / Simpan PDF untuk menyimpan bukti registrasi.
            </p>
        </div>
        <div style="display: flex; align-items: center; gap: 8px; flex-shrink: 0;">
            <a href="{{ $kembaliUrl }}"
               class="inline-flex items-center px-3.5 py-1.5 rounded-lg border border-slate-300 bg-white hover:bg-slate-50 text-slate-700 text-xs font-semibold transition-colors">
                Kembali
            </a>
            <button type="button"
                    onclick="window.print()"
                    class="inline-flex items-center gap-1.5 px-4 py-1.5 rounded-lg bg-[#0d5c9f] hover:bg-[#0b4f8a] text-white text-xs font-bold transition-colors cursor-pointer">
                <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/>
                </svg>
                <span>Cetak / Simpan PDF</span>
            </button>
        </div>
    </div>

    {{-- ========== LEMBAR A4 TANDA TERIMA PENGAJUAN SURAT ========== --}}
    <article class="sheet-a4">

        <div>
            {{-- KOP SURAT RESMI KELURAHAN --}}
            <div class="kop-surat">
                <img src="{{ asset('images/logo-kota-tangerang.png') }}" alt="Logo Kota Tangerang" class="kop-logo">
                <div class="kop-teks">
                    <p style="margin: 0; font-size: 11.5pt; font-weight: 700; text-transform: uppercase;">Pemerintah {{ $namaKota }}</p>
                    <p style="margin: 0; font-size: 11pt; font-weight: 700; text-transform: uppercase;">Kecamatan {{ $namaKecamatan }}</p>
                    <p style="margin: 1px 0 0 0; font-size: 14.5pt; font-weight: 700; text-transform: uppercase;">{{ $namaKelurahan }}</p>
                    <p style="margin: 3px 0 0 0; font-size: 9pt;">
                        {{ $pengaturan->alamat_kantor ?: \App\Models\PengaturanKelurahan::ALAMAT_KANTOR }}
                    </p>
                    @if(filled($pengaturan->no_telepon) || filled($pengaturan->email_resmi))
                        <p style="margin: 0; font-size: 9pt;">
                            {!! implode(' &middot; ', array_map('e', array_filter([
                                filled($pengaturan->no_telepon) ? 'Telepon: ' . $pengaturan->no_telepon : null,
                                filled($pengaturan->email_resmi) ? 'Email: ' . $pengaturan->email_resmi : null,
                            ]))) !!}
                        </p>
                    @endif
                </div>
                <div class="kop-spacer"></div>
            </div>

            {{-- Judul & Nomor Tiket --}}
            <div class="judul-dokumen">
                <h2>Tanda Terima Pengajuan Layanan Surat</h2>
                <p>Nomor Registrasi : <strong>{{ $permohonan->nomor_tiket }}</strong></p>
            </div>

            {{-- I. Identitas Pemohon --}}
            <p class="seksi-judul">I. Identitas Pemohon</p>
            <table class="data-table">
                <tbody>
                    <tr>
                        <td style="width: 195px;">Nomor Induk Kependudukan</td>
                        <td style="width: 14px;">:</td>
                        <td style="font-weight: 700;">{{ $permohonan->pemohon->nik ?? '-' }}</td>
                    </tr>
                    <tr>
                        <td>Nama Lengkap</td>
                        <td>:</td>
                        <td style="font-weight: 700;">{{ $permohonan->pemohon->name ?? '-' }}</td>
                    </tr>
                    <tr>
                        <td>Nomor HP / WhatsApp</td>
                        <td>:</td>
                        <td>{{ $permohonan->pemohon->no_hp ?? '-' }}</td>
                    </tr>
                    <tr>
                        <td>Alamat Domisili</td>
                        <td>:</td>
                        <td>
                            {{ $permohonan->pemohon->alamat ?? '-' }},
                            RT {{ $permohonan->pemohon->rt ?? '001' }} / RW {{ $permohonan->pemohon->rw ?? '001' }},
                            {{ $namaKelurahan }}
                        </td>
                    </tr>
                </tbody>
            </table>

            {{-- II. Rincian Permohonan Surat --}}
            <p class="seksi-judul">II. Rincian Permohonan Layanan</p>
            <table class="data-table">
                <tbody>
                    <tr>
                        <td style="width: 195px;">Jenis Layanan Surat</td>
                        <td style="width: 14px;">:</td>
                        <td style="font-weight: 700;">
                            {{ $permohonan->jenisLayanan->nama_layanan ?? '-' }}
                            @if($permohonan->jenisLayanan?->kode_layanan)
                                ({{ $permohonan->jenisLayanan->kode_layanan }})
                            @endif
                        </td>
                    </tr>
                    <tr>
                        <td>Tanggal Pengajuan</td>
                        <td>:</td>
                        <td>{{ $permohonan->created_at->translatedFormat('l, d F Y, H:i') }} WIB</td>
                    </tr>
                    <tr>
                        <td>Estimasi Penyelesaian</td>
                        <td>:</td>
                        <td>{{ $permohonan->jenisLayanan->estimasi_hari ?? 1 }} hari kerja (setelah berkas dinyatakan lengkap)</td>
                    </tr>
                    <tr>
                        <td>Keperluan Pengajuan</td>
                        <td>:</td>
                        <td>{{ $permohonan->catatan_pemohon ?: '-' }}</td>
                    </tr>
                </tbody>
            </table>

            {{-- III. Daftar Berkas Persyaratan --}}
            <p class="seksi-judul">III. Daftar Berkas Persyaratan Terunggah</p>
            <table class="berkas-table">
                <thead>
                    <tr>
                        <th style="width: 34px; text-align: center;">No</th>
                        <th>Nama Persyaratan</th>
                        <th>Nama Berkas</th>
                        <th style="width: 96px; text-align: center;">Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($permohonan->dokumen as $idx => $dok)
                        <tr>
                            <td style="text-align: center;">{{ $idx + 1 }}</td>
                            <td style="font-weight: 700;">{{ $dok->syarat->nama_syarat ?? '-' }}</td>
                            <td style="word-break: break-word;">{{ $dok->nama_file_asli }}</td>
                            <td style="text-align: center;">
                                {{ $dok->status_validasi === 'Tidak Valid' ? 'Perlu Revisi' : $dok->status_validasi }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" style="text-align: center;">Belum terdapat berkas persyaratan yang diunggah.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>

            {{-- Ketentuan Pelayanan --}}
            <div class="ketentuan-box">
                <strong>Ketentuan Pelayanan:</strong>
                <ol>
                    <li>Tanda terima ini merupakan bukti resmi bahwa permohonan surat telah tercatat pada sistem {{ $namaKelurahan }}.</li>
                    <li>Setelah status dinyatakan <strong>Selesai</strong>, surat resmi ber-QR Code dapat diunduh melalui akun warga atau diambil di loket kelurahan.</li>
                    <li>Harap membawa identitas asli (KTP-el / KK) apabila mengambil salinan fisik surat di kantor kelurahan.</li>
                </ol>
            </div>

            {{-- Kolom Tanda Tangan --}}
            <div class="ttd-grid">
                <div>
                    <p style="margin: 0;">Pemohon,</p>
                    <div class="ttd-space"></div>
                    <p style="margin: 0; font-weight: 700; text-decoration: underline; text-underline-offset: 3px;">
                        {{ $permohonan->pemohon->name ?? '-' }}
                    </p>
                </div>
                <div>
                    <p style="margin: 0;">
                        Tangerang, {{ $permohonan->created_at->translatedFormat('d F Y') }}<br>
                        Petugas Loket Pelayanan,
                    </p>
                    <div class="ttd-space"></div>
                    <p style="margin: 0; font-weight: 700; text-decoration: underline; text-underline-offset: 3px;">
                        {{ $permohonan->petugas->name ?? 'Petugas Loket Kelurahan' }}
                    </p>
                </div>
            </div>
        </div>

        {{-- Footer Arsip Digital --}}
        <div class="arsip-footer">
            <span>Sistem Pelayanan Terpadu {{ $namaKelurahan }} &middot; Tiket: {{ $permohonan->nomor_tiket }}</span>
            <span>Dicetak pada {{ now()->translatedFormat('d F Y, H:i') }} WIB</span>
        </div>

    </article>

</body>
</html>
