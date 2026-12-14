@php
    $kotaLabel = strtoupper(preg_replace('/^pemerintah\s+/i', '', trim($pengaturan->kota ?? 'Kota Tangerang')));
    $kecamatanNama = strtoupper(preg_replace('/^kecamatan\s+/i', '', trim($pengaturan->kecamatan ?? 'Batuceper')));
    $kelurahanNama = strtoupper(preg_replace('/^kelurahan\s+/i', '', trim($pengaturan->nama_kelurahan ?? 'Poris Jaya')));
@endphp
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Rekapitulasi Peminjaman Fasilitas - Kelurahan Poris Jaya</title>
    <style>
        @page {
            size: A4 landscape;
            margin: 14mm 16mm;
        }
        * {
            box-sizing: border-box;
        }
        body {
            margin: 0;
            padding: 24px 16px 40px;
            background: #e5e7eb;
            color: #000;
            font-family: "Times New Roman", Times, Georgia, serif;
            font-size: 11pt;
            line-height: 1.4;
        }
        .toolbar {
            max-width: 297mm;
            margin: 0 auto 16px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
        }
        .btn {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 8px 16px;
            border-radius: 8px;
            font-size: 13px;
            font-weight: 600;
            text-decoration: none;
            cursor: pointer;
            border: 1px solid #cbd5e1;
            background: #fff;
            color: #1e293b;
        }
        .btn:hover {
            background: #f8fafc;
        }
        .btn-primary {
            background: #0d5c9f;
            border-color: #0d5c9f;
            color: #fff;
        }
        .btn-primary:hover {
            background: #0b4f8a;
        }
        .sheet {
            width: 297mm;
            min-height: 210mm;
            margin: 0 auto;
            background: #fff;
            padding: 14mm 16mm;
            box-shadow: 0 2px 12px rgba(0, 0, 0, 0.12);
        }
        .kop {
            display: flex;
            align-items: center;
            gap: 16px;
            padding-bottom: 10px;
            border-bottom: 3px double #000;
            margin-bottom: 16px;
        }
        .kop img {
            width: 66px;
            height: 66px;
            object-fit: contain;
            flex-shrink: 0;
        }
        .kop-text {
            flex: 1;
            text-align: center;
            padding-right: 66px;
        }
        .kop-text .baris-1 {
            font-size: 12pt;
            font-weight: 700;
            letter-spacing: 0.5px;
        }
        .kop-text .baris-2 {
            font-size: 13pt;
            font-weight: 700;
            letter-spacing: 0.5px;
        }
        .kop-text .baris-3 {
            font-size: 15pt;
            font-weight: 700;
            letter-spacing: 0.8px;
        }
        .kop-text .baris-4 {
            font-size: 9.5pt;
            margin-top: 2px;
        }
        .judul-laporan {
            text-align: center;
            margin-bottom: 14px;
        }
        .judul-laporan h1 {
            margin: 0;
            font-size: 12.5pt;
            font-weight: 700;
            text-transform: uppercase;
            text-decoration: underline;
            letter-spacing: 0.4px;
        }
        .judul-laporan p {
            margin: 4px 0 0;
            font-size: 10.5pt;
        }
        table.rekap-ringkas {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 14px;
            font-size: 10pt;
        }
        table.rekap-ringkas th,
        table.rekap-ringkas td {
            border: 1px solid #000;
            padding: 5px 8px;
            text-align: center;
        }
        table.rekap-ringkas th {
            background: #f2f2f2;
            font-weight: 700;
            text-transform: uppercase;
            font-size: 9pt;
        }
        table.rekap-ringkas td {
            font-weight: 700;
            font-size: 11pt;
        }
        table.data {
            width: 100%;
            border-collapse: collapse;
            font-size: 10pt;
        }
        table.data th,
        table.data td {
            border: 1px solid #000;
            padding: 6px 8px;
            vertical-align: top;
        }
        table.data thead th {
            background: #f2f2f2;
            font-weight: 700;
            text-align: center;
            text-transform: uppercase;
            font-size: 9pt;
        }
        .text-center { text-align: center; }
        .sub-info {
            display: block;
            font-size: 9pt;
            color: #333;
            margin-top: 2px;
        }
        .ttd-wrap {
            margin-top: 24px;
            display: flex;
            justify-content: flex-end;
            page-break-inside: avoid;
        }
        .ttd-box {
            width: 240px;
            text-align: center;
            font-size: 10.5pt;
        }
        .ttd-box .jabatan {
            font-weight: 700;
            text-transform: uppercase;
            margin-top: 2px;
        }
        .ttd-box .ruang-ttd {
            height: 68px;
        }
        .ttd-box .nama {
            font-weight: 700;
            text-decoration: underline;
            text-transform: uppercase;
        }
        .ttd-box .nip {
            font-size: 10pt;
            margin-top: 2px;
        }
        @media print {
            body {
                background: #fff;
                padding: 0;
            }
            .no-print {
                display: none !important;
            }
            .sheet {
                width: auto;
                min-height: 0;
                padding: 0;
                box-shadow: none;
            }
        }
    </style>
</head>
<body>

    <div class="toolbar no-print">
        <a href="{{ route('admin.laporan.peminjaman', request()->query()) }}" class="btn">
            &larr; Kembali ke Laporan
        </a>
        <button type="button" onclick="window.print()" class="btn btn-primary">
            Cetak / Simpan PDF
        </button>
    </div>

    <div class="sheet">
        <div class="kop">
            <img src="{{ asset('images/logo-kota-tangerang.png') }}" alt="Logo Kota Tangerang">
            <div class="kop-text">
                <div class="baris-1">PEMERINTAH {{ $kotaLabel }}</div>
                <div class="baris-2">KECAMATAN {{ $kecamatanNama }}</div>
                <div class="baris-3">KELURAHAN {{ $kelurahanNama }}</div>
                <div class="baris-4">
                    {{ $pengaturan->alamat_kantor ?: \App\Models\PengaturanKelurahan::ALAMAT_KANTOR }}
                    @if(!empty($pengaturan->no_telepon)) &bull; Telp. {{ $pengaturan->no_telepon }} @endif
                    @if(!empty($pengaturan->kode_pos)) &bull; Kode Pos {{ $pengaturan->kode_pos }} @endif
                </div>
            </div>
        </div>

        <div class="judul-laporan">
            <h1>Laporan Rekapitulasi Peminjaman Fasilitas Kelurahan</h1>
            <p>
                @if($request->filled('start_date') || $request->filled('end_date'))
                    Periode: {{ $request->start_date ? \Carbon\Carbon::parse($request->start_date)->translatedFormat('d F Y') : 'Awal' }} s.d. {{ $request->end_date ? \Carbon\Carbon::parse($request->end_date)->translatedFormat('d F Y') : 'Sekarang' }}
                @else
                    Periode: Seluruh Data Transaksi Peminjaman
                @endif
            </p>
        </div>

        <table class="rekap-ringkas">
            <thead>
                <tr>
                    <th>Total Peminjaman</th>
                    <th>Selesai</th>
                    <th>Disetujui</th>
                    <th>Sedang Digunakan</th>
                    <th>Menunggu</th>
                    <th>Ditolak</th>
                    <th>Dibatalkan Pemohon</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>{{ $rekapStatus['Total'] }}</td>
                    <td>{{ $rekapStatus['Selesai'] }}</td>
                    <td>{{ $rekapStatus['Disetujui'] ?? 0 }}</td>
                    <td>{{ $rekapStatus['Dipinjam'] }}</td>
                    <td>{{ $rekapStatus['Menunggu'] }}</td>
                    <td>{{ $rekapStatus['Ditolak'] }}</td>
                    <td>{{ $rekapStatus['Dibatalkan'] }}</td>
                </tr>
            </tbody>
        </table>

        <table class="data">
            <thead>
                <tr>
                    <th style="width: 36px;">No</th>
                    <th style="width: 150px;">Nomor Peminjaman</th>
                    <th style="width: 175px;">Nama Peminjam</th>
                    <th>Fasilitas / Sarana</th>
                    <th style="width: 80px;">Jumlah</th>
                    <th style="width: 165px;">Jadwal Pemakaian</th>
                    <th style="width: 135px;">Status</th>
                </tr>
            </thead>
            <tbody>
                @forelse($items as $idx => $it)
                    <tr>
                        <td class="text-center">{{ $idx + 1 }}</td>
                        <td><strong>{{ $it->nomor_peminjaman }}</strong></td>
                        <td>
                            {{ $it->peminjam->name ?? '-' }}
                            <span class="sub-info">{{ $it->peminjam->no_hp ?? '-' }}</span>
                        </td>
                        <td>{{ $it->barang->nama_barang ?? '-' }}</td>
                        <td class="text-center">{{ $it->jumlah_pinjam }} {{ $it->barang->satuan ?? 'unit' }}</td>
                        <td class="text-center">
                            {{ $it->tanggal_mulai ? \Carbon\Carbon::parse($it->tanggal_mulai)->format('d/m/Y') : '-' }}
                            s.d.
                            {{ $it->tanggal_selesai_rencana ? \Carbon\Carbon::parse($it->tanggal_selesai_rencana)->format('d/m/Y') : '-' }}
                        </td>
                        <td class="text-center"><strong>{{ $it->label_status }}</strong></td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center" style="padding: 20px;">
                            Tidak ada data peminjaman fasilitas dalam periode laporan ini.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        <div class="ttd-wrap">
            <div class="ttd-box">
                <div>Tangerang, {{ now()->translatedFormat('d F Y') }}</div>
                <div class="jabatan">{{ $pengaturan->jabatan_penandatangan ?? 'Lurah Poris Jaya' }}</div>
                <div class="ruang-ttd"></div>
                <div class="nama">{{ $pengaturan->nama_lurah }}</div>
                @if(!empty($pengaturan->nip_lurah))
                    <div class="nip">NIP. {{ $pengaturan->nip_lurah }}</div>
                @endif
            </div>
        </div>
    </div>

</body>
</html>
