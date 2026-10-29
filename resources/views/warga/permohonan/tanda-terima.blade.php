<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tanda Terima {{ $permohonan->nomor_tiket }} — Kelurahan Poris Jaya</title>
    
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

    {{-- Tombol Aksi di Atas (Disembunyikan saat cetak) --}}
    <div class="max-w-3xl mx-auto mb-6 flex items-center justify-between no-print">
        <a href="{{ route('warga.permohonan.show', $permohonan->nomor_tiket) }}" class="inline-flex items-center gap-1.5 px-4 py-2 rounded-xl bg-white border border-slate-300 text-xs font-bold text-slate-700 hover:bg-slate-50 shadow-xs transition">
            &larr; Kembali ke Detail Permohonan
        </a>
        <button onclick="window.print()" class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl bg-[#0a2647] hover:bg-[#144272] text-white font-bold text-xs shadow-md transition">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/></svg>
            <span>Cetak Tanda Terima (PDF / Print)</span>
        </button>
    </div>

    {{-- Lembar Bukti Tanda Terima Resmi --}}
    <div class="max-w-3xl mx-auto bg-white rounded-2xl border border-slate-300 p-8 sm:p-12 shadow-sm print-card space-y-6">
        
        {{-- KOP SURAT RESMI KELURAHAN PORIS JAYA --}}
        <div class="flex items-center justify-between border-b-2 border-slate-900 pb-4 gap-4">
            <img src="{{ asset('images/logo-kota-tangerang.png') }}" alt="Logo Kota Tangerang" class="w-20 h-20 object-contain shrink-0">
            <div class="text-center flex-1 leading-snug">
                <p class="text-xs font-bold uppercase tracking-widest text-slate-700">Pemerintah Kota Tangerang</p>
                <p class="text-xs font-semibold uppercase tracking-wider text-slate-600">Kecamatan Batuceper</p>
                <h1 class="text-xl font-extrabold text-slate-950 uppercase tracking-tight">Kelurahan Poris Jaya</h1>
                <p class="text-[11px] text-slate-600 mt-1">
                    Jl. Poris Jaya Raya No. 1, Batuceper, Kota Tangerang, Banten 15122
                </p>
                <p class="text-[11px] text-slate-500">
                    Telepon: (021) 557-9876 &bull; Email: kelurahan@porisjaya.go.id &bull; Website: porisjaya.go.id
                </p>
            </div>
            <div class="w-20 hidden sm:block"></div>
        </div>

        {{-- Judul Tanda Terima & Barcode Mock --}}
        <div class="text-center space-y-1 pt-2">
            <h2 class="text-base font-extrabold uppercase tracking-wide text-slate-950 underline underline-offset-4">
                Bukti Tanda Terima Pengajuan Layanan Daring
            </h2>
            <p class="text-xs text-slate-500">Nomor Registrasi Sistem Pelayanan Terpadu</p>
            <div class="pt-2">
                <span class="inline-block px-4 py-1.5 rounded-lg bg-slate-100 border border-slate-300 font-mono text-base font-extrabold text-slate-900 tracking-wider" style="font-family: 'Courier Prime', monospace;">
                    {{ $permohonan->nomor_tiket }}
                </span>
            </div>
        </div>

        {{-- Data Pemohon --}}
        <div class="space-y-2 pt-2">
            <h3 class="text-xs font-bold uppercase tracking-wider text-slate-900 border-b border-slate-200 pb-1">
                I. Identitas Pemohon
            </h3>
            <table class="w-full text-xs">
                <tbody class="divide-y divide-slate-100">
                    <tr>
                        <td class="py-1.5 w-48 text-slate-500 font-medium">Nomor Induk Kependudukan (NIK)</td>
                        <td class="py-1.5 w-4 text-slate-400">:</td>
                        <td class="py-1.5 font-mono font-bold text-slate-900">{{ $permohonan->pemohon->nik ?? '-' }}</td>
                    </tr>
                    <tr>
                        <td class="py-1.5 text-slate-500 font-medium">Nama Lengkap Pemohon</td>
                        <td class="py-1.5 text-slate-400">:</td>
                        <td class="py-1.5 font-bold text-slate-900">{{ $permohonan->pemohon->name ?? '-' }}</td>
                    </tr>
                    <tr>
                        <td class="py-1.5 text-slate-500 font-medium">Nomor Telepon / WhatsApp</td>
                        <td class="py-1.5 text-slate-400">:</td>
                        <td class="py-1.5 text-slate-800">{{ $permohonan->pemohon->no_hp ?? '-' }}</td>
                    </tr>
                    <tr>
                        <td class="py-1.5 text-slate-500 font-medium">Wilayah RT / RW</td>
                        <td class="py-1.5 text-slate-400">:</td>
                        <td class="py-1.5 text-slate-800">RT {{ $permohonan->pemohon->rt ?? '001' }} / RW {{ $permohonan->pemohon->rw ?? '001' }}, Kel. Poris Jaya</td>
                    </tr>
                    <tr>
                        <td class="py-1.5 text-slate-500 font-medium">Alamat Domisili</td>
                        <td class="py-1.5 text-slate-400">:</td>
                        <td class="py-1.5 text-slate-800">{{ $permohonan->pemohon->alamat ?? '-' }}</td>
                    </tr>
                </tbody>
            </table>
        </div>

        {{-- Rincian Layanan --}}
        <div class="space-y-2">
            <h3 class="text-xs font-bold uppercase tracking-wider text-slate-900 border-b border-slate-200 pb-1">
                II. Rincian Permohonan Surat
            </h3>
            <table class="w-full text-xs">
                <tbody class="divide-y divide-slate-100">
                    <tr>
                        <td class="py-1.5 w-48 text-slate-500 font-medium">Jenis Pelayanan</td>
                        <td class="py-1.5 w-4 text-slate-400">:</td>
                        <td class="py-1.5 font-bold text-slate-900">{{ $permohonan->jenisLayanan->nama_layanan ?? '-' }} ({{ $permohonan->jenisLayanan->kode_layanan ?? '' }})</td>
                    </tr>
                    <tr>
                        <td class="py-1.5 text-slate-500 font-medium">Waktu Pengajuan Masuk</td>
                        <td class="py-1.5 text-slate-400">:</td>
                        <td class="py-1.5 text-slate-800">{{ $permohonan->created_at->translatedFormat('l, d F Y — H:i') }} WIB</td>
                    </tr>
                    <tr>
                        <td class="py-1.5 text-slate-500 font-medium">Estimasi Waktu Proses</td>
                        <td class="py-1.5 text-slate-400">:</td>
                        <td class="py-1.5 text-slate-800 font-semibold">{{ $permohonan->jenisLayanan->estimasi_hari ?? 1 }} Hari Kerja (Biaya: Rp 0 / Gratis)</td>
                    </tr>
                    <tr>
                        <td class="py-1.5 text-slate-500 font-medium">Keperluan / Keterangan</td>
                        <td class="py-1.5 text-slate-400">:</td>
                        <td class="py-1.5 text-slate-800 italic">"{{ $permohonan->catatan_pemohon }}"</td>
                    </tr>
                </tbody>
            </table>
        </div>

        {{-- Daftar Berkas Lampiran --}}
        <div class="space-y-2">
            <h3 class="text-xs font-bold uppercase tracking-wider text-slate-900 border-b border-slate-200 pb-1">
                III. Dokumen Persyaratan yang Dilampirkan ({{ $permohonan->dokumen->count() }} Berkas)
            </h3>
            <table class="w-full text-xs border border-slate-200 rounded-lg overflow-hidden">
                <thead class="bg-slate-50 text-slate-700">
                    <tr>
                        <th class="py-2 px-3 border-b text-left w-10">No</th>
                        <th class="py-2 px-3 border-b text-left">Nama Persyaratan</th>
                        <th class="py-2 px-3 border-b text-left">Nama File Asli</th>
                        <th class="py-2 px-3 border-b text-center w-28">Status Verifikasi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($permohonan->dokumen as $idx => $dok)
                        <tr>
                            <td class="py-2 px-3 text-slate-500">{{ $idx + 1 }}</td>
                            <td class="py-2 px-3 font-semibold text-slate-800">{{ $dok->syarat->nama_syarat ?? '-' }}</td>
                            <td class="py-2 px-3 text-slate-600 truncate max-w-xs">{{ $dok->nama_file_asli }}</td>
                            <td class="py-2 px-3 text-center">
                                <span class="font-bold text-[11px] {{ $dok->status_validasi === 'Valid' ? 'text-emerald-700' : 'text-slate-600' }}">
                                    [{{ $dok->status_validasi }}]
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="py-3 px-3 text-center text-slate-400 italic">Tidak ada berkas yang dilampirkan.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- Catatan & Ketentuan --}}
        <div class="p-4 rounded-xl bg-slate-50 border border-slate-200 text-[11px] text-slate-600 leading-relaxed space-y-1">
            <p class="font-bold text-slate-800">Ketentuan Pengambilan Surat Resmi di Kantor Kelurahan:</p>
            <ol class="list-decimal list-inside space-y-0.5 text-slate-600">
                <li>Tanda terima ini merupakan bukti sah bahwa permohonan surat Anda telah tercatat pada sistem resmi Kelurahan Poris Jaya.</li>
                <li>Setelah status permohonan dinyatakan <strong>Selesai</strong>, pemohon dapat mengambil surat fisik bertanda tangan dan cap resmi di loket pelayanan kelurahan.</li>
                <li>Harap membawa kartu identitas asli (KTP-el/KK) serta berkas pengantar RT/RW saat pengambilan dokumen fisik.</li>
            </ol>
        </div>

        {{-- Kolom Tanda Tangan --}}
        <div class="pt-6 grid grid-cols-2 text-center text-xs">
            <div class="space-y-16">
                <p class="text-slate-600">Pemohon,</p>
                <p class="font-bold text-slate-900 uppercase">({{ $permohonan->pemohon->name }})</p>
            </div>
            <div class="space-y-16">
                <div>
                    <p class="text-slate-500">Kota Tangerang, {{ date('d F Y') }}</p>
                    <p class="text-slate-600 font-medium">Petugas Loket Pelayanan,</p>
                </div>
                <div>
                    <p class="font-bold text-slate-900 uppercase">
                        ( {{ $permohonan->petugas->name ?? 'Petugas Kelurahan' }} )
                    </p>
                    <p class="text-[10px] text-slate-400">Kelurahan Poris Jaya</p>
                </div>
            </div>
        </div>

    </div>

</body>
</html>
