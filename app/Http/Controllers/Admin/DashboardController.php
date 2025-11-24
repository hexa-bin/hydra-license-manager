<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Activation;
use App\Models\Customer;
use App\Models\License;
use App\Models\Product;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'total_products' => Product::count(),
            'total_customers' => Customer::count(),
            'total_licenses' => License::count(),
            'active_licenses' => License::where('status', 'active')->count(),
            'total_activations' => Activation::where('is_active', true)->count(),
            'expiring_soon' => License::where('status', 'active')
                ->where('expires_at', '<=', now()->addDays(30))
                ->where('expires_at', '>', now())
                ->count(),
        ];

        $recentLicenses = License::with(['product', 'customer'])
            ->latest()
            ->take(10)
            ->get();

        $recentActivations = Activation::with(['license.product', 'license.customer'])
            ->where('is_active', true)
            ->latest()
            ->take(10)
            ->get();

        return view('admin.dashboard', compact('stats', 'recentLicenses', 'recentActivations'));
    }
}
