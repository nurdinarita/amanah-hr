<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Package\Package;

class WelcomeController extends Controller
{
    public function index()
    {
        $packages = Package::where('is_active', true)->get();
        return view('welcome')->with([
            'packages' => $packages
        ]);
    }
}
