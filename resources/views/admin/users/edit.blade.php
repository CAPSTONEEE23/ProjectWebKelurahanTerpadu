@extends('layouts.admin', ['title' => 'Edit Pengguna'])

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
                <span class="text-slate-700 font-semibold">Edit Data</span>
            </nav>
            <h1 class="text-xl font-extrabold text-[#0a2647] tracking-tight">Edit Data Pengguna</h1>
            <p class="text-xs text-slate-500 mt-0.5">
                Perbarui identitas, peran hak akses, atau status keaktifan untuk <strong class="text-slate-700">{{ $user->name }}</strong>.
            </p>
        </div>

        <a href="{{ route('admin.users.index') }}"
           class="inline-flex items-center px-3.5 py-2 rounded-lg bg-white hover:bg-slate-50 border border-slate-300 text-slate-700 text-xs font-semibold transition-colors shrink-0 self-start sm:self-auto">
            Kembali
        </a>
    </div>

    {{-- Form 1 Sheet --}}
    <section class="bg-white rounded-2xl border border-slate-200/80 shadow-xs p-5 sm:p-7">
        <form method="POST" action="{{ route('admin.users.update', $user) }}" class="space-y-5">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div class="sm:col-span-2">
                    <label class="block text-xs font-bold text-slate-700 mb-1.5">Nama Lengkap <span class="text-rose-500">*</span></label>
                    <input type="text" name="name" value="{{ old('name', $user->name) }}" required
                           class="w-full h-10 px-3.5 rounded-lg bg-white border border-slate-300 text-xs text-slate-800 focus:outline-none focus:border-[#0a2647] focus:ring-2 focus:ring-[#0a2647]/15 @error('name') border-rose-400 @enderror">
                    @error('name')<p class="text-[11px] text-rose-600 mt-1">{{ $message }}</p>@enderror
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1.5">NIK (16 Digit)</label>
                    <input type="text" name="nik" value="{{ old('nik', $user->nik) }}" maxlength="16"
                           class="w-full h-10 px-3.5 rounded-lg bg-white border border-slate-300 text-xs font-mono text-slate-800 focus:outline-none focus:border-[#0a2647] focus:ring-2 focus:ring-[#0a2647]/15 @error('nik') border-rose-400 @enderror">
                    @error('nik')<p class="text-[11px] text-rose-600 mt-1">{{ $message }}</p>@enderror
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1.5">Peran Akses <span class="text-rose-500">*</span></label>
                    <select name="role_id" required
                            class="w-full h-10 px-3.5 rounded-lg bg-white border border-slate-300 text-xs text-slate-800 focus:outline-none focus:border-[#0a2647] focus:ring-2 focus:ring-[#0a2647]/15 @error('role_id') border-rose-400 @enderror">
                        @foreach($roles as $r)
                            <option value="{{ $r->id }}" {{ old('role_id', $user->role_id) == $r->id ? 'selected' : '' }}>
                                {{ $r->label_role ?: ucfirst($r->nama_role) }}{{ $r->deskripsi ? ' — ' . $r->deskripsi : '' }}
                            </option>
                        @endforeach
                    </select>
                    @error('role_id')<p class="text-[11px] text-rose-600 mt-1">{{ $message }}</p>@enderror
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1.5">Alamat Email <span class="text-rose-500">*</span></label>
                    <input type="email" name="email" value="{{ old('email', $user->email) }}" required
                           class="w-full h-10 px-3.5 rounded-lg bg-white border border-slate-300 text-xs text-slate-800 focus:outline-none focus:border-[#0a2647] focus:ring-2 focus:ring-[#0a2647]/15 @error('email') border-rose-400 @enderror">
                    @error('email')<p class="text-[11px] text-rose-600 mt-1">{{ $message }}</p>@enderror
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1.5">Nomor HP / WhatsApp</label>
                    <input type="text" name="no_hp" value="{{ old('no_hp', $user->no_hp) }}"
                           class="w-full h-10 px-3.5 rounded-lg bg-white border border-slate-300 text-xs font-mono text-slate-800 focus:outline-none focus:border-[#0a2647] focus:ring-2 focus:ring-[#0a2647]/15 @error('no_hp') border-rose-400 @enderror">
                    @error('no_hp')<p class="text-[11px] text-rose-600 mt-1">{{ $message }}</p>@enderror
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1.5">RT / RW Lingkungan</label>
                    <div class="grid grid-cols-2 gap-2.5">
                        <div>
                            <input type="text" name="rt" value="{{ old('rt', $user->rt) }}" placeholder="RT (001)"
                                   class="w-full h-10 px-3.5 rounded-lg bg-white border border-slate-300 text-xs font-mono text-slate-800 focus:outline-none focus:border-[#0a2647] focus:ring-2 focus:ring-[#0a2647]/15 @error('rt') border-rose-400 @enderror">
                            @error('rt')<p class="text-[11px] text-rose-600 mt-1">{{ $message }}</p>@enderror
                        </div>
                        <div>
                            <input type="text" name="rw" value="{{ old('rw', $user->rw) }}" placeholder="RW (005)"
                                   class="w-full h-10 px-3.5 rounded-lg bg-white border border-slate-300 text-xs font-mono text-slate-800 focus:outline-none focus:border-[#0a2647] focus:ring-2 focus:ring-[#0a2647]/15 @error('rw') border-rose-400 @enderror">
                            @error('rw')<p class="text-[11px] text-rose-600 mt-1">{{ $message }}</p>@enderror
                        </div>
                    </div>
                </div>

                <div class="flex items-center sm:pt-6">
                    <label class="inline-flex items-center gap-2.5 cursor-pointer">
                        <input type="checkbox" name="is_aktif" value="1" {{ old('is_aktif', $user->is_aktif) ? 'checked' : '' }}
                               class="w-4 h-4 rounded-sm border-slate-300 text-[#0a2647] focus:ring-[#0a2647]/30">
                        <span class="text-xs font-bold text-slate-700">Status Akun Aktif</span>
                    </label>
                </div>

                <div class="sm:col-span-2">
                    <label class="block text-xs font-bold text-slate-700 mb-1.5">Alamat Lengkap</label>
                    <textarea name="alamat" rows="2"
                              class="w-full px-3.5 py-2.5 rounded-lg bg-white border border-slate-300 text-xs text-slate-800 focus:outline-none focus:border-[#0a2647] focus:ring-2 focus:ring-[#0a2647]/15">{{ old('alamat', $user->alamat) }}</textarea>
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
