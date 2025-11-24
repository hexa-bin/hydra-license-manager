@extends('layouts.admin')

@section('title', 'License Details')
@section('header', 'License Details')

@section('content')
<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <!-- License Info -->
    <div class="lg:col-span-2">
        <div class="bg-white rounded-lg shadow">
            <div class="px-6 py-4 border-b flex justify-between items-center">
                <h3 class="font-semibold">License Information</h3>
                <span class="px-3 py-1 rounded-full text-sm
                    {{ $license->status === 'active' ? 'bg-green-100 text-green-800' : '' }}
                    {{ $license->status === 'expired' ? 'bg-yellow-100 text-yellow-800' : '' }}
                    {{ $license->status === 'suspended' ? 'bg-orange-100 text-orange-800' : '' }}
                    {{ $license->status === 'revoked' ? 'bg-red-100 text-red-800' : '' }}">
                    {{ ucfirst($license->status) }}
                </span>
            </div>
            <div class="p-6">
                <div class="mb-6">
                    <label class="text-gray-500 text-sm">License Key</label>
                    <div class="flex items-center gap-2 mt-1">
                        <code class="bg-gray-100 px-4 py-2 rounded font-mono text-lg flex-1">{{ $license->license_key }}</code>
                        <button onclick="navigator.clipboard.writeText('{{ $license->license_key }}')" class="px-3 py-2 bg-gray-200 rounded hover:bg-gray-300" title="Copy">
                            <i class="fas fa-copy"></i>
                        </button>
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-6">
                    <div>
                        <label class="text-gray-500 text-sm">Product</label>
                        <p class="font-medium">{{ $license->product->name ?? 'N/A' }}</p>
                    </div>
                    <div>
                        <label class="text-gray-500 text-sm">Type</label>
                        <p class="font-medium">{{ ucfirst($license->type) }}</p>
                    </div>
                    <div>
                        <label class="text-gray-500 text-sm">Customer</label>
                        <p class="font-medium">{{ $license->customer->name ?? 'N/A' }}</p>
                        <p class="text-gray-500 text-sm">{{ $license->customer->email ?? '' }}</p>
                    </div>
                    <div>
                        <label class="text-gray-500 text-sm">Activations</label>
                        <p class="font-medium">{{ $license->activations_count }} / {{ $license->max_activations }}</p>
                    </div>
                    <div>
                        <label class="text-gray-500 text-sm">Purchased</label>
                        <p class="font-medium">{{ $license->purchased_at?->format('M d, Y') ?? 'N/A' }}</p>
                    </div>
                    <div>
                        <label class="text-gray-500 text-sm">Expires</label>
                        <p class="font-medium {{ $license->expires_at && $license->expires_at->isPast() ? 'text-red-600' : '' }}">
                            {{ $license->expires_at?->format('M d, Y') ?? 'Never' }}
                        </p>
                    </div>
                </div>

                @if($license->purchase_code || $license->order_id)
                <div class="mt-6 pt-6 border-t grid grid-cols-2 gap-6">
                    @if($license->purchase_code)
                    <div>
                        <label class="text-gray-500 text-sm">Purchase Code</label>
                        <p class="font-mono text-sm">{{ $license->purchase_code }}</p>
                    </div>
                    @endif
                    @if($license->order_id)
                    <div>
                        <label class="text-gray-500 text-sm">Order ID</label>
                        <p class="font-mono text-sm">{{ $license->order_id }}</p>
                    </div>
                    @endif
                </div>
                @endif

                @if($license->notes)
                <div class="mt-6 pt-6 border-t">
                    <label class="text-gray-500 text-sm">Notes</label>
                    <p class="mt-1">{{ $license->notes }}</p>
                </div>
                @endif
            </div>
        </div>

        <!-- Activations -->
        <div class="bg-white rounded-lg shadow mt-6">
            <div class="px-6 py-4 border-b">
                <h3 class="font-semibold">Activations</h3>
            </div>
            <table class="w-full">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Domain/Machine</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">IP Address</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Activated</th>
                    </tr>
                </thead>
                <tbody class="divide-y">
                    @forelse($license->activations as $activation)
                    <tr>
                        <td class="px-6 py-4 text-sm">{{ $activation->domain ?? $activation->machine_id ?? 'Unknown' }}</td>
                        <td class="px-6 py-4 text-sm font-mono">{{ $activation->ip_address ?? 'N/A' }}</td>
                        <td class="px-6 py-4">
                            <span class="px-2 py-1 text-xs rounded-full {{ $activation->is_active ? 'bg-green-100 text-green-800' : 'bg-gray-100 text-gray-800' }}">
                                {{ $activation->is_active ? 'Active' : 'Deactivated' }}
                            </span>
                        </td>
                        <td class="px-6 py-4 text-sm text-gray-500">{{ $activation->activated_at->format('M d, Y H:i') }}</td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="4" class="px-6 py-8 text-center text-gray-500">No activations yet</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Actions Sidebar -->
    <div>
        <div class="bg-white rounded-lg shadow">
            <div class="px-6 py-4 border-b">
                <h3 class="font-semibold">Actions</h3>
            </div>
            <div class="p-6 space-y-3">
                <a href="{{ route('admin.licenses.edit', $license) }}" class="block w-full px-4 py-2 bg-blue-600 text-white text-center rounded hover:bg-blue-700">
                    <i class="fas fa-edit mr-2"></i>Edit License
                </a>
                
                <form method="POST" action="{{ route('admin.licenses.regenerate', $license) }}" onsubmit="return confirm('Regenerate license key? The old key will stop working.')">
                    @csrf
                    <button type="submit" class="w-full px-4 py-2 bg-yellow-600 text-white rounded hover:bg-yellow-700">
                        <i class="fas fa-sync mr-2"></i>Regenerate Key
                    </button>
                </form>

                @if($license->status === 'active')
                <form method="POST" action="{{ route('admin.licenses.revoke', $license) }}" onsubmit="return confirm('Revoke this license? All activations will be deactivated.')">
                    @csrf
                    <button type="submit" class="w-full px-4 py-2 bg-red-600 text-white rounded hover:bg-red-700">
                        <i class="fas fa-ban mr-2"></i>Revoke License
                    </button>
                </form>
                @endif

                <form method="POST" action="{{ route('admin.licenses.destroy', $license) }}" onsubmit="return confirm('Delete this license permanently?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="w-full px-4 py-2 border border-red-600 text-red-600 rounded hover:bg-red-50">
                        <i class="fas fa-trash mr-2"></i>Delete License
                    </button>
                </form>
            </div>
        </div>

        <!-- API Info -->
        <div class="bg-white rounded-lg shadow mt-6">
            <div class="px-6 py-4 border-b">
                <h3 class="font-semibold">API Endpoint</h3>
            </div>
            <div class="p-6">
                <p class="text-sm text-gray-600 mb-2">Verify this license:</p>
                <code class="block bg-gray-100 p-3 rounded text-xs overflow-x-auto">
POST /api/license/verify
{
  "license_key": "{{ $license->license_key }}",
  "product_slug": "{{ $license->product->slug ?? 'product-slug' }}"
}
                </code>
            </div>
        </div>
    </div>
</div>
@endsection
