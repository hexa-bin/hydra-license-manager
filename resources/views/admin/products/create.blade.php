@extends('layouts.admin')
@section('title', 'Create Product')
@section('header', 'Create New Product')
@section('content')
<div class="max-w-2xl">
    <div class="bg-white rounded-lg shadow">
        <form method="POST" action="{{ route('admin.products.store') }}" class="p-6 space-y-6">
            @csrf
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Product Name *</label>
                <input type="text" name="name" value="{{ old('name') }}" required class="w-full border rounded px-3 py-2">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Description</label>
                <textarea name="description" rows="3" class="w-full border rounded px-3 py-2">{{ old('description') }}</textarea>
            </div>
            <div class="grid grid-cols-3 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Version *</label>
                    <input type="text" name="version" value="{{ old('version', '1.0.0') }}" required class="w-full border rounded px-3 py-2">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Price ($) *</label>
                    <input type="number" name="price" value="{{ old('price', 0) }}" step="0.01" min="0" required class="w-full border rounded px-3 py-2">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Max Activations *</label>
                    <input type="number" name="max_activations" value="{{ old('max_activations', 1) }}" min="1" required class="w-full border rounded px-3 py-2">
                </div>
            </div>
            <div>
                <label class="flex items-center">
                    <input type="checkbox" name="is_active" value="1" {{ old('is_active', true) ? 'checked' : '' }} class="mr-2">
                    <span class="text-sm">Active (can issue licenses)</span>
                </label>
            </div>
            <div class="flex justify-end gap-4 pt-4 border-t">
                <a href="{{ route('admin.products.index') }}" class="px-4 py-2 border rounded hover:bg-gray-50">Cancel</a>
                <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700">Create Product</button>
            </div>
        </form>
    </div>
</div>
@endsection
