<!-- ==================== 1. SIDEBAR CENTRAL BILLING ==================== -->
<aside
    class="w-64 bg-slate-900 flex flex-col justify-between hidden md:flex shrink-0 text-slate-400"
>
    <div class="p-6">
    <!-- Logo Client Area -->
    <div class="flex items-center gap-3 mb-10">
        <div
        class="w-10 h-10 bg-emerald-600 rounded-xl flex items-center justify-center text-white font-bold text-xl shadow-lg shadow-emerald-900/50"
        >
        A
        </div>
        <div>
        <h1
            class="font-extrabold text-white tracking-tight leading-none text-lg"
        >
            AmanahHR
        </h1>
        <span
            class="text-[10px] text-slate-400 font-bold uppercase tracking-wider"
            >Client Area Hub</span
        >
        </div>
    </div>

    <!-- Menu Navigation -->
    <nav class="space-y-1">
        <!-- Menu Aktif -->
        @if(auth()->user()->role === 'client')
            <a
            href="{{ route('client.dashboard') }}"
            class="flex items-center gap-3 px-4 py-3 {{ request()->routeIs('client.dashboard') ? 'bg-slate-800 text-white' : 'text-slate-500 hover:bg-slate-100' }} rounded-xl font-bold text-sm transition-all"
            >
                <i class="fas fa-chart-line text-lg text-emerald-500"></i> Dashboard
            </a>
            <a
            href="{{ route('billing') }}"
            class="flex items-center gap-3 px-4 py-3 {{ request()->routeIs('billing') ? 'bg-slate-800 text-white' : 'text-slate-500 hover:bg-slate-100' }} rounded-xl font-bold text-sm transition-all"
            >
            <i class="fas fa-wallet text-lg text-emerald-500"></i> Langganan &
            Billing
            </a>
            <a
            href="{{ route('company-profile') }}"
            class="flex items-center gap-3 px-4 py-3 {{ request()->routeIs('company-profile') ? 'bg-slate-800 text-white' : 'text-slate-500 hover:bg-slate-100' }} rounded-xl font-semibold text-sm transition-all"
            >
            <i class="fas fa-building text-lg"></i> Profil Perusahaan
            </a>
        @elseif(auth()->user()->role === 'admin')
            <a
            href="{{ route('admin.packages') }}"
            class="flex items-center gap-3 px-4 py-3 {{ request()->routeIs('admin.packages') ? 'bg-slate-800 text-white' : 'text-slate-500 hover:bg-slate-100' }} rounded-xl font-bold text-sm transition-all"
            >
            <i class="fas fa-box-open text-lg text-emerald-500"></i> Kelola Paket
            </a>
        @endif

        <a
        href="account-security.html"
        class="flex items-center gap-3 px-4 py-3 text-slate-400 hover:bg-slate-800 hover:text-white rounded-xl font-semibold text-sm transition-all"
        >
        <i class="fas fa-shield-halved text-lg"></i> Keamanan Akun
        </a>

        <hr class="border-slate-800 my-4" />

        <!-- Pintu Akses Keluar Menuju CORE APP HR -->
        <a
        href="https://app.amanahhr.id"
        target="_blank"
        class="flex items-center justify-between px-4 py-3 bg-emerald-600/10 hover:bg-emerald-600 text-emerald-400 hover:text-white rounded-xl font-bold text-xs transition-all group border border-emerald-500/20"
        >
        <span
            ><i class="fas fa-arrow-right-to-bracket mr-2"></i> Masuk Aplikasi
            HR</span
        >
        <i
            class="fas fa-chevron-right text-[10px] opacity-50 group-hover:translate-x-1 transition-transform"
        ></i>
        </a>
    </nav>
    </div>

    <!-- User Logged In Profile -->
    <div
    class="p-4 border-t border-slate-800 flex items-center justify-between"
    >
    <div class="flex items-center gap-3">
        <div
        class="w-9 h-9 rounded-xl bg-slate-800 font-bold text-white flex items-center justify-center text-xs"
        >
        {{ substr(auth()->user()->name, 0, 2) }}
        </div>
        <div>
        <h4 class="text-xs font-bold text-white leading-none">
            {{ auth()->user()->name }}
        </h4>
        {{-- <span class="text-[10px] text-slate-500">ID Klien: {{ auth()->user()->id }}</span> --}}
        </div>
    </div>
    <a href="#" onclick="event.preventDefault(); document.getElementById('logout-form').submit();"
        class="text-slate-500 hover:text-rose-400 transition-colors"
        >
        <i class="fas fa-power-off text-sm"></i>
    </a>
    <form id="logout-form" action="{{ route('logout') }}" method="POST" class="hidden">
        @csrf
    </form>
    </div>
</aside>