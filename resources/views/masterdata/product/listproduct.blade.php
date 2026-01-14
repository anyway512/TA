@extends('assets/layouts')

@section('title', 'Master Data')

<!-- English : {{-- @section('content_title', 'Master Data - List Product') --}}-->
@section('content_title', 'Master Data - List Produk')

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

        <button 
            onclick="openAddModal()"
            class="ml-auto bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 m-4">
            <!-- Add New Product -->
            Tambah Produk Baru
        </button>
    </div>

    <div class=" pb-4 pl-8">
        <button onclick="toggleTab('active')" id="tab-active"
            class="px-4 py-2 rounded-t-lg focus:outline-none bg-blue-700 text-white">
            <!-- Active -->
            Aktif
        </button>
        <button onclick="toggleTab('inactive')" id="tab-inactive"
            class="px-4 py-2 rounded-t-lg focus:outline-none bg-gray-600 text-white">
            <!-- Inactive -->
            Non Aktif
        </button>
    </div>
</div>

<div class="w-full max-h-[85%] overflow-auto">
    <div id="pane-active">
        <table class="w-full text-sm text-left text-gray-400">
            <thead class="text-xs uppercase bg-gray-700 text-gray-400 sticky top-0 z-10">
                <tr>
                    <!-- <th class="px-6 py-3">No</th>
                    <th class="px-6 py-3">Product Name</th>
                    <th class="px-6 py-3">Category</th>
                    <th class="px-6 py-3">Brand</th>
                    <th class="px-6 py-3">Price</th>
                    <th class="px-6 py-3">Code</th>
                    <th class="px-6 py-3">Unit</th>
                    <th class="px-6 py-3">Description</th>
                    <th class="px-6 py-3 text-center">Actions</th> -->
                    
                    <th class="px-6 py-3" style="width: 1%">No</th>
                    <th class="px-6 py-3" style="width: 15%">Nama Produk</th>
                    <th class="px-6 py-3" style="width: 10%">Kategori</th>
                    <th class="px-6 py-3" style="width: 10%">Brand</th>
                    <th class="px-6 py-3" style="width: 5%">Harga</th>
                    <th class="px-6 py-3" style="width: 7%">Kode</th>
                    <th class="px-6 py-3" style="width: 2%">Unit</th>
                    <th class="px-6 py-3" style="width: 35%">Deskripsi</th>
                    <th class="px-6 py-3 text-center" style="width: 15%">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($products->where('data_status', '1') as $index => $product)
                    <tr class="bg-gray-800 border-b border-gray-700">
                        <td class="px-6 py-4 text-white">{{ $loop->iteration }}</td>
                        <td class="px-6 py-4 text-white">{{ $product->name }}</td>
                        <td class="px-6 py-4">{{ $product->category->name }}</td>
                        <td class="px-6 py-4">{{ $product->brand->name }}</td>
                        <td class="px-6 py-4">{{ $product->price }}</td>
                        <td class="px-6 py-4">{{ $product->code }}</td>
                        <td class="px-6 py-4">{{ $product->unit }}</td>
                        <td class="px-6 py-4">{{ $product->description ?? '-' }}</td>
                        <td class="px-6 py-4 text-center space-x-2">
                            <button 
                                onclick="openEditModal({{ $product->id }})" 
                                class="text-blue-400 hover:underline">
                                <!-- Edit -->
                                Sunting
                            </button>
                            <button 
                                class="text-red-400 hover:underline" 
                                onclick="openDeactivateModal({{ $product->id }}, '{{ $product->name }}')">
                                <!-- Deactivate -->
                                Nonaktifkan
                            </button>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <div id="pane-inactive" class="hidden">
        <table class="w-full text-sm text-left text-gray-400">
            <thead class="text-xs uppercase bg-gray-700 text-gray-400">
                <tr>
                    <!-- <th class="px-6 py-3">No</th>
                    <th class="px-6 py-3">Name</th>
                    <th class="px-6 py-3">Category</th>
                    <th class="px-6 py-3">Brand</th>
                    <th class="px-6 py-3">Price</th>
                    <th class="px-6 py-3">Code</th>
                    <th class="px-6 py-3">Unit</th>
                    <th class="px-6 py-3">Description</th>
                    <th class="px-6 py-3 text-center">Actions</th> -->
                    
                    <th class="px-6 py-3" style="width: 1%">No</th>
                    <th class="px-6 py-3" style="width: 15%">Nama Produk</th>
                    <th class="px-6 py-3" style="width: 10%">Kategori</th>
                    <th class="px-6 py-3" style="width: 10%">Brand</th>
                    <th class="px-6 py-3" style="width: 5%">Harga</th>
                    <th class="px-6 py-3" style="width: 7%">Kode</th>
                    <th class="px-6 py-3" style="width: 2%">Unit</th>
                    <th class="px-6 py-3" style="width: 35%">Deskripsi</th>
                    <th class="px-6 py-3 text-center" style="width: 15%">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($products->where('data_status', '0') as $index => $product)
                    <tr class="bg-gray-800 border-b border-gray-700">
                        <td class="px-6 py-4 text-white">{{ $loop->iteration }}</td>
                        <td class="px-6 py-4 text-white">{{ $product->name }}</td>
                        <td class="px-6 py-4">{{ $product->category->name }}</td>
                        <td class="px-6 py-4">{{ $product->brand->name }}</td>
                        <td class="px-6 py-4">{{ $product->price }}</td>
                        <td class="px-6 py-4">{{ $product->code }}</td>
                        <td class="px-6 py-4">{{ $product->unit }}</td>
                        <td class="px-6 py-4">{{ $product->description ?? '-' }}</td>
                        <td class="px-6 py-4 text-center space-x-2">
                            <button 
                                class="text-green-400 hover:underline" 
                                onclick="openActivateModal({{ $product->id }}, '{{ $product->name }}')">
                                <!-- Activate -->
                                Aktifkan
                            </button>
                            <button 
                                onclick="openDeleteModal({{ $product->id }}, '{{ $product->name }}')" 
                                class="text-red-400 hover:underline">
                                <!-- Delete -->
                                Hapus
                            </button>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

<div class="mt-4">
    {{ $products->appends(request()->query())->links('pagination::tailwind') }}
</div>

@include('components.modals.product')

<script>
    function submitForm() {
        document.getElementById('searchForm').submit();
    }

    function toggleTab(tab) {
        const activeBtn = document.getElementById('tab-active');
        const inactiveBtn = document.getElementById('tab-inactive');
        const activePane = document.getElementById('pane-active');
        const inactivePane = document.getElementById('pane-inactive');

        if (tab === 'active') {
            activeBtn.classList.remove('bg-gray-600');
            activeBtn.classList.add('bg-blue-700');
            inactiveBtn.classList.remove('bg-blue-700');
            inactiveBtn.classList.add('bg-gray-600');
            activePane.classList.remove('hidden');
            inactivePane.classList.add('hidden');
            location.hash = '#active';
        } else {
            inactiveBtn.classList.remove('bg-gray-600');
            inactiveBtn.classList.add('bg-blue-700');
            activeBtn.classList.remove('bg-blue-700');
            activeBtn.classList.add('bg-gray-600');
            inactivePane.classList.remove('hidden');
            activePane.classList.add('hidden');
            location.hash = '#inactive';
        }
    }

    document.addEventListener('DOMContentLoaded', () => {
        const hash = window.location.hash;
        const hash2 = '{{ session('hash') }}';
        if (hash === '#inactive' || hash2 === '#inactive') {
            toggleTab('inactive');
        } else {
            toggleTab('active');
        }
    });
</script>
@endsection
