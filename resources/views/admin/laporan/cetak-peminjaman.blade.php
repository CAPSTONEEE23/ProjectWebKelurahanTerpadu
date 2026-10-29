<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rekap Peminjaman Aset - Kelurahan Poris Jaya</title>
    @vite(['resources/css/app.css'])
    <style>
        @media print {
            .no-print { display: none !important; }
            body { background: white !important; padding: 0 !important; }
            .print-container { box-shadow: none !important; border: none !important; padding: 0 !important; max-width: 100% !important; }
        }
    </style>
</head>
<body class="bg-slate-100 text-slate-800 p-4 sm:p-8 font-serif">

    <!-- Action Bar (No Print) -->
    <div class="max-w-5xl mx-auto mb-6 flex items-center justify-between no-print font-sans">
        <a href="{{ route('admin.laporan.peminjaman') }}" class="px-4 py-2 rounded-xl bg-white border border-slate-200 text-xs font-bold text-slate-700 hover:bg-slate-50 transition">
            &larr; Kembali ke Panel Admin
        </a>
        <button onclick="window.print()" class="px-5 py-2 rounded-xl bg-purple-700 hover:bg-purple-800 text-white text-xs font-bold shadow-md transition flex items-center gap-2">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/></svg>
            <span>Cetak Dokumen / Simpan PDF</span>
        </button>
    </div>

    <!-- Printable Paper Sheet -->
    <div class="max-w-5xl mx-auto bg-white p-8 sm:p-12 rounded-3xl border border-slate-200 shadow-sm print-container space-y-6">

        <!-- Kop Surat Resmi -->
        <div class="flex items-center gap-5 pb-4 border-b-4 border-double border-slate-900 text-center font-sans">
            <img src="{{ asset('images/logo-kota-tangerang.png') }}" alt="Logo Kota Tangerang" class="w-20 h-20 object-contain shrink-0">
            <div class="flex-1 space-y-0.5">
                <div class="text-xs uppercase font-bold tracking-widest text-slate-600">PEMERINTAH KOTA TANGERANG</div>
                <div class="text-base uppercase font-bold tracking-wider text-slate-800">{{ $pengaturan->kecamatan }}</div>
                <div class="text-xl uppercase font-extrabold tracking-wide text-slate-900">{{ $pengaturan->nama_kelurahan }}</div>
                <div class="text-[11px] text-slate-500 font-normal">
                    {{ $pengaturan->alamat_kantor }} &bull; Telp: {{ $pengaturan->no_telepon ?? '-' }} &bull; Pos: {{ $pengaturan->kode_pos }}
                </div>
            </div>
        </div>

        <!-- Title -->
        <div class="text-center space-y-1 font-sans">
            <h1 class="text-base font-extrabold text-slate-900 uppercase tracking-wider underline">
                LAPORAN REKAPITULASI UTILISASI PEMINJAMAN FASILITAS & INVENTARIS KELURAHAN
            </h1>
            <p class="text-xs text-slate-500">
                @if($request->filled('start_date') || $request->filled('end_date'))
                    Periode: {{ $request->start_date ? \Carbon\Carbon::parse($request->start_date)->translatedFormat('d F Y') : 'Awal' }} s/d {{ $request->end_date ? \Carbon\Carbon::parse($request->end_date)->translatedFormat('d F Y') : 'Sekarang' }}
                @else
                    Periode: Seluruh Data Transaksi Peminjaman
                @endif
            </p>
        </div>

        <!-- Summary Boxes -->
        <div class="grid grid-cols-5 gap-3 font-sans text-center">
            <div class="border border-slate-200 p-2.5 rounded-xl bg-slate-50">
                <div class="text-[10px] uppercase font-bold text-slate-500">Total</div>
                <div class="text-lg font-extrabold text-slate-900">{{ $rekapStatus['Total'] }}</div>
            </div>
            <div class="border border-emerald-200 p-2.5 rounded-xl bg-emerald-50/50">
                <div class="text-[10px] uppercase font-bold text-emerald-800">Selesai</div>
                <div class="text-lg font-extrabold text-emerald-900">{{ $rekapStatus['Selesai'] }}</div>
            </div>
            <div class="border border-purple-200 p-2.5 rounded-xl bg-purple-50/50">
                <div class="text-[10px] uppercase font-bold text-purple-800">Dipinjam</div>
                <div class="text-lg font-extrabold text-purple-900">{{ $rekapStatus['Dipinjam'] }}</div>
            </div>
            <div class="border border-amber-200 p-2.5 rounded-xl bg-amber-50/50">
                <div class="text-[10px] uppercase font-bold text-amber-800">Menunggu</div>
                <div class="text-lg font-extrabold text-amber-900">{{ $rekapStatus['Menunggu'] }}</div>
            </div>
            <div class="border border-rose-200 p-2.5 rounded-xl bg-rose-50/50">
                <div class="text-[10px] uppercase font-bold text-rose-800">Ditolak</div>
                <div class="text-lg font-extrabold text-rose-900">{{ $rekapStatus['Ditolak'] }}</div>
            </div>
        </div>

        <!-- Table -->
        <div class="font-sans">
            <table class="w-full text-left text-xs border-collapse border border-slate-300">
                <thead class="bg-slate-100 text-slate-800 font-bold uppercase text-[10px]">
                    <tr>
                        <th class="border border-slate-300 px-3 py-2 text-center w-8">No</th>
                        <th class="border border-slate-300 px-3 py-2">No. Pinjam</th>
                        <th class="border border-slate-300 px-3 py-2">Nama Peminjam</th>
                        <th class="border border-slate-300 px-3 py-2">Fasilitas / Barang</th>
                        <th class="border border-slate-300 px-3 py-2">Jumlah</th>
                        <th class="border border-slate-300 px-3 py-2">Jadwal Pemakaian</th>
                        <th class="border border-slate-300 px-3 py-2 text-center">Status</th>
                    </tr>
                </thead>
                <tbody class="text-slate-700">
                    @forelse($items as $idx => $it)
                    <tr class="hover:bg-slate-50">
                        <td class="border border-slate-300 px-3 py-2 text-center font-medium">{{ $idx + 1 }}</td>
                        <td class="border border-slate-300 px-3 py-2 font-mono font-bold">{{ $it->nomor_peminjaman }}</td>
                        <td class="border border-slate-300 px-3 py-2 font-medium">
                            {{ $it->peminjam->name ?? '-' }}
                            <span class="block text-[10px] text-slate-400 font-mono">{{ $it->peminjam->no_hp ?? '-' }}</span>
                        </td>
                        <td class="border border-slate-300 px-3 py-2 font-semibold">
                            {{ $it->barang->nama_barang ?? '-' }}
                        </td>
                        <td class="border border-slate-300 px-3 py-2 font-bold">
                            {{ $it->jumlah_pinjam }} {{ $it->barang->satuan ?? 'unit' }}
                        </td>
                        <td class="border border-slate-300 px-3 py-2">
                            {{ \Carbon\Carbon::parse($it->tanggal_mulai)->format('d/m/Y') }} s/d {{ \Carbon\Carbon::parse($it->tanggal_selesai)->format('d/m/Y') }}
                        </td>
                        <td class="border border-slate-300 px-3 py-2 text-center font-bold">
                            {{ $it->status }}
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="border border-slate-300 px-3 py-8 text-center text-slate-400">
                            Tidak ada data peminjaman dalam periode laporan ini.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Signature Section -->
        <div class="pt-8 flex justify-end font-sans">
            <div class="text-center w-64 space-y-1">
                <div class="text-xs text-slate-600">Tangerang, {{ now()->translatedFormat('d F Y') }}</div>
                <div class="text-xs font-bold uppercase text-slate-800">{{ $pengaturan->jabatan_penandatangan }}</div>
                <div class="h-20 flex items-center justify-center text-slate-300 italic text-[11px]">
                    ( Tanda Tangan & Cap Kelurahan )
                </div>
                <div class="text-xs font-extrabold uppercase text-slate-900 underline">{{ $pengaturan->nama_lurah }}</div>
                <div class="text-[11px] text-slate-600 font-mono">NIP. {{ $pengaturan->nip_lurah }}</div>
            </div>
        </div>

    </div>

</body>
</html>
