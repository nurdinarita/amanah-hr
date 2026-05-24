<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

use App\Models\Package\Package;
use App\Models\Order;
use App\Models\Subscription;

class OrderController extends Controller
{
    public function checkout(Request $request, $packageId)
    {
        $package = Package::findOrFail($packageId);

        return view('dashboard.client.checkout')->with([
            'package' => $package,
        ]);
    }

    public function checkoutProcess(Request $request)
    {
        // VALIDASI
        $request->validate([
            'package_id'      => 'required|exists:packages,id',
            'company_name'    => 'required|string|max:255',
            'company_email'   => 'required|email|max:255',
            'company_address' => 'required|string',
            'duration'        => 'nullable|integer|in:1,6,12',
        ]);

        $package = Package::findOrFail($request->input('package_id'));
        $duration = $request->input('duration');

        // LOGIKA KHUSUS PAKET GRATIS (Rp 0)
        if ($package->price == 0) {
            return DB::transaction(function () use ($package) {

                $order = Order::create([
                    'user_id' => auth()->id(),
                    'package_id' => $package->id,
                    'invoice_number' => 'INV-' . strtoupper(uniqid()),
                    'amount' => 0,
                    'status' => 'paid',
                    'paid_at' => now(),
                ]);

                $subscription = Subscription::create([
                    'user_id' => auth()->id(),
                    'package_id' => $package->id,
                    'order_id' => $order->id,
                    'package_snapshot' => json_encode($package->toArray()),
                    'starts_at' => now(),
                    'ends_at' => null, // null untuk lifetime gratis selamanya
                    'status' => 'active',
                ]);

                return response()->json([
                    'is_free' => true,
                    'redirect_url' => route('client.dashboard'),
                ]);
            });
        }
    }

}
