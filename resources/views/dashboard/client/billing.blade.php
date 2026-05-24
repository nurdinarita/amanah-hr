@extends('layouts.app')

@section('body-class', 'bg-[#F8FAFC] text-slate-800 antialiased flex h-screen overflow-hidden')

@section('content')
@include('layouts.sidebar')
<!-- ==================== 2. MAIN CONTENT AREA ==================== -->
<main class="flex-1 flex flex-col h-screen overflow-y-auto">
    <!-- TOP BAR -->
    <header
    class="bg-white border-b border-slate-100 px-8 py-5 flex justify-between items-center sticky top-0 z-10 shadow-sm shadow-slate-100/40"
    >
    <div>
        <h2 class="text-xl font-bold text-slate-900">
        Pusat Layanan & Pembayaran
        </h2>
        <p class="text-xs text-slate-400 mt-0.5">
        Kelola langganan, tagihan, dan riwayat transaksi Anda dengan mudah di sini.
        </p>
    </div>

    <div
        class="hidden sm:flex items-center gap-2 bg-amber-50 border border-amber-100 text-amber-800 px-3 py-1.5 rounded-xl text-xs font-semibold"
    >
        <i class="fas fa-circle-exclamation text-amber-500"></i>
        <span>Masa aktif paket sisa 24 hari lagi</span>
    </div>
    </header>

    <!-- CONTENT BODY -->
    <div class="p-8 max-w-[1400px] w-full mx-auto space-y-6">
    <!-- GRID ATAS: RINGKASAN PAKET YANG BERJALAN -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- CARD 1: DETAIL LISENSI SAAT INI -->
        <div
        class="bg-white p-6 rounded-3xl border border-slate-100 shadow-sm flex flex-col justify-between lg:col-span-2"
        >
        <div
            class="flex flex-col sm:flex-row justify-between items-start gap-4 sm:items-center"
        >
            <div class="flex items-center gap-4">
            <div
                class="w-14 h-14 bg-emerald-50 rounded-2xl flex items-center justify-center text-emerald-600 text-2xl shadow-inner"
            >
                <i class="fas fa-box-open"></i>
            </div>
            <div>
                <span
                class="text-[10px] bg-emerald-50 border border-emerald-200 text-emerald-700 font-bold px-2 py-0.5 rounded-md uppercase tracking-wider"
                >Paket Aktif Menengah</span
                >
                <h3 class="text-xl font-black text-slate-900 mt-1">
                {{ $subscription->package_snapshot ? json_decode($subscription->package_snapshot)->name : 'Tidak Ada Paket Aktif' }}
                </h3>
                {{-- <p class="text-xs text-slate-400 font-medium">
                Domain Operasional:
                <span class="font-mono text-slate-600 font-bold"
                    >arsy.amanahhr.id</span
                >
                </p> --}}
            </div>
            </div>

            <div class="text-left sm:text-right">
            <span class="text-xs text-slate-400 font-medium block"
                >Biaya Langganan</span
            >
            <span class="text-lg font-black text-slate-900"
                >Rp 349.000
                <span class="text-xs text-slate-400 font-normal"
                >/ Bln</span
                ></span
            >
            </div>
        </div>

        <div
            class="grid grid-cols-2 sm:grid-cols-3 gap-4 border-t border-slate-100 pt-5 mt-6"
        >
            <div>
            <span
                class="text-[10px] text-slate-400 font-bold uppercase tracking-wider block"
                >Batas Maks Karyawan</span
            >
            <span class="text-sm font-bold text-slate-700"
                >150 Karyawan Aktif</span
            >
            </div>
            <div>
            <span
                class="text-[10px] text-slate-400 font-bold uppercase tracking-wider block"
                >Siklus Tagihan</span
            >
            <span class="text-sm font-bold text-slate-700"
                >Bulanan</span
            >
            </div>
            <div class="col-span-2 sm:col-span-1">
            <span
                class="text-[10px] text-slate-400 font-bold uppercase tracking-wider block"
                >Masa Berlaku Akhir</span
            >
            <span class="text-sm font-bold text-emerald-600"
                >16 Juni 2026</span
            >
            </div>
        </div>
        </div>

        <!-- CARD 2: QUICK ACTION ORDER NEW QUANTITY -->
        <div
        class="bg-slate-900 text-white p-6 rounded-3xl shadow-xl flex flex-col justify-between relative overflow-hidden"
        >
        <div
            class="absolute right-[-10px] bottom-[-10px] text-slate-800 text-8xl opacity-20 font-black"
        >
            <i class="fas fa-rocket"></i>
        </div>
        <div>
            <h4 class="font-bold text-base leading-tight">
            Butuh Kuota Karyawan Lebih Banyak?
            </h4>
            <p class="text-xs text-slate-400 mt-2">
            Karyawan perusahaan Anda berkembang pesat? Upgrade ke paket
            Enterprise atau tambah add-on instan tanpa instalasi ulang.
            </p>
        </div>

        <button
            onclick="toggleModal('modalOrderPackage')"
            class="w-full mt-6 bg-emerald-600 hover:bg-emerald-700 text-white py-3 rounded-xl font-bold text-xs transition-all shadow-lg shadow-emerald-900/50 flex items-center justify-center gap-2"
        >
            <i class="fas fa-shopping-cart text-[11px]"></i> Upgrade /
            Perpanjang Sekarang
        </button>
        </div>
    </div>

    <!-- SECTION: RIWAYAT ORDER DAN INVOICE PEMBELIAN -->
    <div
        class="bg-white rounded-3xl border border-slate-100 shadow-sm overflow-hidden"
    >
        <div
        class="p-6 border-b border-slate-50 flex justify-between items-center"
        >
        <div>
            <h3
            class="font-extrabold text-slate-900 text-sm uppercase tracking-wider"
            >
            Histori Tagihan & Status Checkout
            </h3>
            <p class="text-xs text-slate-400 mt-0.5">
            Semua data transaksi invoice otomatis tersinkronisasi dengan
            Payment Gateway.
            </p>
        </div>
        </div>

        <!-- TABLE LAYOUT -->
        <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead>
            <tr
                class="bg-slate-50/70 text-slate-400 text-[10px] uppercase tracking-wider font-bold border-b border-slate-100"
            >
                <th class="py-4 px-6">No. Invoice / ID</th>
                <th class="py-4 px-6">Tanggal Order</th>
                <th class="py-4 px-6">Item Pembelian</th>
                <th class="py-4 px-6">Metode Bayar</th>
                <th class="py-4 px-6">Total Tagihan</th>
                <th class="py-4 px-6">Status Pembayaran</th>
                <th class="py-4 px-6 text-center">Aksi</th>
            </tr>
            </thead>
            <tbody class="divide-y divide-slate-50 text-sm">
            <!-- Item 1: Status Pembayaran Pending -->
            <tr class="hover:bg-slate-50/40 transition-colors">
                <td
                class="py-4 px-6 font-mono text-xs font-bold text-slate-700"
                >
                INV/20260516/AM/8821
                </td>
                <td class="py-4 px-6 text-slate-500 text-xs">
                16 Mei 2026, 11:15
                </td>
                <td class="py-4 px-6 font-semibold text-slate-800">
                Perpanjangan Paket Pro (1 Bulan)
                </td>
                <td class="py-4 px-6 text-xs text-slate-500">
                Mandiri Virtual Account
                </td>
                <td class="py-4 px-6 font-bold text-slate-800">Rp 349.000</td>
                <td class="py-4 px-6">
                <span
                    class="inline-flex items-center gap-1.5 px-2.5 py-0.5 text-xs font-bold bg-amber-50 text-amber-700 rounded-lg"
                >
                    <span
                    class="w-1.5 h-1.5 bg-amber-500 rounded-full animate-pulse"
                    ></span>
                    Menunggu Bayar
                </span>
                </td>
                <td class="py-4 px-6 text-center">
                <button
                    class="px-3 py-1.5 bg-slate-900 hover:bg-slate-800 text-white font-bold text-xs rounded-lg shadow-sm transition-all"
                >
                    Bayar Sekarang
                </button>
                </td>
            </tr>

            <!-- Item 2: Status Pembayaran Sukses -->
            <tr class="hover:bg-slate-50/40 transition-colors">
                <td
                class="py-4 px-6 font-mono text-xs font-bold text-emerald-600"
                >
                INV/20260416/AM/7412
                </td>
                <td class="py-4 px-6 text-slate-500 text-xs">
                16 April 2026, 09:00
                </td>
                <td class="py-4 px-6 font-semibold text-slate-800">
                Registrasi Awal Paket Pro (1 Bulan)
                </td>
                <td class="py-4 px-6 text-xs text-slate-500">
                BCA Virtual Account
                </td>
                <td class="py-4 px-6 font-bold text-slate-800">Rp 349.000</td>
                <td class="py-4 px-6">
                <span
                    class="inline-flex items-center gap-1.5 px-2.5 py-0.5 text-xs font-bold bg-emerald-50 text-emerald-700 rounded-lg"
                >
                    <span
                    class="w-1.5 h-1.5 bg-emerald-500 rounded-full"
                    ></span>
                    Lunas Terverifikasi
                </span>
                </td>
                <td class="py-4 px-6 text-center">
                <button
                    class="w-8 h-8 rounded-lg bg-slate-50 hover:bg-slate-100 text-slate-500 mx-auto flex items-center justify-center border border-slate-200/60"
                    title="Unduh Nota PDF"
                >
                    <i class="fas fa-download text-xs"></i>
                </button>
                </td>
            </tr>
            </tbody>
        </table>
        </div>
    </div>
    </div>
</main>

<!-- ==================== 3. MODAL FORM: PROSES PILIH ORDER & CHECKOUT ==================== -->
<div
    id="modalOrderPackage"
    class="fixed inset-0 z-50 flex items-center justify-center hidden"
>
    <!-- Blur Overlay -->
    <div
    onclick="toggleModal('modalOrderPackage')"
    class="absolute inset-0 bg-slate-900/40 backdrop-blur-sm"
    ></div>

    <!-- Window Card -->
    <div
    class="bg-white w-full max-w-lg rounded-3xl shadow-2xl border border-slate-100 relative z-10 overflow-hidden mx-4"
    >
    <!-- Modal Header -->
    <div
        class="p-6 bg-slate-50 border-b border-slate-100 flex justify-between items-center"
    >
        <div>
        <h4 class="font-extrabold text-slate-900 text-base">
            Buat Order Pembelian Paket
        </h4>
        <p class="text-xs text-slate-400 mt-0.5">
            Invoice baru akan diterbitkan otomatis melalui sistem payment
            gateway.
        </p>
        </div>
        <button
        onclick="toggleModal('modalOrderPackage')"
        class="w-8 h-8 rounded-lg bg-white hover:bg-slate-100 text-slate-400 flex items-center justify-center border border-slate-200/60"
        >
        <i class="fas fa-xmark"></i>
        </button>
    </div>

    <!-- Form Checkout Order -->
    <form
        class="p-6 space-y-4"
        onsubmit="
        alert('Redirecting ke Payment Gateway Midtrans/Xendit...');
        return false;
        "
    >
        <!-- Pilihan Tingkatan Paket -->
        <div>
        <label
            class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-1.5"
            >Pilih Kategori Paket SaaS</label
        >
        <select
            class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 focus:border-emerald-300 focus:bg-white focus:outline-none rounded-xl text-sm font-bold text-slate-700 cursor-pointer"
        >
            <option value="lite">
            AmanahHR Lite Edition (Maks 30 Karyawan) - Rp 149.000/Bln
            </option>
            <option value="pro" selected>
            AmanahHR Pro Edition (Maks 150 Karyawan) - Rp 349.000/Bln
            </option>
            <option value="enterprise">
            AmanahHR Enterprise Max (Kuota Unlimited) - Rp 950.000/Bln
            </option>
        </select>
        </div>

        <!-- Durasi Berlangganan -->
        <div>
        <label
            class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-1.5"
            >Durasi Kontrak Lisensi</label
        >
        <div class="grid grid-cols-3 gap-2">
            <label
            class="border border-slate-200 rounded-xl p-3 flex flex-col items-center justify-center text-center cursor-pointer hover:bg-slate-50 peer-checked:border-emerald-500"
            >
            <input
                type="radio"
                name="duration"
                value="1"
                class="sr-only"
                checked
            />
            <span class="text-xs font-bold text-slate-800">1 Bulan</span>
            <span class="text-[10px] text-slate-400 mt-0.5"
                >Harga Normal</span
            >
            </label>
            <label
            class="border border-emerald-500 bg-emerald-50/20 rounded-xl p-3 flex flex-col items-center justify-center text-center cursor-pointer relative"
            >
            <input type="radio" name="duration" value="6" class="sr-only" />
            <span
                class="absolute top-1 right-1 text-[7px] bg-red-500 text-white font-bold px-1 rounded"
                >Save 5%</span
            >
            <span class="text-xs font-bold text-slate-800">6 Bulan</span>
            <span class="text-[10px] text-emerald-600 font-bold mt-0.5"
                >Hemat Biaya</span
            >
            </label>
            <label
            class="border border-slate-200 rounded-xl p-3 flex flex-col items-center justify-center text-center cursor-pointer hover:bg-slate-50"
            >
            <input
                type="radio"
                name="duration"
                value="12"
                class="sr-only"
            />
            <span
                class="absolute top-1 right-1 text-[7px] bg-red-500 text-white font-bold px-1 rounded"
                >Save 15%</span
            >
            <span class="text-xs font-bold text-slate-800">12 Bulan</span>
            <span class="text-[10px] text-slate-400 mt-0.5"
                >Diskon Besar</span
            >
            </label>
        </div>
        </div>

        <!-- Pemilihan Metode Pembayaran Otomatis -->
        <div>
        <label
            class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-1.5"
            >Metode Pembayaran (Gerbang Otomatis)</label
        >
        <select
            class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 focus:border-emerald-300 focus:bg-white focus:outline-none rounded-xl text-sm font-semibold text-slate-600 cursor-pointer"
        >
            <option value="bca_va">
            BCA Virtual Account (Verifikasi Instan)
            </option>
            <option value="mandiri_va">Mandiri Virtual Account</option>
            <option value="qris">QRIS All Bank (Gopay/OVO/Dana)</option>
            <option value="manual_tf">
            Manual Transfer Bank (Pengecekan Manual Superadmin)
            </option>
        </select>
        </div>

        <!-- Ringkasan Perkiraan Harga -->
        <div
        class="p-4 bg-slate-50 rounded-2xl border border-slate-100 flex justify-between items-center mt-2"
        >
        <div>
            <span
            class="text-[10px] text-slate-400 font-bold uppercase tracking-wider block"
            >Subtotal Estimasi</span
            >
            <span class="text-xs text-slate-500 font-medium"
            >Sudah termasuk PPN 11%</span
            >
        </div>
        <div class="text-right">
            <span class="text-base font-black text-slate-900"
            >Rp 349.000</span
            >
        </div>
        </div>

        <!-- Modal Actions Bar -->
        <div class="pt-4 border-t border-slate-50 flex justify-end gap-2.5">
        <button
            type="button"
            onclick="toggleModal('modalOrderPackage')"
            class="px-4 py-2.5 border border-slate-200 text-slate-600 font-bold rounded-xl text-sm hover:bg-slate-50 transition-all"
        >
            Batal
        </button>
        <button
            type="submit"
            class="px-5 py-2.5 bg-emerald-600 hover:bg-emerald-700 text-white font-bold rounded-xl text-sm transition-all shadow-lg shadow-emerald-100"
        >
            Proses Pembayaran
            <i class="fas fa-arrow-right text-[10px] ml-1"></i>
        </button>
        </div>
    </form>
    </div>
</div>

<!-- ==================== INTERACTIVE TOGGLE SCRIPT ==================== -->
<script>
    function toggleModal(modalId) {
    const modal = document.getElementById(modalId);
    if (modal.classList.contains("hidden")) {
        modal.classList.remove("hidden");
    } else {
        modal.classList.add("hidden");
    }
    }
</script>
@endsection