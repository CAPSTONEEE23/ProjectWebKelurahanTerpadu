@php
    $layout = match($roleName) {
        'admin'   => 'layouts.admin',
        'petugas' => 'layouts.petugas',
        'lurah'   => 'layouts.lurah',
        'rt_rw'   => 'layouts.rtrw',
        default   => 'layouts.warga',
    };

    $dashboardRoute = match($roleName) {
        'admin'   => route('admin.dashboard'),
        'petugas' => route('petugas.dashboard'),
        'lurah'   => route('lurah.dashboard'),
        'rt_rw'   => route('rtrw.dashboard'),
        default   => route('warga.dashboard'),
    };
@endphp

@extends($layout, ['title' => 'Profil Saya'])

@section('content')
<div class="max-w-5xl mx-auto space-y-5">

    @include('components.alert')

    {{-- Header Halaman Ringkas (Tanpa Kotak Banner) --}}
    <div>
        <nav class="flex items-center gap-1.5 text-[11px] font-medium text-slate-500 mb-1">
            <a href="{{ $dashboardRoute }}" class="hover:text-[#0d5c9f] transition-colors">Dashboard</a>
            <span>/</span>
            <span class="text-slate-700 font-semibold">Profil Saya</span>
        </nav>
        <h1 class="text-xl font-bold text-slate-900 tracking-tight">Profil Saya</h1>
        <p class="text-xs text-slate-500 mt-0.5">
            Kelola foto profil, informasi kontak, alamat domisili, dan keamanan kata sandi akun Anda.
        </p>
    </div>

    {{-- ========== KARTU RINGKASAN PROFIL (KLIK FOTO UNTUK UBAH) ========== --}}
    @php
        $labelPeran = match($roleName) {
            'admin'   => 'Administrator Kelurahan',
            'petugas' => 'Petugas Pelayanan',
            'lurah'   => 'Lurah Poris Jaya',
            'rt_rw'   => $user->label_jabatan_wilayah,
            default   => 'Warga Kelurahan Poris Jaya',
        };
    @endphp
    <div class="relative overflow-hidden bg-white rounded-2xl border border-slate-200 shadow-xs p-5 sm:p-6">
        {{-- Elemen Grafis Geometris Navy–Gold Halus di Sisi Kanan --}}
        <svg class="hidden sm:block pointer-events-none select-none absolute right-0 top-0 h-full w-80"
             viewBox="0 0 320 140" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
            <circle cx="292" cy="18" r="108" fill="#0d5c9f" fill-opacity="0.045"/>
            <circle cx="292" cy="18" r="76" stroke="#0d5c9f" stroke-opacity="0.18" stroke-width="1.5" stroke-dasharray="4 5"/>
            <circle cx="292" cy="18" r="46" fill="#0d5c9f" fill-opacity="0.14"/>
            <circle cx="222" cy="122" r="44" fill="#0d5c9f" fill-opacity="0.035"/>
            <g fill="#0d5c9f" fill-opacity="0.28">
                <circle cx="156" cy="26" r="2"/>
                <circle cx="170" cy="26" r="2"/>
                <circle cx="184" cy="26" r="2"/>
                <circle cx="156" cy="40" r="2"/>
                <circle cx="170" cy="40" r="2"/>
                <circle cx="184" cy="40" r="2"/>
                <circle cx="156" cy="54" r="2"/>
                <circle cx="170" cy="54" r="2"/>
                <circle cx="184" cy="54" r="2"/>
            </g>
            <path d="M196 140L250 86C262 74 282 74 294 86L320 112V140H196Z" fill="#0d5c9f" fill-opacity="0.04"/>
        </svg>

        <div class="relative z-10 flex flex-col sm:flex-row sm:items-center justify-between gap-4 sm:gap-6">
            <div class="flex items-center gap-4 sm:gap-5 min-w-0">
                <button type="button"
                        id="open-photo-modal-btn"
                        title="Ubah foto profil"
                        aria-label="Ubah foto profil"
                        class="relative group rounded-full focus:outline-none focus:ring-2 focus:ring-[#0d5c9f]/30 cursor-pointer shrink-0">
                    <x-user-avatar
                        :user="$user"
                        size="w-20 h-20"
                        ring="ring-2 ring-slate-200 group-hover:ring-[#0d5c9f] transition-all"
                    />

                    {{-- Hover Overlay Halus --}}
                    <span class="absolute inset-0 rounded-full bg-[#0d5c9f]/45 opacity-0 group-hover:opacity-100 transition-opacity flex items-center justify-center text-white">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z"/>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z"/>
                        </svg>
                    </span>

                    {{-- Badge Kamera Kecil di Sudut Kanan Bawah --}}
                    <span class="absolute -bottom-0.5 -right-0.5 w-7 h-7 rounded-full bg-white border border-slate-300 shadow-xs text-slate-900 group-hover:bg-[#0d5c9f] group-hover:text-white group-hover:border-[#0d5c9f] flex items-center justify-center transition-colors">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z"/>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z"/>
                        </svg>
                    </span>
                </button>

                <div class="min-w-0 space-y-1">
                    <p class="text-[10px] font-bold uppercase tracking-wider text-[#0d5c9f]">{{ $labelPeran }}</p>
                    <h2 class="text-base sm:text-lg font-bold text-slate-900 truncate">{{ $user->name }}</h2>
                    <p class="text-xs text-slate-600 truncate">
                        {{ $user->email }}
                        @if($user->rt || $user->rw)
                            &middot; RT {{ $user->rt ?? '-' }} / RW {{ $user->rw ?? '-' }}
                        @endif
                    </p>
                    <p class="text-[11px] text-slate-400">
                        Klik foto profil untuk mengganti atau menghapus foto.
                    </p>
                    @error('foto_profil')
                        <p class="text-[11px] text-rose-600 font-semibold">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            {{-- Info Ringkas Status Akun di Sisi Kanan --}}
            <div class="hidden sm:flex items-center gap-4 shrink-0 pl-6 border-l border-slate-200/80 text-xs">
                <div class="text-right space-y-1">
                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-md bg-emerald-600 text-white text-[10px] font-bold shadow-2xs">
                        <span class="w-1.5 h-1.5 rounded-full bg-white"></span>
                        Akun Aktif
                    </span>
                    @if($user->created_at)
                        <p class="text-[11px] text-slate-500">
                            Terdaftar {{ $user->created_at->translatedFormat('M Y') }}
                        </p>
                    @endif
                </div>
            </div>
        </div>
    </div>

    {{-- ========== DATA KEPENDUDUKAN (KTP-el & KK) ========== --}}
    @if(!empty($penduduk))
        <section class="bg-white rounded-2xl border border-slate-200/80 shadow-xs p-5 sm:p-6 space-y-5">
            <div class="pb-3.5 border-b border-slate-100">
                <p class="text-[10px] font-bold uppercase tracking-wider text-[#0d5c9f]">Identitas Kependudukan</p>
                <h2 class="text-sm sm:text-base font-bold text-slate-900 mt-0.5">Data Kependudukan</h2>
                <p class="text-xs text-slate-500 mt-0.5">
                    Sesuai KTP-el dan Kartu Keluarga. Hubungi loket kelurahan jika ada perubahan data.
                </p>
            </div>

            <dl class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-x-8 gap-y-5">
                <div>
                    <dt class="text-[11px] font-medium text-slate-500">Nomor KK</dt>
                    <dd class="font-mono text-xs sm:text-[13px] font-semibold text-slate-900 mt-1">{{ $penduduk->no_kk ?? '-' }}</dd>
                </div>
                <div>
                    <dt class="text-[11px] font-medium text-slate-500">Tempat, Tanggal Lahir</dt>
                    <dd class="text-xs sm:text-[13px] font-semibold text-slate-900 mt-1">
                        {{ trim(implode(', ', array_filter([$penduduk->tempat_lahir, $penduduk->tanggal_lahir?->translatedFormat('d F Y')]))) ?: '-' }}
                    </dd>
                </div>
                <div>
                    <dt class="text-[11px] font-medium text-slate-500">Jenis Kelamin</dt>
                    <dd class="text-xs sm:text-[13px] font-semibold text-slate-900 mt-1">{{ $penduduk->jenis_kelamin === 'P' ? 'Perempuan' : 'Laki-laki' }}</dd>
                </div>
                <div>
                    <dt class="text-[11px] font-medium text-slate-500">Agama</dt>
                    <dd class="text-xs sm:text-[13px] font-semibold text-slate-900 mt-1">{{ $penduduk->agama ?? '-' }}</dd>
                </div>
                <div>
                    <dt class="text-[11px] font-medium text-slate-500">Status Perkawinan</dt>
                    <dd class="text-xs sm:text-[13px] font-semibold text-slate-900 mt-1">{{ $penduduk->status_perkawinan ?? '-' }}</dd>
                </div>
                <div>
                    <dt class="text-[11px] font-medium text-slate-500">Pekerjaan</dt>
                    <dd class="text-xs sm:text-[13px] font-semibold text-slate-900 mt-1">{{ $penduduk->pekerjaan ?? '-' }}</dd>
                </div>
                <div>
                    <dt class="text-[11px] font-medium text-slate-500">Kewarganegaraan</dt>
                    <dd class="text-xs sm:text-[13px] font-semibold text-slate-900 mt-1">{{ $penduduk->kewarganegaraan ?? 'WNI' }}</dd>
                </div>
                <div>
                    <dt class="text-[11px] font-medium text-slate-500">Status Domisili</dt>
                    <dd class="text-xs sm:text-[13px] font-semibold text-slate-900 mt-1">{{ $penduduk->status_domisili ?? 'Tetap' }}</dd>
                </div>
            </dl>
        </section>
    @endif

    {{-- ========== POP-UP MODAL KELOLA FOTO PROFIL ========== --}}
    <div id="photo-modal"
         role="dialog"
         aria-modal="true"
         aria-labelledby="photo-modal-title"
         class="{{ $errors->has('foto_profil') ? 'flex' : 'hidden' }} fixed inset-0 z-50 items-center justify-center bg-slate-900/50 backdrop-blur-[1px] p-4">
        <div id="photo-modal-card" class="bg-white rounded-2xl border border-slate-200 shadow-2xl w-full max-w-md overflow-hidden">
            {{-- Header Modal --}}
            <div class="px-5 py-4 border-b border-slate-200 flex items-center justify-between gap-3">
                <div>
                    <h3 id="photo-modal-title" class="text-sm font-bold text-slate-900">Foto Profil</h3>
                    <p class="text-[11px] text-slate-500 mt-0.5">Foto akan tampil di profil dan bilah navigasi akun Anda.</p>
                </div>
                <button type="button" id="close-photo-modal-btn"
                        class="w-8 h-8 rounded-lg text-slate-400 hover:text-slate-700 hover:bg-slate-100 flex items-center justify-center transition-colors cursor-pointer"
                        aria-label="Tutup jendela">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>

            {{-- Isi Modal: Pratinjau Foto Bulat Besar --}}
            <div class="p-6 text-center space-y-4">
                <div class="flex justify-center">
                    <x-user-avatar
                        :user="$user"
                        size="w-36 h-36"
                        ring="ring-4 ring-slate-100"
                        imgId="modal-photo-preview"
                        fallbackId="modal-photo-fallback"
                    />
                </div>

                <div class="space-y-1">
                    <p id="photo-file-meta" class="text-xs text-slate-500">
                        Format JPG, PNG, atau WEBP &middot; Maksimal 2 MB.
                    </p>
                    @error('foto_profil')
                        <p class="text-xs text-rose-600 font-semibold">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            {{-- Footer Aksi Modal --}}
            <div class="px-5 py-4 bg-slate-50/70 border-t border-slate-200">
                <form id="form-foto-profil" method="POST" action="{{ route('profile.foto.update') }}" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')
                    <input type="file" id="input-foto-profil" name="foto_profil" accept="image/jpeg,image/png,image/webp,image/jpg" class="hidden">

                    {{-- Aksi Saat Foto Baru Belum Dipilih --}}
                    <div id="photo-actions-idle" class="flex items-center gap-2.5">
                        <label for="input-foto-profil"
                               class="flex-1 inline-flex items-center justify-center gap-1.5 px-4 py-2.5 rounded-lg bg-[#0d5c9f] hover:bg-[#0b4f8a] text-white font-bold text-xs shadow-2xs transition-colors cursor-pointer">
                            <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"/>
                            </svg>
                            <span>{{ $user->foto_profil_url ? 'Pilih Foto Baru' : 'Pilih Foto' }}</span>
                        </label>

                        @if($user->foto_profil_url)
                            <button type="button" id="btn-trigger-hapus-foto"
                                    class="inline-flex items-center justify-center px-4 py-2.5 rounded-lg border border-rose-300 bg-white hover:bg-rose-600 hover:text-white hover:border-rose-600 text-rose-700 font-bold text-xs transition-colors cursor-pointer">
                                Hapus Foto
                            </button>
                        @endif
                    </div>

                    {{-- Aksi Saat Foto Baru Sudah Dipilih --}}
                    <div id="photo-actions-selected" class="hidden items-center gap-2.5">
                        <label for="input-foto-profil"
                               class="flex-1 inline-flex items-center justify-center px-4 py-2.5 rounded-lg border border-slate-300 bg-white hover:bg-slate-50 text-slate-700 font-semibold text-xs transition-colors cursor-pointer">
                            Ganti Pilihan
                        </label>
                        <button type="submit"
                                class="flex-1 inline-flex items-center justify-center px-4 py-2.5 rounded-lg bg-[#0d5c9f] hover:bg-[#0b4f8a] text-white font-bold text-xs shadow-2xs transition-colors cursor-pointer">
                            Simpan Foto
                        </button>
                    </div>
                </form>

                @if($user->foto_profil_url)
                    <form id="form-hapus-foto" method="POST" action="{{ route('profile.foto.destroy') }}" class="hidden"
                          data-confirm-title="Hapus Foto Profil?"
                          data-confirm-message="Foto profil Anda akan dihapus dan diganti kembali dengan ilustrasi bawaan."
                          data-confirm-btn="Ya, Hapus Foto"
                          data-confirm-type="danger">
                        @csrf
                        @method('DELETE')
                    </form>
                @endif
            </div>
        </div>
    </div>

    {{-- ========== DUA KOLOM: DATA IDENTITAS & UBAH KATA SANDI ========== --}}
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-5 items-start">

        {{-- Kartu Data Identitas & Domisili --}}
        <div class="bg-white rounded-2xl border border-slate-200 shadow-xs p-5 sm:p-6 space-y-5">
            <div class="pb-3.5 border-b border-slate-200/80">
                <p class="text-[10px] font-bold uppercase tracking-wider text-[#0d5c9f]">Informasi Akun</p>
                <h2 class="text-sm sm:text-base font-bold text-slate-900 mt-0.5">Data Identitas &amp; Domisili</h2>
                <p class="text-xs text-slate-500 mt-0.5">Pastikan email, nomor kontak, dan alamat sesuai dengan kondisi saat ini.</p>
            </div>

            <form method="POST" action="{{ route('profile.update') }}" class="space-y-4">
                @csrf
                @method('PUT')

                @if($user->nik)
                    <div class="space-y-1.5">
                        <label class="block text-xs font-bold text-slate-800">Nomor Induk Kependudukan (NIK) <span class="text-rose-600">*</span></label>
                        <input type="text" value="{{ $user->nik }}" disabled
                               class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-300 rounded-lg text-xs sm:text-sm font-mono font-semibold text-slate-800 disabled:opacity-100 cursor-not-allowed focus:outline-none">
                        <span class="block text-[11px] text-slate-500">
                            NIK sesuai KTP-el dan tidak dapat diubah secara mandiri.
                        </span>
                    </div>
                @endif

                @if($user->isWarga())
                    <div class="space-y-1.5">
                        <label class="block text-xs font-bold text-slate-800">Nama Lengkap</label>
                        <input type="text" value="{{ $user->name }}" disabled
                               class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-300 rounded-lg text-xs sm:text-sm font-semibold text-slate-800 disabled:opacity-100 cursor-not-allowed focus:outline-none">
                    </div>
                @else
                    <div class="space-y-1.5">
                        <label for="name" class="block text-xs font-bold text-slate-800">
                            Nama Lengkap <span class="text-rose-600">*</span>
                        </label>
                        <input type="text" id="name" name="name" value="{{ old('name', $user->name) }}" required
                               class="w-full px-3.5 py-2.5 bg-white border @error('name') border-rose-500 @else border-slate-300 @enderror rounded-lg text-xs sm:text-sm text-slate-800 focus:outline-none focus:ring-2 focus:ring-[#0d5c9f]/15 focus:border-[#0d5c9f] transition">
                        @error('name')
                            <p class="text-[11px] text-rose-600 font-semibold">{{ $message }}</p>
                        @enderror
                    </div>
                @endif

                <div class="space-y-1.5">
                    <label for="email" class="block text-xs font-bold text-slate-800">
                        Alamat Email <span class="text-rose-600">*</span>
                    </label>
                    <input type="email" id="email" name="email" value="{{ old('email', $user->email) }}" required
                           class="w-full px-3.5 py-2.5 bg-white border @error('email') border-rose-500 @else border-slate-300 @enderror rounded-lg text-xs sm:text-sm text-slate-800 focus:outline-none focus:ring-2 focus:ring-[#0d5c9f]/15 focus:border-[#0d5c9f] transition">
                    @error('email')
                        <p class="text-[11px] text-rose-600 font-semibold">{{ $message }}</p>
                    @enderror
                </div>

                <div class="space-y-1.5">
                    <label for="no_hp" class="block text-xs font-bold text-slate-800">
                        Nomor HP / WhatsApp @if($user->isWarga())<span class="text-rose-600">*</span>@endif
                    </label>
                    <input type="text" id="no_hp" name="no_hp" value="{{ old('no_hp', $user->no_hp) }}" {{ $user->isWarga() ? 'required' : '' }} placeholder="Contoh: 081234567890"
                           class="w-full px-3.5 py-2.5 bg-white border @error('no_hp') border-rose-500 @else border-slate-300 @enderror rounded-lg text-xs sm:text-sm text-slate-800 focus:outline-none focus:ring-2 focus:ring-[#0d5c9f]/15 focus:border-[#0d5c9f] transition">
                    <span class="block text-[11px] text-slate-500">Digunakan petugas untuk menghubungi Anda terkait pelayanan.</span>
                    @error('no_hp')
                        <p class="text-[11px] text-rose-600 font-semibold">{{ $message }}</p>
                    @enderror
                </div>

                <div class="space-y-1.5">
                    <label for="alamat" class="block text-xs font-bold text-slate-800">
                        Alamat Domisili @if($user->isWarga())<span class="text-rose-600">*</span>@endif
                    </label>
                    <textarea id="alamat" name="alamat" rows="2" {{ $user->isWarga() ? 'required' : '' }} placeholder="Nama jalan, gang, dan nomor rumah"
                              class="w-full px-3.5 py-2.5 bg-white border @error('alamat') border-rose-500 @else border-slate-300 @enderror rounded-lg text-xs sm:text-sm text-slate-800 focus:outline-none focus:ring-2 focus:ring-[#0d5c9f]/15 focus:border-[#0d5c9f] transition">{{ old('alamat', $user->alamat) }}</textarea>
                    @error('alamat')
                        <p class="text-[11px] text-rose-600 font-semibold">{{ $message }}</p>
                    @enderror
                </div>

                {{-- RT/RW hanya ditampilkan; diubah oleh petugas/admin karena menentukan Ketua RT/RW yang berwenang. --}}
                <div class="grid grid-cols-2 gap-4">
                    <div class="space-y-1.5">
                        <label class="block text-xs font-bold text-slate-800">RT</label>
                        <input type="text" value="{{ $user->rt ?? '-' }}" disabled
                               class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-300 rounded-lg text-xs sm:text-sm font-semibold text-slate-800 disabled:opacity-100 cursor-not-allowed focus:outline-none">
                    </div>
                    <div class="space-y-1.5">
                        <label class="block text-xs font-bold text-slate-800">RW</label>
                        <input type="text" value="{{ $user->rw ?? '-' }}" disabled
                               class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-300 rounded-lg text-xs sm:text-sm font-semibold text-slate-800 disabled:opacity-100 cursor-not-allowed focus:outline-none">
                    </div>
                </div>
                <p class="text-[11px] text-slate-500 -mt-1">
                    @if($user->isWarga())
                        Nama dan RT/RW mengikuti data kependudukan Kelurahan Poris Jaya. Untuk perubahan nama atau pindah domisili, silakan hubungi loket kelurahan dengan membawa KTP-el dan Kartu Keluarga.
                    @else
                        RT dan RW pada akun ini diatur oleh admin kelurahan karena menentukan cakupan wewenang Anda.
                    @endif
                </p>

                <div class="pt-2">
                    <button type="submit"
                            class="w-full sm:w-auto px-5 py-2.5 rounded-lg bg-[#0d5c9f] hover:bg-[#0b4f8a] text-white font-bold text-xs sm:text-sm shadow-2xs transition-colors cursor-pointer">
                        Simpan Perubahan Profil
                    </button>
                </div>
            </form>
        </div>

        {{-- Kartu Keamanan Kata Sandi --}}
        <div class="bg-white rounded-2xl border border-slate-200 shadow-xs p-5 sm:p-6 space-y-5">
            <div class="pb-3.5 border-b border-slate-200/80">
                <p class="text-[10px] font-bold uppercase tracking-wider text-[#0d5c9f]">Keamanan Akun</p>
                <h2 class="text-sm sm:text-base font-bold text-slate-900 mt-0.5">Ubah Kata Sandi</h2>
                <p class="text-xs text-slate-500 mt-0.5">Perbarui kata sandi secara berkala untuk menjaga keamanan akun Anda.</p>
            </div>

            <form method="POST" action="{{ route('profile.password') }}" class="space-y-4">
                @csrf
                @method('PUT')

                <div class="space-y-1.5">
                    <label for="current_password" class="block text-xs font-bold text-slate-800">
                        Kata Sandi Saat Ini <span class="text-rose-600">*</span>
                    </label>
                    <div class="relative">
                        <input type="password" id="current_password" name="current_password" required placeholder="Masukkan kata sandi saat ini"
                               class="w-full pl-3.5 pr-10 py-2.5 bg-white border @error('current_password') border-rose-500 @else border-slate-300 @enderror rounded-lg text-xs sm:text-sm text-slate-800 focus:outline-none focus:ring-2 focus:ring-[#0d5c9f]/15 focus:border-[#0d5c9f] transition">
                        <button type="button" data-toggle-password="current_password"
                                class="absolute right-2.5 top-1/2 -translate-y-1/2 p-1 text-slate-400 hover:text-[#0d5c9f] transition-colors cursor-pointer"
                                aria-label="Tampilkan kata sandi">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                            </svg>
                        </button>
                    </div>
                    @error('current_password')
                        <p class="text-[11px] text-rose-600 font-semibold">{{ $message }}</p>
                    @enderror
                </div>

                <div class="space-y-1.5">
                    <label for="password" class="block text-xs font-bold text-slate-800">
                        Kata Sandi Baru <span class="text-rose-600">*</span>
                    </label>
                    <div class="relative">
                        <input type="password" id="password" name="password" required placeholder="Minimal 8 karakter"
                               class="w-full pl-3.5 pr-10 py-2.5 bg-white border @error('password') border-rose-500 @else border-slate-300 @enderror rounded-lg text-xs sm:text-sm text-slate-800 focus:outline-none focus:ring-2 focus:ring-[#0d5c9f]/15 focus:border-[#0d5c9f] transition">
                        <button type="button" data-toggle-password="password"
                                class="absolute right-2.5 top-1/2 -translate-y-1/2 p-1 text-slate-400 hover:text-[#0d5c9f] transition-colors cursor-pointer"
                                aria-label="Tampilkan kata sandi baru">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                            </svg>
                        </button>
                    </div>
                    <span class="block text-[11px] text-slate-500">Gunakan minimal 8 karakter kombinasi huruf dan angka.</span>
                    @error('password')
                        <p class="text-[11px] text-rose-600 font-semibold">{{ $message }}</p>
                    @enderror
                </div>

                <div class="space-y-1.5">
                    <label for="password_confirmation" class="block text-xs font-bold text-slate-800">
                        Konfirmasi Kata Sandi Baru <span class="text-rose-600">*</span>
                    </label>
                    <div class="relative">
                        <input type="password" id="password_confirmation" name="password_confirmation" required placeholder="Ketik ulang kata sandi baru"
                               class="w-full pl-3.5 pr-10 py-2.5 bg-white border border-slate-300 rounded-lg text-xs sm:text-sm text-slate-800 focus:outline-none focus:ring-2 focus:ring-[#0d5c9f]/15 focus:border-[#0d5c9f] transition">
                        <button type="button" data-toggle-password="password_confirmation"
                                class="absolute right-2.5 top-1/2 -translate-y-1/2 p-1 text-slate-400 hover:text-[#0d5c9f] transition-colors cursor-pointer"
                                aria-label="Tampilkan konfirmasi kata sandi">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                            </svg>
                        </button>
                    </div>
                </div>

                <div class="pt-2">
                    <button type="submit"
                            class="w-full sm:w-auto px-5 py-2.5 rounded-lg bg-[#0d5c9f] hover:bg-[#0b4f8a] text-white font-bold text-xs sm:text-sm shadow-2xs transition-colors cursor-pointer">
                        Perbarui Kata Sandi
                    </button>
                </div>
            </form>
        </div>

    </div>

</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const modal = document.getElementById('photo-modal');
    const modalCard = document.getElementById('photo-modal-card');
    const openBtn = document.getElementById('open-photo-modal-btn');
    const closeBtn = document.getElementById('close-photo-modal-btn');

    const fileInput = document.getElementById('input-foto-profil');
    const previewImg = document.getElementById('modal-photo-preview');
    const fallbackSvg = document.getElementById('modal-photo-fallback');
    const actionsIdle = document.getElementById('photo-actions-idle');
    const actionsSelected = document.getElementById('photo-actions-selected');
    const btnTriggerHapus = document.getElementById('btn-trigger-hapus-foto');
    const formHapus = document.getElementById('form-hapus-foto');
    const photoMeta = document.getElementById('photo-file-meta');

    const initialPhotoSrc = previewImg?.getAttribute('src') || '';
    const hasInitialPhoto = initialPhotoSrc.trim() !== '';
    const defaultMetaText = 'Format JPG, PNG, atau WEBP · Maksimal 2 MB.';

    function resetPhotoSelection() {
        if (fileInput) fileInput.value = '';
        if (hasInitialPhoto) {
            if (previewImg) {
                previewImg.src = initialPhotoSrc;
                previewImg.classList.remove('hidden');
            }
            fallbackSvg?.classList.add('hidden');
        } else {
            if (previewImg) {
                previewImg.src = '';
                previewImg.classList.add('hidden');
            }
            fallbackSvg?.classList.remove('hidden');
        }

        actionsIdle?.classList.remove('hidden');
        actionsIdle?.classList.add('flex');
        actionsSelected?.classList.add('hidden');
        actionsSelected?.classList.remove('flex');

        if (photoMeta) {
            photoMeta.textContent = defaultMetaText;
            photoMeta.classList.remove('text-emerald-700', 'font-semibold');
            photoMeta.classList.add('text-slate-500');
        }
    }

    function openModal() {
        if (!modal) return;
        modal.classList.remove('hidden');
        modal.classList.add('flex');
        document.body.classList.add('overflow-hidden');
    }

    function closeModal() {
        if (!modal) return;
        modal.classList.add('hidden');
        modal.classList.remove('flex');
        document.body.classList.remove('overflow-hidden');
        resetPhotoSelection();
    }

    openBtn?.addEventListener('click', openModal);
    closeBtn?.addEventListener('click', closeModal);

    modal?.addEventListener('click', function (e) {
        if (modalCard && !modalCard.contains(e.target)) {
            closeModal();
        }
    });

    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape' && modal && !modal.classList.contains('hidden')) {
            closeModal();
        }
    });

    fileInput?.addEventListener('change', function () {
        if (this.files && this.files[0]) {
            const file = this.files[0];
            const sizeText = file.size >= 1024 * 1024
                ? (file.size / 1024 / 1024).toFixed(2) + ' MB'
                : Math.max(1, Math.round(file.size / 1024)) + ' KB';

            const reader = new FileReader();
            reader.onload = function (e) {
                if (previewImg) {
                    previewImg.src = e.target.result;
                    previewImg.classList.remove('hidden');
                }
                fallbackSvg?.classList.add('hidden');
            };
            reader.readAsDataURL(file);

            actionsIdle?.classList.add('hidden');
            actionsIdle?.classList.remove('flex');
            actionsSelected?.classList.remove('hidden');
            actionsSelected?.classList.add('flex');

            if (photoMeta) {
                photoMeta.textContent = file.name + ' (' + sizeText + ')';
                photoMeta.classList.remove('text-slate-500');
                photoMeta.classList.add('text-emerald-700', 'font-semibold');
            }
        } else {
            resetPhotoSelection();
        }
    });

    btnTriggerHapus?.addEventListener('click', function () {
        if (formHapus) {
            closeModal();
            formHapus.requestSubmit();
        }
    });

    // Toggle tampilkan / sembunyikan kata sandi
    document.querySelectorAll('[data-toggle-password]').forEach(function (btn) {
        btn.addEventListener('click', function () {
            const targetId = this.getAttribute('data-toggle-password');
            const input = document.getElementById(targetId);
            if (!input) return;
            const isHidden = input.type === 'password';
            input.type = isHidden ? 'text' : 'password';
            this.classList.toggle('text-slate-900', isHidden);
            this.classList.toggle('text-slate-400', !isHidden);
        });
    });
});
</script>
@endpush
@endsection
