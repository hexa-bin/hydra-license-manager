<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Customer;
use App\Models\License;
use App\Models\Product;
use Illuminate\Http\Request;

class LicenseController extends Controller
{
    public function index(Request $request)
    {
        $query = License::with(['product', 'customer']);

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('license_key', 'like', "%{$search}%")
                  ->orWhere('purchase_code', 'like', "%{$search}%")
                  ->orWhereHas('customer', function ($cq) use ($search) {
                      $cq->where('email', 'like', "%{$search}%")
                         ->orWhere('name', 'like', "%{$search}%");
                  });
            });
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('product_id')) {
            $query->where('product_id', $request->product_id);
        }

        $licenses = $query->latest()->paginate(20);
        $products = Product::orderBy('name')->get();

        return view('admin.licenses.index', compact('licenses', 'products'));
    }

    public function create()
    {
        $products = Product::where('is_active', true)->orderBy('name')->get();
        $customers = Customer::orderBy('name')->get();

        return view('admin.licenses.create', compact('products', 'customers'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'product_id' => 'required|exists:products,id',
            'customer_id' => 'required|exists:customers,id',
            'type' => 'required|in:standard,extended,lifetime',
            'max_activations' => 'required|integer|min:1',
            'expires_at' => 'nullable|date|after:today',
            'purchase_code' => 'nullable|string|max:255',
            'order_id' => 'nullable|string|max:255',
            'notes' => 'nullable|string',
        ]);

        $license = License::create($validated);

        return redirect()
            ->route('admin.licenses.show', $license)
            ->with('success', "License created: {$license->license_key}");
    }

    public function show(License $license)
    {
        $license->load(['product', 'customer', 'activations']);
        return view('admin.licenses.show', compact('license'));
    }

    public function edit(License $license)
    {
        $products = Product::orderBy('name')->get();
        $customers = Customer::orderBy('name')->get();

        return view('admin.licenses.edit', compact('license', 'products', 'customers'));
    }

    public function update(Request $request, License $license)
    {
        $validated = $request->validate([
            'product_id' => 'required|exists:products,id',
            'customer_id' => 'required|exists:customers,id',
            'type' => 'required|in:standard,extended,lifetime',
            'status' => 'required|in:active,expired,suspended,revoked',
            'max_activations' => 'required|integer|min:1',
            'expires_at' => 'nullable|date',
            'purchase_code' => 'nullable|string|max:255',
            'order_id' => 'nullable|string|max:255',
            'notes' => 'nullable|string',
        ]);

        $license->update($validated);

        return redirect()
            ->route('admin.licenses.show', $license)
            ->with('success', 'License updated successfully');
    }

    public function destroy(License $license)
    {
        $license->delete();

        return redirect()
            ->route('admin.licenses.index')
            ->with('success', 'License deleted successfully');
    }

    public function revoke(License $license)
    {
        $license->update(['status' => 'revoked']);

        // Deactivate all activations
        $license->activations()->where('is_active', true)->update([
            'is_active' => false,
            'deactivated_at' => now(),
        ]);

        return back()->with('success', 'License revoked successfully');
    }

    public function regenerate(License $license)
    {
        $oldKey = $license->license_key;
        $license->update(['license_key' => License::generateLicenseKey()]);

        return back()->with('success', "License key regenerated. Old: {$oldKey}");
    }
}
