<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Midtrans\Config;
use Midtrans\Snap;
use App\Models\Package\Package;
use App\Models\Subscription;
use DB;

class CheckoutController extends Controller
{
    public function process(Request $request)
    {
        // 1. Validasi input form
        $request->validate([
            'company_name' => 'required|string',
            'company_email' => 'required|email',
            'company_address' => 'required|string',
            'package_id' => 'required'
        ]);

        // Ambil data paket
        $package = Package::find($request->package_id);
        
        // Jika paket gratis lifetime, durasi otomatis dihitung 1 (atau abaikan perkaliannya)
        $months = $package->price == 0 ? 1 : (int) $request->duration; 

        $grossSubtotal = $package->price * $months;

        // Hitung diskon durasi jika ada
        $discountPercent = 0;
        if ($months === 6) $discountPercent = 0.05;
        if ($months === 12) $discountPercent = 0.10;

        $netSubtotal = $grossSubtotal - ($grossSubtotal * $discountPercent);
        $ppn = $netSubtotal * 0.11;
        $total_price = $netSubtotal + $ppn;
        
        // 2. LOGIKA KHUSUS PAKET GRATIS (Rp 0)
        if ($total_price == 0) {
            try {
                \DB::beginTransaction(); // Pastikan pakai backslash atau use DB di atas jika error

                // Buat record subscription langsung aktif/success tanpa Midtrans
                $subscription = Subscription::create([
                    'user_id' => auth()->user()->id,
                    'package_id' => $package->id,
                    'status' => 'active',
                    'starts_at' => now(),
                    'ends_at' => null, // null untuk lifetime gratis selamanya
                    'package_snapshot' => json_encode([
                        'id' => $package->id,
                        'name' => $package->name,
                        'features' => $package->features->pluck('id', 'name'), // Simpan nama fitur untuk referensi cepat
                        'price' => $package->price,
                        'billing_cycle' => $package->billing_cycle ?? 'lifetime',
                    ]),
                ]);

                \DB::commit();

                // Kembalikan response berupa instruksi redirect langsung ke dashboard
                return response()->json([
                    'is_free' => true,
                    'redirect_url' => route('billing') // pastikan nama route ini sesuai di routes/web.php Anda
                ]);

            } catch (\Exception $e) {
                \DB::rollback();
                // Mengembalikan pesan error asli agar mudah didebug di console browser jika database gagal insert
                return response()->json(['error' => 'Gagal memproses paket gratis: ' . $e->getMessage()], 500);
            }
        }

        // 3. LOGIKA UNTUK PAKET BERBAYAR (MIDTRANS)
        \Midtrans\Config::$serverKey = config('services.midtrans.serverKey');
        \Midtrans\Config::$isProduction = config('services.midtrans.isProduction');
        \Midtrans\Config::$isSanitized = config('services.midtrans.isSanitized');
        \Midtrans\Config::$is3ds = config('services.midtrans.is3ds');

        $order_id = 'AHR-' . time();

        $params = [
            'transaction_details' => [
                'order_id' => $order_id,
                'gross_amount' => (int) $total_price,
            ],
            'customer_details' => [
                'first_name' => $request->company_name,
                'email' => $request->company_email,
                'billing_address' => [
                    'address' => $request->company_address
                ]
            ],
            'item_details' => [
                [
                    'id' => $package->id,
                    'price' => (int) $total_price,
                    'quantity' => 1,
                    'name' => 'SaaS Subscription: ' . $package->name,
                ]
            ]
        ];

        try {
            $snapToken = \Midtrans\Snap::getSnapToken($params);
            
            // Tambahkan key 'is_free' => false agar struktur response seragam dengan blok atas
            return response()->json([
                'is_free' => false,
                'snap_token' => $snapToken
            ]);
        } catch (\Exception $e) {
            return response()->json(['message' => $e->getMessage()], 500);
        }
    }

    // public function process(Request $request, $package_id)
    // {
    //     // 1. Ambil data paket yang dipilih
    //     $package = Package::findOrFail($package_id);
    //     $user = auth()->user();

    //     // Hitung total harga (misal ada durasi bulan, atau langsung harga paket)
    //     $totalPrice = $package->price; 

    //     // 2. CEK APAKAH PAKET GRATIS (Rp 0)
    //     if ($totalPrice == 0) {
    //         try {
    //             DB::beginTransaction();

    //             // Buat record subscription langsung aktif/success tanpa Midtrans
    //             $subscription = Subscription::create([
    //                 'user_id' => $user->id,
    //                 'package_id' => $package->id,
    //                 'invoice_number' => 'INV-' . strtoupper(uniqid()),
    //                 'total_price' => 0,
    //                 'status' => 'success',
    //                 'starts_at' => now(),
    //                 'ends_at' => null,
    //                 'package_snapshot' => json_encode($package->features),
    //             ]);

    //             DB::commit();

    //             // Kembalikan response berupa instruksi redirect langsung ke dashboard
    //             return response()->json([
    //                 'is_free' => true,
    //                 'redirect_url' => route('billing') // arahkan ke dashboard/billing client
    //             ]);

    //         } catch (\Exception $e) {
    //             DB::rollback();
    //             return response()->json(['error' => 'Gagal memproses paket gratis.'], 500);
    //         }
    //     }

    //     // 3. JIKA PAKET BERBAYAR (Lebih dari 0), LANJUTKAN LOGIKA MIDTRANS
    //     Config::$serverKey = config('services.midtrans.serverKey');
    //     Config::$isProduction = config('services.midtrans.isProduction');
    //     Config::$isSanatized = true;
    //     Config::$is3ds = true;

    //     // Buat record order dengan status pending
    //     $invoiceNumber = 'INV-' . strtoupper(uniqid());
        
    //     // (Kode pembuatan record pending Anda di sini...)

    //     $params = [
    //         'transaction_details' => [
    //             'order_id' => $invoiceNumber,
    //             'gross_amount' => $totalPrice,
    //         ],
    //         'customer_details' => [
    //             'first_name' => $user->name,
    //             'email' => $user->email,
    //         ],
    //     ];

    //     try {
    //         $snapToken = Snap::getSnapToken($params);
            
    //         return response()->json([
    //             'is_free' => false,
    //             'snap_token' => $snapToken
    //         ]);
    //     } catch (\Exception $e) {
    //         return response()->json(['error' => $e->getMessage()], 500);
    //     }
    // }
}
