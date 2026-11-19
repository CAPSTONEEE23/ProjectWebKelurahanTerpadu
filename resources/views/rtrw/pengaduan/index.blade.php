@extends('layouts.rtrw', ['title' => 'Pengaduan Lingkungan'])

@section('content')
<div class="max-w-7xl mx-auto space-y-6">

    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <span class="text-[11px] font-bold uppercase tracking-wider text-[#144272]">Layanan Aspirasi & Pengaduan</span>
            <h1 class="text-xl sm:text-2xl font-extrabold text-slate-900 tracking-tight mt-0.5">
                Pengaduan Lingkungan
            </h1>
            <p class="text-xs text-slate-500 mt-1">
                Daftar laporan masyarakat terkait fasilitas umum, kebersihan, dan ketertiban lingkungan beserta progres tindak lanjutnya.
            </p>
        </div>
    </div>

    {{-- Filter Status --}}
    <div class="bg-white rounded-2xl border border-slate-200/90 p-3 shadow-2xs flex flex-wrap items-center gap-2 text-xs font-bold">
        @foreach(['semua' => 'Semua Laporan', 'Diajukan' => 'Diajukan', 'Diverifikasi' => 'Diverifikasi', 'Ditindaklanjuti' => 'Ditindaklanjuti', 'Selesai' => 'Selesai'] as $key => $label)
            <a href="{{ route('rtrw.pengaduan.index', ['status' => $key]) }}"
               class="px-3.5 py-2 rounded-xl transition {{ $statusFilter === $key ? 'bg-[#0a2647] text-white shadow-xs' : 'bg-slate-100 text-slate-600 hover:bg-slate-200' }}">
                {{ $label }}
            </a>
        @endforeach
    </div>

    <div class="space-y-4">
        @forelse($pengaduanList as $aduan)
            <div class="bg-white rounded-3xl border border-slate-200/90 p-6 shadow-2xs space-y-4 text-xs">
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 pb-3 border-b border-slate-100">
                    <div>
                        <div class="flex items-center gap-2">
                            <span class="font-mono font-extrabold text-[#0a2647]">{{ $aduan->nomor_pengaduan }}</span>
                            <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-slate-100 text-slate-700">{{ $aduan->kategori }}</span>
                            <span class="text-slate-400 text-[11px]">&bull; {{ $aduan->created_at->translatedFormat('d M Y, H:i') }} WIB</span>
                        </div>
                        <h3 class="text-base font-extrabold text-slate-900 mt-1">{{ $aduan->judul_pengaduan }}</h3>
                    </div>
                    <span class="px-3 py-1 rounded-full text-xs font-extrabold border {{ $aduan->status_badge }} self-start">
                        {{ $aduan->status }}
                    </span>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <div class="md:col-span-2 space-y-2">
                        <p class="text-slate-700 leading-relaxed">{{ $aduan->isi_laporan }}</p>
                        <p class="text-slate-500 font-semibold">📍 Lokasi: <span class="text-slate-800">{{ $aduan->lokasi_kejadian }}</span></p>
                        <p class="text-slate-500">👤 Pelapor: <strong class="text-slate-800">{{ $aduan->is_anonim ? 'Warga (Anonim)' : trim(preg_replace('/\s*\(.*?\)\s*/', '', $aduan->pelapor->name ?? '-')) }}</strong></p>
                    </div>

                    <div class="bg-slate-50 rounded-2xl p-4 border border-slate-200/70 space-y-2">
                        <span class="text-[10px] font-extrabold uppercase tracking-wider text-[#0a2647] block">Riwayat Tindak Lanjut</span>
                        @forelse($aduan->tindakLanjut as $tl)
                            <div class="border-l-2 border-[#144272] pl-2.5 py-0.5 space-y-0.5">
                                <span class="font-bold text-slate-900 block text-[11px]">{{ $tl->tindakan }} ({{ $tl->status_pengaduan }})</span>
                                <p class="text-[11px] text-slate-600">{{ $tl->keterangan }}</p>
                            </div>
                        @empty
                            <p class="text-[11px] text-slate-400 italic">Menunggu peninjauan petugas kelurahan.</p>
                        @endforelse
                    </div>
                </div>
            </div>
        @empty
            <div class="bg-white rounded-3xl border border-slate-200 p-12 text-center text-xs text-slate-400">
                Belum ada laporan pengaduan masyarakat pada filter ini.
            </div>
        @endforelse
    </div>

    @if($pengaduanList->hasPages())
        <div class="bg-white rounded-2xl border border-slate-200/90 p-4 shadow-2xs">
            {{ $pengaduanList->links() }}
        </div>
    @endif

</div>
@endsection
