@extends('layouts.admin')
@section('title', 'Customer Details')
@section('header', 'Customer Details')
@section('content')
<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <div class="lg:col-span-2">
        <div class="bg-white rounded-lg shadow">
            <div class="px-6 py-4 border-b flex justify-between items-center">
                <h3 class="font-semibold">{{ $customer->name }}</h3>
                <span class="px-3 py-1 rounded-full text-sm {{ $customer->is_blocked ? 'bg-red-100 text-red-800' : 'bg-green-100 text-green-800' }}">
                    {{ $customer->is_blocked ? 'Blocked' : 'Active' }}
                </span>
            </div>
            <div class="p-6">
                <div class="grid grid-cols-2 gap-6">
                    <div><label class="text-gray-500 text-sm">Email</label><p class="font-medium">{{ $customer->email }}</p></div>
                    <div><label class="text-gray-500 text-sm">Company</label><p class="font-medium">{{ $customer->company ?? '-' }}</p></div>
                    <div><label class="text-gray-500 text-sm">Total Licenses</label><p class="font-medium">{{ $customer->licenses->count() }}</p></div>
                    <div><label class="text-gray-500 text-sm">Joined</label><p class="font-medium">{{ $customer->created_at->format('M d, Y') }}</p></div>
                </div>
            </div>
        </div>
        <div class="bg-white rounded-lg shadow mt-6">
            <div class="px-6 py-4 border-b"><h3 class="font-semibold">Licenses</h3></div>
            <table class="w-full">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">License Key</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Product</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y">
                    @forelse($customer->licenses as $license)
                    <tr>
                        <td class="px-6 py-4"><code class="text-sm">{{ Str::limit($license->license_key, 20) }}</code></td>
                        <td class="px-6 py-4 text-sm">{{ $license->product->name ?? 'N/A' }}</td>
                        <td class="px-6 py-4"><span class="px-2 py-1 text-xs rounded-full {{ $license->status === 'active' ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">{{ ucfirst($license->status) }}</span></td>
                    </tr>
                    @empty
                    <tr><td colspan="3" class="px-6 py-8 text-center text-gray-500">No licenses</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    <div>
        <div class="bg-white rounded-lg shadow">
            <div class="px-6 py-4 border-b"><h3 class="font-semibold">Actions</h3></div>
            <div class="p-6 space-y-3">
                <a href="{{ route('admin.customers.edit', $customer) }}" class="block w-full px-4 py-2 bg-blue-600 text-white text-center rounded hover:bg-blue-700">Edit Customer</a>
                @if($customer->is_blocked)
                <form method="POST" action="{{ route('admin.customers.unblock', $customer) }}">@csrf<button type="submit" class="w-full px-4 py-2 bg-green-600 text-white rounded hover:bg-green-700">Unblock Customer</button></form>
                @else
                <form method="POST" action="{{ route('admin.customers.block', $customer) }}">@csrf<button type="submit" class="w-full px-4 py-2 bg-red-600 text-white rounded hover:bg-red-700">Block Customer</button></form>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
