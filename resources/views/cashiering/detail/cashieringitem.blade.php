@extends('assets/layouts')

@section('title', 'Cashiering')

@section('content_title', 'Cashiering - Cashiering Item')

@section('content')
<div class="bg-gray-800 h-full overflow-auto p-4">
    <div class="flex justify-between items-center mb-4 sticky top-0 z-10">
        <label for="no" class="my-2 ml-8 mr-4 text-sm font-medium text-white">No Cashiering</label>
        <input type="text" id="no" name="no" value="{{ $no }}" class="shadow-sm bg-gray-700 border border-gray-600 text-sm rounded-lg block p-2.5 text-white placeholder-gray-400 focus:ring-blue-500 focus:border-blue-500" readonly />

        <button onclick="openModal()" class="ml-auto bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700">
            Add Product
        </button>
    </div>

    <!-- Table -->
    <table class="w-full text-sm text-left rtl:text-right text-gray-400">
        <thead class="text-xs uppercase bg-gray-700 text-gray-400 sticky top-16 z-10">
            <tr>
                <th scope="col" class="px-6 py-3" style="width: 20px;">No</th>
                <th scope="col" class="px-6 py-3">Type</th>
                <th scope="col" class="px-6 py-3">Product Name</th>
                <th scope="col" class="px-6 py-3">Price</th>
                <th scope="col" class="px-6 py-3">Qty</th>
                <th scope="col" class="px-6 py-3">Total Price</th>
                <th scope="col" class="px-6 py-3 text-center">Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($cashieringItems as $index => $cashieringItem)
                <tr class="border-b bg-gray-800 border-gray-700">
                    <td class="px-3 py-4 font-medium whitespace-nowrap text-white">
                        {{ $index+1 }}
                    </td>
                    <td class="px-6 py-4">
                        {{ $cashieringItem->item_type}}
                    </td>
                    <td class="px-6 py-4">
                        @if ($cashieringItem->item_type === 'product')
                            {{ $cashieringItem->product->name ?? 'No Product' }}
                        @elseif ($cashieringItem->item_type === 'service')
                            {{ $cashieringItem->service->name ?? 'No Service' }}
                        @else
                            Unknown Type
                        @endif
                    </td>
                    <td class="px-6 py-4">
                        {{ $cashieringItem->price}}
                    </td>
                    <td class="px-6 py-4">
                        {{ $cashieringItem->qty}}
                    </td>
                    <td class="px-6 py-4">
                        {{ $cashieringItem->total_price}}
                    </td>
                    <td class="px-6 py-4 text-center">
                        @php
                            $itemId = $cashieringItem->item_id;
                            $itemName = $cashieringItem->item_type === 'product'
                                ? ($cashieringItem->product->name ?? 'Unknown')
                                : ($cashieringItem->service->name ?? 'Unknown');
                        @endphp

                        @if ($cashieringItem->item_type === 'product')
                            <button onclick="openEditModal({{ $cashieringItem->id }}, {{ $itemId }}, '{{ $cashieringItem->item_type }}')" class="btn btn-warning btn-sm edit-btn">
                                Edit
                            </button>
                        @endif

                        <button 
                            class="hover:underline text-red-400" 
                            onclick="openDeleteModal({{ $cashieringItem->id }}, '{{ $itemName }}')">
                            Delete
                        </button>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>

<div class="flex items-center justify-between w-full pt-2">
    <div class="flex gap-x-2 ml-auto">
        <button onclick="window.location.href='{{ route('purchasing.index') }}'" class="px-4 py-2 text-white bg-gray-500 rounded-lg hover:bg-gray-600 focus:outline-none focus:ring-2 focus:ring-gray-300">
            Back
        </button>
        
        <button class="bg-orange-500 text-white px-4 py-2 rounded-lg hover:bg-orange-600" onclick="openPaymentModal('{{ $cashieringId }}')">
            Payment
        </button>

    </div>
</div>

@include('components.modals.cashieringitem')

<script>
</script>
@endsection
