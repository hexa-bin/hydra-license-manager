@extends('layouts.admin')
@section('title', 'Customers')
@section('header', 'Customers')
@section('content')
<div class="bg-white rounded-lg shadow">
    <div class="px-6 py-4 border-b flex justify-between items-center">
        <form method="GET" class="flex gap-2">
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Search customers..." class="border rounded px-3 py-2 text-sm">
            <button type="submit" class="px-4 py-2 bg-gray-600 text-white rounded text-sm">Search</button>
        </form>
        <a href="{{ route('admin.customers.create') }}" class="px-4 py-2 bg-blue-600 text-white rounded text-sm hover:bg-blue-700">
            <i class="fas fa-plus mr-2"></i>New Customer
        </a>
    </div>
    <table class="w-full">
        <thead class="bg-gray-50">
            <tr>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Name</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Email</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Company</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Licenses</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Actions</th>
            </tr>
        </thead>
        <tbody class="divide-y">
            @forelse($customers as $customer)
            <tr class="hover:bg-gray-50">
                <td class="px-6 py-4 font-medium">{{ $customer->name }}</td>
                <td class="px-6 py-4 text-sm">{{ $customer->email }}</td>
                <td class="px-6 py-4 text-sm">{{ $customer->company ?? '-' }}</td>
                <td class="px-6 py-4 text-sm">{{ $customer->licenses_count }}</td>
                <td class="px-6 py-4">
                    <span class="px-2 py-1 text-xs rounded-full {{ $customer->is_blocked ? 'bg-red-100 text-red-800' : 'bg-green-100 text-green-800' }}">
                        {{ $customer->is_blocked ? 'Blocked' : 'Active' }}
                    </span>
                </td>
                <td class="px-6 py-4">
                    <a href="{{ route('admin.customers.show', $customer) }}" class="text-blue-600 hover:underline text-sm mr-2">View</a>
                    <a href="{{ route('admin.customers.edit', $customer) }}" class="text-gray-600 hover:underline text-sm">Edit</a>
                </td>
            </tr>
            @empty
            <tr><td colspan="6" class="px-6 py-8 text-center text-gray-500">No customers yet</td></tr>
            @endforelse
        </tbody>
    </table>
    <div class="px-6 py-4 border-t">{{ $customers->links() }}</div>
</div>
@endsection
