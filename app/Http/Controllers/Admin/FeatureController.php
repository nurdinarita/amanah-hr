<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Models\Package\Feature;


class FeatureController extends Controller
{
    public function store(Request $request)
    {
        // Validasi input
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:features,name',
            'description' => 'nullable|string|max:1000',
        ]);
        $validated['slug'] = \Str::slug($validated['name']);

        // Simpan fitur baru ke database
        Feature::create([
            'name' => $validated['name'],
            'slug' => $validated['slug'],
            'description' => $validated['description'],
        ]);
        
        // Redirect kembali ke halaman paket dengan pesan sukses
        return redirect()->route('admin.packages')->with('success', 'Fitur berhasil ditambahkan!');
    }
}
