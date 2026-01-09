@extends('admin.layout')

@section('title', 'Sell Request Details')

@section('content')
<div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">
    <div class="mb-8 flex items-center justify-between">
        <h2 class="text-2xl font-bold text-gray-900">Request #{{ $sellRequest->id }}</h2>
        <a href="{{ route('admin.sell-requests.index') }}" class="text-sm font-medium text-indigo-600 hover:text-indigo-500">&larr; Back to list</a>
    </div>

    <div class="bg-white shadow overflow-hidden sm:rounded-lg">
        <div class="px-4 py-5 sm:px-6 flex justify-between items-center">
            <div>
                <h3 class="text-lg leading-6 font-medium text-gray-900">Valuation details</h3>
                <p class="mt-1 max-w-2xl text-sm text-gray-500">Full specifications of the item for sale.</p>
            </div>
            <span class="inline-flex rounded-full px-3 py-1 text-sm font-semibold 
                @if($sellRequest->status == 'pending') bg-yellow-100 text-yellow-800 @endif
                @if($sellRequest->status == 'reviewed') bg-blue-100 text-blue-800 @endif
                @if($sellRequest->status == 'accepted') bg-green-100 text-green-800 @endif
                @if($sellRequest->status == 'rejected') bg-red-100 text-red-800 @endif
            ">
                {{ ucfirst($sellRequest->status) }}
            </span>
        </div>
        <div class="border-t border-gray-200">
            <dl>
                <div class="bg-gray-50 px-4 py-5 sm:grid sm:grid-cols-3 sm:gap-4 sm:px-6">
                    <dt class="text-sm font-medium text-gray-500">Customer name</dt>
                    <dd class="mt-1 text-sm text-gray-900 sm:mt-0 sm:col-span-2">{{ $sellRequest->customer_name }}</dd>
                </div>
                <div class="bg-white px-4 py-5 sm:grid sm:grid-cols-3 sm:gap-4 sm:px-6">
                    <dt class="text-sm font-medium text-gray-500">Email address</dt>
                    <dd class="mt-1 text-sm text-gray-900 sm:mt-0 sm:col-span-2">{{ $sellRequest->customer_email }}</dd>
                </div>
                <div class="bg-gray-50 px-4 py-5 sm:grid sm:grid-cols-3 sm:gap-4 sm:px-6">
                    <dt class="text-sm font-medium text-gray-500">Phone number</dt>
                    <dd class="mt-1 text-sm text-gray-900 sm:mt-0 sm:col-span-2">{{ $sellRequest->customer_phone }}</dd>
                </div>
                <div class="bg-white px-4 py-5 sm:grid sm:grid-cols-3 sm:gap-4 sm:px-6">
                    <dt class="text-sm font-medium text-gray-500">Metal / Item Type</dt>
                    <dd class="mt-1 text-sm text-gray-900 sm:mt-0 sm:col-span-2">{{ $sellRequest->metal_type }} / {{ $sellRequest->item_type }}</dd>
                </div>
                <div class="bg-gray-50 px-4 py-5 sm:grid sm:grid-cols-3 sm:gap-4 sm:px-6">
                    <dt class="text-sm font-medium text-gray-500">Weight & Purity</dt>
                    <dd class="mt-1 text-sm text-gray-900 sm:mt-0 sm:col-span-2">{{ $sellRequest->weight_g }}g / {{ $sellRequest->purity }}</dd>
                </div>
                <div class="bg-white px-4 py-5 sm:grid sm:grid-cols-3 sm:gap-4 sm:px-6">
                    <dt class="text-sm font-medium text-gray-500">Description</dt>
                    <dd class="mt-1 text-sm text-gray-900 sm:mt-0 sm:col-span-2">{{ $sellRequest->description ?: 'No description provided.' }}</dd>
                </div>
                @if($sellRequest->image_url)
                <div class="bg-gray-50 px-4 py-5 sm:grid sm:grid-cols-3 sm:gap-4 sm:px-6">
                    <dt class="text-sm font-medium text-gray-500">Reference Image</dt>
                    <dd class="mt-1 text-sm text-gray-900 sm:mt-0 sm:col-span-2">
                        <a href="{{ $sellRequest->image_url }}" target="_blank" class="text-indigo-600 hover:text-indigo-500">View Image &rarr;</a>
                    </dd>
                </div>
                @endif
            </dl>
        </div>
    </div>

    <div class="mt-8 bg-white p-6 rounded-lg shadow">
        <h3 class="text-lg font-medium text-gray-900 mb-4">Update Request Status</h3>
        <form action="{{ route('admin.sell-requests.status', $sellRequest->id) }}" method="POST">
            @csrf
            <div class="flex items-center gap-4">
                <select name="status" class="block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm">
                    <option value="pending" {{ $sellRequest->status == 'pending' ? 'selected' : '' }}>Pending</option>
                    <option value="reviewed" {{ $sellRequest->status == 'reviewed' ? 'selected' : '' }}>Reviewed</option>
                    <option value="accepted" {{ $sellRequest->status == 'accepted' ? 'selected' : '' }}>Accepted</option>
                    <option value="rejected" {{ $sellRequest->status == 'rejected' ? 'selected' : '' }}>Rejected</option>
                </select>
                <button type="submit" class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md shadow-sm text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">Update</button>
            </div>
        </form>
    </div>
</div>
@endsection
