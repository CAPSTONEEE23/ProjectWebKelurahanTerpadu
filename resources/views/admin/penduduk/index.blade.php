@extends('layouts.admin', ['title' => 'Data Penduduk'])

@section('content')
@php
    $rtMap = [];
    foreach ($wilayahRw as $rwItem) {
        $rtMap[$rwItem->nomor_rw] = $rwItem->rtList->pluck('nomor_rt')->values()->all();
    }
@endphp

<div class="max-w-7xl mx-auto space-y-5">

    @include('components.alert')

    {{-- Header Ringkas --}}
    <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-3">
        <div>
            <nav class="flex items-center gap-1.5 text-[11px] font-medium text-slate-500 mb-1">
                <a href="{{ route('admin.dashboard') }}" class="hover:text-[#0d5c9f] transition-colors">Dashboard</a>
                <span>/</span>
                <span class="text-slate-700 font-semibold">Data Penduduk</span>
            </nav>
            <h1 class="text-xl font-bold text-slate-900 tracking-tight">Master Data Penduduk Kelurahan Poris Jaya</h1>
            <p class="text-xs text-slate-500 mt-0.5">
                Basis data induk kependudukan sebagai acuan validasi NIK saat warga mendaftar akun portal (Kode Wilayah Kec. Batuceper: <strong class="font-mono text-slate-700">367103</strong>).
            </p>
        </div>

        <button type="button"
                onclick="openModalTambahPenduduk()"
                class="inline-flex items-center gap-1.5 px-4 py-2 rounded-lg bg-[#0d5c9f] hover:bg-[#0b4f8a] text-white text-xs font-bold shadow-2xs transition-colors shrink-0 self-start sm:self-auto cursor-pointer">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
            </svg>
            <span>Tambah Penduduk</span>
        </button>
    </div>

    {{-- 4 Kartu Ringkasan --}}
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="bg-white rounded-2xl p-4 border border-slate-200/80 shadow-xs">
            <p class="text-[11px] font-semibold text-slate-500">Total Data Penduduk</p>
            <p class="text-2xl font-bold text-slate-900 mt-1">{{ $stats['total'] }}</p>
        </div>
        <div class="bg-white rounded-2xl p-4 border border-slate-200/80 shadow-xs">
            <p class="text-[11px] font-semibold text-slate-500">Penduduk Aktif</p>
            <p class="text-2xl font-bold text-emerald-700 mt-1">{{ $stats['aktif'] }}</p>
        </div>
        <div class="bg-white rounded-2xl p-4 border border-slate-200/80 shadow-xs">
            <p class="text-[11px] font-semibold text-slate-500">Sudah Punya Akun</p>
            <p class="text-2xl font-bold text-blue-700 mt-1">{{ $stats['sudah_akun'] }}</p>
        </div>
        <div class="bg-white rounded-2xl p-4 border border-slate-200/80 shadow-xs">
            <p class="text-[11px] font-semibold text-slate-500">Belum Registrasi Akun</p>
            <p class="text-2xl font-bold text-[#0d5c9f] mt-1">{{ $stats['belum_akun'] }}</p>
        </div>
    </div>

    {{-- Kartu Filter & Tabel --}}
    <section class="bg-white rounded-2xl border border-slate-200/80 shadow-xs p-5 sm:p-6 space-y-5">

        <form method="GET" action="{{ route('admin.penduduk.index') }}" class="flex flex-col lg:flex-row gap-3">
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-2.5 lg:w-auto">
                <select name="rw"
                        onchange="this.form.submit()"
                        class="h-9 px-3 rounded-lg bg-white border border-slate-300 text-xs text-slate-700 focus:outline-none focus:border-[#0d5c9f]">
                    <option value="">Semua RW</option>
                    @foreach($wilayahRw as $rwItem)
                        <option value="{{ $rwItem->nomor_rw }}" {{ request('rw') === $rwItem->nomor_rw ? 'selected' : '' }}>
                            RW {{ $rwItem->nomor_rw }}
                        </option>
                    @endforeach
                </select>

                <select name="status_domisili"
                        onchange="this.form.submit()"
                        class="h-9 px-3 rounded-lg bg-white border border-slate-300 text-xs text-slate-700 focus:outline-none focus:border-[#0d5c9f]">
                    <option value="">Semua Domisili</option>
                    <option value="Tetap" {{ request('status_domisili') === 'Tetap' ? 'selected' : '' }}>Warga Tetap</option>
                    <option value="Pendatang" {{ request('status_domisili') === 'Pendatang' ? 'selected' : '' }}>Pendatang Resmi</option>
                </select>

                <select name="status_akun"
                        onchange="this.form.submit()"
                        class="h-9 px-3 rounded-lg bg-white border border-slate-300 text-xs text-slate-700 focus:outline-none focus:border-[#0d5c9f]">
                    <option value="">Semua Status Akun</option>
                    <option value="sudah" {{ request('status_akun') === 'sudah' ? 'selected' : '' }}>Sudah Punya Akun</option>
                    <option value="belum" {{ request('status_akun') === 'belum' ? 'selected' : '' }}>Belum Registrasi</option>
                </select>
            </div>

            <div class="flex-1 relative">
                <input type="text" name="search" value="{{ request('search') }}"
                       placeholder="Cari NIK, No. KK, nama lengkap, atau alamat..."
                       class="w-full h-9 pl-9 pr-3 rounded-lg bg-white border border-slate-300 text-xs text-slate-700 focus:outline-none focus:border-[#0d5c9f]">
                <svg class="w-4 h-4 text-slate-400 absolute left-3 top-2.5 pointer-events-none" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                </svg>
            </div>

            <div class="flex items-center gap-2 shrink-0">
                <button type="submit"
                        class="h-9 px-4 rounded-lg bg-[#0d5c9f] hover:bg-[#0b4f8a] text-white text-xs font-bold transition-colors cursor-pointer">
                    Cari
                </button>
                @if(request()->hasAny(['search', 'rw', 'status_domisili', 'status_akun']))
                    <a href="{{ route('admin.penduduk.index') }}"
                       class="inline-flex items-center justify-center h-9 px-3 rounded-lg bg-white hover:bg-slate-50 border border-slate-300 text-slate-600 text-xs font-semibold transition-colors">
                        Reset
                    </a>
                @endif
            </div>
        </form>

        <div class="overflow-x-auto rounded-xl border border-slate-200">
            <table class="w-full text-left border-collapse text-xs">
                <thead>
                    <tr class="bg-slate-50 border-b border-slate-200 text-[11px] font-bold text-slate-600 uppercase tracking-wider">
                        <th class="px-4 py-3">NIK &amp; No. KK</th>
                        <th class="px-4 py-3">Nama Lengkap &amp; Alamat</th>
                        <th class="px-4 py-3">Wilayah</th>
                        <th class="px-4 py-3">Domisili</th>
                        <th class="px-4 py-3">Status Akun</th>
                        <th class="px-4 py-3">Keaktifan</th>
                        <th class="px-4 py-3 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($pendudukList as $p)
                        <tr class="hover:bg-slate-50/70 transition-colors">
                            <td class="px-4 py-3 whitespace-nowrap">
                                <p class="font-mono font-bold text-slate-900">{{ $p->nik }}</p>
                                @if($p->no_kk)
                                    <p class="font-mono text-[11px] text-slate-500 mt-0.5">KK: {{ $p->no_kk }}</p>
                                @endif
                            </td>
                            <td class="px-4 py-3">
                                <div class="flex items-center gap-1.5">
                                    <span class="font-bold text-slate-900">{{ $p->nama_lengkap }}</span>
                                    <span class="px-1.5 py-0.5 rounded bg-slate-100 text-slate-600 text-[10px] font-bold">
                                        {{ $p->jenis_kelamin === 'P' ? 'P' : 'L' }}
                                    </span>
                                </div>
                                <p class="text-[11px] text-slate-500 mt-0.5 line-clamp-1 max-w-xs">{{ $p->alamat }}</p>
                            </td>
                            <td class="px-4 py-3 whitespace-nowrap">
                                <span class="font-semibold text-slate-800">RT {{ $p->rt }} / RW {{ $p->rw }}</span>
                            </td>
                            <td class="px-4 py-3 whitespace-nowrap">
                                @if($p->status_domisili === 'Pendatang')
                                    <span class="inline-flex items-center px-2 py-0.5 rounded-md bg-amber-100 text-amber-800 text-[10px] font-bold">
                                        Pendatang
                                    </span>
                                @else
                                    <span class="inline-flex items-center px-2 py-0.5 rounded-md bg-slate-100 text-slate-700 text-[10px] font-bold">
                                        Tetap
                                    </span>
                                @endif
                            </td>
                            <td class="px-4 py-3 whitespace-nowrap">
                                @if($p->akun)
                                    <span class="inline-flex items-center px-2 py-0.5 rounded-md bg-blue-600 text-white text-[10px] font-bold">
                                        Sudah Punya Akun
                                    </span>
                                    <p class="text-[10px] text-slate-500 mt-0.5 truncate max-w-[160px]">{{ $p->akun->email }}</p>
                                @else
                                    <span class="inline-flex items-center px-2 py-0.5 rounded-md bg-slate-200 text-slate-700 text-[10px] font-bold">
                                        Belum Registrasi
                                    </span>
                                @endif
                            </td>
                            <td class="px-4 py-3 whitespace-nowrap">
                                @if($p->is_aktif)
                                    <span class="inline-flex items-center px-2 py-0.5 rounded-md bg-emerald-600 text-white text-[10px] font-bold">
                                        Aktif
                                    </span>
                                @else
                                    <span class="inline-flex items-center px-2 py-0.5 rounded-md bg-rose-600 text-white text-[10px] font-bold">
                                        Nonaktif
                                    </span>
                                @endif
                            </td>
                            <td class="px-4 py-3 whitespace-nowrap text-right">
                                <div class="inline-flex items-center gap-1.5">
                                    <button type="button"
                                            onclick='openModalEditPenduduk(@json($p))'
                                            class="px-2.5 py-1.5 rounded-lg border border-slate-300 bg-white hover:bg-slate-50 text-slate-700 font-semibold text-[11px] transition-colors cursor-pointer">
                                        Ubah
                                    </button>
                                    @if(!$p->akun)
                                        <form method="POST"
                                              action="{{ route('admin.penduduk.destroy', $p) }}"
                                              data-confirm-title="Hapus Data Penduduk"
                                              data-confirm-message="Apakah Anda yakin ingin menghapus data penduduk {{ $p->nama_lengkap }} (NIK {{ $p->nik }})?"
                                              class="inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                    class="px-2.5 py-1.5 rounded-lg border border-rose-200 bg-white hover:bg-rose-600 hover:text-white hover:border-rose-600 text-rose-700 font-semibold text-[11px] transition-colors cursor-pointer">
                                                Hapus
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-4 py-10 text-center text-slate-500">
                                Belum ada data penduduk yang cocok dengan filter pencarian.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($pendudukList->hasPages())
            <div class="pt-1">
                {{ $pendudukList->links() }}
            </div>
        @endif
    </section>

</div>

{{-- ========== MODAL TAMBAH / UBAH DATA PENDUDUK ========== --}}
<div id="modal-penduduk"
     role="dialog"
     aria-modal="true"
     class="hidden fixed inset-0 z-50 items-center justify-center p-4 bg-slate-900/50 backdrop-blur-[1px]">
    <div class="bg-white rounded-2xl border border-slate-200 shadow-2xl w-full max-w-xl max-h-[90vh] flex flex-col overflow-hidden">
        <div class="px-5 py-4 border-b border-slate-100 flex items-center justify-between gap-3 shrink-0">
            <div>
                <p class="text-[10px] font-bold uppercase tracking-[0.16em] text-[#0d5c9f]">Master Kependudukan</p>
                <h3 id="modal-penduduk-title" class="text-sm sm:text-base font-bold text-slate-900 mt-0.5">
                    Tambah Data Penduduk
                </h3>
            </div>
            <button type="button"
                    onclick="closeModalPenduduk()"
                    class="p-1.5 rounded-lg text-slate-400 hover:text-slate-700 hover:bg-slate-100 transition-colors cursor-pointer">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>
        </div>

        <form id="form-penduduk" method="POST" action="{{ route('admin.penduduk.store') }}" class="p-5 overflow-y-auto flex-1 space-y-4 text-xs">
            @csrf
            <input type="hidden" id="form-penduduk-method" name="_method" value="POST" disabled>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                <div>
                    <label for="p-nik" class="block font-bold text-slate-700 mb-1">NIK (16 Digit) <span class="text-rose-600">*</span></label>
                    <input type="text" id="p-nik" name="nik" required maxlength="16" minlength="16" inputmode="numeric"
                           placeholder="Contoh: 3671031508980001"
                           class="w-full px-3 py-2 rounded-lg border border-slate-300 font-mono text-slate-800 focus:outline-none focus:border-[#0d5c9f]">
                    <p id="p-nik-info" class="text-[10px] text-slate-500 mt-1">Kode Kec. Batuceper: 367103 (warga pendatang boleh NIK daerah asal).</p>
                </div>
                <div>
                    <label for="p-nokk" class="block font-bold text-slate-700 mb-1">Nomor KK (Opsional)</label>
                    <input type="text" id="p-nokk" name="no_kk" maxlength="16" minlength="16" inputmode="numeric"
                           placeholder="16 digit Nomor Kartu Keluarga"
                           class="w-full px-3 py-2 rounded-lg border border-slate-300 font-mono text-slate-800 focus:outline-none focus:border-[#0d5c9f]">
                </div>
            </div>

            <div>
                <label for="p-nama" class="block font-bold text-slate-700 mb-1">Nama Lengkap Sesuai KTP-el <span class="text-rose-600">*</span></label>
                <input type="text" id="p-nama" name="nama_lengkap" required
                       placeholder="Nama lengkap warga"
                       class="w-full px-3 py-2 rounded-lg border border-slate-300 text-slate-800 focus:outline-none focus:border-[#0d5c9f]">
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-3.5">
                <div>
                    <label for="p-jk" class="block font-bold text-slate-700 mb-1">Jenis Kelamin <span class="text-rose-600">*</span></label>
                    <select id="p-jk" name="jenis_kelamin" required class="w-full px-3 py-2 rounded-lg border border-slate-300 text-slate-800 bg-white focus:outline-none focus:border-[#0d5c9f]">
                        <option value="L">Laki-laki</option>
                        <option value="P">Perempuan</option>
                    </select>
                </div>
                <div>
                    <label for="p-tempat-lahir" class="block font-bold text-slate-700 mb-1">Tempat Lahir</label>
                    <input type="text" id="p-tempat-lahir" name="tempat_lahir" placeholder="Contoh: Tangerang"
                           class="w-full px-3 py-2 rounded-lg border border-slate-300 text-slate-800 focus:outline-none focus:border-[#0d5c9f]">
                </div>
                <div>
                    <label for="p-tgl" class="block font-bold text-slate-700 mb-1">Tanggal Lahir</label>
                    <input type="date" id="p-tgl" name="tanggal_lahir"
                           class="w-full px-3 py-2 rounded-lg border border-slate-300 text-slate-800 focus:outline-none focus:border-[#0d5c9f]">
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-3.5">
                <div>
                    <label for="p-agama" class="block font-bold text-slate-700 mb-1">Agama</label>
                    <select id="p-agama" name="agama" class="w-full px-3 py-2 rounded-lg border border-slate-300 text-slate-800 bg-white focus:outline-none focus:border-[#0d5c9f]">
                        <option value="">— Pilih Agama —</option>
                        @foreach(\App\Models\Penduduk::AGAMA_LIST as $ag)
                            <option value="{{ $ag }}">{{ $ag }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label for="p-kawin" class="block font-bold text-slate-700 mb-1">Status Perkawinan</label>
                    <select id="p-kawin" name="status_perkawinan" class="w-full px-3 py-2 rounded-lg border border-slate-300 text-slate-800 bg-white focus:outline-none focus:border-[#0d5c9f]">
                        <option value="">— Pilih Status —</option>
                        @foreach(\App\Models\Penduduk::STATUS_PERKAWINAN_LIST as $sk)
                            <option value="{{ $sk }}">{{ $sk }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label for="p-wn" class="block font-bold text-slate-700 mb-1">Kewarganegaraan</label>
                    <select id="p-wn" name="kewarganegaraan" class="w-full px-3 py-2 rounded-lg border border-slate-300 text-slate-800 bg-white focus:outline-none focus:border-[#0d5c9f]">
                        <option value="WNI">WNI</option>
                        <option value="WNA">WNA</option>
                    </select>
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                <div>
                    <label for="p-pekerjaan" class="block font-bold text-slate-700 mb-1">Pekerjaan</label>
                    <input type="text" id="p-pekerjaan" name="pekerjaan" placeholder="Contoh: Karyawan Swasta, Wiraswasta, Pelajar/Mahasiswa"
                           class="w-full px-3 py-2 rounded-lg border border-slate-300 text-slate-800 focus:outline-none focus:border-[#0d5c9f]">
                </div>
                <div>
                    <label for="p-domisili" class="block font-bold text-slate-700 mb-1">Status Domisili <span class="text-rose-600">*</span></label>
                    <select id="p-domisili" name="status_domisili" required class="w-full px-3 py-2 rounded-lg border border-slate-300 text-slate-800 bg-white focus:outline-none focus:border-[#0d5c9f]">
                        <option value="Tetap">Warga Tetap</option>
                        <option value="Pendatang">Pendatang Resmi</option>
                    </select>
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                <div>
                    <label for="p-rw" class="block font-bold text-slate-700 mb-1">Wilayah RW <span class="text-rose-600">*</span></label>
                    <select id="p-rw" name="rw" required onchange="renderModalRtOptions(this.value, '')"
                            class="w-full px-3 py-2 rounded-lg border border-slate-300 text-slate-800 bg-white focus:outline-none focus:border-[#0d5c9f]">
                        <option value="">— Pilih RW —</option>
                        @foreach($wilayahRw as $rwItem)
                            <option value="{{ $rwItem->nomor_rw }}">RW {{ $rwItem->nomor_rw }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label for="p-rt" class="block font-bold text-slate-700 mb-1">Wilayah RT <span class="text-rose-600">*</span></label>
                    <select id="p-rt" name="rt" required
                            class="w-full px-3 py-2 rounded-lg border border-slate-300 text-slate-800 bg-white focus:outline-none focus:border-[#0d5c9f]">
                        <option value="">— Pilih RW dulu —</option>
                    </select>
                </div>
            </div>

            <div>
                <label for="p-alamat" class="block font-bold text-slate-700 mb-1">Alamat Domisili <span class="text-rose-600">*</span></label>
                <textarea id="p-alamat" name="alamat" rows="2" required placeholder="Nama jalan, blok, nomor rumah..."
                          class="w-full px-3 py-2 rounded-lg border border-slate-300 text-slate-800 focus:outline-none focus:border-[#0d5c9f]"></textarea>
            </div>

            <label class="flex items-center gap-2.5 pt-1 cursor-pointer select-none">
                <input type="checkbox" id="p-aktif" name="is_aktif" value="1" checked class="w-4 h-4 accent-[#0d5c9f] rounded">
                <span class="font-semibold text-slate-700">Status Penduduk Aktif (diizinkan mendaftar akun warga)</span>
            </label>

            <div class="pt-3 border-t border-slate-100 flex justify-end gap-2">
                <button type="button" onclick="closeModalPenduduk()"
                        class="px-4 py-2 rounded-lg border border-slate-300 bg-white hover:bg-slate-50 text-slate-700 font-semibold cursor-pointer">
                    Batal
                </button>
                <button type="submit"
                        class="px-5 py-2 rounded-lg bg-[#0d5c9f] hover:bg-[#0b4f8a] text-white font-bold cursor-pointer">
                    Simpan Data
                </button>
            </div>
        </form>
    </div>
</div>

<script>
    const modalRtMap = @json($rtMap);
    const storeUrl = @json(route('admin.penduduk.store'));
    const updateUrlTemplate = @json(route('admin.penduduk.update', ['penduduk' => '__ID__']));

    function renderModalRtOptions(selectedRw, selectedRt) {
        const rtSelect = document.getElementById('p-rt');
        if (!rtSelect) return;
        rtSelect.innerHTML = '';

        const list = modalRtMap[selectedRw] || [];
        if (!selectedRw || list.length === 0) {
            const opt = document.createElement('option');
            opt.value = '';
            opt.textContent = selectedRw ? '— Belum ada RT aktif —' : '— Pilih RW dulu —';
            rtSelect.appendChild(opt);
            return;
        }

        const def = document.createElement('option');
        def.value = '';
        def.textContent = '— Pilih RT —';
        rtSelect.appendChild(def);

        list.forEach(function (nomorRt) {
            const opt = document.createElement('option');
            opt.value = nomorRt;
            opt.textContent = 'RT ' + nomorRt;
            if (selectedRt && selectedRt === nomorRt) {
                opt.selected = true;
            }
            rtSelect.appendChild(opt);
        });
    }

    // NIK penduduk yang sudah punya akun portal tidak bisa diganti (menjadi penghubung ke akun warga).
    function aturKunciNik(terkunci) {
        const nik = document.getElementById('p-nik');
        const info = document.getElementById('p-nik-info');
        nik.readOnly = terkunci;
        nik.classList.toggle('bg-slate-100', terkunci);
        nik.classList.toggle('cursor-not-allowed', terkunci);
        info.textContent = terkunci
            ? 'NIK sudah tertaut dengan akun portal warga sehingga tidak dapat diubah. Perubahan nama dan RT/RW akan ikut memperbarui akun warga.'
            : 'Kode Kec. Batuceper: 367103 (warga pendatang boleh NIK daerah asal).';
    }

    function openModalTambahPenduduk() {
        const modal = document.getElementById('modal-penduduk');
        const form = document.getElementById('form-penduduk');
        const methodInput = document.getElementById('form-penduduk-method');
        document.getElementById('modal-penduduk-title').textContent = 'Tambah Data Penduduk';
        form.action = storeUrl;
        methodInput.value = 'POST';
        methodInput.disabled = true;
        form.reset();
        aturKunciNik(false);
        document.getElementById('p-aktif').checked = true;
        renderModalRtOptions('', '');
        modal.classList.remove('hidden');
        modal.classList.add('flex');
    }

    function openModalEditPenduduk(data) {
        const modal = document.getElementById('modal-penduduk');
        const form = document.getElementById('form-penduduk');
        const methodInput = document.getElementById('form-penduduk-method');
        document.getElementById('modal-penduduk-title').textContent = 'Ubah Data Penduduk';
        form.action = updateUrlTemplate.replace('__ID__', data.id);
        methodInput.value = 'PUT';
        methodInput.disabled = false;

        document.getElementById('p-nik').value = data.nik || '';
        aturKunciNik(!!data.akun);
        document.getElementById('p-nokk').value = data.no_kk || '';
        document.getElementById('p-nama').value = data.nama_lengkap || '';
        document.getElementById('p-jk').value = data.jenis_kelamin || 'L';
        document.getElementById('p-tempat-lahir').value = data.tempat_lahir || '';
        document.getElementById('p-tgl').value = data.tanggal_lahir ? String(data.tanggal_lahir).slice(0, 10) : '';
        document.getElementById('p-agama').value = data.agama || '';
        document.getElementById('p-kawin').value = data.status_perkawinan || '';
        document.getElementById('p-pekerjaan').value = data.pekerjaan || '';
        document.getElementById('p-wn').value = data.kewarganegaraan || 'WNI';
        document.getElementById('p-domisili').value = data.status_domisili || 'Tetap';
        document.getElementById('p-rw').value = data.rw || '';
        renderModalRtOptions(data.rw || '', data.rt || '');
        document.getElementById('p-alamat').value = data.alamat || '';
        document.getElementById('p-aktif').checked = Boolean(data.is_aktif);

        modal.classList.remove('hidden');
        modal.classList.add('flex');
    }

    function closeModalPenduduk() {
        const modal = document.getElementById('modal-penduduk');
        modal.classList.add('hidden');
        modal.classList.remove('flex');
    }

    document.getElementById('modal-penduduk')?.addEventListener('click', function (e) {
        if (e.target === this) closeModalPenduduk();
    });

    ['p-nik', 'p-nokk'].forEach(function (id) {
        document.getElementById(id)?.addEventListener('input', function () {
            this.value = this.value.replace(/\D/g, '').slice(0, 16);
        });
    });
</script>
@endsection
