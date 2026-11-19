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
<div class="max-w-5xl mx-auto space-y-6">

    {{-- Page Header Standar --}}
    <x-page-header
        :breadcrumbs="[
            ['label' => 'Dashboard', 'url' => $dashboardRoute],
            ['label' => 'Profil Saya'],
        ]"
        title="Profil Saya"
        description="Kelola informasi kontak, alamat domisili, dan kata sandi akun Anda."
    />

    @include('components.alert')

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 items-start">

        {{-- Kartu Data Identitas Diri --}}
        <div class="bg-white rounded-xl border border-slate-200 p-5 sm:p-6 space-y-5">
            <div class="pb-3 border-b border-slate-200">
                <h2 class="text-base font-bold text-slate-900">Data Identitas & Domisili</h2>
                <p class="text-xs text-slate-500 mt-0.5">Pastikan nomor kontak dan wilayah RT/RW sesuai dengan domisili saat ini.</p>
            </div>

            <form method="POST" action="{{ route('profile.update') }}" class="space-y-4">
                @csrf
                @method('PUT')

                @if($user->nik)
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1.5">Nomor Induk Kependudukan (NIK)</label>
                        <input type="text" value="{{ $user->masked_nik }}" disabled
                               class="w-full px-3.5 py-2.5 bg-slate-100 border border-slate-200 rounded-lg text-sm text-slate-600 cursor-not-allowed">
                        <span class="block text-[11px] text-slate-500 mt-1">
                            NIK disamarkan untuk melindungi data pribadi dan tidak dapat diubah secara mandiri.
                        </span>
                    </div>
                @endif

                <div>
                    <label for="name" class="block text-xs font-semibold text-slate-700 mb-1.5">
                        Nama Lengkap <span class="text-rose-500">*</span>
                    </label>
                    <input type="text" id="name" name="name" value="{{ old('name', $user->name) }}" required
                           class="w-full px-3.5 py-2.5 bg-white border border-slate-300 rounded-lg text-sm text-slate-800 focus:outline-none focus:ring-2 focus:ring-[#144272]/20 focus:border-[#144272] transition">
                </div>

                <div>
                    <label for="email" class="block text-xs font-semibold text-slate-700 mb-1.5">
                        Alamat Email <span class="text-rose-500">*</span>
                    </label>
                    <input type="email" id="email" name="email" value="{{ old('email', $user->email) }}" required
                           class="w-full px-3.5 py-2.5 bg-white border border-slate-300 rounded-lg text-sm text-slate-800 focus:outline-none focus:ring-2 focus:ring-[#144272]/20 focus:border-[#144272] transition">
                </div>

                <div>
                    <label for="no_hp" class="block text-xs font-semibold text-slate-700 mb-1.5">Nomor HP / WhatsApp</label>
                    <input type="text" id="no_hp" name="no_hp" value="{{ old('no_hp', $user->no_hp) }}" placeholder="Contoh: 081234567890"
                           class="w-full px-3.5 py-2.5 bg-white border border-slate-300 rounded-lg text-sm text-slate-800 focus:outline-none focus:ring-2 focus:ring-[#144272]/20 focus:border-[#144272] transition">
                    <span class="block text-[11px] text-slate-500 mt-1">Digunakan petugas untuk menghubungi Anda terkait pelayanan.</span>
                </div>

                <div>
                    <label for="alamat" class="block text-xs font-semibold text-slate-700 mb-1.5">Alamat Domisili</label>
                    <textarea id="alamat" name="alamat" rows="2" placeholder="Nama jalan, gang, dan nomor rumah"
                              class="w-full px-3.5 py-2.5 bg-white border border-slate-300 rounded-lg text-sm text-slate-800 focus:outline-none focus:ring-2 focus:ring-[#144272]/20 focus:border-[#144272] transition">{{ old('alamat', $user->alamat) }}</textarea>
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label for="rt" class="block text-xs font-semibold text-slate-700 mb-1.5">RT</label>
                        <input type="text" id="rt" name="rt" value="{{ old('rt', $user->rt) }}" placeholder="001" {{ $user->isWarga() ? '' : 'readonly' }}
                               class="w-full px-3.5 py-2.5 bg-white read-only:bg-slate-100 read-only:text-slate-500 border border-slate-300 rounded-lg text-sm text-slate-800 focus:outline-none focus:ring-2 focus:ring-[#144272]/20 focus:border-[#144272] transition">
                    </div>
                    <div>
                        <label for="rw" class="block text-xs font-semibold text-slate-700 mb-1.5">RW</label>
                        <input type="text" id="rw" name="rw" value="{{ old('rw', $user->rw) }}" placeholder="001" {{ $user->isWarga() ? '' : 'readonly' }}
                               class="w-full px-3.5 py-2.5 bg-white read-only:bg-slate-100 read-only:text-slate-500 border border-slate-300 rounded-lg text-sm text-slate-800 focus:outline-none focus:ring-2 focus:ring-[#144272]/20 focus:border-[#144272] transition">
                    </div>
                </div>
                @unless($user->isWarga())
                    <p class="text-xs text-slate-500 -mt-2">RT dan RW pada akun ini diatur oleh admin kelurahan karena menentukan cakupan wewenang Anda.</p>
                @endunless

                <div class="pt-2">
                    <button type="submit"
                            class="w-full sm:w-auto px-5 py-2.5 rounded-lg bg-[#0a2647] hover:bg-[#144272] text-white font-semibold text-xs sm:text-sm transition-colors cursor-pointer">
                        Simpan Perubahan Profil
                    </button>
                </div>
            </form>
        </div>

        {{-- Kartu Keamanan Kata Sandi --}}
        <div class="bg-white rounded-xl border border-slate-200 p-5 sm:p-6 space-y-5">
            <div class="pb-3 border-b border-slate-200">
                <h2 class="text-base font-bold text-slate-900">Ubah Kata Sandi</h2>
                <p class="text-xs text-slate-500 mt-0.5">Perbarui kata sandi secara berkala untuk menjaga keamanan akun Anda.</p>
            </div>

            <form method="POST" action="{{ route('profile.password') }}" class="space-y-4">
                @csrf
                @method('PUT')

                <div>
                    <label for="current_password" class="block text-xs font-semibold text-slate-700 mb-1.5">
                        Kata Sandi Saat Ini <span class="text-rose-500">*</span>
                    </label>
                    <input type="password" id="current_password" name="current_password" required placeholder="Masukkan kata sandi saat ini"
                           class="w-full px-3.5 py-2.5 bg-white border border-slate-300 rounded-lg text-sm text-slate-800 focus:outline-none focus:ring-2 focus:ring-[#144272]/20 focus:border-[#144272] transition">
                </div>

                <div>
                    <label for="password" class="block text-xs font-semibold text-slate-700 mb-1.5">
                        Kata Sandi Baru <span class="text-rose-500">*</span>
                    </label>
                    <input type="password" id="password" name="password" required placeholder="Minimal 8 karakter"
                           class="w-full px-3.5 py-2.5 bg-white border border-slate-300 rounded-lg text-sm text-slate-800 focus:outline-none focus:ring-2 focus:ring-[#144272]/20 focus:border-[#144272] transition">
                    <span class="block text-[11px] text-slate-500 mt-1">Gunakan minimal 8 karakter kombinasi huruf dan angka.</span>
                </div>

                <div>
                    <label for="password_confirmation" class="block text-xs font-semibold text-slate-700 mb-1.5">
                        Konfirmasi Kata Sandi Baru <span class="text-rose-500">*</span>
                    </label>
                    <input type="password" id="password_confirmation" name="password_confirmation" required placeholder="Ketik ulang kata sandi baru"
                           class="w-full px-3.5 py-2.5 bg-white border border-slate-300 rounded-lg text-sm text-slate-800 focus:outline-none focus:ring-2 focus:ring-[#144272]/20 focus:border-[#144272] transition">
                </div>

                <div class="pt-2">
                    <button type="submit"
                            class="w-full sm:w-auto px-5 py-2.5 rounded-lg bg-[#0a2647] hover:bg-[#144272] text-white font-semibold text-xs sm:text-sm transition-colors cursor-pointer">
                        Perbarui Kata Sandi
                    </button>
                </div>
            </form>
        </div>

    </div>

</div>
@endsection
