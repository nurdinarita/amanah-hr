@extends('layouts.app')

@section('content')
    <!-- BUNGKUS DENGAN FORM UNTUK MENGIRIM DATA TENANT KE BACKEND -->
        <!-- TOP NAVIGATION / BRANDING ONLY -->
        <header
          class="bg-white border-b border-slate-100 px-8 py-5 sticky top-0 z-10 shadow-sm shadow-slate-100/40"
        >
          <div class="max-w-7xl mx-auto flex justify-between items-center">
            <div class="flex items-center gap-3">
              <div
                class="w-10 h-10 bg-emerald-600 rounded-xl flex items-center justify-center text-white font-bold text-xl shadow-lg shadow-emerald-100"
              >
                A
              </div>
              <div>
                <h1
                  class="font-extrabold text-slate-900 tracking-tight leading-none text-lg"
                >
                  AmanahHR
                </h1>
                <span
                  class="text-[10px] text-emerald-600 font-bold uppercase tracking-wider"
                  >SaaS Subscription</span
                >
              </div>
            </div>
            <a
              href="{{ url('/#pricing') }}"
              class="text-sm font-bold text-slate-500 hover:text-slate-800 transition-colors"
            >
              <i class="fas fa-arrow-left text-xs mr-1"></i> Kembali Pilih Paket
            </a>
          </div>
        </header>

        <!-- MAIN CHECKOUT CONTENT -->
        <form id="checkout-form" action="{{ route('checkout.process', $package->id) }}" method="POST">
          @csrf
          {{-- <input type="hidden" name="selected_duration" id="selected-duration-input" value="1" /> --}}
          <input type="hidden" name="package_id" value="{{ $package->id }}" />
          <main
            class="flex-1 max-w-7xl w-full mx-auto p-4 md:p-8 grid grid-cols-1 lg:grid-cols-12 gap-8 items-start"
          >
              <!-- LEFT COLUMN: BILLING & PERIOD INFO (7 COLS) -->
              <div class="lg:col-span-7 space-y-6">
                <!-- STEP TRACKER -->
                <div
                  class="flex items-center gap-2 text-xs font-bold uppercase tracking-wider text-slate-400"
                >
                  <span class="text-emerald-600">1. Pilih Paket</span>
                  <i class="fas fa-chevron-right text-[10px]"></i>
                  <span class="text-slate-800">2. Pembayaran</span>
                </div>

                <!-- FORM 1: INFORMASI PERUSAHAAN & AKUN ADMIN INSTAN -->
                <div
                  class="bg-white p-6 rounded-3xl border border-slate-100 shadow-sm space-y-4"
                >
                  <h3 class="text-lg font-bold text-slate-900 flex items-center gap-2">
                    <i class="fas fa-briefcase text-emerald-600 text-base"></i>
                    Konfigurasi Tenant / Instansi
                  </h3>
                  <p class="text-xs text-slate-400">
                    Data di bawah ini akan digunakan sebagai identitas perusahaan.
                  </p>

                  <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                      <label
                        class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-2"
                        >Nama Perusahaan / Institusi</label
                      >
                      <input
                        type="text"
                        placeholder="PT Maju Bersama"
                        name="company_name"
                        class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 focus:border-emerald-200 focus:bg-white focus:outline-none rounded-xl text-sm font-medium transition-all"
                        required
                      />
                    </div>
                    <div>
                      <label
                        class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-2"
                        >Email Perusahaan</label
                      >
                      <input
                        type="email"
                        placeholder="nama@perusahaan.com"
                        name="company_email"
                        class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 focus:border-emerald-200 focus:bg-white focus:outline-none rounded-xl text-sm font-medium transition-all"
                        required
                      />
                    </div>
                  </div>
                  <div class="grid grid-cols-1 sm:grid-cols-1 gap-4">
                    <div>
                      <label
                        class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-2"
                        >Alamat Perusahaan</label
                      >
                      <textarea
                        placeholder="Jl. Merdeka No. 123, Jakarta"
                        name="company_address"
                        class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 focus:border-emerald-200 focus:bg-white focus:outline-none rounded-xl text-sm font-medium transition-all resize-none h-20"
                        required
                      ></textarea>
                    </div>
                  </div>
                </div>

                <!-- FORM 2: PILIHAN DURASI BERLANGGANAN (FIXED CLICKABLE) -->
                @if($package->price > 0)
                  <div
                    class="bg-white p-6 rounded-3xl border border-slate-100 shadow-sm space-y-4"
                  >
                    <h3 class="text-lg font-bold text-slate-900 flex items-center gap-2">
                      <i class="fas fa-calendar-days text-emerald-600 text-base"></i>
                      Pilih Durasi Berlangganan
                    </h3>
                    <p class="text-xs text-slate-400">
                      Pilih paket durasi yang sesuai. Berlangganan lebih lama untuk mendapatkan potongan harga spesial.
                    </p>

                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                      
                      <!-- Opsi 1 Bulan -->
                      <div class="duration-card relative flex flex-col justify-between p-4 bg-emerald-50/40 border-2 border-emerald-500 rounded-2xl cursor-pointer transition-all select-none">
                        <input type="radio" name="duration" value="1" checked class="sr-only" />
                        <div>
                          <span class="text-sm font-bold text-slate-800 block">1 Bulan</span>
                          <span class="text-[10px] text-slate-400 font-semibold block mt-1">Tagihan Bulanan</span>
                        </div>
                        <div class="text-right mt-4 flex justify-between items-center w-full">
                          <span class="text-xs font-bold text-emerald-600">Normal</span>
                          <i class="fas fa-circle-check text-emerald-600 text-base duration-icon"></i>
                        </div>
                      </div>

                      <!-- Opsi 6 Bulan -->
                      <div class="duration-card relative flex flex-col justify-between p-4 bg-white border border-slate-200 hover:border-slate-300 rounded-2xl cursor-pointer transition-all select-none">
                        <input type="radio" name="duration" value="6" class="sr-only" />
                        <div>
                          <div class="flex justify-between items-center">
                            <span class="text-sm font-bold text-slate-700 block">6 Bulan</span>
                            <span class="text-[9px] bg-amber-100 text-amber-700 font-extrabold px-1.5 py-0.5 rounded-md">Hemat 5%</span>
                          </div>
                          <span class="text-[10px] text-slate-400 font-semibold block mt-1">Tagihan per 6 Bulan</span>
                        </div>
                        <div class="text-right mt-4 flex justify-between items-center w-full">
                          <span class="text-[11px] font-bold text-slate-400 line-through">Diskon 5%</span>
                          <div class="w-4 h-4 rounded-full border border-slate-300 flex items-center justify-center duration-icon"></div>
                        </div>
                      </div>

                      <!-- Opsi 12 Bulan (1 Tahun) -->
                      <div class="duration-card relative flex flex-col justify-between p-4 bg-white border border-slate-200 hover:border-slate-300 rounded-2xl cursor-pointer transition-all select-none">
                        <input type="radio" name="duration" value="12" class="sr-only" />
                        <div>
                          <div class="flex justify-between items-center">
                            <span class="text-sm font-bold text-slate-700 block">1 Tahun</span>
                            <span class="text-[9px] bg-rose-100 text-rose-700 font-extrabold px-1.5 py-0.5 rounded-md">Hemat 10%</span>
                          </div>
                          <span class="text-[10px] text-slate-400 font-semibold block mt-1">Tagihan Tahunan</span>
                        </div>
                        <div class="text-right mt-4 flex justify-between items-center w-full">
                          <span class="text-[11px] font-bold text-slate-400 line-through">Diskon 10%</span>
                          <div class="w-4 h-4 rounded-full border border-slate-300 flex items-center justify-center duration-icon"></div>
                        </div>
                      </div>
                    </div>
                  </div>
                @else
                  <!-- TAMPILKAN INFO INI JIKA PAKET GRATIS LIFETIME (Rp 0) -->
                  <div class="mb-6 p-4 bg-emerald-50 border border-emerald-200 rounded-2xl flex items-start gap-3">
                    <div class="p-2 bg-emerald-500 text-white rounded-xl mt-0.5">
                      <i class="fas fa-infinity text-sm"></i>
                    </div>
                    <div>
                      <h4 class="font-bold text-emerald-900 text-sm">Masa Aktif: Selamanya (Lifetime)</h4>
                      <p class="text-xs text-emerald-700 mt-0.5 leading-relaxed">
                        Paket ini tidak memiliki batas kedaluwarsa. Anda dapat menikmati fitur-fitur dasar AmanahHR seumur hidup tanpa biaya langganan bulanan.
                      </p>
                    </div>
                  </div>
                @endif
              </div>

              <!-- RIGHT COLUMN: ORDER SUMMARY / INVOICE (5 COLS) -->
              <div
                class="lg:col-span-5 bg-white border border-slate-100 rounded-3xl p-6 shadow-sm space-y-5 sticky top-28"
              >
                <div>
                  <h4 class="font-extrabold text-slate-900 text-base">
                    Ringkasan Pesanan
                  </h4>
                  <p class="text-xs text-slate-400 mt-0.5">
                    Konfirmasi detail paket berlangganan sistem HRIS Anda.
                  </p>
                </div>

                <!-- Selected Package Info Badge Box -->
                <div
                  class="p-4 bg-slate-50 border border-slate-100 rounded-2xl flex justify-between items-center"
                >
                  <div>
                    @if($package->is_recommended == 'true')
                    <span
                      class="text-[10px] bg-emerald-600 text-white font-bold px-2 py-0.5 rounded-md uppercase tracking-wider"
                      >Terpopuler</span
                    >
                    @endif
                    <h5 class="text-base font-black text-slate-800 mt-1">
                      {{ $package->name }}
                    </h5>
                    <p class="text-xs text-slate-400 mt-0.5">
                      Kapasitas Maksimal 150 Karyawan
                    </p>
                  </div>
                  <div class="text-right">
                    <span class="text-base font-black text-slate-900 block"
                      >Rp {{ number_format($package->price, 0, ',', '.') }}</span
                    >
                    <span class="text-[10px] text-slate-400 font-semibold block"
                      >/ Bulan</span
                    >
                  </div>
                </div>

                <!-- Billing Period detail breakdowns -->
                <div
                  class="space-y-3 border-b border-slate-100 pb-4 text-sm font-medium text-slate-500"
                >
                  <div class="flex justify-between items-center">
                    <span>Durasi Berlangganan:</span>
                    <span id="summary-duration" class="text-slate-800 font-bold">1 Bulan (Bulanan)</span>
                  </div>
                  <div class="flex justify-between items-center">
                    <span>Subtotal Paket:</span>
                    <span id="summary-subtotal" class="text-slate-800 font-bold">Rp {{ number_format($package->price, 0, ',', '.') }}</span>
                  </div>
                  <div class="flex justify-between items-center">
                    <span>PPN (11%):</span>
                    <span id="summary-ppn" class="text-slate-800 font-bold">Rp {{ number_format($package->price * 0.11, 0, ',', '.') }}</span>
                  </div>
                  <div class="flex justify-between items-center text-emerald-600">
                    <span>Potongan Durasi:</span>
                    <span id="summary-discount" class="font-bold">-Rp 0</span>
                  </div>
                </div>

                <!-- Voucher Promo Code Input Form Box -->
                <div class="flex gap-2">
                  <input
                    type="text"
                    placeholder="Kode Promo / Voucher"
                    class="flex-1 px-4 py-2 bg-slate-50 border border-slate-100 focus:border-emerald-200 focus:bg-white focus:outline-none rounded-xl text-xs font-bold uppercase tracking-wider transition-all"
                  />
                  <button
                    type="button"
                    class="px-4 py-2 bg-slate-100 hover:bg-slate-200 text-slate-700 rounded-xl text-xs font-bold transition-all"
                  >
                    Gunakan
                  </button>
                </div>

                <!-- Final Pricing Calculations Block -->
                <div class="pt-2 flex justify-between items-baseline">
                  <span class="text-sm font-bold text-slate-900"
                    >Total Pembayaran:</span
                  >
                  <div class="text-right">
                    <span id="summary-total" class="text-2xl font-black text-emerald-600 block"
                      >Rp {{ number_format($package->price * 1.11, 0, ',', '.') }}</span
                    >
                  </div>
                </div>

                <!-- Policy Info Check -->
                <p class="text-[10px] text-slate-400 text-center leading-relaxed">
                  Dengan menekan tombol di bawah, Anda menyetujui
                  <a href="#" class="text-emerald-600 underline font-semibold"
                    >Syarat & Ketentuan Lisensi</a
                  >
                  serta Garansi Refund Aktivasi AmanahHR.
                </p>

                <!-- Submit Order Checkout Button Trigger -->
                <button
                  type="submit"
                  id="pay-button"
                  class="w-full inline-flex items-center justify-center gap-2 bg-emerald-600 text-white py-3.5 rounded-xl font-bold text-sm hover:bg-emerald-700 transition-all shadow-lg shadow-emerald-100"
                >
                  <i class="fas fa-lock text-xs"></i> Konfirmasi & Bayar Sekarang
                </button>
              </div>
            </main>
        </form>

        <!-- SIMPLE CONTEXT FOOTER -->
        <footer
          class="p-6 text-center text-xs font-bold text-slate-400 border-t border-slate-100 bg-white"
        >
          &copy; 2026 AmanahHR Multi-Tenant HRIS Application. All Rights Reserved.
        </footer>
@endsection
