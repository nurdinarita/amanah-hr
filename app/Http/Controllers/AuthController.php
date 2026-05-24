<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;

class AuthController extends Controller
{
    public function register(Request $request)
    {
        // Validate the request
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8',
            'terms' => 'accepted|required', // Ensure terms are accepted
        ]);

        // Create the user
        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => $validated['password'], // Will be hashed automatically
            'role' => 'client', // Default role
        ]);

        // Log the user in
        auth()->login($user);
        // Redirect to dashboard or home
        return redirect()->route('billing');
    }

    public function login(Request $request)
    {
        // 1. Validasi request
        $validated = $request->validate([
            'email' => 'required|string|email',
            'password' => 'required|string|min:8',
            'remember' => 'sometimes|boolean', // Validasi untuk remember me
        ]);

        // 2. Pisahkan kredensial untuk login (hanya email & password)
        $credentials = [
            'email' => $validated['email'],
            'password' => $validated['password'],
        ];

        // 3. Ambil nilai remember me (default ke false jika tidak dicentang)
        $remember = $request->has('remember') ? (bool) $request->remember : false;

        // 4. Lakukan proses login dengan menyertakan argumen $remember
        if (auth()->attempt($credentials, $remember)) {

            $user = auth()->user();

            // Integrasi Verifikasi Email (Opsi 3): Jika belum verifikasi, arahkan ke halaman notice
            // if ($user instanceof \Illuminate\Contracts\Auth\MustVerifyEmail && ! $user->hasVerifiedEmail()) {
            //     return redirect()->route('verification.notice');
            // }

            // Pengalihan berdasarkan role [cite: 30, 31]
            if ($user->role === 'admin') { // [cite: 20]
                return redirect()->route('admin.packages'); // [cite: 31]
            }

            if ($user->role === 'client') { // [cite: 21]
                return redirect()->route('client.dashboard'); // [cite: 32]
            }

            abort(403);
        }

        // Redirect kembali jika kredensial salah
        return redirect()->back()->withErrors([
            'email' => 'The provided credentials are incorrect.',
        ]);
    }

    public function logout()
    {
        auth()->logout();
        return redirect()->route('welcome');
    }

}
