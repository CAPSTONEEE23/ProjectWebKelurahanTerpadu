@extends('layouts.admin', ['title' => 'Audit Log Aktivitas'])

@section('content')
@php
    $sortUrl = function (string $col) use ($sort, $dir) {
        $nextDir = ($sort === $col && $dir === 'asc') ? 'desc' : 'asc';
        return route('admin.audit-log.index', array_merge(request()->query(), [
            'sort' => $col,
            'dir'  => $nextDir,
            'page' => null,
        ]));
    };
@endphp

<div class="max-w-7xl mx-auto space-y-5">

    @include('components.alert')

    {{-- Header Ringkas --}}
    <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-3">
        <div>
            <nav class="flex items-center gap-1.5 text-[11px] font-medium text-slate-500 mb-1">
                <a href="{{ route('admin.dashboard') }}" class="hover:text-[#0a2647] transition-colors">Dashboard</a>
                <span>/</span>
                <span class="text-slate-700 font-semibold">Audit Log Aktivitas</span>
            </nav>
            <h1 class="text-xl font-extrabold text-[#0a2647] tracking-tight">Audit Log Aktivitas Sistem</h1>
            <p class="text-xs text-slate-500 mt-0.5">
                Rekam jejak seluruh aktivitas penting pengguna: autentikasi, verifikasi surat, persetujuan Lurah, tindak lanjut aduan, dan perubahan master data.
            </p>
        </div>
    </div>

    {{-- Kartu Filter & Tabel Audit Log --}}
    <section class="bg-white rounded-2xl border border-slate-200/80 shadow-xs p-5 sm:p-6 space-y-5">

        <form method="GET" action="{{ route('admin.audit-log.index') }}" class="flex flex-col sm:flex-row gap-3">
            <div class="sm:w-56">
                <select name="modul"
                        onchange="this.form.submit()"
                        class="w-full h-9 px-3 rounded-lg bg-white border border-slate-300 text-xs text-slate-700 focus:outline-none focus:border-[#0a2647] focus:ring-2 focus:ring-[#0a2647]/15">
                    <option value="">Semua Modul</option>
                    @foreach($modulList as $m)
                        <option value="{{ $m }}" {{ $modul === $m ? 'selected' : '' }}>{{ $m }}</option>
                    @endforeach
                </select>
            </div>

            <div class="flex-1 relative">
                <input type="text" name="q" value="{{ $search }}"
                       placeholder="Cari aktivitas, rincian, nama pengguna, atau alamat IP..."
                       class="w-full h-9 pl-9 pr-3 rounded-lg bg-white border border-slate-300 text-xs text-slate-700 focus:outline-none focus:border-[#0a2647] focus:ring-2 focus:ring-[#0a2647]/15">
                <svg class="w-4 h-4 text-slate-400 absolute left-3 top-2.5 pointer-events-none" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                </svg>
            </div>

            <div class="flex items-center gap-2 shrink-0">
                <button type="submit"
                        class="h-9 px-4 rounded-lg bg-[#0a2647] hover:bg-[#144272] text-white text-xs font-bold transition-colors cursor-pointer">
                    Cari
                </button>
                @if($search || $modul)
                    <a href="{{ route('admin.audit-log.index') }}"
                       class="inline-flex items-center justify-center h-9 px-3 rounded-lg bg-white hover:bg-slate-50 border border-slate-300 text-slate-600 text-xs font-semibold transition-colors">
                        Reset
                    </a>
                @endif
            </div>
        </form>

        {{-- Tabel Berbingkai --}}
        <div class="overflow-x-auto rounded-xl border border-slate-200/90">
            <table class="w-full text-left text-xs border-collapse">
                <thead>
                    <tr class="bg-[#f3f5f8] text-slate-600 uppercase tracking-wider text-[10px] border-b border-slate-200/90">
                        <th class="py-3 px-4 font-bold text-center w-12">#</th>
                        <th class="py-3 px-4 font-bold whitespace-nowrap">
                            <a href="{{ $sortUrl('created_at') }}" class="inline-flex items-center gap-1 hover:text-[#0a2647]">
                                <span>Waktu</span>
                                <span class="inline-flex text-[10px] leading-none">
                                    <span class="{{ $sort === 'created_at' && $dir === 'asc' ? 'text-[#0a2647]' : 'text-slate-300' }}">↑</span>
                                    <span class="{{ $sort === 'created_at' && $dir === 'desc' ? 'text-[#0a2647]' : 'text-slate-300' }}">↓</span>
                                </span>
                            </a>
                        </th>
                        <th class="py-3 px-4 font-bold">Pengguna & Peran</th>
                        <th class="py-3 px-4 font-bold whitespace-nowrap">
                            <a href="{{ $sortUrl('modul') }}" class="inline-flex items-center gap-1 hover:text-[#0a2647]">
                                <span>Modul</span>
                                <span class="inline-flex text-[10px] leading-none">
                                    <span class="{{ $sort === 'modul' && $dir === 'asc' ? 'text-[#0a2647]' : 'text-slate-300' }}">↑</span>
                                    <span class="{{ $sort === 'modul' && $dir === 'desc' ? 'text-[#0a2647]' : 'text-slate-300' }}">↓</span>
                                </span>
                            </a>
                        </th>
                        <th class="py-3 px-4 font-bold">
                            <a href="{{ $sortUrl('aktivitas') }}" class="inline-flex items-center gap-1 hover:text-[#0a2647]">
                                <span>Aktivitas & Rincian</span>
                                <span class="inline-flex text-[10px] leading-none">
                                    <span class="{{ $sort === 'aktivitas' && $dir === 'asc' ? 'text-[#0a2647]' : 'text-slate-300' }}">↑</span>
                                    <span class="{{ $sort === 'aktivitas' && $dir === 'desc' ? 'text-[#0a2647]' : 'text-slate-300' }}">↓</span>
                                </span>
                            </a>
                        </th>
                        <th class="py-3 px-4 font-bold whitespace-nowrap">Alamat IP</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200/70">
                    @forelse($logs as $idx => $log)
                        <tr class="odd:bg-white even:bg-slate-50/40 hover:bg-slate-100/60 transition-colors">
                            <td class="py-3.5 px-4 text-center text-slate-400 font-semibold">
                                {{ ($logs->firstItem() ?? 1) + $idx }}
                            </td>
                            <td class="py-3.5 px-4 font-mono text-[11px] text-slate-600 whitespace-nowrap">
                                <p class="font-semibold text-slate-800">{{ $log->created_at->translatedFormat('d M Y') }}</p>
                                <p class="text-[10px] text-slate-400 mt-0.5">{{ $log->created_at->format('H:i:s') }} WIB</p>
                            </td>
                            <td class="py-3.5 px-4 min-w-[160px]">
                                <p class="font-semibold text-slate-900">{{ $log->user->name ?? 'Sistem / Tamu' }}</p>
                                <p class="text-[10px] font-bold uppercase tracking-wider text-[#b58942] mt-0.5">
                                    {{ $log->user->role->label_role ?? ($log->user->role->nama_role ?? '-') }}
                                </p>
                            </td>
                            <td class="py-3.5 px-4 whitespace-nowrap">
                                <span class="inline-flex items-center px-2.5 py-1 rounded-md text-[11px] font-bold bg-[#0a2647]/8 text-[#0a2647] border border-[#0a2647]/15">
                                    {{ $log->modul }}
                                </span>
                            </td>
                            <td class="py-3.5 px-4 min-w-[240px]">
                                <p class="font-bold text-[#0a2647]">{{ $log->aktivitas }}</p>
                                @if($log->deskripsi)
                                    <p class="text-[11px] text-slate-600 mt-0.5 leading-relaxed">{{ $log->deskripsi }}</p>
                                @endif
                            </td>
                            <td class="py-3.5 px-4 font-mono text-[11px] text-slate-500 whitespace-nowrap">
                                {{ $log->ip_address ?? '-' }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="py-12 px-4 text-center text-xs text-slate-500 bg-white">
                                Belum ada catatan aktivitas audit log yang terekam.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="pt-1">
            <x-pagination :paginator="$logs" label="catatan aktivitas" />
        </div>
    </section>

</div>
@endsection
