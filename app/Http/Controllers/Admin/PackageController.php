<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Models\Package\Feature;
use App\Models\Package\Package;
use App\Models\Package\PackageFeature;

class PackageController extends Controller
{
    public function index()
    {
        $features = Feature::orderBy('created_at', 'desc')->paginate(10);
        $totalFeatures = Feature::count();

        $packages = Package::orderBy('created_at', 'desc')->paginate(10);
        $totalPackages = Package::count();

        return view('dashboard.admin.packages')->with([
            'features' => $features,
            'totalFeatures' => $totalFeatures,
            'packages' => $packages,
            'totalPackages' => $totalPackages,
        ]);
    }

    public function store(Request $request)
    {
        // Validasi input
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'price' => 'nullable|numeric|min:0',
            'billing_cycle' => 'nullable|in:monthly,yearly',
            'description' => 'nullable|string|max:1000',
            'is_custom' => 'required|in:true,false',
            'is_active' => 'required|in:true,false',
        ]);

        // Simpan paket baru ke database
        Package::create([
            'name' => $validated['name'],
            'slug' => \Str::slug($validated['name']),
            'price' => $validated['price'],
            'billing_cycle' => $validated['billing_cycle'],
            'description' => $validated['description'],
            'is_custom' => $validated['is_custom'],
            'is_active' => $validated['is_active'],
        ]);
        
        // Redirect kembali ke halaman paket dengan pesan sukses
        return redirect()->route('admin.packages')->with('success', 'Paket berhasil ditambahkan!');
    }

    public function updateFeatures(Request $request)
    {
        // Validasi input
        $validated = $request->validate([
            'package_id' => 'required|exists:packages,id',
            'features' => 'array',
            'features.*' => 'exists:features,id',
        ]);

        foreach ($validated['features'] as $featureId) {
            PackageFeature::updateOrCreate(
                ['package_id' => $validated['package_id'], 'feature_id' => $featureId],
                []
            );
        }


        return redirect()->route('admin.packages')->with('success', 'Fitur paket berhasil diperbarui!');
    }
    
}
