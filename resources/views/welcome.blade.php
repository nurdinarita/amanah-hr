@extends('layouts.app')

@push('styles')
<link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">

<style>
      .glass-nav { 
            background: rgba(255, 255, 255, 0.7); 
            backdrop-filter: blur(12px); 
            -webkit-backdrop-filter: blur(12px); 
        }
        .hero-gradient { 
            background: 
                radial-gradient(circle at top right, rgba(16, 185, 129, 0.08), transparent), 
                radial-gradient(circle at bottom left, rgba(59, 130, 246, 0.08), transparent); 
        }
        .card-glow:hover { 
            box-shadow: 0 20px 40px -15px rgba(16, 185, 129, 0.15); 
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
        }
</style>
@endpush

@section('content')
<!-- NAVBAR -->
<nav class="fixed top-0 w-full z-[100] glass-nav border-b border-slate-200/50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-20 items-center">
            <div class="flex items-center gap-2 group cursor-pointer">
                <div class="w-10 h-10 flex items-center justify-center group-hover:rotate-12 transition-transform">
                    <img src="{{ asset('images/logo.png') }}" 
                        alt="AmanahHR Logo" 
                        class="w-10 h-10 object-contain">
                </div>
                <img src="{{ asset('images/logo-text.png') }}" alt="Amanah HR Logo" class="w-auto h-10 mt-3 object-contain">
                {{-- <span class="text-2xl font-extrabold tracking-tight text-slate-800">
                    Amanah<span class="text-emerald-600">HR</span>
                </span> --}}
            </div>
            <div class="hidden md:flex space-x-10 text-sm font-semibold text-slate-600">
                <a href="#features" class="hover:text-emerald-600 transition-colors">Fitur</a>
                <a href="#pricing" class="hover:text-emerald-600 transition-colors">Harga</a>
                <a href="#help" class="hover:text-emerald-600 transition-colors">Bantuan</a>
            </div>
            <div class="flex items-center gap-5">
                <a href="{{ route('login') }}" class="hidden sm:block text-sm font-semibold text-slate-600">Masuk</a>
                <a href="{{ route('register') }}" class="bg-emerald-600 text-white px-5 py-2 rounded-full text-sm font-semibold hover:bg-emerald-700 transition shadow-lg shadow-emerald-200">Daftar Gratis</a>
            </div>
        </div>
    </div>
</nav>

<main class="relative overflow-x-hidden">
    <!-- HERO SECTION -->
    <section class="relative pt-32 pb-20 hero-gradient">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center" data-aos="fade-up" data-aos-duration="1000">
          <span
            class="inline-block py-2 px-4 rounded-full bg-emerald-50 text-emerald-600 text-xs font-bold uppercase tracking-widest mb-6 border border-emerald-100"
          >
            🚀 Trusted by 500+ Companies
          </span>
          <h1
            class="text-5xl md:text-7xl font-[800] text-slate-900 leading-[1.1] tracking-tight"
          >
            Kelola Karyawan <br />
            <span
              class="text-transparent bg-clip-text bg-gradient-to-r from-emerald-600 to-teal-500"
            >
              Tanpa Ribet & Amanah.
            </span>
          </h1>
          <p
            class="mt-8 text-xl text-slate-500 max-w-2xl mx-auto leading-relaxed"
          >
            Otomatisasi payroll, absensi Face ID, dan manajemen performa dalam
            satu ekosistem cerdas yang dirancang untuk pertumbuhan bisnis Anda.
          </p>
          <div class="mt-12 flex flex-col sm:flex-row justify-center gap-5">
            <button
              class="px-10 py-5 bg-emerald-600 text-white rounded-2xl font-bold hover:bg-emerald-700 transition-all shadow-2xl shadow-emerald-200 hover:-translate-y-1"
            >
              Mulai Sekarang — Gratis
            </button>
            <button
              class="px-10 py-5 bg-white text-slate-900 border border-slate-200 rounded-2xl font-bold hover:bg-slate-50 transition-all hover:shadow-lg"
            >
              <i class="fas fa-play-circle mr-2 text-emerald-600"></i> Lihat
              Demo
            </button>
          </div>
        </div>

        <!-- Dashboard Preview -->
        <div
          class="mt-20 relative"
          data-aos="zoom-in-up"
          data-aos-duration="1200"
        >
          <div
            class="bg-white p-3 rounded-[2.5rem] shadow-[0_50px_100px_-15px_rgba(0,0,0,0.08)] border border-slate-100 relative z-10"
          >
            <img
              src="https://images.unsplash.com/photo-1460925895917-afdab827c52f?auto=format&fit=crop&w=1200&q=80"
              alt="Dashboard"
              class="rounded-[2rem] w-full object-cover h-[500px]"
            />
          </div>
        </div>
      </div>
    </section>

    <!-- FEATURES SECTION -->
    <section id="features" class="py-32 bg-white relative overflow-hidden">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Header Section: Centered -->
        <div class="text-center max-w-3xl mx-auto mb-20" data-aos="fade-up">
          <h2 class="text-4xl md:text-5xl font-extrabold text-slate-900 mb-6">
            Solusi Lengkap dalam Satu Platform
          </h2>
          <p class="text-slate-500 text-lg md:text-xl leading-relaxed">
            Dirancang untuk mempercepat produktivitas tim HR Anda.
          </p>
        </div>
        <!-- Features Grid -->
        <div class="grid md:grid-cols-3 gap-8 lg:gap-12">
          <!-- Fitur 1: Kartu dengan Efek Lift-Up -->
          <div data-aos="fade-up">
            <div
                class="group relative bg-[#FAFBFF] p-10 rounded-[3rem] border border-slate-100 text-center /* KUNCI ANIMASI DI SINI */ transition-all duration-500 ease-out hover:-translate-y-6 hover:shadow-[0_40px_70px_-15px_rgba(16,185,129,0.2)] hover:bg-white hover:border-emerald-100"
            >
                <div
                class="w-20 h-20 bg-white shadow-sm text-emerald-600 rounded-[2rem] flex items-center justify-center mb-8 mx-auto transition-all duration-500 group-hover:scale-110 group-hover:rotate-6 group-hover:bg-emerald-600 group-hover:text-white"
                >
                <i class="fas fa-fingerprint text-4xl"></i>
                </div>
                <h3
                class="text-2xl font-bold mb-4 text-slate-800 transition-colors duration-300 group-hover:text-emerald-700"
                >
                Absensi Face ID & GPS
                </h3>
                <p class="text-slate-500 leading-relaxed text-lg">
                Keamanan tingkat tinggi dengan verifikasi wajah (Face Recognition)
                dan titik lokasi GPS presisi untuk mencegah manipulasi absen.
                </p>
            </div>
          </div>

          <!-- Ulangi struktur yang sama untuk fitur 2 dan 3, cukup ganti warna hover-nya -->

          <!-- Fitur 2: Blue Accent -->
        <div data-aos="fade-up" data-aos-delay="100">
            <div class="group relative bg-[#FAFBFF] p-10 rounded-[3rem] border border-slate-100 text-center transition-all duration-500 ease-out hover:-translate-y-6 hover:shadow-[0_40px_70px_-15px_rgba(59,130,246,0.2)] hover:bg-white hover:border-blue-100">
                <div
                class="w-20 h-20 bg-white shadow-sm text-blue-600 rounded-[2rem] flex items-center justify-center mb-8 mx-auto transition-all duration-500 group-hover:scale-110 group-hover:rotate-6 group-hover:bg-blue-600 group-hover:text-white"
                >
                <i class="fas fa-vault text-4xl"></i>
                </div>
                <h3
                class="text-2xl font-bold mb-4 text-slate-800 group-hover:text-blue-700"
                >
                Payroll
                </h3>
                <p class="text-slate-500 leading-relaxed text-lg">
                Hitung gaji, lembur, bonus, hingga potongan BPJS dan PPh21 secara
                otomatis hanya dengan sekali klik.
                </p>
            </div>
        </div>

          <!-- Fitur 3: Purple Accent -->
          <div data-aos="fade-up" data-aos-delay="200">
            <div
                class="group relative bg-[#FAFBFF] p-10 rounded-[3rem] border border-slate-100 text-center transition-all duration-500 ease-out hover:-translate-y-6 hover:shadow-[0_40px_70px_-15px_rgba(147,51,234,0.2)] hover:bg-white hover:border-purple-100"
            >
                <div
                class="w-20 h-20 bg-white shadow-sm text-purple-600 rounded-[2rem] flex items-center justify-center mb-8 mx-auto transition-all duration-500 group-hover:scale-110 group-hover:rotate-6 group-hover:bg-purple-600 group-hover:text-white"
                >
                <i class="fas fa-wand-magic-sparkles text-4xl"></i>
                </div>
                <h3
                class="text-2xl font-bold mb-4 text-slate-800 group-hover:text-purple-700"
                >
                Manajemen Cuti & Izin
                </h3>
                <p class="text-slate-500 leading-relaxed text-lg">
                Proses pengajuan cuti dan sakit yang terdigitalisasi. Persetujuan
                bisa dilakukan langsung oleh manajer lewat dashboard.
                </p>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- PRICING SECTION -->
    <section id="pricing" class="py-32 bg-slate-50">
      <div class="max-w-7xl mx-auto px-4">
        <div class="text-center mb-20" data-aos="fade-up">
          <h2 class="text-4xl font-extrabold text-slate-900">
            Investasi Cerdas untuk Bisnis
          </h2>
          <p class="text-slate-500 mt-4 text-lg">
            Pilih paket yang paling sesuai dengan skala perusahaan Anda.
          </p>
        </div>

        <div class="grid md:grid-cols-3 gap-8 items-center">
          <!-- Basic -->
          @foreach ($packages as $package)
            <div
                @class([
                    "p-10 rounded-[3rem] border",
                    "bg-slate-900 text-white shadow-2xl shadow-emerald-200 transform md:scale-110 z-10" => $package->is_recommended == 'true',
                    "bg-white border-slate-200 text-slate-800" => $package->is_recommended != 'true',
                ])
                data-aos="{{ $loop->iteration === 1 ? 'fade-right' : ($loop->iteration === 2 ? 'zoom-in' : 'fade-left') }}"
            >

                @if($package->is_recommended == 'true')
                    <div class="absolute top-0 right-12 -translate-y-1/2 bg-emerald-500 text-white px-5 py-2 rounded-full text-xs font-black uppercase">
                        Recommended
                    </div>
                @endif

                <h3
                    class="font-bold uppercase tracking-widest text-sm mb-2
                    {{ $package->is_recommended == 'true' ? 'text-emerald-400' : 'text-slate-400' }}"
                >
                    {{ $package->name }}
                </h3>

                <div class="text-4xl font-extrabold mb-6
                    {{ $package->is_recommended == 'true' ? 'text-white' : 'text-slate-800' }}"
                >
                    @if ($package->is_custom === 'true')
                        Custom
                    @else
                    {{ $package->price ? 'Rp ' . number_format($package->price, 0, ',', '.') : 'Gratis' }}

                    <span class="text-lg font-normal text-slate-400">
                        /{{ $package->billing_cycle ?? 'selamanya' }}
                    </span>
                    @endif
                </div>

                <ul class="space-y-5 mb-10
                    {{ $package->is_recommended == 'true' ? 'text-slate-300' : 'text-slate-600' }}"
                >
                    @foreach ($package->features as $feature)
                        <li>
                            <i class="fas fa-check-circle text-emerald-500 mr-3"></i>
                            {{ $feature->name }}
                        </li>
                        
                    @endforeach
                
                </ul>

                <form action="{{ url('/order/' . $package->id) }}" method="POST">
                @csrf
                <button
                    type="submit"
                    class="w-full py-4 rounded-2xl font-bold border-2 transition
                    {{ $package->is_recommended === 'true'
                        ? 'bg-emerald-600 text-white hover:bg-emerald-500 shadow-xl shadow-emerald-900/40 border-transparent'
                        : 'border-slate-100 hover:bg-slate-50'
                    }}"
                >
                    {{ $package->is_recommended === 'true' ? 'Mulai Berlangganan' : 'Pilih Paket' }}
                </button>
            </form>

            </div>
          @endforeach
          {{-- <div
            class="p-10 bg-white rounded-[3rem] border border-slate-200"
            data-aos="fade-right"
          >
            <h3
              class="font-bold text-xl mb-2 text-slate-400 uppercase tracking-widest text-sm"
            >
              Starter
            </h3>
            <div class="text-4xl font-extrabold mb-6">
              Gratis
              <span class="text-lg font-normal text-slate-400">/selamanya</span>
            </div>
            <ul class="space-y-5 text-slate-600 mb-10">
              <li>
                <i class="fas fa-check-circle text-emerald-500 mr-3"></i> Maks.
                5 Karyawan
              </li>
              <li>
                <i class="fas fa-check-circle text-emerald-500 mr-3"></i>
                Absensi Mobile Dasar
              </li>
              <li>
                <i class="fas fa-times-circle text-slate-300 mr-3"></i> Fitur
                Payroll
              </li>
            </ul>
            <button
              class="w-full py-4 rounded-2xl font-bold border-2 border-slate-100 hover:bg-slate-50 transition"
            >
              Pilih Paket
            </button>
          </div>

          <!-- Pro -->
          <div
            class="p-12 bg-slate-900 rounded-[3.5rem] shadow-2xl shadow-emerald-200 relative transform md:scale-110 z-10"
            data-aos="zoom-in"
          >
            <div
              class="absolute top-0 right-12 -translate-y-1/2 bg-emerald-500 text-white px-5 py-2 rounded-full text-xs font-black uppercase tracking-tighter"
            >
              Recommended
            </div>
            <h3
              class="font-bold text-xl mb-2 text-emerald-400 uppercase tracking-widest text-sm"
            >
              Professional
            </h3>
            <div class="text-5xl font-extrabold mb-8 text-white">
              Rp 250k
              <span class="text-lg font-normal text-slate-500">/bln</span>
            </div>
            <ul class="space-y-5 text-slate-300 mb-10">
              <li>
                <i class="fas fa-check-circle text-emerald-500 mr-3"></i>
                Karyawan Tak Terbatas
              </li>
              <li>
                <i class="fas fa-check-circle text-emerald-500 mr-3"></i>
                Payroll & Auto PPh21
              </li>
              <li>
                <i class="fas fa-check-circle text-emerald-500 mr-3"></i> Custom
                Approval Flow
              </li>
              <li>
                <i class="fas fa-check-circle text-emerald-500 mr-3"></i>
                Priority Support
              </li>
            </ul>
            <button
              class="w-full py-5 bg-emerald-600 text-white rounded-2xl font-bold hover:bg-emerald-500 transition shadow-xl shadow-emerald-900/40"
            >
              Mulai Berlangganan
            </button>
          </div>

          <!-- Enterprise -->
          <div
            class="p-10 bg-white rounded-[3rem] border border-slate-200"
            data-aos="fade-left"
          >
            <h3
              class="font-bold text-xl mb-2 text-slate-400 uppercase tracking-widest text-sm"
            >
              Enterprise
            </h3>
            <div class="text-4xl font-extrabold mb-6">Custom</div>
            <ul class="space-y-5 text-slate-600 mb-10">
              <li>
                <i class="fas fa-check-circle text-emerald-500 mr-3"></i>
                Dedicated Server
              </li>
              <li>
                <i class="fas fa-check-circle text-emerald-500 mr-3"></i> Custom
                Integration
              </li>
              <li>
                <i class="fas fa-check-circle text-emerald-500 mr-3"></i> SLA
                99.9%
              </li>
            </ul>
            <button
              class="w-full py-4 rounded-2xl font-bold border-2 border-slate-100 hover:bg-slate-50 transition"
            >
              Hubungi Sales
            </button>
          </div>
        </div> --}}
      </div>
    </section>

    <!-- HELP & FAQ SECTION -->
    <section id="help" class="py-32 bg-white relative overflow-hidden">
      <!-- Decorative element for help section -->
      <div
        class="absolute top-1/4 -right-20 w-96 h-96 bg-emerald-50 rounded-full blur-[100px] -z-10"
      ></div>

      <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-16" data-aos="fade-up">
          <span
            class="text-emerald-600 font-bold tracking-widest uppercase text-xs"
            >Pusat Bantuan</span
          >
          <h2 class="text-4xl font-extrabold text-slate-900 mt-3">
            Ada Pertanyaan?
          </h2>
          <p class="text-slate-500 mt-4 text-lg">
            Kami siap memastikan implementasi sistem HR Anda berjalan tanpa
            kendala.
          </p>
        </div>

        <div class="space-y-4" data-aos="fade-up" data-aos-delay="200">
          <!-- FAQ 1 -->
          <details
            class="group bg-[#FAFBFF] border border-slate-100 rounded-[2rem] p-8 [&_summary::-webkit-details-marker]:hidden cursor-pointer transition-all hover:border-emerald-200"
          >
            <summary class="flex items-center justify-between gap-1.5">
              <h3 class="font-bold text-slate-800 text-xl">
                Apakah data karyawan saya aman?
              </h3>
              <div
                class="w-10 h-10 bg-white rounded-full flex items-center justify-center shadow-sm group-open:rotate-180 transition-transform duration-300"
              >
                <i class="fas fa-chevron-down text-emerald-600"></i>
              </div>
            </summary>
            <div
              class="mt-6 pt-6 border-t border-slate-200/50 leading-relaxed text-slate-600 text-lg"
            >
              Sangat aman. AmanahHR menggunakan enkripsi
              <b>AES-256 tingkat perbankan</b>. Seluruh data disimpan di pusat
              data lokal (Tier 3) di Indonesia untuk menjamin kepatuhan terhadap
              regulasi perlindungan data pribadi.
            </div>
          </details>

          <!-- FAQ 2 -->
          <details
            class="group bg-[#FAFBFF] border border-slate-100 rounded-[2rem] p-8 [&_summary::-webkit-details-marker]:hidden cursor-pointer transition-all hover:border-emerald-200"
          >
            <summary class="flex items-center justify-between gap-1.5">
              <h3 class="font-bold text-slate-800 text-xl">
                Bagaimana jika saya ingin pindah dari Excel?
              </h3>
              <div
                class="w-10 h-10 bg-white rounded-full flex items-center justify-center shadow-sm group-open:rotate-180 transition-transform duration-300"
              >
                <i class="fas fa-chevron-down text-emerald-600"></i>
              </div>
            </summary>
            <div
              class="mt-6 pt-6 border-t border-slate-200/50 leading-relaxed text-slate-600 text-lg"
            >
              Proses migrasi sangat mudah. Kami menyediakan
              <b>Template Import Excel</b> yang cerdas. Cukup isi datanya,
              upload, dan sistem akan memetakan posisi, gaji, dan data
              administrasi karyawan Anda secara otomatis.
            </div>
          </details>

          <!-- FAQ 3 -->
          <details
            class="group bg-[#FAFBFF] border border-slate-100 rounded-[2rem] p-8 [&_summary::-webkit-details-marker]:hidden cursor-pointer transition-all hover:border-emerald-200"
          >
            <summary class="flex items-center justify-between gap-1.5">
              <h3 class="font-bold text-slate-800 text-xl">
                Apakah ada dukungan implementasi di lokasi?
              </h3>
              <div
                class="w-10 h-10 bg-white rounded-full flex items-center justify-center shadow-sm group-open:rotate-180 transition-transform duration-300"
              >
                <i class="fas fa-chevron-down text-emerald-600"></i>
              </div>
            </summary>
            <div
              class="mt-6 pt-6 border-t border-slate-200/50 leading-relaxed text-slate-600 text-lg"
            >
              Untuk paket <b>Enterprise</b>, tim Customer Success kami
              menyediakan sesi <b>onboarding</b> khusus baik secara daring
              maupun luring untuk memastikan tim HR dan Manager Anda mahir
              menggunakan sistem.
            </div>
          </details>
        </div>

        <!-- Contact CTA Card -->
        <div
          class="mt-20 p-1 bg-gradient-to-r from-emerald-500 to-teal-500 rounded-[3rem]"
          data-aos="zoom-in"
        >
          <div class="bg-white p-12 rounded-[2.8rem] text-center">
            <h3 class="font-extrabold text-2xl text-slate-900 mb-2">
              Masih butuh bantuan lebih lanjut?
            </h3>
            <p class="text-slate-500 mb-8">
              Tim support kami siap membantu operasional bisnis Anda melalui
              WhatsApp.
            </p>
            <a
              href="#"
              class="inline-flex items-center gap-3 bg-emerald-600 text-white px-10 py-5 rounded-2xl font-extrabold hover:bg-emerald-700 transition-all shadow-xl shadow-emerald-100 hover:-translate-y-1"
            >
              <i class="fab fa-whatsapp text-xl"></i> Hubungi Support (09.00 -
              18.00)
            </a>
          </div>
        </div>
      </div>
    </section>

    <!-- FOOTER -->
    <footer class="bg-white py-20 border-t border-slate-100">
      <div class="max-w-7xl mx-auto px-4 text-center">
        <div class="flex items-center justify-center gap-2 mb-8">
          <div
            class="w-8 h-8 bg-slate-200 rounded-lg flex items-center justify-center text-slate-600"
          >
            <i class="fas fa-leaf"></i>
          </div>
          <span class="text-xl font-bold text-slate-800">AmanahHR</span>
        </div>
        <p class="text-slate-400 text-sm mb-8 max-w-md mx-auto">
          Membantu bisnis di Indonesia tumbuh lebih sehat dengan transparansi
          dan efisiensi manajemen SDM.
        </p>
        <div class="flex justify-center gap-6 text-slate-400 mb-12 text-xl">
          <a href="#" class="hover:text-emerald-600"
            ><i class="fab fa-instagram"></i
          ></a>
          <a href="#" class="hover:text-emerald-600"
            ><i class="fab fa-linkedin"></i
          ></a>
          <a href="#" class="hover:text-emerald-600"
            ><i class="fab fa-whatsapp"></i
          ></a>
        </div>
        <div class="pt-8 border-t border-slate-50 text-slate-400 text-xs">
          © 2026 AmanahHR Software. Developed with Precision.
        </div>
      </div>
    </footer>
</main>
@endsection

@push('scripts')
<script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
<script>
    AOS.init({
        duration: 1000,
        once: true,
        offset: 50,
        easing: 'ease-out-cubic'
    });
</script>
@endpush