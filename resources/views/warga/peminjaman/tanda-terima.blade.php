@php
    $pengaturan = $pengaturan ?? \App\Models\PengaturanKelurahan::getAktif();
    $userAktif = auth()->user();
    $kembaliUrl = match (true) {
        $userAktif && $userAktif->isPetugas() => route('petugas.peminjaman.show', $peminjaman->nomor_peminjaman),
        $userAktif && ($userAktif->isAdmin() || $userAktif->isLurah()) => route('admin.laporan.peminjaman'),
        default => route('warga.peminjaman.show', $peminjaman->nomor_peminjaman),
    };
    $namaKelurahan = $pengaturan->nama_kelurahan ?? 'Kelurahan Poris Jaya';
    $namaKecamatan = preg_replace('/^kecamatan\s+/i', '', (string) ($pengaturan->kecamatan ?? 'Batuceper'));
    $namaKota = preg_replace('/^pemerintah\s+/i', '', (string) ($pengaturan->kota ?? 'Kota Tangerang'));
    $tanggalMulai = $peminjaman->tanggal_mulai;
    $tanggalSelesai = $peminjaman->tanggal_selesai_rencana;
    $jadwalText = $tanggalMulai->isSameDay($tanggalSelesai)
        ? $tanggalMulai->translatedFormat('l, d F Y')
        : $tanggalMulai->translatedFormat('d F Y') . ' s.d. ' . $tanggalSelesai->translatedFormat('d F Y');
@endphp
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tanda Terima Peminjaman {{ $peminjaman->nomor_peminjaman }} — {{ $namaKelurahan }}</title>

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
        .ketentuan-box {
            margin-top: 16px;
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
            margin-top: 28px;
            text-align: center;
        }
        .ttd-space {
            height: 70px;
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
                Bukti Tanda Terima Peminjaman Fasilitas
                <span style="font-family: monospace; font-weight: 600; color: #64748b; margin-left: 4px;">({{ $peminjaman->nomor_peminjaman }})</span>
            </p>
            <p style="margin: 2px 0 0 0; font-size: 11px; color: #64748b;">
                Format standar dokumen A4. Tunjukkan bukti ini kepada petugas saat memulai pemakaian fasilitas.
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

    {{-- ========== LEMBAR A4 TANDA TERIMA PEMINJAMAN FASILITAS ========== --}}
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

            {{-- Judul & Nomor Registrasi --}}
            <div class="judul-dokumen">
                <h2>Tanda Terima Peminjaman Fasilitas Kelurahan</h2>
                <p>Nomor Registrasi : <strong>{{ $peminjaman->nomor_peminjaman }}</strong></p>
            </div>

            {{-- I. Identitas Peminjam --}}
            <p class="seksi-judul">I. Identitas Peminjam</p>
            <table class="data-table">
                <tbody>
                    <tr>
                        <td style="width: 195px;">Nomor Induk Kependudukan</td>
                        <td style="width: 14px;">:</td>
                        <td style="font-weight: 700;">{{ $peminjaman->peminjam->nik ?? '-' }}</td>
                    </tr>
                    <tr>
                        <td>Nama Lengkap</td>
                        <td>:</td>
                        <td style="font-weight: 700;">{{ $peminjaman->peminjam->name ?? '-' }}</td>
                    </tr>
                    <tr>
                        <td>Nomor HP / WhatsApp</td>
                        <td>:</td>
                        <td>{{ $peminjaman->peminjam->no_hp ?? '-' }}</td>
                    </tr>
                    <tr>
                        <td>Alamat Domisili</td>
                        <td>:</td>
                        <td>
                            {{ $peminjaman->peminjam->alamat ?? '-' }},
                            RT {{ $peminjaman->peminjam->rt ?? '001' }} / RW {{ $peminjaman->peminjam->rw ?? '001' }},
                            {{ $namaKelurahan }}
                        </td>
                    </tr>
                </tbody>
            </table>

            {{-- II. Rincian Fasilitas & Jadwal Pemakaian --}}
            <p class="seksi-judul">II. Rincian Fasilitas &amp; Jadwal Pemakaian</p>
            <table class="data-table">
                <tbody>
                    <tr>
                        <td style="width: 195px;">Nama Fasilitas / Sarana</td>
                        <td style="width: 14px;">:</td>
                        <td style="font-weight: 700;">
                            {{ $peminjaman->barang->nama_barang ?? '-' }}
                            @if($peminjaman->barang?->kode_barang)
                                <span style="font-weight: 400;">({{ $peminjaman->barang->kode_barang }})</span>
                            @endif
                        </td>
                    </tr>
                    <tr>
                        <td>Jumlah Unit</td>
                        <td>:</td>
                        <td style="font-weight: 700;">{{ $peminjaman->jumlah_pinjam }} Unit</td>
                    </tr>
                    <tr>
                        <td>Jadwal Pemakaian</td>
                        <td>:</td>
                        <td>{{ $jadwalText }} ({{ $peminjaman->durasi_hari }} Hari)</td>
                    </tr>
                    <tr>
                        <td>Keperluan / Kegiatan</td>
                        <td>:</td>
                        <td>{{ $peminjaman->tujuan_peminjaman }}</td>
                    </tr>
                    <tr>
                        <td>Kondisi Awal Fasilitas</td>
                        <td>:</td>
                        <td>{{ $peminjaman->kondisi_sebelum ?? 'Baik, bersih, dan siap digunakan' }}</td>
                    </tr>
                    <tr>
                        <td>Status Peminjaman</td>
                        <td>:</td>
                        <td style="font-weight: 700;">{{ $peminjaman->label_status }}</td>
                    </tr>
                </tbody>
            </table>

            {{-- III. Ketentuan & Tanggung Jawab --}}
            <div class="ketentuan-box">
                <strong>Ketentuan &amp; Tanggung Jawab Peminjam:</strong>
                <ol>
                    <li>Peminjam bertanggung jawab menjaga keutuhan, kebersihan, dan keamanan fasilitas selama masa pemakaian berlangsung.</li>
                    <li>Pemakaian fasilitas wajib diselesaikan tepat waktu sesuai jadwal yang disetujui oleh {{ $namaKelurahan }}.</li>
                    <li>Apabila terjadi kerusakan atau kehilangan akibat kelalaian pemakaian, peminjam bersedia bertanggung jawab sesuai ketentuan yang berlaku.</li>
                </ol>
            </div>

            {{-- Kolom Tanda Tangan --}}
            <div class="ttd-grid">
                <div>
                    <p style="margin: 0;">Peminjam / Penanggung Jawab,</p>
                    <div class="ttd-space"></div>
                    <p style="margin: 0; font-weight: 700; text-decoration: underline; text-underline-offset: 3px;">
                        {{ $peminjaman->peminjam->name ?? '-' }}
                    </p>
                    <p style="margin: 2px 0 0 0; font-size: 9.5pt;">NIK. {{ $peminjaman->peminjam->nik ?? '-' }}</p>
                </div>
                <div>
                    <p style="margin: 0;">
                        Tangerang, {{ now()->translatedFormat('d F Y') }}<br>
                        Petugas Pengelola Fasilitas,
                    </p>
                    <div class="ttd-space"></div>
                    <p style="margin: 0; font-weight: 700; text-decoration: underline; text-underline-offset: 3px;">
                        {{ $peminjaman->petugas->name ?? 'Petugas Pengelola Fasilitas' }}
                    </p>
                    <p style="margin: 2px 0 0 0; font-size: 9.5pt;">{{ $namaKelurahan }}</p>
                </div>
            </div>
        </div>

        {{-- Footer Arsip Digital --}}
        <div class="arsip-footer">
            <span>Sistem Pelayanan Terpadu {{ $namaKelurahan }} &middot; Ref: {{ $peminjaman->nomor_peminjaman }}</span>
            <span>Dicetak pada {{ now()->translatedFormat('d F Y, H:i') }} WIB</span>
        </div>

    </article>

</body>
</html>
