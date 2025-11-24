<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Customer;
use Illuminate\Http\Request;

class CustomerController extends Controller
{
    public function index(Request $request)
    {
        $query = Customer::withCount('licenses');

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhere('company', 'like', "%{$search}%");
            });
        }

        $customers = $query->latest()->paginate(20);

        return view('admin.customers.index', compact('customers'));
    }

    public function create()
    {
        return view('admin.customers.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:customers,email',
            'company' => 'nullable|string|max:255',
            'notes' => 'nullable|string',
        ]);

        $customer = Customer::create($validated);

        return redirect()
            ->route('admin.customers.index')
            ->with('success', "Customer '{$customer->name}' created successfully");
    }

    public function show(Customer $customer)
    {
        $customer->load(['licenses.product', 'licenses.activations']);
        return view('admin.customers.show', compact('customer'));
    }

    public function edit(Customer $customer)
    {
        return view('admin.customers.edit', compact('customer'));
    }

    public function update(Request $request, Customer $customer)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:customers,email,' . $customer->id,
            'company' => 'nullable|string|max:255',
            'notes' => 'nullable|string',
            'is_blocked' => 'boolean',
        ]);

        $validated['is_blocked'] = $request->has('is_blocked');

        $customer->update($validated);

        return redirect()
            ->route('admin.customers.index')
            ->with('success', 'Customer updated successfully');
    }

    public function destroy(Customer $customer)
    {
        if ($customer->licenses()->count() > 0) {
            return back()->with('error', 'Cannot delete customer with existing licenses');
        }

        $customer->delete();

        return redirect()
            ->route('admin.customers.index')
            ->with('success', 'Customer deleted successfully');
    }

    public function block(Customer $customer)
    {
        $customer->update(['is_blocked' => true]);
        return back()->with('success', 'Customer blocked successfully');
    }

    public function unblock(Customer $customer)
    {
        $customer->update(['is_blocked' => false]);
        return back()->with('success', 'Customer unblocked successfully');
    }
}
