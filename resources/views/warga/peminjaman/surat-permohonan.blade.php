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
    <title>Surat Permohonan Peminjaman {{ $peminjaman->nomor_peminjaman }} — {{ $namaKelurahan }}</title>

    @vite(['resources/css/app.css'])

    <style>
        @page {
            size: A4 portrait;
            margin: 18mm 20mm;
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
            padding: 22mm 24mm;
            font-family: 'Times New Roman', Times, Georgia, serif;
            font-size: 12pt;
            line-height: 1.55;
            color: #000000;
            box-sizing: border-box;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }
        .surat-meta {
            width: 100%;
            border-collapse: collapse;
            margin-top: 8px;
        }
        .surat-meta td {
            vertical-align: top;
            padding: 2px 0;
        }
        .surat-table {
            width: 100%;
            border-collapse: collapse;
            margin: 8px 0 14px 20px;
            width: calc(100% - 20px);
        }
        .surat-table td {
            vertical-align: top;
            padding: 2.5px 0;
        }
        .paragraf {
            text-align: justify;
            text-indent: 32px;
            margin: 0 0 10px 0;
        }
        .ttd-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 32px;
            margin-top: 32px;
            text-align: center;
        }
        .ttd-space {
            height: 76px;
        }
        .arsip-footer {
            margin-top: 28px;
            padding-top: 10px;
            border-top: 1px solid #999999;
            display: flex;
            flex-wrap: wrap;
            justify-content: space-between;
            gap: 8px;
            font-size: 9pt;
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
                min-height: 260mm !important;
            }
        }
    </style>
</head>
<body>

    {{-- Toolbar Aksi Cetak (Disembunyikan saat Print / Save PDF) --}}
    <div class="toolbar-cetak no-print">
        <div style="min-width: 0;">
            <p style="margin: 0; font-size: 12px; font-weight: 700; color: #0f172a;">
                Surat Permohonan Peminjaman Fasilitas
                <span style="font-family: monospace; font-weight: 600; color: #64748b; margin-left: 4px;">({{ $peminjaman->nomor_peminjaman }})</span>
            </p>
            <p style="margin: 2px 0 0 0; font-size: 11px; color: #64748b;">
                Format standar surat resmi A4. Pilih <strong>Simpan sebagai PDF</strong> di dialog cetak untuk mengunduh dokumen.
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

    {{-- ========== LEMBAR A4 SURAT PERMOHONAN PEMINJAMAN (HITAM-PUTIH RESMI) ========== --}}
    <article class="sheet-a4">

        <div>
            {{-- Tanggal Surat (Kanan Atas) --}}
            <p style="text-align: right; margin: 0 0 12px 0;">
                Tangerang, {{ $peminjaman->created_at->translatedFormat('d F Y') }}
            </p>

            {{-- Nomor, Lampiran, Perihal --}}
            <table class="surat-meta">
                <tbody>
                    <tr>
                        <td style="width: 88px;">Nomor</td>
                        <td style="width: 14px;">:</td>
                        <td>{{ $peminjaman->nomor_peminjaman }}</td>
                    </tr>
                    <tr>
                        <td>Lampiran</td>
                        <td>:</td>
                        <td>{{ $peminjaman->surat_permohonan ? '1 (satu) berkas pendukung' : '-' }}</td>
                    </tr>
                    <tr>
                        <td>Perihal</td>
                        <td>:</td>
                        <td style="font-weight: 700;">Permohonan Peminjaman Fasilitas Kelurahan</td>
                    </tr>
                </tbody>
            </table>

            {{-- Alamat Tujuan --}}
            <div style="margin: 18px 0 18px 0; line-height: 1.5;">
                <p style="margin: 0;">Kepada Yth.</p>
                <p style="margin: 0; font-weight: 700;">Lurah {{ str_ireplace('Kelurahan ', '', $namaKelurahan) }}</p>
                <p style="margin: 0;">c.q. Petugas Pengelola Sarana dan Prasarana</p>
                <p style="margin: 0;">di &ndash;</p>
                <p style="margin: 0; padding-left: 28px; text-decoration: underline; text-underline-offset: 3px;">Tempat</p>
            </div>

            {{-- Salam Pembuka & Identitas Pemohon --}}
            <p style="margin: 0 0 10px 0;">Dengan hormat,</p>
            <p class="paragraf">
                Saya yang bertanda tangan di bawah ini, warga {{ $namaKelurahan }}, Kecamatan {{ $namaKecamatan }}, Kota Tangerang:
            </p>

            <table class="surat-table">
                <tbody>
                    <tr>
                        <td style="width: 170px;">Nama Lengkap</td>
                        <td style="width: 14px;">:</td>
                        <td style="font-weight: 700;">{{ $peminjaman->peminjam->name ?? '-' }}</td>
                    </tr>
                    <tr>
                        <td>NIK</td>
                        <td>:</td>
                        <td>{{ $peminjaman->peminjam->nik ?? '-' }}</td>
                    </tr>
                    <tr>
                        <td>Alamat</td>
                        <td>:</td>
                        <td>
                            {{ $peminjaman->peminjam->alamat ?? '-' }},
                            RT {{ $peminjaman->peminjam->rt ?? '-' }} / RW {{ $peminjaman->peminjam->rw ?? '-' }},
                            {{ $namaKelurahan }}
                        </td>
                    </tr>
                    <tr>
                        <td>Nomor HP / WhatsApp</td>
                        <td>:</td>
                        <td>{{ $peminjaman->peminjam->no_hp ?? '-' }}</td>
                    </tr>
                </tbody>
            </table>

            {{-- Isi Permohonan & Rincian Fasilitas --}}
            <p class="paragraf">
                Dengan ini bermaksud mengajukan permohonan izin untuk meminjam dan menggunakan fasilitas milik {{ $namaKelurahan }} dengan rincian sebagai berikut:
            </p>

            <table class="surat-table">
                <tbody>
                    <tr>
                        <td style="width: 170px;">Fasilitas / Sarana</td>
                        <td style="width: 14px;">:</td>
                        <td style="font-weight: 700;">
                            {{ $peminjaman->barang->nama_barang ?? '-' }}
                            @if($peminjaman->barang?->kode_barang)
                                <span style="font-weight: 400;">({{ $peminjaman->barang->kode_barang }})</span>
                            @endif
                        </td>
                    </tr>
                    <tr>
                        <td>Kategori</td>
                        <td>:</td>
                        <td>{{ $peminjaman->barang->kategori ?? '-' }}</td>
                    </tr>
                    <tr>
                        <td>Jumlah</td>
                        <td>:</td>
                        <td>{{ $peminjaman->jumlah_pinjam }} Unit</td>
                    </tr>
                    <tr>
                        <td>Hari / Tanggal</td>
                        <td>:</td>
                        <td>{{ $jadwalText }} ({{ $peminjaman->durasi_hari }} Hari)</td>
                    </tr>
                    <tr>
                        <td>Keperluan / Kegiatan</td>
                        <td>:</td>
                        <td style="white-space: pre-line;">{{ $peminjaman->tujuan_peminjaman }}</td>
                    </tr>
                </tbody>
            </table>

            {{-- Pernyataan Tanggung Jawab & Penutup --}}
            <p class="paragraf">
                Sehubungan dengan permohonan tersebut, saya menyatakan bersedia menjaga keutuhan, kebersihan, serta keamanan fasilitas selama masa pemakaian, tidak mengalihkan penggunaan kepada pihak lain, dan menyelesaikan pemakaian tepat waktu dalam kondisi baik sesuai ketentuan yang berlaku di {{ $namaKelurahan }}.
            </p>
            <p class="paragraf">
                Demikian surat permohonan ini saya sampaikan. Atas perhatian dan izin yang Bapak/Ibu berikan, saya ucapkan terima kasih.
            </p>

            {{-- Kolom Tanda Tangan --}}
            <div class="ttd-grid">
                <div>
                    <p style="margin: 0;">Mengetahui,</p>
                    <p style="margin: 0;">Petugas Pengelola Fasilitas</p>
                    <div class="ttd-space"></div>
                    <p style="margin: 0; font-weight: 700; text-decoration: underline; text-underline-offset: 4px;">
                        {{ $peminjaman->petugas->name ?? '................................................' }}
                    </p>
                    <p style="margin: 2px 0 0 0; font-size: 10.5pt;">{{ $namaKelurahan }}</p>
                </div>

                <div>
                    <p style="margin: 0;">Hormat saya,</p>
                    <p style="margin: 0;">Pemohon,</p>
                    <div class="ttd-space"></div>
                    <p style="margin: 0; font-weight: 700; text-decoration: underline; text-underline-offset: 4px;">
                        {{ $peminjaman->peminjam->name ?? '-' }}
                    </p>
                    <p style="margin: 2px 0 0 0; font-size: 10.5pt;">
                        NIK. {{ $peminjaman->peminjam->nik ?? '-' }}
                    </p>
                </div>
            </div>
        </div>

        {{-- Catatan Arsip Elektronik (Tipis Hitam-Putih di Bawah Kertas) --}}
        <div class="arsip-footer">
            <span>Dokumen permohonan elektronik &middot; {{ $namaKelurahan }} &middot; Ref: {{ $peminjaman->nomor_peminjaman }}</span>
            <span>Tercatat: {{ $peminjaman->created_at->translatedFormat('d F Y, H:i') }} WIB</span>
        </div>

    </article>

</body>
</html>
