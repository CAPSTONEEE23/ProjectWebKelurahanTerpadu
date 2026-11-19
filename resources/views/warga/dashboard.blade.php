@extends('layouts.warga', ['title' => 'Beranda'])

@section('content')
<div class="max-w-7xl mx-auto space-y-6">

    @include('components.alert')

    <x-page-header
        title="Selamat datang, {{ \Illuminate\Support\Str::of(auth()->user()->name)->explode(' ')->first() }}"
        description="Pantau pengajuan surat, pengaduan, dan peminjaman fasilitas Anda di satu tempat.">
        <x-slot:actions>
            <x-button href="{{ route('warga.permohonan.create') }}">
                <x-icon name="plus" class="w-5 h-5" /> Ajukan Surat Baru
            </x-button>
        </x-slot:actions>
    </x-page-header>

    {{-- Pemberitahuan perbaikan berkas --}}
    @if($permohonanRevisi > 0)
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 rounded-xl border border-amber-300 bg-amber-50 p-4" role="alert">
            <p class="text-[0.9375rem] text-amber-900">
                <strong>{{ $permohonanRevisi }} pengajuan</strong> perlu Anda perbaiki sesuai catatan petugas.
                Lengkapi berkas agar proses dapat dilanjutkan.
            </p>
            <x-button variant="accent" size="sm" href="{{ route('warga.permohonan.index', ['status' => 'Perlu Perbaikan']) }}">
                Lihat Pengajuan
            </x-button>
        </div>
    @endif

    {{-- Ringkasan --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        <a href="{{ route('warga.permohonan.index') }}" class="block rounded-xl focus-visible:outline-offset-4">
            <x-stat-card label="Pengajuan Surat Aktif" :value="$permohonanAktif" :hint="'Dari ' . $totalPermohonan . ' total pengajuan'" class="h-full hover:border-navy-300" />
        </a>
        <a href="{{ route('warga.permohonan.index', ['status' => 'Selesai']) }}" class="block rounded-xl">
            <x-stat-card label="Surat Selesai" :value="$permohonanSelesai" hint="Siap diunduh dan dicetak" tone="emerald" class="h-full hover:border-navy-300" />
        </a>
        <a href="{{ route('warga.pengaduan.index') }}" class="block rounded-xl">
            <x-stat-card label="Pengaduan" :value="$totalPengaduan" :hint="$pengaduanAktif . ' sedang ditangani'" tone="amber" class="h-full hover:border-navy-300" />
        </a>
        <a href="{{ route('warga.peminjaman.index') }}" class="block rounded-xl">
            <x-stat-card label="Peminjaman Fasilitas" :value="$peminjamanAktif" :hint="'Dari ' . $totalPeminjaman . ' riwayat'" tone="gold" class="h-full hover:border-navy-300" />
        </a>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 items-start">

        <div class="lg:col-span-2 space-y-6">

            {{-- Pengajuan surat terbaru --}}
            <x-card title="Pengajuan Surat Terbaru" :padded="false">
                <x-slot:actions>
                    <x-button variant="ghost" size="sm" href="{{ route('warga.permohonan.index') }}">Lihat semua</x-button>
                </x-slot:actions>

                @if($permohonanTerbaru->isNotEmpty())
                    <div class="overflow-x-auto">
                        <table class="table-gov">
                            <thead>
                                <tr>
                                    <th>Nomor Tiket</th>
                                    <th>Jenis Surat</th>
                                    <th>Status</th>
                                    <th class="text-right">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($permohonanTerbaru as $p)
                                    <tr>
                                        <td class="whitespace-nowrap">
                                            <span class="font-semibold text-slate-900">{{ $p->nomor_tiket }}</span>
                                            <span class="block text-sm text-slate-500">{{ $p->created_at->translatedFormat('d M Y') }}</span>
                                        </td>
                                        <td class="min-w-[12rem]">
                                            <p class="font-semibold text-slate-800">{{ $p->jenisLayanan->nama_layanan ?? '-' }}</p>
                                            @if($p->catatan_pemohon)
                                                <p class="text-sm text-slate-500 line-clamp-1">{{ $p->catatan_pemohon }}</p>
                                            @endif
                                        </td>
                                        <td class="whitespace-nowrap"><x-status-badge :status="$p->status" /></td>
                                        <td class="text-right whitespace-nowrap">
                                            <x-button variant="secondary" size="sm" href="{{ route('warga.permohonan.show', $p->nomor_tiket) }}">Lihat Detail</x-button>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <x-empty-state title="Belum ada pengajuan surat"
                        description="Pengajuan surat yang Anda kirim akan tampil di sini beserta perkembangan prosesnya.">
                        <x-button href="{{ route('warga.permohonan.create') }}">Ajukan Surat Sekarang</x-button>
                    </x-empty-state>
                @endif
            </x-card>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

                {{-- Pengaduan terbaru --}}
                <x-card title="Pengaduan Terbaru" :padded="false" class="flex flex-col">
                    <x-slot:actions>
                        <x-button variant="ghost" size="sm" href="{{ route('warga.pengaduan.index') }}">Lihat semua</x-button>
                    </x-slot:actions>

                    @if($pengaduanTerbaru->isNotEmpty())
                        <ul class="divide-y divide-slate-200">
                            @foreach($pengaduanTerbaru as $aduan)
                                <li>
                                    <a href="{{ route('warga.pengaduan.show', $aduan->nomor_pengaduan) }}" class="block px-5 py-3.5 hover:bg-slate-50 space-y-1.5">
                                        <div class="flex items-start justify-between gap-2">
                                            <p class="font-semibold text-slate-800 line-clamp-1">{{ $aduan->judul_pengaduan }}</p>
                                            <x-status-badge :status="$aduan->status" class="shrink-0" />
                                        </div>
                                        <p class="flex justify-between text-sm text-slate-500">
                                            <span>{{ $aduan->nomor_pengaduan }}</span>
                                            <span>{{ $aduan->created_at->translatedFormat('d M Y') }}</span>
                                        </p>
                                    </a>
                                </li>
                            @endforeach
                        </ul>
                    @else
                        <x-empty-state title="Belum ada pengaduan" description="Sampaikan keluhan lingkungan atau fasilitas umum di wilayah Anda.">
                            <x-button variant="secondary" size="sm" href="{{ route('warga.pengaduan.create') }}">Sampaikan Pengaduan</x-button>
                        </x-empty-state>
                    @endif
                </x-card>

                {{-- Peminjaman terbaru --}}
                <x-card title="Peminjaman Fasilitas" :padded="false" class="flex flex-col">
                    <x-slot:actions>
                        <x-button variant="ghost" size="sm" href="{{ route('warga.peminjaman.index') }}">Lihat semua</x-button>
                    </x-slot:actions>

                    @if($peminjamanTerbaru->isNotEmpty())
                        <ul class="divide-y divide-slate-200">
                            @foreach($peminjamanTerbaru as $pinjam)
                                <li>
                                    <a href="{{ route('warga.peminjaman.show', $pinjam->nomor_peminjaman) }}" class="block px-5 py-3.5 hover:bg-slate-50 space-y-1.5">
                                        <div class="flex items-start justify-between gap-2">
                                            <p class="font-semibold text-slate-800 line-clamp-1">
                                                {{ $pinjam->barang->nama_barang ?? '-' }} ({{ $pinjam->jumlah_pinjam }} unit)
                                            </p>
                                            <x-status-badge :status="$pinjam->status" class="shrink-0" />
                                        </div>
                                        <p class="flex justify-between text-sm text-slate-500">
                                            <span>{{ $pinjam->nomor_peminjaman }}</span>
                                            <span>{{ $pinjam->tanggal_mulai->translatedFormat('d M') }} – {{ $pinjam->tanggal_selesai_rencana->translatedFormat('d M Y') }}</span>
                                        </p>
                                    </a>
                                </li>
                            @endforeach
                        </ul>
                    @else
                        <x-empty-state title="Belum ada peminjaman" description="Lihat ketersediaan sarana dan prasarana kelurahan.">
                            <x-button variant="secondary" size="sm" href="{{ route('warga.peminjaman.katalog') }}">Lihat Katalog Fasilitas</x-button>
                        </x-empty-state>
                    @endif
                </x-card>
            </div>
        </div>

        {{-- Notifikasi --}}
        <x-card title="Notifikasi Terbaru" :padded="false">
            @if($unreadNotifikasiCount > 0)
                <x-slot:actions>
                    <form action="{{ route('notifikasi.baca-semua') }}" method="POST" data-no-confirm="true">
                        @csrf
                        <button type="submit" class="btn btn-ghost btn-sm">Tandai semua dibaca</button>
                    </form>
                </x-slot:actions>
            @endif

            @if($notifikasiTerbaru->isNotEmpty())
                <ul class="divide-y divide-slate-200">
                    @foreach($notifikasiTerbaru as $notif)
                        <li>
                            <a href="{{ route('notifikasi.baca', $notif->id) }}" class="block px-5 py-3.5 hover:bg-slate-50 {{ !$notif->is_dibaca ? 'bg-gold-50' : '' }}">
                                <div class="flex items-start gap-3">
                                    <span class="w-2.5 h-2.5 rounded-full mt-1.5 shrink-0 {{ !$notif->is_dibaca ? 'bg-gold-500' : 'bg-slate-300' }}" aria-hidden="true"></span>
                                    <div class="min-w-0">
                                        <p class="font-semibold text-slate-900 line-clamp-1">{{ $notif->judul }}
                                            @if(!$notif->is_dibaca)<span class="sr-only">(belum dibaca)</span>@endif
                                        </p>
                                        <p class="text-sm text-slate-600 line-clamp-2">{{ $notif->pesan }}</p>
                                        <p class="text-sm text-slate-500 mt-0.5">{{ $notif->created_at->diffForHumans() }}</p>
                                    </div>
                                </div>
                            </a>
                        </li>
                    @endforeach
                </ul>
            @else
                <x-empty-state title="Belum ada notifikasi" description="Pemberitahuan perubahan status layanan akan muncul di sini." />
            @endif
        </x-card>

    </div>
</div>
@endsection
