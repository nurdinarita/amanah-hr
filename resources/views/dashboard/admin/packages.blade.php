@extends('layouts.app')

@section('body-class', 'bg-[#F8FAFC] text-slate-800 antialiased flex h-screen overflow-hidden')

@section('content')
@include('layouts.sidebar')

<!-- ==================== 2. MAIN CONTENT AREA ==================== -->
<main class="flex-1 flex flex-col h-screen overflow-y-auto">
    <!-- ==================== TAB D: SUPERADMIN - KELOLA MASTER PAKET ==================== -->
    <div
      id="tab-admin-package"
      class="tab-content p-8 max-w-[1400px] w-full mx-auto space-y-6"
    >
      <div
        class="flex flex-col sm:flex-row justify-between items-start sm:items-center border-b border-slate-100 pb-4 gap-4"
      >
        <div>
          <div class="flex items-center gap-2">
            <span
              class="text-[10px] bg-emerald-50 border border-emerald-200 text-emerald-700 font-extrabold px-2 py-0.5 rounded uppercase tracking-wider"
              >SaaS Owner Console</span
            >
          </div>
          <h2 class="text-2xl font-black text-slate-900 mt-1">
            Master Kontrol SaaS AmanahHR
          </h2>
          <p class="text-xs text-slate-400 mt-0.5">
            Kelola variasi paket pricing tier sekaligus manajemen modul fitur core secara terpusat.
          </p>
        </div>

        <!-- Tombol Aksi Dinamis Tergantung Sub-Tab Aktif -->
        <div class="flex gap-2">
          <button
            id="btn-add-master-feature"
            onclick="openAddFeatureModal()"
            class="hidden px-4 py-2.5 bg-slate-900 hover:bg-slate-800 text-white font-bold rounded-xl text-xs shadow-md transition-all flex items-center gap-1.5"
          >
            <i class="fas fa-plus text-[10px] text-emerald-400"></i> Tambah Fitur Baru
          </button>
          
          <button
            id="btn-add-master-package"
            onclick="openAddPackageModal()"
            class="px-4 py-2.5 bg-emerald-600 hover:bg-emerald-700 text-white font-bold rounded-xl text-xs shadow-md shadow-emerald-100 transition-all flex items-center gap-1.5"
          >
            <i class="fas fa-plus text-[10px]"></i> Tambah Paket Baru
          </button>
        </div>
      </div>

      <!-- NAVIGASI SUB-TAB INTERNAL (Peralihan Paket vs Fitur) -->
      <div class="flex gap-2 border-b border-slate-100 pb-1">
        <button 
          onclick="switchSubTab('packages')" 
          id="subtab-packages-btn"
          class="px-4 py-2 text-xs font-black border-b-2 border-emerald-600 text-emerald-600 transition-all"
        >
          <i class="fas fa-cubes mr-1.5"></i> Master Paket Produk
        </button>
        <button 
          onclick="switchSubTab('features')" 
          id="subtab-features-btn"
          class="px-4 py-2 text-xs font-bold text-slate-400 hover:text-slate-600 border-b-2 border-transparent transition-all"
        >
          <i class="fas fa-sliders mr-1.5"></i> Master Database Fitur (CRUD)
        </button>
      </div>

      <!-- GRID TOTAL STATS SAAS -->
      <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
        <div class="bg-slate-900 text-white p-4 rounded-2xl border border-slate-800">
          <span class="text-[9px] text-slate-400 uppercase tracking-widest font-bold block">Total Master Paket</span>
          <span class="text-2xl font-black mt-1 block text-emerald-400" id="admin-total-package-count">{{ $totalPackages }} Paket</span>
        </div>
        <div class="bg-white p-4 rounded-2xl border border-slate-100 shadow-sm">
          <span class="text-[9px] text-slate-400 uppercase tracking-widest font-bold block">Total Modul Fitur Terdaftar</span>
          <span class="text-2xl font-black mt-1 block text-slate-800" id="admin-total-feature-count">{{ $totalFeatures }} Fitur</span>
        </div>
        {{-- <div class="bg-white p-4 rounded-2xl border border-slate-100 shadow-sm">
          <span class="text-[9px] text-slate-400 uppercase tracking-widest font-bold block">Status Sistem Database</span>
          <span class="text-xs font-bold text-emerald-600 mt-1.5 flex items-center gap-1.5">
            <i class="fas fa-circle text-[8px] animate-pulse"></i> Multi-Tenant Sync Active
          </span>
        </div> --}}
      </div>

      <!-- ==================== SUB-TAB 1: VIEW MANAGEMENT PAKET ==================== -->
      <div id="subtab-packages-view" class="space-y-4">
        <div class="bg-white rounded-3xl border border-slate-100 shadow-sm overflow-hidden">
          <div class="p-5 border-b border-slate-50 bg-slate-50/50">
            <h3 class="text-xs font-black text-slate-400 uppercase tracking-wider">
              Daftar Paket yang Terdaftar di Database Pusat
            </h3>
          </div>
          <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse text-xs">
              <thead>
                <tr class="bg-slate-100/70 text-slate-500 font-bold uppercase tracking-wider border-b border-slate-100">
                  <th class="p-4">Nama Paket Master</th>
                  <th class="p-4">Harga Bulanan</th>
                  <th class="p-4">Fitur Tersemat</th>
                  <th class="p-4 text-center">Status</th>
                  <th class="p-4 text-center">Aksi</th>
                </tr>
              </thead>
              <tbody class="divide-y divide-slate-50 font-semibold text-slate-700">
                <!-- Row Paket -->
                @foreach ($packages as $package)
                  <tr class="hover:bg-slate-50/40 transition-colors">
                      <td class="p-4 font-bold text-slate-800">
                        {{ $package->name }}
                        {{ $package->is_custom === 'true' ? '(Kustom)' : '' }}
                      </td>

                      <td class="p-4 font-bold text-slate-600">
                        @if ($package->price)
                          Rp. {{ number_format($package->price, 0, ',', '.') }}
                        @elseif($package->price === 0)
                          Gratis
                        @else
                          -
                        @endif
                      </td>
                      <td class="p-4">
                      <div class="flex flex-wrap gap-1">
                          @php
                              $colors = [
                                  'bg-blue-100 text-blue-700',
                                  'bg-emerald-100 text-emerald-700',
                                  'bg-purple-100 text-purple-700',
                                  'bg-amber-100 text-amber-700',
                                  'bg-pink-100 text-pink-700',
                                  'bg-cyan-100 text-cyan-700',
                              ];
                          @endphp

                          @foreach ($package->features as $index => $feature)
                              <span class="px-2 py-1 rounded-full text-[10px] font-medium {{ $colors[$index % count($colors)] }}">
                                  {{ $feature->name }}
                              </span>
                          @endforeach
                      </div>
                    </td>
                    <td class="p-4 text-center">
                      <span class="inline-flex items-center px-2 py-0.5 text-[11px] font-bold {{ $package->is_active === 'true' ? 'bg-emerald-100 text-emerald-700' : 'bg-rose-100 text-rose-700' }} rounded-lg">{{ $package->is_active === 'true' ? 'Aktif' : 'Non-Aktif' }}</span>
                    </td>
                    <td class="p-4 text-center">
                      <div class="flex items-center justify-center gap-1.5">
                        <button onclick="openManageFeaturesModal('{{ $package->name }}', '{{ $package->id }}')" class="px-2.5 py-1 bg-emerald-50 hover:bg-emerald-100 text-emerald-700 font-bold rounded-lg text-[11px] flex items-center gap-1">
                          <i class="fas fa-list-check"></i> Set Fitur
                        </button>
                        <button onclick="alert('Edit Paket')" class="px-2.5 py-1 bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold rounded-lg">Edit</button>
                      </div>
                    </td>
                  </tr>
                @endforeach
              </tbody>
            </table>
          </div>
        </div>
      </div>

      <!-- ==================== SUB-TAB 2: VIEW CRUD FITUR (YANG BARU ANDA MINTA) ==================== -->
      <div id="subtab-features-view" class="hidden space-y-4">
        <div class="bg-white rounded-3xl border border-slate-100 shadow-sm overflow-hidden">
          <div class="p-5 border-b border-slate-50 bg-slate-50/50">
            <h3 class="text-xs font-black text-slate-400 uppercase tracking-wider">
              Master List Registrasi Kode Fitur Aplikasi (Core Engine)
            </h3>
          </div>
          <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse text-xs">
              <thead>
                <tr class="bg-slate-100/70 text-slate-500 font-bold uppercase tracking-wider border-b border-slate-100">
                  <th class="p-4">No</th>
                  <th class="p-4">Nama Fitur</th>
                  <th class="p-4">Keterangan / Deskripsi System</th>
                  <th class="p-4 text-center">Aksi</th>
                </tr>
              </thead>
              <tbody class="divide-y divide-slate-50 font-semibold text-slate-700">
                <!-- Fitur List -->
                @foreach ($features as $feature)
                  <tr class="hover:bg-slate-50/40 transition-colors">
                    <td class="p-4 font-bold text-slate-800">{{ $loop->iteration }}</td>
                    <td class="p-4 font-bold text-slate-800">{{ $feature->name }}</td>
                    <td class="p-4 font-normal text-slate-400">{{ $feature->description }}</td>
                    <td class="p-4 text-center">
                      <div class="flex items-center justify-center gap-1.5">
                        <button onclick="" class="px-2.5 py-1 bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold rounded-lg">Edit</button>
                        <button onclick="" class="px-2.5 py-1 bg-rose-50 hover:bg-rose-100 text-rose-600 font-bold rounded-lg">Hapus</button>
                      </div>
                    </td>
                  </tr>
                @endforeach
              </tbody>
            </table>
          </div>
        </div>
      </div>

    </div>
</main>

<!-- ==================== MODAL FORM: CRUD TAMBAH FITUR BARU ==================== -->
<div
  id="add-feature-modal"
  class="fixed inset-0 bg-slate-900/60 backdrop-blur-sm z-50 flex items-center justify-center hidden p-4"
>
  <div class="bg-white rounded-3xl shadow-2xl max-w-md w-full overflow-hidden border border-slate-100">
    <div class="bg-slate-950 p-5 text-white flex justify-between items-center">
      <div>
        <h4 class="font-extrabold text-sm uppercase tracking-wider text-emerald-400">System Feature Database</h4>
        <h3 class="text-base font-black tracking-tight mt-0.5">Tambah Fitur Baru</h3>
      </div>
      <button onclick="closeAddFeatureModal()" class="w-7 h-7 bg-slate-800 rounded-full flex items-center justify-center text-slate-400 hover:text-white transition-all text-xs">
        <i class="fas fa-times"></i>
      </button>
    </div>

    <form action="{{ route('features.store') }}" method="POST" class="p-6 space-y-4">
        @csrf
      <div>
        <label class="block text-[10px] font-black text-slate-400 uppercase tracking-wider mb-1">Nama Tampilan Fitur</label>
        <input type="text" name="name" required placeholder="Contoh: Automated Payroll & BPJS" class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 focus:border-emerald-300 focus:bg-white focus:outline-none rounded-xl text-xs font-bold text-slate-700" />
      </div>

      <div>
        <label class="block text-[10px] font-black text-slate-400 uppercase tracking-wider mb-1">Deskripsi Fungsionalitas</label>
        <textarea name="description" required placeholder="Deskripsi ringkas mengenai kegunaan fitur ini..." rows="3" class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 focus:border-emerald-300 focus:bg-white focus:outline-none rounded-xl text-xs font-semibold text-slate-600"></textarea>
      </div>

      <div class="pt-2 border-t border-slate-100 flex justify-end gap-2">
        <button type="button" onclick="closeAddFeatureModal()" class="px-4 py-2 bg-slate-100 hover:bg-slate-200 text-slate-600 rounded-xl text-xs font-bold transition-all">Batal</button>
        <button type="submit" class="px-4 py-2 bg-emerald-600 hover:bg-emerald-700 text-white rounded-xl text-xs font-bold transition-all shadow-md">Daftarkan Fitur</button>
      </div>
    </form>
  </div>
</div>

<!-- ==================== MODAL FORM: TAMBAH PAKET BARU ==================== -->
<div id="add-package-modal" class="fixed inset-0 bg-slate-900/60 backdrop-blur-sm z-50 flex items-center justify-center hidden p-4">
  <div class="bg-white rounded-3xl shadow-2xl max-w-md w-full overflow-hidden border border-slate-100">
    <div class="bg-slate-950 p-5 text-white flex justify-between items-center">
      <div>
        <h4 class="font-extrabold text-sm uppercase tracking-wider text-emerald-400">Form Kendali Produk</h4>
        <h3 class="text-base font-black tracking-tight mt-0.5">Tambah Master Paket SaaS</h3>
      </div>
      <button onclick="closeAddPackageModal()" class="w-7 h-7 bg-slate-800 rounded-full flex items-center justify-center text-slate-400 hover:text-white transition-all text-xs">
        <i class="fas fa-times"></i>
      </button>
    </div>
    <!-- Form Content Tetap Sama Seperti Sebelumnya -->
    <form action="{{ route('packages.store') }}" method="POST" class="p-6 space-y-4">
      @csrf
      <div>
        <label class="block text-[10px] font-black text-slate-400 uppercase tracking-wider mb-1">Nama Produk Paket</label>
        <input type="text" name="name" required placeholder="Contoh: Starter" class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 focus:border-emerald-300 focus:bg-white focus:outline-none rounded-xl text-xs font-bold text-slate-700" />
      </div>
      <div>
        <label class="block text-[10px] font-black text-slate-400 uppercase tracking-wider mb-1">Deskripsi Singkat Paket</label>
        <textarea name="description" placeholder="Deskripsi singkat mengenai paket ini..." rows="3" class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 focus:border-emerald-300 focus:bg-white focus:outline-none rounded-xl text-xs font-semibold text-slate-600"></textarea>
      </div>
      <div class="grid grid-cols-2 gap-4">
        <div>
          <label class="block text-[10px] font-black text-slate-400 uppercase tracking-wider mb-1">Harga (IDR)</label>
          <input type="number" name="price" placeholder="150000" class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-xs font-bold text-slate-700" />
        </div>
        <div>
          <label class="block text-[10px] font-black text-slate-400 uppercase tracking-wider mb-1">Siklus Penagihan</label>
          <select name="billing_cycle" class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-xs font-bold text-slate-700">
            <option value="">Tidak Ada</option>
            <option value="monthly">Bulanan</option>
            <option value="yearly">Tahunan</option>
          </select>
        </div>
      </div>
      <div class="grid grid-cols-2 gap-4">
        <div>
          <label class="block text-[10px] font-black text-slate-400 uppercase tracking-wider mb-1">Paket Kustom?</label>
          <select name="is_custom" class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-xs font-bold text-slate-700">
            <option value="false">Bukan</option>
            <option value="true">Ya, Paket Kustom</option>
          </select>
        </div>
        <div>
          <label class="block text-[10px] font-black text-slate-400 uppercase tracking-wider mb-1">Status Aktif?</label>
          <select name="is_active" class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-xs font-bold text-slate-700">
            <option value="true">Aktif</option>
            <option value="false">Non-Aktif</option>
          </select>
        </div>
      </div>
      <div class="pt-2 border-t border-slate-100 flex justify-end gap-2">
        <button type="button" onclick="closeAddPackageModal()" class="px-4 py-2 bg-slate-100 hover:bg-slate-200 text-slate-600 rounded-xl text-xs font-bold">Batal</button>
        <button type="submit" class="px-4 py-2 bg-emerald-600 hover:bg-emerald-700 text-white rounded-xl text-xs font-bold shadow-md">Simpan Paket</button>
      </div>
    </form>
  </div>
</div>

<!-- ==================== MODAL: MAPPING CHECKLIST FITUR KE PAKET ==================== -->
<div id="manage-features-modal" class="fixed inset-0 bg-slate-900/60 backdrop-blur-sm z-50 flex items-center justify-center hidden p-4">
  <!-- Isi Modal Checklist Sama Dengan Kode Sebelumnya -->
  <div class="bg-white rounded-3xl shadow-2xl max-w-md w-full overflow-hidden border border-slate-100">
    <div class="bg-emerald-950 p-5 text-white flex justify-between items-center">
      <div>
        <h4 class="font-extrabold text-sm uppercase tracking-wider text-emerald-400">Mapping Fitur Tenant</h4>
        <h3 id="modal-feature-title" class="text-base font-black tracking-tight mt-0.5">Kelola Fitur Paket</h3>
      </div>
      <button onclick="closeManageFeaturesModal()" class="w-7 h-7 bg-emerald-900 rounded-full flex items-center justify-center text-emerald-300 hover:text-white text-xs"><i class="fas fa-times"></i></button>
    </div>
    <form action="{{ route('packages.updateFeatures') }}" method="POST" class="p-6 space-y-4">
      @csrf
      <input type="hidden" name="package_id" id="modal-package-id" value="" />
      <div class="max-h-[250px] overflow-y-auto space-y-2 p-2 bg-slate-50 rounded-xl">
        <!-- Checklist dinamis dari database fitur -->
        @foreach ($features as $feature)
          <label class="flex items-start gap-3 p-2 bg-white rounded-lg border cursor-pointer select-none">
            <input type="checkbox" class="mt-0.5 accent-emerald-600" name="features[]" value="{{ $feature->id }}" />
            <div><span class="block text-xs font-bold text-slate-800">{{ $feature->name }}</span></div>
          </label>
        @endforeach
      </div>
      <div class="flex justify-end gap-2">
        <button type="button" onclick="closeManageFeaturesModal()" class="px-4 py-2 bg-slate-100 text-xs font-bold rounded-xl">Batal</button>
        <button type="submit" class="px-4 py-2 bg-emerald-600 text-white text-xs font-bold rounded-xl">Simpan</button>
      </div>
    </form>
  </div>
</div>

<!-- ==================== JAVASCRIPT KONTROL SUB-TAB & MODAL ==================== -->
<script>
    // Manajemen Sub-Tab Internal
    function switchSubTab(target) {
        const pkgView = document.getElementById('subtab-packages-view');
        const featView = document.getElementById('subtab-features-view');
        const pkgBtn = document.getElementById('subtab-packages-btn');
        const featBtn = document.getElementById('subtab-features-btn');
        const btnPkg = document.getElementById('btn-add-master-package');
        const btnFeat = document.getElementById('btn-add-master-feature');

        if (target === 'packages') {
            pkgView.classList.remove('hidden');
            featView.classList.add('hidden');
            btnPkg.classList.remove('hidden');
            btnFeat.classList.add('hidden');
            
            pkgBtn.className = "px-4 py-2 text-xs font-black border-b-2 border-emerald-600 text-emerald-600 transition-all";
            featBtn.className = "px-4 py-2 text-xs font-bold text-slate-400 hover:text-slate-600 border-b-2 border-transparent transition-all";
        } else {
            pkgView.classList.add('hidden');
            featView.classList.remove('hidden');
            btnPkg.classList.add('hidden');
            btnFeat.classList.remove('hidden');

            pkgBtn.className = "px-4 py-2 text-xs font-bold text-slate-400 hover:text-slate-600 border-b-2 border-transparent transition-all";
            featBtn.className = "px-4 py-2 text-xs font-black border-b-2 border-emerald-600 text-emerald-600 transition-all";
        }
    }

    // Modal Control Paket
    function openAddPackageModal() { document.getElementById('add-package-modal').classList.remove('hidden'); }
    function closeAddPackageModal() { document.getElementById('add-package-modal').classList.add('hidden'); }

    // Modal Control Fitur Baru (CRUD)
    function openAddFeatureModal() {
        document.getElementById('add-feature-modal').classList.remove('hidden');
    }
    function closeAddFeatureModal() { 
        document.getElementById('add-feature-modal').classList.add('hidden');
    }

    // Modal Mapping Fitur ke Paket
    function openManageFeaturesModal(packageName, packageId) {
        document.getElementById('modal-feature-title').innerText = 'Kelola Fitur: ' + packageName;
        document.getElementById('modal-package-id').value = packageId;
        document.getElementById('manage-features-modal').classList.remove('hidden');
    }
    function closeManageFeaturesModal() { document.getElementById('manage-features-modal').classList.add('hidden'); }
</script>
@endsection