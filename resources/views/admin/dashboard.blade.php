@extends('layouts.admin')

@section('title', 'Dashboard')
@section('header', 'Dashboard')

@section('content')
<!-- Stats Cards -->
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
    <div class="bg-white rounded-lg shadow p-6">
        <div class="flex items-center">
            <div class="p-3 rounded-full bg-blue-100 text-blue-600">
                <i class="fas fa-box text-2xl"></i>
            </div>
            <div class="ml-4">
                <p class="text-gray-500 text-sm">Products</p>
                <p class="text-2xl font-bold">{{ $stats['total_products'] }}</p>
            </div>
        </div>
    </div>
    
    <div class="bg-white rounded-lg shadow p-6">
        <div class="flex items-center">
            <div class="p-3 rounded-full bg-green-100 text-green-600">
                <i class="fas fa-key text-2xl"></i>
            </div>
            <div class="ml-4">
                <p class="text-gray-500 text-sm">Active Licenses</p>
                <p class="text-2xl font-bold">{{ $stats['active_licenses'] }}</p>
            </div>
        </div>
    </div>
    
    <div class="bg-white rounded-lg shadow p-6">
        <div class="flex items-center">
            <div class="p-3 rounded-full bg-purple-100 text-purple-600">
                <i class="fas fa-users text-2xl"></i>
            </div>
            <div class="ml-4">
                <p class="text-gray-500 text-sm">Customers</p>
                <p class="text-2xl font-bold">{{ $stats['total_customers'] }}</p>
            </div>
        </div>
    </div>
    
    <div class="bg-white rounded-lg shadow p-6">
        <div class="flex items-center">
            <div class="p-3 rounded-full bg-yellow-100 text-yellow-600">
                <i class="fas fa-exclamation-triangle text-2xl"></i>
            </div>
            <div class="ml-4">
                <p class="text-gray-500 text-sm">Expiring Soon</p>
                <p class="text-2xl font-bold">{{ $stats['expiring_soon'] }}</p>
            </div>
        </div>
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
    <!-- Recent Licenses -->
    <div class="bg-white rounded-lg shadow">
        <div class="px-6 py-4 border-b flex justify-between items-center">
            <h3 class="font-semibold">Recent Licenses</h3>
            <a href="{{ route('admin.licenses.index') }}" class="text-blue-600 text-sm hover:underline">View All</a>
        </div>
        <div class="p-6">
            @forelse($recentLicenses as $license)
                <div class="flex items-center justify-between py-3 border-b last:border-0">
                    <div>
                        <p class="font-mono text-sm">{{ Str::limit($license->license_key, 20) }}</p>
                        <p class="text-gray-500 text-xs">{{ $license->product->name ?? 'N/A' }} • {{ $license->customer->email ?? 'N/A' }}</p>
                    </div>
                    <span class="px-2 py-1 text-xs rounded-full {{ $license->status === 'active' ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                        {{ ucfirst($license->status) }}
                    </span>
                </div>
            @empty
                <p class="text-gray-500 text-center py-4">No licenses yet</p>
            @endforelse
        </div>
    </div>

    <!-- Recent Activations -->
    <div class="bg-white rounded-lg shadow">
        <div class="px-6 py-4 border-b">
            <h3 class="font-semibold">Recent Activations</h3>
        </div>
        <div class="p-6">
            @forelse($recentActivations as $activation)
                <div class="flex items-center justify-between py-3 border-b last:border-0">
                    <div>
                        <p class="text-sm">{{ $activation->domain ?? $activation->machine_id ?? 'Unknown' }}</p>
                        <p class="text-gray-500 text-xs">{{ $activation->license->product->name ?? 'N/A' }}</p>
                    </div>
                    <span class="text-gray-400 text-xs">{{ $activation->activated_at->diffForHumans() }}</span>
                </div>
            @empty
                <p class="text-gray-500 text-center py-4">No activations yet</p>
            @endforelse
        </div>
    </div>
</div>

<!-- Quick Actions -->
<div class="mt-6 bg-white rounded-lg shadow p-6">
    <h3 class="font-semibold mb-4">Quick Actions</h3>
    <div class="flex gap-4">
        <a href="{{ route('admin.licenses.create') }}" class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700">
            <i class="fas fa-plus mr-2"></i>New License
        </a>
        <a href="{{ route('admin.products.create') }}" class="px-4 py-2 bg-green-600 text-white rounded hover:bg-green-700">
            <i class="fas fa-box mr-2"></i>New Product
        </a>
        <a href="{{ route('admin.customers.create') }}" class="px-4 py-2 bg-purple-600 text-white rounded hover:bg-purple-700">
            <i class="fas fa-user-plus mr-2"></i>New Customer
        </a>
    </div>
</div>
@endsection
