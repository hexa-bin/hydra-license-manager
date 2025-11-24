@extends('layouts.admin')

@section('title', 'Licenses')
@section('header', 'Licenses')

@section('content')
<div class="bg-white rounded-lg shadow">
    <div class="px-6 py-4 border-b flex justify-between items-center">
        <div class="flex gap-4">
            <form method="GET" class="flex gap-2">
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Search..." class="border rounded px-3 py-2 text-sm">
                <select name="status" class="border rounded px-3 py-2 text-sm">
                    <option value="">All Status</option>
                    <option value="active" {{ request('status') == 'active' ? 'selected' : '' }}>Active</option>
                    <option value="expired" {{ request('status') == 'expired' ? 'selected' : '' }}>Expired</option>
                    <option value="suspended" {{ request('status') == 'suspended' ? 'selected' : '' }}>Suspended</option>
                    <option value="revoked" {{ request('status') == 'revoked' ? 'selected' : '' }}>Revoked</option>
                </select>
                <button type="submit" class="px-4 py-2 bg-gray-600 text-white rounded text-sm">Filter</button>
            </form>
        </div>
        <a href="{{ route('admin.licenses.create') }}" class="px-4 py-2 bg-blue-600 text-white rounded text-sm hover:bg-blue-700">
            <i class="fas fa-plus mr-2"></i>New License
        </a>
    </div>
    <table class="w-full">
        <thead class="bg-gray-50">
            <tr>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">License Key</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Product</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Customer</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Activations</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Actions</th>
            </tr>
        </thead>
        <tbody class="divide-y">
            @forelse($licenses as $license)
            <tr class="hover:bg-gray-50">
                <td class="px-6 py-4">
                    <code class="text-sm bg-gray-100 px-2 py-1 rounded">{{ Str::limit($license->license_key, 25) }}</code>
                </td>
                <td class="px-6 py-4 text-sm">{{ $license->product->name ?? 'N/A' }}</td>
                <td class="px-6 py-4 text-sm">{{ $license->customer->email ?? 'N/A' }}</td>
                <td class="px-6 py-4">
                    <span class="px-2 py-1 text-xs rounded-full 
                        {{ $license->status === 'active' ? 'bg-green-100 text-green-800' : '' }}
                        {{ $license->status === 'expired' ? 'bg-yellow-100 text-yellow-800' : '' }}
                        {{ $license->status === 'suspended' ? 'bg-orange-100 text-orange-800' : '' }}
                        {{ $license->status === 'revoked' ? 'bg-red-100 text-red-800' : '' }}">
                        {{ ucfirst($license->status) }}
                    </span>
                </td>
                <td class="px-6 py-4 text-sm">{{ $license->activations_count }}/{{ $license->max_activations }}</td>
                <td class="px-6 py-4">
                    <a href="{{ route('admin.licenses.show', $license) }}" class="text-blue-600 hover:underline text-sm mr-2">View</a>
                    <a href="{{ route('admin.licenses.edit', $license) }}" class="text-gray-600 hover:underline text-sm">Edit</a>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="6" class="px-6 py-8 text-center text-gray-500">No licenses found</td>
            </tr>
            @endforelse
        </tbody>
    </table>
    <div class="px-6 py-4 border-t">
        {{ $licenses->links() }}
    </div>
</div>
@endsection
