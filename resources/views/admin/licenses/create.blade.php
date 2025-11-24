@extends('layouts.admin')

@section('title', 'Create License')
@section('header', 'Create New License')

@section('content')
<div class="max-w-2xl">
    <div class="bg-white rounded-lg shadow">
        <form method="POST" action="{{ route('admin.licenses.store') }}" class="p-6 space-y-6">
            @csrf
            
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Product *</label>
                <select name="product_id" required class="w-full border rounded px-3 py-2 @error('product_id') border-red-500 @enderror">
                    <option value="">Select Product</option>
                    @foreach($products as $product)
                        <option value="{{ $product->id }}" {{ old('product_id') == $product->id ? 'selected' : '' }}>
                            {{ $product->name }} ({{ $product->version }})
                        </option>
                    @endforeach
                </select>
                @error('product_id')<p class="text-red-500 text-sm mt-1">{{ $message }}</p>@enderror
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Customer *</label>
                <select name="customer_id" required class="w-full border rounded px-3 py-2">
                    <option value="">Select Customer</option>
                    @foreach($customers as $customer)
                        <option value="{{ $customer->id }}" {{ old('customer_id') == $customer->id ? 'selected' : '' }}>
                            {{ $customer->name }} ({{ $customer->email }})
                        </option>
                    @endforeach
                </select>
                @error('customer_id')<p class="text-red-500 text-sm mt-1">{{ $message }}</p>@enderror
            </div>

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">License Type *</label>
                    <select name="type" required class="w-full border rounded px-3 py-2">
                        <option value="standard" {{ old('type') == 'standard' ? 'selected' : '' }}>Standard</option>
                        <option value="extended" {{ old('type') == 'extended' ? 'selected' : '' }}>Extended</option>
                        <option value="lifetime" {{ old('type') == 'lifetime' ? 'selected' : '' }}>Lifetime</option>
                    </select>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Max Activations *</label>
                    <input type="number" name="max_activations" value="{{ old('max_activations', 1) }}" min="1" required class="w-full border rounded px-3 py-2">
                </div>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Expires At</label>
                <input type="date" name="expires_at" value="{{ old('expires_at') }}" class="w-full border rounded px-3 py-2">
                <p class="text-gray-500 text-xs mt-1">Leave empty for no expiration</p>
            </div>

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Purchase Code</label>
                    <input type="text" name="purchase_code" value="{{ old('purchase_code') }}" class="w-full border rounded px-3 py-2" placeholder="e.g., CodeCanyon purchase code">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Order ID</label>
                    <input type="text" name="order_id" value="{{ old('order_id') }}" class="w-full border rounded px-3 py-2">
                </div>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Notes</label>
                <textarea name="notes" rows="3" class="w-full border rounded px-3 py-2">{{ old('notes') }}</textarea>
            </div>

            <div class="flex justify-end gap-4 pt-4 border-t">
                <a href="{{ route('admin.licenses.index') }}" class="px-4 py-2 border rounded hover:bg-gray-50">Cancel</a>
                <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700">Create License</button>
            </div>
        </form>
    </div>
</div>
@endsection
