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
                <th scope="col" class="px-6 py-3">Product</th>
                <th scope="col" class="px-6 py-3">Stock</th>
                <th scope="col" class="px-6 py-3">Harga rata-rata Pembelian</th>
                <th scope="col" class="px-6 py-3">Harga Terendah</th>
                <th scope="col" class="px-6 py-3">Harga Termahal</th>
            </tr>
        </thead>
        <tbody id="tableBody">
            @foreach ($products as $product)
                <tr class="border-b bg-gray-800 border-gray-700">
                    <td class="px-6 py-4">
                        {{ $product->name}}
                    </td>
                    <td class="px-6 py-4">
                        {{ $product->stock }}
                    </td>
                    <td class="px-6 py-4">
                        {{ number_format($product->avg_price, 2) }}
                    </td>
                    <td class="px-6 py-4">
                        {{ $product->min_price_with_qty }}
                    </td>
                    <td class="px-6 py-4">
                        {{ $product->max_price_with_qty  }}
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