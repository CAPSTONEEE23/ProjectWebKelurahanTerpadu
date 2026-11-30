@extends('layouts.admin', ['title' => 'Tambah Pengguna'])

@section('content')
<div class="max-w-4xl mx-auto space-y-5">

    @include('components.alert')

    {{-- Header Ringkas --}}
    <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-3">
        <div>
            <nav class="flex items-center gap-1.5 text-[11px] font-medium text-slate-500 mb-1">
                <a href="{{ route('admin.dashboard') }}" class="hover:text-[#0a2647] transition-colors">Dashboard</a>
                <span>/</span>
                <a href="{{ route('admin.users.index') }}" class="hover:text-[#0a2647] transition-colors">Manajemen Pengguna</a>
                <span>/</span>
                <span class="text-slate-700 font-semibold">Tambah Pengguna</span>
            </nav>
            <h1 class="text-xl font-extrabold text-[#0a2647] tracking-tight">Tambah Pengguna Baru</h1>
            <p class="text-xs text-slate-500 mt-0.5">
                Daftarkan akun aparatur kelurahan, pengurus RT/RW, atau warga secara manual.
            </p>
        </div>

        <a href="{{ route('admin.users.index') }}"
           class="inline-flex items-center px-3.5 py-2 rounded-lg bg-white hover:bg-slate-50 border border-slate-300 text-slate-700 text-xs font-semibold transition-colors shrink-0 self-start sm:self-auto">
            Kembali
        </a>
    </div>

    {{-- Form 1 Sheet --}}
    <section class="bg-white rounded-2xl border border-slate-200/80 shadow-xs p-5 sm:p-7">
        <form method="POST" action="{{ route('admin.users.store') }}" class="space-y-5">
            @csrf

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div class="sm:col-span-2">
                    <label class="block text-xs font-bold text-slate-700 mb-1.5">Nama Lengkap <span class="text-rose-500">*</span></label>
                    <input type="text" name="name" value="{{ old('name') }}" required
                           placeholder="Contoh: Budi Santoso, S.AP"
                           class="w-full h-10 px-3.5 rounded-lg bg-white border border-slate-300 text-xs text-slate-800 focus:outline-none focus:border-[#0a2647] focus:ring-2 focus:ring-[#0a2647]/15 @error('name') border-rose-400 @enderror">
                    @error('name')<p class="text-[11px] text-rose-600 mt-1">{{ $message }}</p>@enderror
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1.5">NIK (16 Digit)</label>
                    <input type="text" name="nik" value="{{ old('nik') }}" maxlength="16"
                           placeholder="36710xxxxxxxxxxx"
                           class="w-full h-10 px-3.5 rounded-lg bg-white border border-slate-300 text-xs font-mono text-slate-800 focus:outline-none focus:border-[#0a2647] focus:ring-2 focus:ring-[#0a2647]/15 @error('nik') border-rose-400 @enderror">
                    @error('nik')<p class="text-[11px] text-rose-600 mt-1">{{ $message }}</p>@enderror
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1.5">Peran Akses <span class="text-rose-500">*</span></label>
                    <select name="role_id" required
                            class="w-full h-10 px-3.5 rounded-lg bg-white border border-slate-300 text-xs text-slate-800 focus:outline-none focus:border-[#0a2647] focus:ring-2 focus:ring-[#0a2647]/15 @error('role_id') border-rose-400 @enderror">
                        @foreach($roles as $r)
                            <option value="{{ $r->id }}" {{ old('role_id') == $r->id ? 'selected' : (!old('role_id') && $r->nama_role === 'petugas' ? 'selected' : '') }}>
                                {{ $r->label_role ?: ucfirst($r->nama_role) }}{{ $r->deskripsi ? ' — ' . $r->deskripsi : '' }}
                            </option>
                        @endforeach
                    </select>
                    @error('role_id')<p class="text-[11px] text-rose-600 mt-1">{{ $message }}</p>@enderror
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1.5">Alamat Email <span class="text-rose-500">*</span></label>
                    <input type="email" name="email" value="{{ old('email') }}" required
                           placeholder="nama@kelurahanporisjaya.id"
                           class="w-full h-10 px-3.5 rounded-lg bg-white border border-slate-300 text-xs text-slate-800 focus:outline-none focus:border-[#0a2647] focus:ring-2 focus:ring-[#0a2647]/15 @error('email') border-rose-400 @enderror">
                    @error('email')<p class="text-[11px] text-rose-600 mt-1">{{ $message }}</p>@enderror
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1.5">Nomor HP / WhatsApp</label>
                    <input type="text" name="no_hp" value="{{ old('no_hp') }}"
                           placeholder="08xxxxxxxxxx"
                           class="w-full h-10 px-3.5 rounded-lg bg-white border border-slate-300 text-xs font-mono text-slate-800 focus:outline-none focus:border-[#0a2647] focus:ring-2 focus:ring-[#0a2647]/15 @error('no_hp') border-rose-400 @enderror">
                    @error('no_hp')<p class="text-[11px] text-rose-600 mt-1">{{ $message }}</p>@enderror
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1.5">Kata Sandi <span class="text-rose-500">*</span></label>
                    <input type="password" name="password" required minlength="8"
                           placeholder="Minimal 8 karakter (huruf & angka)"
                           class="w-full h-10 px-3.5 rounded-lg bg-white border border-slate-300 text-xs text-slate-800 focus:outline-none focus:border-[#0a2647] focus:ring-2 focus:ring-[#0a2647]/15 @error('password') border-rose-400 @enderror">
                    @error('password')<p class="text-[11px] text-rose-600 mt-1">{{ $message }}</p>@enderror
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1.5">Konfirmasi Kata Sandi <span class="text-rose-500">*</span></label>
                    <input type="password" name="password_confirmation" required minlength="8"
                           placeholder="Ulangi kata sandi"
                           class="w-full h-10 px-3.5 rounded-lg bg-white border border-slate-300 text-xs text-slate-800 focus:outline-none focus:border-[#0a2647] focus:ring-2 focus:ring-[#0a2647]/15">
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1.5">RT / RW Lingkungan</label>
                    <div class="grid grid-cols-2 gap-2.5">
                        <div>
                            <input type="text" name="rt" value="{{ old('rt') }}" placeholder="RT (001)"
                                   class="w-full h-10 px-3.5 rounded-lg bg-white border border-slate-300 text-xs font-mono text-slate-800 focus:outline-none focus:border-[#0a2647] focus:ring-2 focus:ring-[#0a2647]/15 @error('rt') border-rose-400 @enderror">
                            @error('rt')<p class="text-[11px] text-rose-600 mt-1">{{ $message }}</p>@enderror
                        </div>
                        <div>
                            <input type="text" name="rw" value="{{ old('rw') }}" placeholder="RW (005)"
                                   class="w-full h-10 px-3.5 rounded-lg bg-white border border-slate-300 text-xs font-mono text-slate-800 focus:outline-none focus:border-[#0a2647] focus:ring-2 focus:ring-[#0a2647]/15 @error('rw') border-rose-400 @enderror">
                            @error('rw')<p class="text-[11px] text-rose-600 mt-1">{{ $message }}</p>@enderror
                        </div>
                    </div>
                </div>

                <div class="flex items-center sm:pt-6">
                    <label class="inline-flex items-center gap-2.5 cursor-pointer">
                        <input type="checkbox" name="is_aktif" value="1" checked
                               class="w-4 h-4 rounded-sm border-slate-300 text-[#0a2647] focus:ring-[#0a2647]/30">
                        <span class="text-xs font-bold text-slate-700">Akun Langsung Aktif</span>
                    </label>
                </div>

                <div class="sm:col-span-2">
                    <label class="block text-xs font-bold text-slate-700 mb-1.5">Alamat Lengkap</label>
                    <textarea name="alamat" rows="2" placeholder="Nama jalan, nomor rumah, perumahan..."
                              class="w-full px-3.5 py-2.5 rounded-lg bg-white border border-slate-300 text-xs text-slate-800 focus:outline-none focus:border-[#0a2647] focus:ring-2 focus:ring-[#0a2647]/15">{{ old('alamat') }}</textarea>
                </div>
            </div>

            <div class="pt-4 border-t border-slate-100 flex justify-end gap-2.5">
                <a href="{{ route('admin.users.index') }}"
                   class="px-4 py-2.5 rounded-lg bg-white hover:bg-slate-50 border border-slate-300 text-slate-700 text-xs font-semibold transition-colors">
                    Batal
                </a>
                <button type="submit"
                        class="px-5 py-2.5 rounded-lg bg-[#0a2647] hover:bg-[#144272] text-white text-xs font-bold shadow-2xs transition-colors cursor-pointer">
                    Simpan
                </button>
            </div>
        </form>
    </section>

</div>
@endsection
