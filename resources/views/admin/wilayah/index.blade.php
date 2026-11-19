@extends('layouts.admin', ['title' => 'Master Wilayah RW & RT'])

@section('content')
<div class="max-w-7xl mx-auto space-y-6">

    {{-- Header & Ringkasan --}}
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div>
            <span class="text-[11px] font-bold uppercase tracking-wider text-teal-700">Master Data Kewilayahan (m_wilayah_rw & m_wilayah_rt)</span>
            <h1 class="text-xl sm:text-2xl font-extrabold text-slate-900 tracking-tight mt-0.5">
                Manajemen Wilayah Administratif RW & RT
            </h1>
            <p class="text-xs text-slate-500 mt-1">
                Kelola struktur Rukun Warga (RW), Rukun Tetangga (RT), nama ketua lingkungan, kontak pengurus, serta titik koordinat wilayah Kelurahan Poris Jaya.
            </p>
        </div>

        <div class="flex items-center gap-3">
            <div class="px-4 py-2.5 rounded-2xl bg-white border border-slate-200/80 shadow-2xs text-xs flex items-center gap-4">
                <div>
                    <span class="text-[10px] font-bold uppercase text-slate-400 block">Total RW</span>
                    <span class="text-base font-extrabold text-teal-700">{{ $totalRw }} RW</span>
                </div>
                <div class="h-7 w-px bg-slate-200"></div>
                <div>
                    <span class="text-[10px] font-bold uppercase text-slate-400 block">Total RT</span>
                    <span class="text-base font-extrabold text-blue-900">{{ $totalRt }} RT</span>
                </div>
                <div class="h-7 w-px bg-slate-200"></div>
                <div>
                    <span class="text-[10px] font-bold uppercase text-slate-400 block">Akun Warga</span>
                    <span class="text-base font-extrabold text-slate-800">{{ $totalWargaTerdata }}</span>
                </div>
            </div>
        </div>
    </div>

    @include('components.alert')

    {{-- Grid 2 Kolom: Kiri Master RW, Kanan Master RT --}}
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">

        {{-- ================= KOLOM KIRI (6 Cols): MASTER RW ================= --}}
        <div class="lg:col-span-6 space-y-5">

            {{-- Form Tambah RW --}}
            <div class="bg-white rounded-2xl border border-slate-200/90 p-5 shadow-2xs space-y-4">
                <div class="flex items-center justify-between">
                    <h2 class="text-sm font-extrabold text-slate-900 flex items-center gap-2">
                        <span class="w-2.5 h-2.5 rounded-full bg-teal-600"></span>
                        <span>Tambah Wilayah RW Baru</span>
                    </h2>
                    <span class="text-[10px] font-mono text-slate-400">Tabel: m_wilayah_rw</span>
                </div>

                <form action="{{ route('admin.wilayah.rw.store') }}" method="POST" class="space-y-3 text-xs">
                    @csrf
                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                        <div>
                            <label class="block font-bold text-slate-700 mb-1">Nomor RW <span class="text-rose-500">*</span></label>
                            <input type="text" name="nomor_rw" placeholder="Misal: 011" required maxlength="5"
                                   class="w-full px-3 py-2 rounded-xl border border-slate-300 focus:ring-2 focus:ring-teal-500 focus:outline-hidden font-mono font-bold">
                        </div>
                        <div>
                            <label class="block font-bold text-slate-700 mb-1">Nama Ketua RW</label>
                            <input type="text" name="nama_ketua_rw" placeholder="Nama lengkap Ketua RW"
                                   class="w-full px-3 py-2 rounded-xl border border-slate-300 focus:ring-2 focus:ring-teal-500 focus:outline-hidden">
                        </div>
                        <div>
                            <label class="block font-bold text-slate-700 mb-1">No. HP / WhatsApp</label>
                            <input type="text" name="no_hp_ketua_rw" placeholder="0812xxxxxxxx"
                                   class="w-full px-3 py-2 rounded-xl border border-slate-300 focus:ring-2 focus:ring-teal-500 focus:outline-hidden font-mono">
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                        <div class="sm:col-span-1">
                            <label class="block font-bold text-slate-700 mb-1">Alamat Sekretariat RW</label>
                            <input type="text" name="alamat_sekretariat" placeholder="Jl. Poris Indah Blok..."
                                   class="w-full px-3 py-2 rounded-xl border border-slate-300 focus:ring-2 focus:ring-teal-500 focus:outline-hidden">
                        </div>
                        <div>
                            <label class="block font-bold text-slate-700 mb-1">Latitude (GIS)</label>
                            <input type="text" name="latitude" placeholder="-6.1715000"
                                   class="w-full px-3 py-2 rounded-xl border border-slate-300 focus:ring-2 focus:ring-teal-500 focus:outline-hidden font-mono">
                        </div>
                        <div>
                            <label class="block font-bold text-slate-700 mb-1">Longitude (GIS)</label>
                            <input type="text" name="longitude" placeholder="106.6665000"
                                   class="w-full px-3 py-2 rounded-xl border border-slate-300 focus:ring-2 focus:ring-teal-500 focus:outline-hidden font-mono">
                        </div>
                    </div>

                    <div class="flex items-center justify-between pt-1">
                        <label class="inline-flex items-center gap-2 cursor-pointer">
                            <input type="checkbox" name="is_aktif" value="1" checked class="rounded text-teal-600 focus:ring-teal-500">
                            <span class="font-semibold text-slate-700">Status RW Aktif</span>
                        </label>
                        <button type="submit" class="px-4 py-2 rounded-xl bg-teal-600 hover:bg-teal-700 text-white font-bold shadow-xs transition cursor-pointer">
                            + Simpan RW Baru
                        </button>
                    </div>
                </form>
            </div>

            {{-- Daftar Tabel RW --}}
            <div class="bg-white rounded-2xl border border-slate-200/90 shadow-2xs overflow-hidden">
                <div class="px-5 py-4 border-b border-slate-100 flex items-center justify-between">
                    <div>
                        <h3 class="text-sm font-extrabold text-slate-900">Daftar Rukun Warga (RW)</h3>
                        <p class="text-[11px] text-slate-400">Klik nomor RW untuk memfilter daftar RT di panel sebelah kanan</p>
                    </div>
                    @if($selectedRwId)
                        <a href="{{ route('admin.wilayah.index') }}" class="text-xs font-bold text-teal-700 hover:underline">
                            Tampilkan Semua RT
                        </a>
                    @endif
                </div>

                <div class="divide-y divide-slate-100">
                    @forelse($rwList as $rw)
                        <div class="p-4 hover:bg-slate-50/80 transition space-y-2.5 {{ (string)$selectedRwId === (string)$rw->id ? 'bg-teal-50/50 border-l-4 border-teal-600' : '' }}">
                            <div class="flex items-start justify-between gap-3">
                                <div class="space-y-0.5">
                                    <div class="flex items-center gap-2">
                                        <a href="{{ route('admin.wilayah.index', ['rw_id' => $rw->id]) }}"
                                           class="text-sm font-extrabold text-blue-950 hover:text-teal-700 font-mono">
                                            RW {{ $rw->nomor_rw }}
                                        </a>
                                        <span class="px-2 py-0.5 rounded-full text-[10px] font-bold {{ $rw->is_aktif ? 'bg-emerald-100 text-emerald-800' : 'bg-slate-200 text-slate-600' }}">
                                            {{ $rw->is_aktif ? 'Aktif' : 'Nonaktif' }}
                                        </span>
                                        <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-blue-50 text-blue-800 border border-blue-200">
                                            {{ $rw->rt_list_count }} RT
                                        </span>
                                        <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-slate-100 text-slate-700">
                                            {{ $rw->warga_count }} Warga
                                        </span>
                                    </div>
                                    <p class="text-xs text-slate-700 font-semibold">
                                        Ketua RW: <span class="font-bold text-slate-900">{{ $rw->nama_ketua_rw ?: 'Belum diatur' }}</span>
                                        @if($rw->no_hp_ketua_rw)
                                            <span class="text-slate-400 font-mono text-[11px]">&bull; {{ $rw->no_hp_ketua_rw }}</span>
                                        @endif
                                    </p>
                                    @if($rw->alamat_sekretariat)
                                        <p class="text-[11px] text-slate-500">{{ $rw->alamat_sekretariat }}</p>
                                    @endif
                                </div>

                                <div class="flex items-center gap-1.5 shrink-0">
                                    <a href="{{ route('admin.wilayah.index', ['rw_id' => $rw->id]) }}"
                                       class="px-2.5 py-1 rounded-lg bg-slate-100 hover:bg-teal-100 text-slate-700 hover:text-teal-900 font-bold text-[11px] transition">
                                        Lihat RT &rarr;
                                    </a>
                                    <button type="button"
                                            onclick="document.getElementById('edit-rw-{{ $rw->id }}').classList.toggle('hidden')"
                                            class="px-2.5 py-1 rounded-lg bg-amber-50 hover:bg-amber-100 text-amber-800 border border-amber-200 font-bold text-[11px] transition">
                                        Edit
                                    </button>
                                    @if($rw->warga_count === 0)
                                        <form action="{{ route('admin.wilayah.rw.destroy', $rw->id) }}" method="POST"
                                              data-confirm-title="Hapus Wilayah RW {{ $rw->nomor_rw }}?"
                                              data-confirm-message="Data wilayah RW {{ $rw->nomor_rw }} beserta daftar RT yang kosong di dalamnya akan dihapus."
                                              data-confirm-btn="Ya, Hapus RW"
                                              data-confirm-type="danger">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="px-2 py-1 rounded-lg bg-rose-50 hover:bg-rose-100 text-rose-700 border border-rose-200 font-bold text-[11px] transition">
                                                Hapus
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            </div>

                            {{-- Form Inline Edit RW --}}
                            <div id="edit-rw-{{ $rw->id }}" class="hidden pt-3 border-t border-slate-200/80">
                                <form action="{{ route('admin.wilayah.rw.update', $rw->id) }}" method="POST" class="bg-slate-50 p-3.5 rounded-xl border border-slate-200 space-y-3 text-xs">
                                    @csrf
                                    @method('PUT')
                                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-2.5">
                                        <div>
                                            <label class="block text-[10px] font-bold text-slate-600 mb-0.5">Nomor RW</label>
                                            <input type="text" name="nomor_rw" value="{{ $rw->nomor_rw }}" required
                                                   class="w-full px-2.5 py-1.5 bg-white rounded-lg border border-slate-300 font-mono font-bold">
                                        </div>
                                        <div>
                                            <label class="block text-[10px] font-bold text-slate-600 mb-0.5">Ketua RW</label>
                                            <input type="text" name="nama_ketua_rw" value="{{ $rw->nama_ketua_rw }}"
                                                   class="w-full px-2.5 py-1.5 bg-white rounded-lg border border-slate-300">
                                        </div>
                                        <div>
                                            <label class="block text-[10px] font-bold text-slate-600 mb-0.5">No. HP</label>
                                            <input type="text" name="no_hp_ketua_rw" value="{{ $rw->no_hp_ketua_rw }}"
                                                   class="w-full px-2.5 py-1.5 bg-white rounded-lg border border-slate-300 font-mono">
                                        </div>
                                    </div>
                                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-2.5">
                                        <div>
                                            <label class="block text-[10px] font-bold text-slate-600 mb-0.5">Alamat Sekretariat</label>
                                            <input type="text" name="alamat_sekretariat" value="{{ $rw->alamat_sekretariat }}"
                                                   class="w-full px-2.5 py-1.5 bg-white rounded-lg border border-slate-300">
                                        </div>
                                        <div>
                                            <label class="block text-[10px] font-bold text-slate-600 mb-0.5">Latitude</label>
                                            <input type="text" name="latitude" value="{{ $rw->latitude }}"
                                                   class="w-full px-2.5 py-1.5 bg-white rounded-lg border border-slate-300 font-mono">
                                        </div>
                                        <div>
                                            <label class="block text-[10px] font-bold text-slate-600 mb-0.5">Longitude</label>
                                            <input type="text" name="longitude" value="{{ $rw->longitude }}"
                                                   class="w-full px-2.5 py-1.5 bg-white rounded-lg border border-slate-300 font-mono">
                                        </div>
                                    </div>
                                    <div class="flex items-center justify-between pt-1">
                                        <label class="inline-flex items-center gap-2">
                                            <input type="checkbox" name="is_aktif" value="1" {{ $rw->is_aktif ? 'checked' : '' }} class="rounded text-teal-600">
                                            <span class="font-semibold text-slate-700">RW Aktif</span>
                                        </label>
                                        <div class="flex items-center gap-2">
                                            <button type="button" onclick="document.getElementById('edit-rw-{{ $rw->id }}').classList.add('hidden')"
                                                    class="px-3 py-1 rounded-lg text-slate-600 hover:bg-slate-200 font-semibold">Batal</button>
                                            <button type="submit" class="px-3 py-1 rounded-lg bg-teal-600 hover:bg-teal-700 text-white font-bold">Simpan Perubahan</button>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </div>
                    @empty
                        <div class="p-8 text-center text-xs text-slate-400">Belum ada data RW terdaftar.</div>
                    @endforelse
                </div>
            </div>

        </div>

        {{-- ================= KOLOM KANAN (6 Cols): MASTER RT ================= --}}
        <div class="lg:col-span-6 space-y-5">

            {{-- Form Tambah RT --}}
            <div class="bg-white rounded-2xl border border-slate-200/90 p-5 shadow-2xs space-y-4">
                <div class="flex items-center justify-between">
                    <h2 class="text-sm font-extrabold text-slate-900 flex items-center gap-2">
                        <span class="w-2.5 h-2.5 rounded-full bg-blue-600"></span>
                        <span>Tambah Wilayah RT Baru</span>
                    </h2>
                    <span class="text-[10px] font-mono text-slate-400">Tabel: m_wilayah_rt</span>
                </div>

                <form action="{{ route('admin.wilayah.rt.store') }}" method="POST" class="space-y-3 text-xs">
                    @csrf
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        <div>
                            <label class="block font-bold text-slate-700 mb-1">Induk Wilayah RW <span class="text-rose-500">*</span></label>
                            <select name="wilayah_rw_id" required
                                    class="w-full px-3 py-2 rounded-xl border border-slate-300 focus:ring-2 focus:ring-teal-500 focus:outline-hidden font-semibold">
                                @foreach($rwList as $rwOpt)
                                    <option value="{{ $rwOpt->id }}" {{ (string)$selectedRwId === (string)$rwOpt->id ? 'selected' : '' }}>
                                        RW {{ $rwOpt->nomor_rw }} — {{ $rwOpt->nama_ketua_rw ?: 'Poris Jaya' }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label class="block font-bold text-slate-700 mb-1">Nomor RT <span class="text-rose-500">*</span></label>
                            <input type="text" name="nomor_rt" placeholder="Misal: 006" required maxlength="5"
                                   class="w-full px-3 py-2 rounded-xl border border-slate-300 focus:ring-2 focus:ring-teal-500 focus:outline-hidden font-mono font-bold">
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        <div>
                            <label class="block font-bold text-slate-700 mb-1">Nama Ketua RT</label>
                            <input type="text" name="nama_ketua_rt" placeholder="Nama lengkap Ketua RT"
                                   class="w-full px-3 py-2 rounded-xl border border-slate-300 focus:ring-2 focus:ring-teal-500 focus:outline-hidden">
                        </div>
                        <div>
                            <label class="block font-bold text-slate-700 mb-1">No. HP / WhatsApp Ketua RT</label>
                            <input type="text" name="no_hp_ketua_rt" placeholder="0813xxxxxxxx"
                                   class="w-full px-3 py-2 rounded-xl border border-slate-300 focus:ring-2 focus:ring-teal-500 focus:outline-hidden font-mono">
                        </div>
                    </div>

                    <div class="flex items-center justify-between pt-1">
                        <label class="inline-flex items-center gap-2 cursor-pointer">
                            <input type="checkbox" name="is_aktif" value="1" checked class="rounded text-teal-600 focus:ring-teal-500">
                            <span class="font-semibold text-slate-700">Status RT Aktif</span>
                        </label>
                        <button type="submit" class="px-4 py-2 rounded-xl bg-blue-900 hover:bg-blue-950 text-white font-bold shadow-xs transition cursor-pointer">
                            + Simpan RT Baru
                        </button>
                    </div>
                </form>
            </div>

            {{-- Daftar Tabel RT --}}
            <div class="bg-white rounded-2xl border border-slate-200/90 shadow-2xs overflow-hidden">
                <div class="px-5 py-4 border-b border-slate-100 flex items-center justify-between">
                    <div>
                        <h3 class="text-sm font-extrabold text-slate-900">
                            Daftar Rukun Tetangga (RT)
                            @if($selectedRwId)
                                @php $currRw = $rwList->firstWhere('id', $selectedRwId); @endphp
                                @if($currRw)
                                    <span class="text-teal-700">— Filter RW {{ $currRw->nomor_rw }}</span>
                                @endif
                            @endif
                        </h3>
                        <p class="text-[11px] text-slate-400">Menampilkan {{ $rtList->count() }} satuan lingkungan RT</p>
                    </div>
                </div>

                <div class="max-h-[620px] overflow-y-auto divide-y divide-slate-100">
                    @forelse($rtList as $rt)
                        <div class="p-4 hover:bg-slate-50/80 transition space-y-2">
                            <div class="flex items-center justify-between gap-3">
                                <div>
                                    <div class="flex items-center gap-2">
                                        <span class="font-mono font-extrabold text-xs px-2.5 py-1 rounded-lg bg-blue-50 text-blue-900 border border-blue-200">
                                            RT {{ $rt->nomor_rt }} / RW {{ $rt->rw->nomor_rw ?? '-' }}
                                        </span>
                                        <span class="px-2 py-0.5 rounded-full text-[10px] font-bold {{ $rt->is_aktif ? 'bg-emerald-100 text-emerald-800' : 'bg-slate-200 text-slate-600' }}">
                                            {{ $rt->is_aktif ? 'Aktif' : 'Nonaktif' }}
                                        </span>
                                        <span class="text-[11px] text-slate-400 font-semibold">
                                            {{ $rt->warga_count }} Warga
                                        </span>
                                    </div>
                                    <p class="text-xs text-slate-700 mt-1">
                                        Ketua RT: <strong class="text-slate-900">{{ $rt->nama_ketua_rt ?: '-' }}</strong>
                                        @if($rt->no_hp_ketua_rt)
                                            <span class="text-slate-400 font-mono text-[11px]">&bull; {{ $rt->no_hp_ketua_rt }}</span>
                                        @endif
                                    </p>
                                </div>

                                <div class="flex items-center gap-1.5 shrink-0">
                                    <button type="button"
                                            onclick="document.getElementById('edit-rt-{{ $rt->id }}').classList.toggle('hidden')"
                                            class="px-2.5 py-1 rounded-lg bg-amber-50 hover:bg-amber-100 text-amber-800 border border-amber-200 font-bold text-[11px] transition">
                                        Edit
                                    </button>
                                    @if($rt->warga_count === 0)
                                        <form action="{{ route('admin.wilayah.rt.destroy', $rt->id) }}" method="POST"
                                              data-confirm-title="Hapus Wilayah RT {{ $rt->nomor_rt }}?"
                                              data-confirm-message="Data wilayah RT {{ $rt->nomor_rt }} akan dihapus dari struktur Rukun Warga ini."
                                              data-confirm-btn="Ya, Hapus RT"
                                              data-confirm-type="danger">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="px-2 py-1 rounded-lg bg-rose-50 hover:bg-rose-100 text-rose-700 border border-rose-200 font-bold text-[11px] transition">
                                                Hapus
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            </div>

                            {{-- Inline Edit Form RT --}}
                            <div id="edit-rt-{{ $rt->id }}" class="hidden pt-2 border-t border-slate-100">
                                <form action="{{ route('admin.wilayah.rt.update', $rt->id) }}" method="POST" class="bg-slate-50 p-3 rounded-xl border border-slate-200 space-y-2.5 text-xs">
                                    @csrf
                                    @method('PUT')
                                    <div class="grid grid-cols-1 sm:grid-cols-4 gap-2">
                                        <div>
                                            <label class="block text-[10px] font-bold text-slate-600 mb-0.5">Induk RW</label>
                                            <select name="wilayah_rw_id" class="w-full px-2 py-1.5 bg-white rounded-lg border border-slate-300 font-semibold">
                                                @foreach($rwList as $rwOpt)
                                                    <option value="{{ $rwOpt->id }}" {{ $rt->wilayah_rw_id === $rwOpt->id ? 'selected' : '' }}>
                                                        RW {{ $rwOpt->nomor_rw }}
                                                    </option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <div>
                                            <label class="block text-[10px] font-bold text-slate-600 mb-0.5">Nomor RT</label>
                                            <input type="text" name="nomor_rt" value="{{ $rt->nomor_rt }}" required
                                                   class="w-full px-2.5 py-1.5 bg-white rounded-lg border border-slate-300 font-mono font-bold">
                                        </div>
                                        <div>
                                            <label class="block text-[10px] font-bold text-slate-600 mb-0.5">Ketua RT</label>
                                            <input type="text" name="nama_ketua_rt" value="{{ $rt->nama_ketua_rt }}"
                                                   class="w-full px-2.5 py-1.5 bg-white rounded-lg border border-slate-300">
                                        </div>
                                        <div>
                                            <label class="block text-[10px] font-bold text-slate-600 mb-0.5">No. HP</label>
                                            <input type="text" name="no_hp_ketua_rt" value="{{ $rt->no_hp_ketua_rt }}"
                                                   class="w-full px-2.5 py-1.5 bg-white rounded-lg border border-slate-300 font-mono">
                                        </div>
                                    </div>
                                    <div class="flex items-center justify-between pt-1">
                                        <label class="inline-flex items-center gap-2">
                                            <input type="checkbox" name="is_aktif" value="1" {{ $rt->is_aktif ? 'checked' : '' }} class="rounded text-teal-600">
                                            <span class="font-semibold text-slate-700">RT Aktif</span>
                                        </label>
                                        <div class="flex items-center gap-2">
                                            <button type="button" onclick="document.getElementById('edit-rt-{{ $rt->id }}').classList.add('hidden')"
                                                    class="px-2.5 py-1 rounded-lg text-slate-600 hover:bg-slate-200 font-semibold">Batal</button>
                                            <button type="submit" class="px-3 py-1 rounded-lg bg-blue-900 hover:bg-blue-950 text-white font-bold">Simpan</button>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </div>
                    @empty
                        <div class="p-8 text-center text-xs text-slate-400">Belum ada data RT pada filter ini.</div>
                    @endforelse
                </div>
            </div>

        </div>

    </div>

</div>
@endsection

