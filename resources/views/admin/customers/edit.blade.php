@extends('layouts.admin')
@section('title', 'Edit Customer')
@section('header', 'Edit Customer')
@section('content')
<div class="max-w-2xl">
    <div class="bg-white rounded-lg shadow">
        <form method="POST" action="{{ route('admin.customers.update', $customer) }}" class="p-6 space-y-6">
            @csrf @method('PUT')
            <div><label class="block text-sm font-medium text-gray-700 mb-2">Name *</label><input type="text" name="name" value="{{ old('name', $customer->name) }}" required class="w-full border rounded px-3 py-2"></div>
            <div><label class="block text-sm font-medium text-gray-700 mb-2">Email *</label><input type="email" name="email" value="{{ old('email', $customer->email) }}" required class="w-full border rounded px-3 py-2"></div>
            <div><label class="block text-sm font-medium text-gray-700 mb-2">Company</label><input type="text" name="company" value="{{ old('company', $customer->company) }}" class="w-full border rounded px-3 py-2"></div>
            <div><label class="block text-sm font-medium text-gray-700 mb-2">Notes</label><textarea name="notes" rows="3" class="w-full border rounded px-3 py-2">{{ old('notes', $customer->notes) }}</textarea></div>
            <div><label class="flex items-center"><input type="checkbox" name="is_blocked" value="1" {{ old('is_blocked', $customer->is_blocked) ? 'checked' : '' }} class="mr-2"><span class="text-sm text-red-600">Block this customer</span></label></div>
            <div class="flex justify-end gap-4 pt-4 border-t">
                <a href="{{ route('admin.customers.index') }}" class="px-4 py-2 border rounded hover:bg-gray-50">Cancel</a>
                <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700">Update Customer</button>
            </div>
        </form>
    </div>
</div>
@endsection
