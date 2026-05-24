@extends('layouts.app')

@section('content')
<div class="flex min-h-screen">
    <!-- KIRI: FORM REGISTRASI -->
    <div
    class="flex flex-col justify-center flex-1 px-8 py-12 md:px-24 lg:flex-none lg:w-[550px] bg-white"
    >
    <div class="w-full max-w-sm mx-auto">
        <!-- Logo -->
        <div
        class="flex items-center gap-2 mb-8 cursor-pointer"
        onclick="window.location.href = '{{ route('welcome') }}'"
        >
        <div
            class="w-8 h-8 flex items-center justify-center text-white"
        >
            <img src="{{ asset('images/logo.png') }}" alt="Amanah HR Logo" class="w-8 h-8" />
        </div>
        <img src="{{ asset('images/logo-text.png') }}" alt="Amanah HR Logo" class="w-auto h-8 mt-3 object-contain">

        </div>

        <h2 class="text-3xl font-extrabold text-slate-900">
        Mulai Gratis Sekarang
        </h2>
        <p class="mt-2 text-sm text-slate-500 mb-8">
        Sudah punya akun?
        <a href="{{ route('login') }}" class="text-emerald-600 font-semibold hover:underline"
            >Masuk di sini</a
        >
        </p>

        <form action="{{ route('register.submit') }}" method="POST" class="space-y-5">
        @csrf
        <!-- Step 1: Informasi Personal -->
        <div class="space-y-4">
            <div>
            <label
                for="full-name"
                class="block text-sm font-medium text-slate-700"
                >Nama Lengkap</label
            >
            <input
                type="text"
                id="full-name"
                placeholder="Masukkan nama lengkap"
                name="name"
                class="w-full mt-1 px-4 py-3 border border-slate-200 rounded-xl focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 outline-none transition"
            />
            </div>

            {{-- <div>
            <label
                for="company-name"
                class="block text-sm font-medium text-slate-700"
                >Nama Perusahaan</label
            >
            <input
                type="text"
                id="company-name"
                placeholder="Contoh: PT Maju Bersama"
                class="w-full mt-1 px-4 py-3 border border-slate-200 rounded-xl focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 outline-none transition"
            />
            </div> --}}

            <div>
            <label
                for="email"
                class="block text-sm font-medium text-slate-700"
                >Email</label
            >
            <input
                type="email"
                id="email"
                placeholder="example@mail.com"
                name="email"
                class="w-full mt-1 px-4 py-3 border border-slate-200 rounded-xl focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 outline-none transition"
            />
            </div>

            <div>
            <label
                for="password"
                class="block text-sm font-medium text-slate-700"
                >Kata Sandi</label
            >
            <div class="relative">
                <input
                type="password"
                id="password"
                placeholder="Min. 8 karakter"
                name="password"
                class="w-full mt-1 px-4 py-3 border border-slate-200 rounded-xl focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 outline-none transition"
                />
                <button
                type="button"
                class="absolute inset-y-0 right-4 flex items-center text-slate-400"
                >
                <i class="far fa-eye"></i>
                </button>
            </div>
            </div>
        </div>

        <div class="flex items-start gap-3 py-2">
            <input
            type="checkbox"
            id="terms"
            name="terms"
            class="mt-1 w-4 h-4 text-emerald-600 border-slate-300 rounded focus:ring-emerald-500"
            />
            <label for="terms" class="text-xs text-slate-500 leading-normal">
            Saya menyetujui
            <a href="#" class="text-emerald-600 underline"
                >Syarat & Ketentuan</a
            >
            serta
            <a href="#" class="text-emerald-600 underline"
                >Kebijakan Privasi</a
            >
            AmanahHR.
            </label>
        </div>

        <button
            type="submit"
            class="w-full py-4 bg-emerald-600 text-white rounded-xl font-bold hover:bg-emerald-700 transition shadow-lg shadow-emerald-200 flex items-center justify-center gap-2"
        >
            Buat Akun Perusahaan <i class="fas fa-arrow-right text-xs"></i>
        </button>
        </form>

        <p class="mt-8 text-center text-xs text-slate-400">
        <i class="fas fa-shield-alt mr-1"></i> Data Anda aman terenkripsi
        dengan standar internasional.
        </p>
    </div>
    </div>

    <!-- KANAN: VISUAL/TESTIMONI (Hidden di Mobile) -->
    <!----
    <div
    class="hidden lg:flex flex-1 relative bg-slate-900 items-center justify-center p-12"
    >
    <div class="absolute inset-0 z-0 opacity-40">
        <img
        src="https://images.unsplash.com/photo-1522071820081-009f0129c71c?auto=format&fit=crop&w=1000&q=80"
        alt="Team Work"
        class="w-full h-full object-cover"
        />
    </div>
    <div
        class="absolute inset-0 bg-gradient-to-t from-emerald-900/90 to-slate-900/60 z-10"
    ></div>

    <div class="relative z-20 max-w-md text-white">
        <div class="flex gap-1 text-emerald-400 mb-6">
        <i class="fas fa-star"></i><i class="fas fa-star"></i
        ><i class="fas fa-star"></i><i class="fas fa-star"></i
        ><i class="fas fa-star"></i>
        </div>
        <blockquote class="text-2xl font-medium leading-relaxed mb-8">
        "Sejak menggunakan AmanahHR, proses payroll kami yang tadinya butuh
        3 hari sekarang selesai hanya dalam 1 jam. Tim sangat terbantu
        dengan absensi GPS-nya."
        </blockquote>
        <div class="flex items-center gap-4">
        <div
            class="w-12 h-12 rounded-full bg-slate-200 border-2 border-emerald-500 overflow-hidden"
        >
            <img
            src="https://i.pravatar.cc/150?u=a042581f4e29026704d"
            alt="CEO"
            />
        </div>
        <div>
            <p class="font-bold text-lg">Budi Santoso</p>
            <p class="text-emerald-400 text-sm italic">
            CEO, PT Teknologi Bangsa
            </p>
        </div>
        </div>

        <div
        class="mt-16 grid grid-cols-2 gap-8 border-t border-white/10 pt-8"
        >
        <div>
            <p class="text-3xl font-bold">500+</p>
            <p class="text-slate-300 text-sm">Perusahaan Bergabung</p>
        </div>
        <div>
            <p class="text-3xl font-bold">99.9%</p>
            <p class="text-slate-300 text-sm">Server Uptime</p>
        </div>
        </div>
    </div>
    </div>
    -->

    <!-- KANAN: HIGHLIGHT FITUR (Pengganti Testimoni untuk Startup Baru) -->
    <div
    class="hidden lg:flex flex-1 relative bg-slate-900 items-center justify-center p-12"
    >
    <!-- Background Tetap Sama -->
    <div class="absolute inset-0 z-0 opacity-30">
        <img
        src="https://images.unsplash.com/photo-1551434678-e076c223a692?auto=format&fit=crop&w=1000&q=80"
        alt="Working Space"
        class="w-full h-full object-cover"
        />
    </div>
    <div
        class="absolute inset-0 bg-gradient-to-t from-emerald-900/90 to-slate-900/60 z-10"
    ></div>

    <div class="relative z-20 max-w-md text-white">
        <h3 class="text-3xl font-bold mb-8 leading-tight">
        Bangun Sistem HR yang
        <span class="text-emerald-400">Terstruktur</span> Sejak Hari
        Pertama.
        </h3>

        <!-- List Keunggulan (Bukan Testimoni) -->
        <div class="space-y-6">
        <div class="flex gap-4">
            <div
            class="flex-shrink-0 w-10 h-10 rounded-lg bg-emerald-500/20 flex items-center justify-center border border-emerald-500/40"
            >
            <i class="fas fa-bolt text-emerald-400"></i>
            </div>
            <div>
            <h4 class="font-bold">Setup Cepat 5 Menit</h4>
            <p class="text-sm text-slate-400">
                Daftar, masukkan data karyawan, dan langsung bisa gunakan
                fitur absensi GPS.
            </p>
            </div>
        </div>

        <div class="flex gap-4">
            <div
            class="flex-shrink-0 w-10 h-10 rounded-lg bg-emerald-500/20 flex items-center justify-center border border-emerald-500/40"
            >
            <i class="fas fa-shield-alt text-emerald-400"></i>
            </div>
            <div>
            <h4 class="font-bold">Keamanan Data Terjamin</h4>
            <p class="text-sm text-slate-400">
                Database terenkripsi dan backup harian otomatis untuk menjaga
                aset perusahaan Anda.
            </p>
            </div>
        </div>

        <div class="flex gap-4">
            <div
            class="flex-shrink-0 w-10 h-10 rounded-lg bg-emerald-500/20 flex items-center justify-center border border-emerald-500/40"
            >
            <i class="fas fa-headset text-emerald-400"></i>
            </div>
            <div>
            <h4 class="font-bold">Bantuan Tim Ahli</h4>
            <p class="text-sm text-slate-400">
                Kami siap membantu proses migrasi data HR Anda tanpa biaya
                tambahan.
            </p>
            </div>
        </div>
        </div>

    <!-- Badge Promo Awal -->
    <div
        class="mt-12 p-6 bg-white/5 border border-white/10 rounded-2xl backdrop-blur-sm"
        >
        <div class="flex items-center gap-3 mb-2">
            <span
            class="px-2 py-1 bg-emerald-500 text-[10px] font-black uppercase rounded"
            >Early Bird</span
            >
            <span class="text-sm font-semibold">Promo Pengguna Pertama</span>
        </div>
        <p class="text-sm text-slate-300">
            Daftar sekarang dan dapatkan **Diskon 50%** selamanya saat kami
            merilis paket berbayar nanti.
        </p>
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