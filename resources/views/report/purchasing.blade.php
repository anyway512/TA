@extends('assets/layouts')

@section('title', 'Report Purchasing')

@section('content_title', 'Report - Report Purchasing')

@section('content')
<div class="bg-gray-800 h-full overflow-auto p-4">
    <div class="flex justify-between items-center mb-4">
        <form method="GET" class="flex items-center gap-4" id="searchForm">
            <input 
                type="text" 
                name="search" 
                value="{{ request('search') }}" 
                placeholder="Search..." 
                class="px-4 py-2 border border-gray-300 rounded-lg bg-gray-700 text-white"
                oninput="submitForm()"
            />
            <input 
                type="date" 
                name="from_date" 
                value="{{ request('from_date', \Carbon\Carbon::now()->setTimezone('Asia/Singapore')->format('Y-m-d')) }}" 
                class="px-4 py-2 border border-gray-300 rounded-lg bg-gray-700 text-white"
                onchange="updateToDateMin()"
                id="fromDate"
            />
            <input 
                type="date" 
                name="to_date" 
                value="{{ request('to_date', \Carbon\Carbon::now()->setTimezone('Asia/Singapore')->format('Y-m-d')) }}" 
                class="px-4 py-2 border border-gray-300 rounded-lg bg-gray-700 text-white"
                onchange="filterTable()"
                id="toDate"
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
    </div>
    <table class="w-full text-sm text-left rtl:text-right text-gray-400">
        <thead class="text-xs uppercase bg-gray-700 text-gray-400">
            <tr>
                <th scope="col" class="px-6 py-3" style="width: 20px;">No</th>
                <th scope="col" class="px-6 py-3">No Transaction</th>
                <th scope="col" class="px-6 py-3">Date</th>
                <th scope="col" class="px-6 py-3">Price Total</th>
                <th scope="col" class="px-6 py-3">Status</th>
                <th scope="col" class="px-6 py-3">Action</th>
            </tr>
        </thead>
        <tbody id="tableBody">
            @foreach ($purchasings as $index => $purchasing)
                <tr class="border-b bg-gray-800 border-gray-700">
                    <td class="px-3 py-4 font-medium whitespace-nowrap text-white">
                        {{ $index + 1 }}
                    </td>
                    <th scope="row" class="px-6 py-4 font-medium whitespace-nowrap text-white">
                        {{ $purchasing->no }}
                    </th>
                    <td class="px-6 py-4">
                        {{ $purchasing->date}}
                    </td>
                    <td class="px-6 py-4 text-red-500">
                        {{ number_format($purchasing->items_sum_total_price, 2) }}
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

    // Update To Date minimum value based on From Date
    function updateToDateMin() {
        const fromDate = document.querySelector('input[name="from_date"]').value;
        const toDate = document.querySelector('input[name="to_date"]');
        
        if (fromDate) {
            toDate.setAttribute("min", fromDate);  // Disable selecting dates before From Date
        }
        filterTable();
    }

    function filterTable() {
        const fromDate = document.querySelector('input[name="from_date"]').value;
        const toDate = document.querySelector('input[name="to_date"]').value;
        const rows = document.querySelectorAll('#tableBody tr');

        rows.forEach(row => {
            const rowDate = row.getAttribute('data-date');

            if (fromDate && rowDate < fromDate || toDate && rowDate > toDate) {
                row.style.display = 'none'; // Hide row
            } else {
                row.style.display = ''; // Show row
            }
        });
    }

    // Initial filter when page loads (if any date filters are set)
    document.addEventListener("DOMContentLoaded", () => {
        updateToDateMin();
        filterTable();
    });
</script>
@endsection