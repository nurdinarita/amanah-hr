@extends('layouts.app')

@section('content')
<div class="min-h-screen flex items-center justify-center p-4">
    <div class="max-w-[420px] w-full">
    <!-- Logo & Header -->
    <div class="text-center mb-8">
        <div
        class="flex justify-center items-center gap-2 mb-4 cursor-pointer"
        onclick="window.location.href = '{{ route('welcome') }}'"
        >
        <div
            class="w-10 h-10  flex items-center justify-center"
        >
            <img src="{{ asset('images/logo.png') }}" alt="Amanah HR Logo" class="w-10 h-10" />

        </div>
        <img src="{{ asset('images/logo-text.png') }}" alt="Amanah HR Logo" class="w-auto h-10 mt-3 object-contain">

        </div>
        <h1 class="text-2xl font-bold text-slate-900">
        Selamat Datang Kembali
        </h1>
        <p class="text-slate-500 mt-2 text-sm">
        Silakan masuk ke akun pengelola Anda
        </p>
    </div>

    <!-- Login Card -->
    <div
        class="bg-white p-8 rounded-2xl shadow-xl shadow-slate-200/60 border border-slate-100"
    >
        <form action="{{ route('login.submit') }}" method="POST" class="space-y-5">
        @csrf
        <div>
            <label
            for="email"
            class="block text-sm font-semibold text-slate-700 mb-1"
            >Email</label
            >
            <div class="relative">
            <span
                class="absolute inset-y-0 left-4 flex items-center text-slate-400"
            >
                <i class="far fa-envelope"></i>
            </span>
            <input
                type="email"
                id="email"
                placeholder="example@mail.com"
                name="email"
                required
                class="w-full pl-11 pr-4 py-3 bg-slate-50 border border-slate-200 rounded-xl focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 outline-none transition text-sm"
            />
            </div>
        </div>

        <div>
            <div class="flex justify-between mb-1">
            <label
                for="password"
                class="text-sm font-semibold text-slate-700"
                >Kata Sandi</label
            >
            <a
                href="#"
                class="text-xs font-semibold text-emerald-600 hover:underline"
                >Lupa Password?</a
            >
            </div>
            <div class="relative">
            <span
                class="absolute inset-y-0 left-4 flex items-center text-slate-400"
            >
                <i class="fas fa-lock text-sm"></i>
            </span>
            <input
                type="password"
                id="password"
                name="password"
                placeholder="••••••••"
                required
                class="w-full pl-11 pr-12 py-3 bg-slate-50 border border-slate-200 rounded-xl focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 outline-none transition text-sm"
            />
            <button
                type="button"
                class="absolute inset-y-0 right-4 flex items-center text-slate-400 hover:text-slate-600 transition"
            >
                <i class="far fa-eye"></i>
            </button>
            </div>
        </div>

        <div class="flex items-center gap-2 pt-1">
            <input
            type="checkbox"
            id="remember"
            name="remember"
            value="1"
            class="w-4 h-4 text-emerald-600 border-slate-300 rounded focus:ring-emerald-500 cursor-pointer"
            />
            <label
            for="remember"
            class="text-sm text-slate-500 cursor-pointer"
            >Ingat saya di perangkat ini</label
            >
        </div>

        <button
            type="submit"
            class="w-full py-3.5 bg-emerald-600 text-white rounded-xl font-bold hover:bg-emerald-700 transition shadow-lg shadow-emerald-200 flex items-center justify-center gap-2"
        >
            Masuk Sekarang
        </button>
        </form>
    </div>

    <!-- Footer Link -->
    <div class="mt-8 text-center">
        <p class="text-sm text-slate-500">
        Belum memiliki akun?
        <a
            href="{{ route('register') }}"
            class="text-emerald-600 font-bold hover:underline"
            >Daftar Perusahaan</a
        >
        </p>

        <div class="mt-12 flex justify-center gap-6 text-xs text-slate-400">
        <a href="#" class="hover:text-slate-600">Pusat Bantuan</a>
        <a href="#" class="hover:text-slate-600">Kebijakan Privasi</a>
        </div>
    </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    const passwordInput = document.getElementById('password');
    const toggleButton = passwordInput.nextElementSibling;

    toggleButton.addEventListener('click', () => {
        const type = passwordInput.getAttribute('type') === 'password' ? 'text' : 'password';
        passwordInput.setAttribute('type', type);
        toggleButton.innerHTML = type === 'password' ? '<i class="far fa-eye"></i>' : '<i class="far fa-eye-slash"></i>';
    });
</script>
@endpush