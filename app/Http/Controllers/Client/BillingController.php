<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Models\Subscription;

class BillingController extends Controller
{
    public function index()
    {
        $subscription = Subscription::where('user_id', auth()->id())->first();
        return view('dashboard.client.billing')->with([
            'subscription' => $subscription,
        ]);
    }
}
