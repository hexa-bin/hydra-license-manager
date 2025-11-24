@extends('layouts.admin')
@section('title', 'Edit License')
@section('header', 'Edit License')
@section('content')
<div class="max-w-2xl">
    <div class="bg-white rounded-lg shadow">
        <form method="POST" action="{{ route('admin.licenses.update', $license) }}" class="p-6 space-y-6">
            @csrf @method('PUT')
            <div class="bg-gray-100 p-4 rounded"><label class="text-gray-500 text-sm">License Key</label><p class="font-mono">{{ $license->license_key }}</p></div>
            <div><label class="block text-sm font-medium text-gray-700 mb-2">Product *</label><select name="product_id" required class="w-full border rounded px-3 py-2">@foreach($products as $product)<option value="{{ $product->id }}" {{ $license->product_id == $product->id ? 'selected' : '' }}>{{ $product->name }}</option>@endforeach</select></div>
            <div><label class="block text-sm font-medium text-gray-700 mb-2">Customer *</label><select name="customer_id" required class="w-full border rounded px-3 py-2">@foreach($customers as $customer)<option value="{{ $customer->id }}" {{ $license->customer_id == $customer->id ? 'selected' : '' }}>{{ $customer->name }} ({{ $customer->email }})</option>@endforeach</select></div>
            <div class="grid grid-cols-2 gap-4">
                <div><label class="block text-sm font-medium text-gray-700 mb-2">Type *</label><select name="type" required class="w-full border rounded px-3 py-2"><option value="standard" {{ $license->type == 'standard' ? 'selected' : '' }}>Standard</option><option value="extended" {{ $license->type == 'extended' ? 'selected' : '' }}>Extended</option><option value="lifetime" {{ $license->type == 'lifetime' ? 'selected' : '' }}>Lifetime</option></select></div>
                <div><label class="block text-sm font-medium text-gray-700 mb-2">Status *</label><select name="status" required class="w-full border rounded px-3 py-2"><option value="active" {{ $license->status == 'active' ? 'selected' : '' }}>Active</option><option value="expired" {{ $license->status == 'expired' ? 'selected' : '' }}>Expired</option><option value="suspended" {{ $license->status == 'suspended' ? 'selected' : '' }}>Suspended</option><option value="revoked" {{ $license->status == 'revoked' ? 'selected' : '' }}>Revoked</option></select></div>
            </div>
            <div class="grid grid-cols-2 gap-4">
                <div><label class="block text-sm font-medium text-gray-700 mb-2">Max Activations *</label><input type="number" name="max_activations" value="{{ $license->max_activations }}" min="1" required class="w-full border rounded px-3 py-2"></div>
                <div><label class="block text-sm font-medium text-gray-700 mb-2">Expires At</label><input type="date" name="expires_at" value="{{ $license->expires_at?->format('Y-m-d') }}" class="w-full border rounded px-3 py-2"></div>
            </div>
            <div class="grid grid-cols-2 gap-4">
                <div><label class="block text-sm font-medium text-gray-700 mb-2">Purchase Code</label><input type="text" name="purchase_code" value="{{ $license->purchase_code }}" class="w-full border rounded px-3 py-2"></div>
                <div><label class="block text-sm font-medium text-gray-700 mb-2">Order ID</label><input type="text" name="order_id" value="{{ $license->order_id }}" class="w-full border rounded px-3 py-2"></div>
            </div>
            <div><label class="block text-sm font-medium text-gray-700 mb-2">Notes</label><textarea name="notes" rows="3" class="w-full border rounded px-3 py-2">{{ $license->notes }}</textarea></div>
            <div class="flex justify-end gap-4 pt-4 border-t">
                <a href="{{ route('admin.licenses.show', $license) }}" class="px-4 py-2 border rounded hover:bg-gray-50">Cancel</a>
                <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700">Update License</button>
            </div>
        </form>
    </div>
</div>
@endsection
