@extends('layouts.petugas', ['title' => 'Antrean Peminjaman Fasilitas & Inventaris'])

@section('content')
<div class="max-w-7xl mx-auto space-y-6">

    {{-- Header & Quick Nav --}}
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div>
            <nav class="flex items-center gap-2 text-xs text-slate-400 mb-1">
                <a href="{{ route('petugas.dashboard') }}" class="hover:text-teal-700 transition">Dashboard</a>
                <span>/</span>
                <span class="text-slate-700 font-semibold">Peminjaman Inventaris</span>
            </nav>
            <h1 class="text-xl sm:text-2xl font-extrabold text-[#0a2647] tracking-tight">
                Verifikasi Peminjaman Sarana & Prasarana
            </h1>
            <p class="text-xs text-slate-500 mt-0.5">
                Kelola persetujuan, penyerahan, dan pengembalian aset inventaris kelurahan yang dipinjam warga.
            </p>
        </div>

        <div class="flex items-center gap-2.5">
            <a href="{{ route('petugas.peminjaman.inventaris') }}"
               class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl border border-slate-200 bg-white hover:bg-slate-50 text-slate-700 font-bold text-xs shadow-2xs transition">
                <svg class="w-4 h-4 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/></svg>
                <span>Kelola Master Inventaris</span>
            </a>
        </div>
    </div>

    @include('components.alert')

    {{-- Statistik Counter Cards --}}
    <div class="grid grid-cols-2 sm:grid-cols-4 gap-4">
        <a href="{{ route('petugas.peminjaman.index', ['status' => 'Diajukan']) }}"
           class="p-4 rounded-2xl border transition {{ $status === 'Diajukan' ? 'bg-blue-600 text-white border-blue-600 shadow-md' : 'bg-white border-slate-200/80 hover:border-blue-400' }}">
            <span class="text-[10px] font-bold uppercase tracking-wider block {{ $status === 'Diajukan' ? 'text-blue-100' : 'text-slate-400' }}">
                Menunggu Persetujuan
            </span>
            <span class="text-2xl font-extrabold block mt-0.5 {{ $status === 'Diajukan' ? 'text-white' : 'text-blue-900' }}">
                {{ $counts['Diajukan'] }}
            </span>
            <span class="text-[10px] block mt-0.5 {{ $status === 'Diajukan' ? 'text-blue-100' : 'text-slate-400' }}">Permohonan baru</span>
        </a>

        <a href="{{ route('petugas.peminjaman.index', ['status' => 'Disetujui']) }}"
           class="p-4 rounded-2xl border transition {{ $status === 'Disetujui' ? 'bg-emerald-600 text-white border-emerald-600 shadow-md' : 'bg-white border-slate-200/80 hover:border-emerald-400' }}">
            <span class="text-[10px] font-bold uppercase tracking-wider block {{ $status === 'Disetujui' ? 'text-emerald-100' : 'text-slate-400' }}">
                Siap Diambil
            </span>
            <span class="text-2xl font-extrabold block mt-0.5 {{ $status === 'Disetujui' ? 'text-white' : 'text-emerald-700' }}">
                {{ $counts['Disetujui'] }}
            </span>
            <span class="text-[10px] block mt-0.5 {{ $status === 'Disetujui' ? 'text-emerald-100' : 'text-slate-400' }}">Disetujui verifikator</span>
        </a>

        <a href="{{ route('petugas.peminjaman.index', ['status' => 'Sedang Dipinjam']) }}"
           class="p-4 rounded-2xl border transition {{ $status === 'Sedang Dipinjam' ? 'bg-amber-600 text-white border-amber-600 shadow-md' : 'bg-white border-slate-200/80 hover:border-amber-400' }}">
            <span class="text-[10px] font-bold uppercase tracking-wider block {{ $status === 'Sedang Dipinjam' ? 'text-amber-100' : 'text-slate-400' }}">
                Sedang Dipakai
            </span>
            <span class="text-2xl font-extrabold block mt-0.5 {{ $status === 'Sedang Dipinjam' ? 'text-white' : 'text-amber-700' }}">
                {{ $counts['Sedang Dipinjam'] }}
            </span>
            <span class="text-[10px] block mt-0.5 {{ $status === 'Sedang Dipinjam' ? 'text-amber-100' : 'text-slate-400' }}">Di tangan warga</span>
        </a>

        <a href="{{ route('petugas.peminjaman.index', ['status' => 'Dikembalikan']) }}"
           class="p-4 rounded-2xl border transition {{ $status === 'Dikembalikan' ? 'bg-slate-800 text-white border-slate-800 shadow-md' : 'bg-white border-slate-200/80 hover:border-slate-400' }}">
            <span class="text-[10px] font-bold uppercase tracking-wider block {{ $status === 'Dikembalikan' ? 'text-slate-300' : 'text-slate-400' }}">
                Sudah Kembali
            </span>
            <span class="text-2xl font-extrabold block mt-0.5 {{ $status === 'Dikembalikan' ? 'text-white' : 'text-slate-800' }}">
                {{ $counts['Dikembalikan'] }}
            </span>
            <span class="text-[10px] block mt-0.5 {{ $status === 'Dikembalikan' ? 'text-slate-300' : 'text-slate-400' }}">Peminjaman tuntas</span>
        </a>
    </div>

    {{-- Filter Bar & Search --}}
    <div class="bg-white rounded-2xl border border-slate-200/80 p-4 shadow-xs space-y-3">
        <form method="GET" action="{{ route('petugas.peminjaman.index') }}" class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
            <div class="flex flex-wrap items-center gap-2">
                {{-- Status Select --}}
                <select name="status" onchange="this.form.submit()"
                        class="text-xs px-3 py-2 rounded-xl border border-slate-200 focus:outline-none focus:ring-2 focus:ring-teal-600/30 focus:border-teal-600 bg-white font-medium text-slate-700">
                    <option value="aktif" {{ $status === 'aktif' ? 'selected' : '' }}>Filter: Antrean Aktif</option>
                    <option value="semua" {{ $status === 'semua' ? 'selected' : '' }}>Filter: Semua Status</option>
                    <option value="Diajukan" {{ $status === 'Diajukan' ? 'selected' : '' }}>Diajukan (Menunggu)</option>
                    <option value="Disetujui" {{ $status === 'Disetujui' ? 'selected' : '' }}>Disetujui</option>
                    <option value="Sedang Dipinjam" {{ $status === 'Sedang Dipinjam' ? 'selected' : '' }}>Sedang Dipinjam</option>
                    <option value="Dikembalikan" {{ $status === 'Dikembalikan' ? 'selected' : '' }}>Dikembalikan</option>
                    <option value="Ditolak" {{ $status === 'Ditolak' ? 'selected' : '' }}>Ditolak</option>
                </select>

                {{-- Barang Select --}}
                <select name="barang_id" onchange="this.form.submit()"
                        class="text-xs px-3 py-2 rounded-xl border border-slate-200 focus:outline-none focus:ring-2 focus:ring-teal-600/30 focus:border-teal-600 bg-white font-medium text-slate-700 max-w-xs truncate">
                    <option value="">Semua Fasilitas</option>
                    @foreach($daftarBarang as $b)
                        <option value="{{ $b->id }}" {{ $barangId == $b->id ? 'selected' : '' }}>
                            {{ $b->nama_barang }} (Sisa: {{ $b->jumlah_tersedia }})
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="flex items-center gap-2">
                <div class="relative w-full sm:w-64">
                    <input type="text" name="q" value="{{ $search }}"
                           placeholder="Cari nomor / warga / barang..."
                           class="w-full text-xs pl-8 pr-3 py-2 rounded-xl border border-slate-200 focus:outline-none focus:ring-2 focus:ring-teal-600/30 focus:border-teal-600">
                    <svg class="w-4 h-4 text-slate-400 absolute left-2.5 top-2.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                </div>
                @if($search || $status !== 'aktif' || $barangId)
                    <a href="{{ route('petugas.peminjaman.index') }}" class="text-xs text-rose-600 hover:underline shrink-0">Reset</a>
                @endif
            </div>
        </form>
    </div>

    {{-- Tabel Antrean Peminjaman --}}
    <div class="bg-white rounded-3xl border border-slate-200/80 shadow-xs overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs border-collapse">
                <thead>
                    <tr class="bg-slate-50/80 text-slate-400 uppercase tracking-wider text-[10px] border-b border-slate-200/80">
                        <th class="py-3 px-4 font-bold">Nomor Peminjaman</th>
                        <th class="py-3 px-4 font-bold">Peminjam / Pemohon</th>
                        <th class="py-3 px-4 font-bold">Fasilitas / Barang</th>
                        <th class="py-3 px-4 font-bold">Jadwal Pinjam</th>
                        <th class="py-3 px-4 font-bold">Keperluan</th>
                        <th class="py-3 px-4 font-bold">Status</th>
                        <th class="py-3 px-4 font-bold text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($peminjamanList as $p)
                        <tr class="hover:bg-slate-50 transition">
                            <td class="py-3.5 px-4 font-mono font-bold text-[#0a2647]">
                                <a href="{{ route('petugas.peminjaman.show', $p->nomor_peminjaman) }}" class="hover:text-amber-700 transition">
                                    {{ $p->nomor_peminjaman }}
                                </a>
                                <span class="block text-[10px] text-slate-400 font-sans font-normal mt-0.5">
                                    {{ $p->created_at->isoFormat('D MMM Y, HH:mm') }}
                                </span>
                            </td>

                            <td class="py-3.5 px-4">
                                <div class="font-bold text-slate-900">{{ $p->peminjam->name ?? 'Warga' }}</div>
                                <div class="text-[11px] text-slate-500 font-mono">NIK: {{ $p->peminjam->nik ?? '-' }}</div>
                                <div class="text-[10px] text-slate-400">RT {{ $p->peminjam->rt ?? '-' }} / RW {{ $p->peminjam->rw ?? '-' }}</div>
                            </td>

                            <td class="py-3.5 px-4">
                                <div class="font-bold text-slate-800">{{ $p->barang->nama_barang ?? '-' }}</div>
                                <div class="flex items-center gap-1.5 mt-0.5">
                                    <span class="px-2 py-0.5 rounded text-[10px] font-extrabold bg-amber-50 text-amber-800 border border-amber-200">
                                        {{ $p->jumlah_pinjam }} Unit
                                    </span>
                                    <span class="text-[10px] text-slate-400">{{ $p->barang->kategori ?? 'Umum' }}</span>
                                </div>
                            </td>

                            <td class="py-3.5 px-4 text-slate-700">
                                <div class="font-bold">
                                    {{ $p->tanggal_mulai->isoFormat('D MMM') }} - {{ $p->tanggal_selesai_rencana->isoFormat('D MMM Y') }}
                                </div>
                                <span class="text-[10px] text-teal-700 font-bold block mt-0.5">
                                    {{ $p->durasi_hari }} Hari
                                </span>
                            </td>

                            <td class="py-3.5 px-4 text-slate-600 max-w-xs">
                                <p class="line-clamp-2" title="{{ $p->tujuan_peminjaman }}">{{ $p->tujuan_peminjaman }}</p>
                            </td>

                            <td class="py-3.5 px-4">
                                <span class="px-2.5 py-1 rounded-md text-[10px] font-bold border {{ $p->status_badge }}">
                                    {{ $p->status }}
                                </span>
                            </td>

                            <td class="py-3.5 px-4 text-center">
                                <a href="{{ route('petugas.peminjaman.show', $p->nomor_peminjaman) }}"
                                   class="inline-flex items-center gap-1 px-3 py-1.5 rounded-xl bg-[#0a2647] hover:bg-[#144272] text-white font-bold text-xs shadow-xs transition">
                                    <svg class="w-3.5 h-3.5 text-amber-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                                    <span>Verifikasi</span>
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="py-12 text-center text-slate-400">
                                Tidak ada data permohonan peminjaman inventaris yang sesuai dengan filter.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- Pagination --}}
        @if($peminjamanList->hasPages())
            <div class="p-4 border-t border-slate-100">
                {{ $peminjamanList->links() }}
            </div>
        @endif
    </div>

</div>
@endsection
