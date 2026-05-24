@extends('layouts.app')

@section('body-class', 'bg-[#F8FAFC] text-slate-800 antialiased flex h-screen overflow-hidden')

@section('content')
@include('layouts.sidebar')

<main class="flex-1 flex flex-col h-screen overflow-y-auto">
    
    <header class="bg-white border-b border-slate-100 px-8 py-5 flex flex-col sm:flex-row justify-between items-start sm:items-center sticky top-0 z-10 shadow-sm shadow-slate-100/40 gap-4">
        <div>
            <div class="flex items-center gap-2">
                <span class="text-[10px] bg-emerald-50 border border-emerald-200 text-emerald-700 font-extrabold px-2 py-0.5 rounded uppercase tracking-wider">
                    {{ $tenant->plan_name ?? 'Premium Tier' }}
                </span>
                <span class="text-[10px] bg-slate-100 text-slate-600 font-mono font-bold px-2 py-0.5 rounded uppercase tracking-wider">
                    ID: {{ $tenant->uuid ?? 'ANH-9921' }}
                </span>
            </div>
            <h2 class="text-2xl font-black text-slate-900 mt-1.5 tracking-tight">
                {{ $tenant->company_name ?? 'PT. Amanah Sentosa Abadi' }}
            </h2>
            <p class="text-xs text-slate-400 mt-0.5">
                Selamat datang di Panel Client AmanahHR. Monitor alokasi resource sistem dan administrasi lisensi cloud Anda.
            </p>
        </div>

        <div class="flex items-center gap-3 bg-slate-50 p-2.5 px-4 rounded-xl border border-slate-100">
            <div class="w-8 h-8 rounded-lg bg-emerald-50 flex items-center justify-center text-emerald-600">
                <i class="fas fa-calendar-check text-xs"></i>
            </div>
            <div>
                <span class="block text-[9px] font-black text-slate-400 uppercase tracking-wider">Lisensi Aktif</span>
                <span class="block text-xs font-bold text-slate-700">s/d 16 Juni 2026</span>
            </div>
        </div>
    </header>

    <div class="p-8 max-w-[1400px] w-full mx-auto space-y-6">
        
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            
            <div class="lg:col-span-2 bg-white p-6 rounded-3xl border border-slate-100 shadow-sm flex flex-col justify-between space-y-6">
                <div>
                    <span class="text-[10px] text-slate-400 uppercase tracking-widest font-black block mb-1">Resource & Cloud Allocation</span>
                    <h3 class="text-lg font-bold text-slate-900">Kapasitas Batas Infrastruktur</h3>
                    <p class="text-xs text-slate-400 mt-1">
                        Pantau penggunaan ruang penyimpanan, batasan jangkauan wilayah kantor, serta limitasi akun karyawan aktif Anda.
                    </p>

                    <div class="mt-6 space-y-2">
                        <div class="flex justify-between text-xs font-bold text-slate-600">
                            <span class="flex items-center gap-1.5"><i class="fas fa-users text-slate-400 text-[11px]"></i> Slot Akun Karyawan</span>
                            <span>{{ $tenant->total_employees ?? 42 }} / 150 Staf</span>
                        </div>
                        <div class="w-full bg-slate-100 rounded-full h-2 overflow-hidden">
                            <div class="bg-emerald-500 h-2 rounded-full transition-all duration-500" style="width: 28%"></div>
                        </div>
                    </div>

                    <div class="mt-5 space-y-2">
                        <div class="flex justify-between text-xs font-bold text-slate-600">
                            <span class="flex items-center gap-1.5"><i class="fas fa-hdd text-slate-400 text-[11px]"></i> Cloud Storage (Lampiran Dokumen/Faktur)</span>
                            <span>12.4 GB / 50 GB</span>
                        </div>
                        <div class="w-full bg-slate-100 rounded-full h-2 overflow-hidden">
                            <div class="bg-blue-500 h-2 rounded-full transition-all duration-500" style="width: 24.8%"></div>
                        </div>
                        <span class="block text-[10px] text-slate-400 italic">Terpakai untuk foto presensi wajah, PDF slip gaji, & berkas legalitas.</span>
                    </div>

                    <div class="mt-5 space-y-2">
                        <div class="flex justify-between text-xs font-bold text-slate-600">
                            <span class="flex items-center gap-1.5"><i class="fas fa-map-marked-alt text-slate-400 text-[11px]"></i> Batas Geofence Kantor Cabang</span>
                            <span>2 / 5 Titik Kantor</span>
                        </div>
                        <div class="w-full bg-slate-100 rounded-full h-2 overflow-hidden">
                            <div class="bg-amber-500 h-2 rounded-full transition-all duration-500" style="width: 40%"></div>
                        </div>
                    </div>
                </div>

                <div class="pt-4 border-t border-slate-50 flex flex-col sm:flex-row justify-between items-start sm:items-center gap-2 text-xs text-slate-400 font-semibold">
                    <span><i class="fas fa-shield-alt text-slate-300 mr-1.5"></i> Single-tenant secure isolation cluster</span>
                    <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 text-[11px] font-bold bg-emerald-50 text-emerald-700 rounded-md">
                        <span class="w-1.5 h-1.5 bg-emerald-500 rounded-full"></span> Status Node: Stabil
                    </span>
                </div>
            </div>

            <div class="bg-gradient-to-br from-slate-900 to-slate-950 text-white p-6 rounded-3xl space-y-4 relative overflow-hidden shadow-xl flex flex-col justify-between">
                <div class="absolute right-[-15px] bottom-[-15px] text-slate-800 text-7xl opacity-30 font-black pointer-events-none">
                    <i class="fas fa-file-invoice-dollar"></i>
                </div>
                
                <div class="space-y-2">
                    <span class="block text-[10px] text-emerald-400 font-black uppercase tracking-wider">Pusat Layanan Aplikasi</span>
                    <h4 class="font-bold text-base text-white">Status Penagihan & Lisensi SaaS</h4>
                    <p class="text-xs text-slate-400 leading-relaxed font-medium">
                        Periksa status tagihan cloud, histori checkout, perpanjang masa aktif, atau lakukan upgrade batas tampung staf serta penambahan storage di panel penagihan terpusat.
                    </p>
                </div>
                
                <a href="{{ url('/billing') }}" class="w-full text-center block py-3 bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-xs rounded-xl transition-all shadow-md shadow-emerald-950/20 z-10">
                    Buka Portal Billing <i class="fas fa-chevron-right text-[9px] ml-1"></i>
                </a>
            </div>

        </div>

    </div>
</main>
@endsection