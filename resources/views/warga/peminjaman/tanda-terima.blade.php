<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tanda Terima Peminjaman {{ $peminjaman->nomor_peminjaman }} — Kelurahan Poris Jaya</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Courier+Prime:wght@700&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css'])

    <style>
        @media print {
            .no-print { display: none !important; }
            body { background: white !important; padding: 0 !important; }
            .print-card { border: none !important; box-shadow: none !important; padding: 0 !important; }
        }
    </style>
</head>
<body class="bg-slate-100 text-slate-800 p-4 sm:p-8 font-sans" style="font-family: 'Plus Jakarta Sans', sans-serif;">

    {{-- Navigasi Cetak (Disembunyikan saat print) --}}
    <div class="max-w-3xl mx-auto mb-6 flex items-center justify-between gap-3 no-print">
        <a href="{{ route('warga.peminjaman.show', $peminjaman->nomor_peminjaman) }}"
           class="inline-flex items-center gap-1.5 px-4 py-2 rounded-lg bg-white border border-slate-300 text-xs font-semibold text-slate-700 hover:bg-slate-50 transition-colors">
            <span>Kembali</span>
        </a>
        <button onclick="window.print()"
                class="inline-flex items-center gap-2 px-4 py-2 rounded-lg bg-[#0a2647] hover:bg-[#144272] text-white font-semibold text-xs transition-colors cursor-pointer">
            <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/>
            </svg>
            <span>Cetak Tanda Terima</span>
        </button>
    </div>

    {{-- Lembar Bukti Tanda Terima Resmi --}}
    <div class="max-w-3xl mx-auto bg-white rounded-xl border border-slate-300 p-8 sm:p-12 shadow-2xs print-card space-y-6">

        {{-- KOP SURAT RESMI KELURAHAN PORIS JAYA --}}
        <div class="flex items-center justify-between border-b-2 border-slate-900 pb-4 gap-4">
            <img src="{{ asset('images/logo-kota-tangerang.png') }}" alt="Logo Kota Tangerang" class="w-16 sm:w-20 h-16 sm:h-20 object-contain shrink-0">
            <div class="text-center flex-1 leading-snug">
                <p class="text-xs font-bold uppercase tracking-widest text-slate-700">Pemerintah Kota Tangerang</p>
                <p class="text-xs font-semibold uppercase tracking-wider text-slate-600">Kecamatan Batuceper</p>
                <h1 class="text-xl font-extrabold text-slate-950 uppercase tracking-tight">Kelurahan Poris Jaya</h1>
                <p class="text-[11px] text-slate-600 mt-1">
                    Jl. Poris Jaya Raya No. 1, Batuceper, Kota Tangerang, Banten 15122
                </p>
                <p class="text-[11px] text-slate-500">
                    Telepon: (021) 557-9876 &bull; Email: kelurahan@porisjaya.go.id
                </p>
            </div>
            <div class="w-16 sm:w-20 hidden sm:block"></div>
        </div>

        {{-- Judul Tanda Terima --}}
        <div class="text-center space-y-1 pt-2">
            <h2 class="text-base font-extrabold uppercase tracking-wide text-slate-950 underline underline-offset-4">
                Tanda Terima Peminjaman Sarana &amp; Inventaris
            </h2>
            <p class="text-xs text-slate-500">Sistem Pelayanan Terpadu Kelurahan Poris Jaya</p>
            <div class="pt-2">
                <span class="inline-block px-4 py-1.5 rounded-lg bg-slate-100 border border-slate-300 font-mono text-base font-extrabold text-slate-900 tracking-wider" style="font-family: 'Courier Prime', monospace;">
                    {{ $peminjaman->nomor_peminjaman }}
                </span>
            </div>
        </div>

        {{-- I. Data Peminjam --}}
        <div class="space-y-2 pt-2">
            <h3 class="text-xs font-bold uppercase tracking-wider text-slate-900 border-b border-slate-200 pb-1">
                I. Identitas Peminjam
            </h3>
            <table class="w-full text-xs">
                <tbody class="divide-y divide-slate-100">
                    <tr>
                        <td class="py-1.5 w-48 text-slate-500 font-medium">Nomor Induk Kependudukan (NIK)</td>
                        <td class="py-1.5 w-4 text-slate-400">:</td>
                        <td class="py-1.5 font-mono font-bold text-slate-900">{{ $peminjaman->peminjam->masked_nik ?? '-' }}</td>
                    </tr>
                    <tr>
                        <td class="py-1.5 text-slate-500 font-medium">Nama Lengkap</td>
                        <td class="py-1.5 text-slate-400">:</td>
                        <td class="py-1.5 font-bold text-slate-900">{{ $peminjaman->peminjam->name ?? '-' }}</td>
                    </tr>
                    <tr>
                        <td class="py-1.5 text-slate-500 font-medium">Nomor Telepon / WhatsApp</td>
                        <td class="py-1.5 text-slate-400">:</td>
                        <td class="py-1.5 text-slate-900">{{ $peminjaman->peminjam->no_hp ?? '-' }}</td>
                    </tr>
                    <tr>
                        <td class="py-1.5 text-slate-500 font-medium">Wilayah Domisili Warga</td>
                        <td class="py-1.5 text-slate-400">:</td>
                        <td class="py-1.5 text-slate-900">
                            RT {{ $peminjaman->peminjam->rt ?? '001' }} / RW {{ $peminjaman->peminjam->rw ?? '001' }}, Kelurahan Poris Jaya
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>

        {{-- II. Rincian Peminjaman Barang --}}
        <div class="space-y-2 pt-2">
            <h3 class="text-xs font-bold uppercase tracking-wider text-slate-900 border-b border-slate-200 pb-1">
                II. Rincian Fasilitas &amp; Barang Inventaris
            </h3>
            <table class="w-full text-xs">
                <tbody class="divide-y divide-slate-100">
                    <tr>
                        <td class="py-1.5 w-48 text-slate-500 font-medium">Nama Barang / Fasilitas</td>
                        <td class="py-1.5 w-4 text-slate-400">:</td>
                        <td class="py-1.5 font-bold text-slate-900">{{ $peminjaman->barang->nama_barang ?? '-' }}</td>
                    </tr>
                    <tr>
                        <td class="py-1.5 text-slate-500 font-medium">Kode Inventaris</td>
                        <td class="py-1.5 text-slate-400">:</td>
                        <td class="py-1.5 font-mono font-bold text-slate-700">{{ $peminjaman->barang->kode_barang ?? '-' }}</td>
                    </tr>
                    <tr>
                        <td class="py-1.5 text-slate-500 font-medium">Jumlah yang Dipinjam</td>
                        <td class="py-1.5 text-slate-400">:</td>
                        <td class="py-1.5 font-extrabold text-slate-900">{{ $peminjaman->jumlah_pinjam }} Unit</td>
                    </tr>
                    <tr>
                        <td class="py-1.5 text-slate-500 font-medium">Periode Peminjaman</td>
                        <td class="py-1.5 text-slate-400">:</td>
                        <td class="py-1.5 font-bold text-slate-900">
                            {{ $peminjaman->tanggal_mulai->translatedFormat('d F Y') }} s/d {{ $peminjaman->tanggal_selesai_rencana->translatedFormat('d F Y') }} ({{ $peminjaman->durasi_hari }} Hari)
                        </td>
                    </tr>
                    <tr>
                        <td class="py-1.5 text-slate-500 font-medium">Keperluan / Tujuan Acara</td>
                        <td class="py-1.5 text-slate-400">:</td>
                        <td class="py-1.5 text-slate-800">{{ $peminjaman->tujuan_peminjaman }}</td>
                    </tr>
                    <tr>
                        <td class="py-1.5 text-slate-500 font-medium">Kondisi Saat Penyerahan</td>
                        <td class="py-1.5 text-slate-400">:</td>
                        <td class="py-1.5 font-bold text-emerald-800">{{ $peminjaman->kondisi_sebelum ?? 'Baik & Lengkap' }}</td>
                    </tr>
                    <tr>
                        <td class="py-1.5 text-slate-500 font-medium">Status Permohonan</td>
                        <td class="py-1.5 text-slate-400">:</td>
                        <td class="py-1.5 font-bold text-slate-900 uppercase">{{ $peminjaman->status }}</td>
                    </tr>
                </tbody>
            </table>
        </div>

        {{-- III. Pernyataan Tanggung Jawab --}}
        <div class="p-4 rounded-lg border border-slate-200 bg-slate-50 text-[11px] text-slate-600 leading-relaxed space-y-1">
            <span class="font-bold text-slate-800 block">Ketentuan &amp; Tanggung Jawab Peminjam:</span>
            <p>1. Peminjam bertanggung jawab memelihara, menjaga keutuhan, dan kebersihan aset selama peminjaman berlangsung.</p>
            <p>2. Barang dikembalikan tepat waktu sesuai jadwal permohonan ke Kantor Kelurahan Poris Jaya.</p>
            <p>3. Apabila terjadi kerusakan atau kehilangan barang, peminjam bersedia mengganti atau memperbaiki sesuai ketentuan yang berlaku.</p>
        </div>

        {{-- Lembar Tanda Tangan --}}
        <div class="pt-6 grid grid-cols-2 gap-8 text-center text-xs">
            <div class="space-y-16">
                <p class="text-slate-600">Peminjam / Pemohon,</p>
                <div>
                    <p class="font-bold text-slate-900 underline">{{ $peminjaman->peminjam->name ?? 'Pemohon' }}</p>
                    <p class="text-[10px] text-slate-400 font-mono">NIK: {{ $peminjaman->peminjam->masked_nik ?? '-' }}</p>
                </div>
            </div>

            <div class="space-y-16">
                <p class="text-slate-600">
                    Kota Tangerang, {{ now()->translatedFormat('d F Y') }}<br>
                    Petugas Kelurahan Poris Jaya,
                </p>
                <div>
                    <p class="font-bold text-slate-900 underline">{{ $peminjaman->petugas->name ?? 'Petugas Pelayanan' }}</p>
                    <p class="text-[10px] text-slate-400">Kelurahan Poris Jaya</p>
                </div>
            </div>
        </div>

        {{-- Footer Watermark --}}
        <div class="pt-6 border-t border-slate-200 text-center text-[10px] text-slate-400">
            Dicetak melalui Sistem Pelayanan Terpadu Kelurahan Poris Jaya pada {{ now()->translatedFormat('d F Y, H:i') }} WIB.
        </div>

    </div>

</body>
</html>
