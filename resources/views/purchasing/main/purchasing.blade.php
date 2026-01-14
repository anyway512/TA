@extends('assets/layouts')

@section('title', 'Purchasing')

@section('content_title', 'Purchasing - List Purchasing')

@section('content')
<div class="bg-gray-800">
    <div class="flex justify-between items-center">
        <form method="GET" class="flex items-center gap-4 m-4" id="searchForm">
            <input 
                type="text" 
                name="search" 
                value="{{ request('search') }}" 
                placeholder="Search..." 
                class="px-4 py-2 border border-gray-300 rounded-lg bg-gray-700 text-white"
                oninput="submitForm()"
            />

            <select 
                name="limit" 
                onchange="this.form.submit()" 
                class="px-4 py-2 border border-gray-300 rounded-lg bg-gray-700 text-white">
                <option value="5" {{ request('limit', 10) == 5 ? 'selected' : '' }}>5</option>
                <option value="10" {{ request('limit', 10) == 10 ? 'selected' : '' }}>10</option>
                <option value="15" {{ request('limit', 10) == 15 ? 'selected' : '' }}>15</option>
                <option value="20" {{ request('limit', 10) == 20 ? 'selected' : '' }}>20</option>
                <option value="25" {{ request('limit', 10) == 25 ? 'selected' : '' }}>25</option>
            </select>
        </form>

        <a href="{{ route('purchasing.autoAdd') }}" 
        class="ml-auto bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 m-4">
            Add New Purchasing
        </a>
    </div>
</div>

<div class="w-full max-h-[85%] overflow-auto">
    <table class="w-full text-sm text-left rtl:text-right text-gray-400">
        <thead class="text-xs uppercase bg-gray-700 text-gray-400 sticky top-0 z-10">
            <tr>
                <th scope="col" class="px-6 py-3" style="width: 20px;">No</th>
                <th scope="col" class="px-6 py-3">No Purchasing</th>
                <th scope="col" class="px-6 py-3">Date</th>
                <th scope="col" class="px-6 py-3">Status</th>
                <th scope="col" class="px-6 py-3">Action</th>
            </tr>
        </thead>
        <tbody id="tableBody">
            @foreach ($purchasings as $index => $purchasing)
                <tr class="border-b bg-gray-800 border-gray-700">
                    <td class="px-3 py-4 font-medium whitespace-nowrap text-white">
                        {{ $purchasings->firstItem() + $index }}
                    </td>
                    <th scope="row" class="px-6 py-4 font-medium whitespace-nowrap text-white">
                        {{ $purchasing->no }}
                    </th>
                    <td class="px-6 py-4">
                        {{ $purchasing->date}}
                    </td>
                    <td class="px-6 py-4 {{ $purchasing->status == 'draft' ? 'text-red-500' : 'text-green-500' }}">
                        {{ $purchasing->status }}
                    </td>
                    <td class="px-6 py-4">
                        <a href="{{ url('/purchasing/' . $purchasing->id . '/edit') }}" class="hover:underline text-blue-400">Detail</a>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>

<script>
    function submitForm() {
        document.getElementById('searchForm').submit();
    }

    document.addEventListener("DOMContentLoaded", () => {
        updateToDateMin();
        filterTable();
    });
</script>
@endsection
