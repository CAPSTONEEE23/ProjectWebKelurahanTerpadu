@extends('layouts.admin', ['title' => 'Catatan Aktivitas Sistem (Audit Log)'])

@section('content')
<div class="max-w-7xl mx-auto space-y-6">

    {{-- Header --}}
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h1 class="text-xl sm:text-2xl font-extrabold text-slate-900 tracking-tight flex items-center gap-2">
                <span>🛡️ Catatan Aktivitas Pengguna (Audit Log)</span>
            </h1>
            <p class="text-xs text-slate-500 mt-1">
                Rekam jejak seluruh aktivitas penting pengguna (login, verifikasi surat, persetujuan Lurah, tindak lanjut aduan, dan perubahan master data).
            </p>
        </div>
    </div>

    {{-- Filter Bar --}}
    <div class="bg-white rounded-2xl border border-slate-200/80 p-4 shadow-2xs">
        <form method="GET" action="{{ route('admin.audit-log.index') }}" class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
            <div class="flex items-center gap-2">
                <select name="modul" onchange="this.form.submit()"
                        class="text-xs px-3 py-2 rounded-xl border border-slate-200 bg-slate-50 font-semibold text-slate-700">
                    <option value="">Semua Modul Sistem</option>
                    @foreach($modulList as $m)
                        <option value="{{ $m }}" {{ $modul === $m ? 'selected' : '' }}>Modul: {{ $m }}</option>
                    @endforeach
                </select>
            </div>

            <div class="flex items-center gap-2">
                <div class="relative w-full sm:w-72">
                    <input type="text" name="q" value="{{ $search }}"
                           placeholder="Cari aktivitas, nama pengguna, atau IP..."
                           class="w-full text-xs pl-8 pr-3 py-2 rounded-xl border border-slate-200 focus:outline-none focus:ring-2 focus:ring-teal-500/30">
                    <svg class="w-4 h-4 text-slate-400 absolute left-2.5 top-2.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                </div>
                @if($search || $modul)
                    <a href="{{ route('admin.audit-log.index') }}" class="text-xs text-rose-600 hover:underline font-bold">Reset</a>
                @endif
            </div>
        </form>
    </div>

    {{-- Tabel Audit Log --}}
    <div class="bg-white rounded-3xl border border-slate-200/80 shadow-2xs overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs border-collapse">
                <thead>
                    <tr class="bg-slate-50/80 text-slate-400 uppercase tracking-wider text-[10px] border-b border-slate-200/80">
                        <th class="py-3.5 px-4 font-bold">Waktu Kejadian</th>
                        <th class="py-3.5 px-4 font-bold">Pengguna & Peran</th>
                        <th class="py-3.5 px-4 font-bold">Modul</th>
                        <th class="py-3.5 px-4 font-bold">Aktivitas & Rincian</th>
                        <th class="py-3.5 px-4 font-bold">Alamat IP</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($logs as $log)
                        <tr class="hover:bg-slate-50 transition">
                            <td class="py-3.5 px-4 font-mono text-[11px] text-slate-500 whitespace-nowrap">
                                <div>{{ $log->created_at->translatedFormat('d M Y') }}</div>
                                <div class="text-[10px] text-slate-400">{{ $log->created_at->format('H:i:s') }} WIB</div>
                            </td>
                            <td class="py-3.5 px-4">
                                <div class="font-bold text-slate-900">{{ $log->user->name ?? 'Sistem / Tamu' }}</div>
                                <span class="text-[10px] font-semibold uppercase tracking-wider text-teal-700">
                                    {{ $log->user->role->label_role ?? ($log->user->role->nama_role ?? '-') }}
                                </span>
                            </td>
                            <td class="py-3.5 px-4 whitespace-nowrap">
                                <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-slate-100 text-slate-700 border border-slate-200">
                                    {{ $log->modul }}
                                </span>
                            </td>
                            <td class="py-3.5 px-4">
                                <div class="font-bold text-[#0a2647]">{{ $log->aktivitas }}</div>
                                @if($log->deskripsi)
                                    <p class="text-[11px] text-slate-600 mt-0.5 leading-relaxed">{{ $log->deskripsi }}</p>
                                @endif
                            </td>
                            <td class="py-3.5 px-4 font-mono text-[11px] text-slate-400 whitespace-nowrap">
                                {{ $log->ip_address ?? '-' }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="py-12 text-center text-slate-400">
                                Belum ada catatan aktivitas audit log yang terekam.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($logs->hasPages())
            <div class="p-4 border-t border-slate-100">
                {{ $logs->links() }}
            </div>
        @endif
    </div>

</div>
@endsection
