@extends('layouts.guest', ['title' => 'Pendaftaran Akun Warga - Kelurahan Poris Jaya'])

@section('content')
<div class="max-w-xl mx-auto px-4 py-12">

    <div class="bg-white rounded-3xl border border-slate-200/80 p-8 sm:p-10 shadow-xl space-y-6">
        
        <!-- Header -->
        <div class="text-center space-y-2">
            <img src="{{ asset('images/logo-kota-tangerang.png') }}" alt="Logo Kota Tangerang" class="w-16 h-16 object-contain mx-auto">
            <h1 class="text-2xl font-extrabold text-blue-950">Pendaftaran Akun Warga</h1>
            <p class="text-xs sm:text-sm text-slate-500">
                Daftarkan data identitas kependudukan Anda untuk mengakses seluruh layanan
            </p>
        </div>

        @include('components.alert')

        <!-- Register Form -->
        <form method="POST" action="{{ route('register') }}" class="space-y-4">
            @csrf

            <!-- NIK -->
            <div>
                <label for="nik" class="block text-xs font-bold text-slate-700 mb-1">
                    Nomor Induk Kependudukan (NIK 16 Digit) <span class="text-rose-600">*</span>
                </label>
                <input type="text" id="nik" name="nik" value="{{ old('nik') }}" required maxlength="16" minlength="16" pattern="[0-9]{16}"
                    placeholder="Contoh: 3671010101950001"
                    class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl text-sm font-medium focus:bg-white focus:ring-2 focus:ring-teal-600 focus:outline-hidden transition-all">
                <span class="text-[11px] text-slate-400 mt-1 block">Pastikan NIK sesuai dengan KTP elektronik warga.</span>
            </div>

            <!-- Nama Lengkap -->
            <div>
                <label for="name" class="block text-xs font-bold text-slate-700 mb-1">
                    Nama Lengkap (Sesuai KTP) <span class="text-rose-600">*</span>
                </label>
                <input type="text" id="name" name="name" value="{{ old('name') }}" required
                    placeholder="Nama lengkap pemohon"
                    class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl text-sm font-medium focus:bg-white focus:ring-2 focus:ring-teal-600 focus:outline-hidden transition-all">
            </div>

            <!-- Email & No HP Grid -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label for="email" class="block text-xs font-bold text-slate-700 mb-1">
                        Alamat Email Aktif <span class="text-rose-600">*</span>
                    </label>
                    <input type="email" id="email" name="email" value="{{ old('email') }}" required
                        placeholder="nama@email.com"
                        class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl text-sm font-medium focus:bg-white focus:ring-2 focus:ring-teal-600 focus:outline-hidden transition-all">
                </div>
                <div>
                    <label for="no_hp" class="block text-xs font-bold text-slate-700 mb-1">
                        Nomor HP / WhatsApp <span class="text-rose-600">*</span>
                    </label>
                    <input type="tel" id="no_hp" name="no_hp" value="{{ old('no_hp') }}" required
                        placeholder="08123456789"
                        class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl text-sm font-medium focus:bg-white focus:ring-2 focus:ring-teal-600 focus:outline-hidden transition-all">
                </div>
            </div>

            <!-- Alamat Lengkap -->
            <div>
                <label for="alamat" class="block text-xs font-bold text-slate-700 mb-1">
                    Alamat Domisili di Poris Jaya <span class="text-rose-600">*</span>
                </label>
                <textarea id="alamat" name="alamat" rows="2" required placeholder="Jl. Poris Indah Blok A No. 1..."
                    class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl text-sm font-medium focus:bg-white focus:ring-2 focus:ring-teal-600 focus:outline-hidden transition-all">{{ old('alamat') }}</textarea>
            </div>

            <!-- RT / RW Grid -->
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label for="rt" class="block text-xs font-bold text-slate-700 mb-1">
                        Nomor RT <span class="text-rose-600">*</span>
                    </label>
                    <input type="text" id="rt" name="rt" value="{{ old('rt') }}" required placeholder="001" maxlength="5"
                        class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl text-sm font-medium focus:bg-white focus:ring-2 focus:ring-teal-600 focus:outline-hidden transition-all">
                </div>
                <div>
                    <label for="rw" class="block text-xs font-bold text-slate-700 mb-1">
                        Nomor RW <span class="text-rose-600">*</span>
                    </label>
                    <input type="text" id="rw" name="rw" value="{{ old('rw') }}" required placeholder="003" maxlength="5"
                        class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl text-sm font-medium focus:bg-white focus:ring-2 focus:ring-teal-600 focus:outline-hidden transition-all">
                </div>
            </div>

            <!-- Password Grid -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 pt-1">
                <div>
                    <label for="password" class="block text-xs font-bold text-slate-700 mb-1">
                        Kata Sandi <span class="text-rose-600">*</span>
                    </label>
                    <input type="password" id="password" name="password" required placeholder="Min. 8 karakter"
                        class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl text-sm font-medium focus:bg-white focus:ring-2 focus:ring-teal-600 focus:outline-hidden transition-all">
                </div>
                <div>
                    <label for="password_confirmation" class="block text-xs font-bold text-slate-700 mb-1">
                        Ulangi Kata Sandi <span class="text-rose-600">*</span>
                    </label>
                    <input type="password" id="password_confirmation" name="password_confirmation" required placeholder="Ulangi sandi"
                        class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl text-sm font-medium focus:bg-white focus:ring-2 focus:ring-teal-600 focus:outline-hidden transition-all">
                </div>
            </div>

            <div class="pt-3">
                <button type="submit" class="w-full py-3.5 px-4 rounded-xl bg-gradient-to-r from-teal-700 to-blue-900 hover:from-teal-600 hover:to-blue-800 text-white font-bold text-sm shadow-md transition-all">
                    Daftar Sekarang Sebagai Warga
                </button>
            </div>
        </form>

        <div class="text-center pt-2 border-t border-slate-100">
            <p class="text-xs text-slate-600">
                Sudah memiliki akun? 
                <a href="{{ route('login') }}" class="text-blue-900 font-bold hover:underline">
                    Masuk ke Akun
                </a>
            </p>
        </div>

    </div>

</div>
@endsection
