@extends('assets/layouts')

@section('title', 'Purchasing')

@section('content_title', 'Purchasing - Purchasing Item')

@section('content')
<div class="bg-gray-800 h-full overflow-auto p-4">
    <div class="flex justify-between items-center mb-4 sticky top-0 z-10">
        <label for="no" class="my-2 ml-8 mr-4 text-sm font-medium text-white">No Purchasing</label>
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
                <th scope="col" class="px-6 py-3">Product Name</th>
                <th scope="col" class="px-6 py-3">Price</th>
                <th scope="col" class="px-6 py-3">Qty</th>
                <th scope="col" class="px-6 py-3">Total Price</th>
                <th scope="col" class="px-6 py-3 text-center">Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($purchasingitems as $index => $purchasingitem)
                <tr class="border-b bg-gray-800 border-gray-700">
                    <td class="px-3 py-4 font-medium whitespace-nowrap text-white">
                        {{ $index + 1 }}
                    </td>
                    <td class="px-6 py-4">
                        {{ $purchasingitem->product ? $purchasingitem->product->name : 'No Product' }}
                    </td>
                    <td class="px-6 py-4">
                        {{ $purchasingitem->price}}
                    </td>
                    <td class="px-6 py-4">
                        {{ $purchasingitem->qty}}
                    </td>
                    <td class="px-6 py-4">
                        {{ $purchasingitem->total_price}}
                    </td>
                    <td class="px-6 py-4 text-center">
                        <button onclick="openEditModal({{ $purchasingitem->id }}, {{ $purchasingitem->product->id }})" class="btn btn-warning btn-sm edit-btn">
                            Edit
                        </button>
                        <button 
                            class="hover:underline text-red-400" 
                            onclick="openDeleteModal({{ $purchasingitem->id }}, '{{ $purchasingitem->product->name }}')">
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
        
        <button class="bg-orange-500 text-white px-4 py-2 rounded-lg hover:bg-orange-600" onclick="openCompleteModal('{{ $purchasingId }}')">
            Complete Purchasing
        </button>

    </div>
</div>

<!-- Complete Purchasing Modal -->
<div id="completeModal" class="fixed inset-0 hidden bg-gray-800 bg-opacity-75 flex items-center justify-center z-50">
    <div class="bg-white rounded-lg shadow-lg p-6 w-1/3">
        <h2 class="text-lg font-bold text-gray-900 mb-4 text-center">Confirm Complete</h2>
        <p class="text-sm text-gray-600 mb-4 text-center">
            Are you sure you want to complete this?
        </p>
        
        <div class="text-sm text-gray-600 mb-6 overflow-x-auto">
            <table class="w-full border-collapse border border-gray-300 text-xs mx-auto">
                <thead>
                    <tr class="bg-gray-200 text-gray-700">
                        <th class="px-4 py-2 border border-gray-300 text-center">Product Name</th>
                        <th class="px-4 py-2 border border-gray-300 text-center">Qty</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($purchasingitems as $purchasingitem)
                        <tr class="border border-gray-300 bg-gray-50 text-gray-800">
                            <td class="px-4 py-2 text-center">
                                {{ $purchasingitem->product ? $purchasingitem->product->name : 'No Product' }}
                            </td>
                            <td class="px-4 py-2 text-center">
                                {{ $purchasingitem->qty }}
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <form id="completeForm" method="POST">
            @csrf
            @method('POST')
            <div class="flex justify-center gap-4">
                <button type="button" 
                        onclick="closeCompleteModal()" 
                        class="bg-gray-500 text-white px-4 py-2 rounded-lg hover:bg-gray-600">
                    Cancel
                </button>
                <button type="submit" 
                        class="bg-red-500 text-white px-4 py-2 rounded-lg hover:bg-red-600">
                    Yes
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Modal for Adding Product -->
<div id="modal" class="hidden fixed inset-0 bg-gray-900 bg-opacity-50 flex justify-center items-center">
    <div class="bg-gray-800 p-6 rounded-lg w-1/3">
        <h2 class="text-lg font-bold text-white mb-4">Add Product to Purchasing</h2>

        <!-- Searchable Dropdown -->
        <div class="relative">
            <input type="text" id="productSearch" placeholder="Search product..." 
                   class="w-full px-4 py-2 border border-gray-300 rounded-lg bg-gray-700 text-white" 
                   oninput="filterProducts()" onclick="asd()">
            
            <ul id="productList" class="absolute w-full max-h-40 overflow-auto bg-gray-700 text-white rounded-lg hidden">
                @foreach ($products as $product)
                    <li class="p-2 cursor-pointer hover:bg-gray-600" onclick="selectProduct('{{ $product->id }}', '{{ $product->name }}')">
                        {{ $product->name }}
                    </li>
                @endforeach
            </ul>
        </div>

        <form method="POST" action="{{ url('/addpurchasingitem') }}" id="asd">
            @csrf
            <input type="hidden" id="selectedProductId" name="product_id">
            <input type="hidden" id="purchasingId" name="purchasingId" value="{{ $purchasingId }}">

            <div class="mt-4">
                <label class="text-white">Price</label>
                <input type="number" name="price" min="1" class="w-full px-4 py-2 border border-gray-300 rounded-lg bg-gray-700 text-white">
            </div>

            <div class="mt-4">
                <label class="text-white">Quantity</label>
                <input type="number" name="qty" min="1" class="w-full px-4 py-2 border border-gray-300 rounded-lg bg-gray-700 text-white" required>
            </div>

            <div class="mt-4 flex justify-end gap-2">
                <button type="button" onclick="closeModal()" class="bg-gray-600 text-white px-4 py-2 rounded-lg">Cancel</button>
                <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700">Add</button>
            </div>
        </form>
    </div>
</div>

<div id="editModal" class="hidden fixed inset-0 bg-gray-900 bg-opacity-50 flex justify-center items-center">
    <div class="bg-gray-800 p-6 rounded-lg w-1/3">
        <h2 class="text-lg font-bold text-white mb-4">Edit Product to Purchasing</h2>

        <!-- Searchable Dropdown -->
        <div class="relative">
            <input type="text" id="editroductSearch" placeholder="Search product..." 
                   class="w-full px-4 py-2 border border-gray-300 rounded-lg bg-gray-700 text-white" readonly>
        </div>

        <form id="editForm" method="POST">
            @csrf
            @method('PUT')
            <input type="hidden" id="editSelectedProductId" name="product_id">
            <input type="hidden" id="purchasingItemId" name="purchasing_item_id">
            <input type="hidden" id="purchasingId" name="purchasingId" value="{{ $purchasingId }}">

            <div class="mt-4">
                <label class="text-white">Price</label>
                <input type="number" id="price" name="price" min="1" class="w-full px-4 py-2 border border-gray-300 rounded-lg bg-gray-700 text-white">
            </div>

            <div class="mt-4">
                <label class="text-white">Quantity</label>
                <input type="number" id="qty" name="qty" min="1" class="w-full px-4 py-2 border border-gray-300 rounded-lg bg-gray-700 text-white">
            </div>

            <div class="mt-4 flex justify-end gap-2">
                <button type="button" onclick="closeModal()" class="bg-gray-600 text-white px-4 py-2 rounded-lg">Cancel</button>
                <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700">Edit</button>
            </div>
        </form>
    </div>
</div>

<div id="errorModal" class="fixed inset-0 flex items-center justify-center bg-black bg-opacity-50 hidden">
    <div class="bg-white rounded-lg shadow-lg w-96">
        <!-- Modal Header -->
        <div class="flex justify-between items-center p-4 border-b">
            <h3 class="text-lg font-semibold text-red-600">Error</h3>
            <button onclick="closeErrorModal()" class="text-gray-500 hover:text-gray-700">&times;</button>
        </div>
        <!-- Modal Body -->
        <div class="p-4 text-gray-700">
            @if ($errors->has('product_id'))
                {{ $errors->first('product_id') }}
            @elseif ($errors->has('qty'))
                {{ $errors->first('qty') }}
            @endif
        </div>
        <!-- Modal Footer -->
        <div class="flex justify-end p-4 border-t">
            <button onclick="closeErrorModal()" class="px-4 py-2 bg-gray-500 text-white rounded hover:bg-gray-600">Close</button>
        </div>
    </div>
</div>

<!-- Delete Modal -->
<div id="deleteModal" class="fixed inset-0 hidden bg-gray-800 bg-opacity-75 flex items-center justify-center z-50">
    <div class="bg-white dark:bg-gray-800 rounded-lg shadow-lg p-6 w-1/3">
        <h2 class="text-lg font-bold text-gray-900 dark:text-white mb-4">Confirm Delete</h2>
        <p class="text-sm text-gray-600 dark:text-gray-400 mb-6" id="deleteMessage">
            Are you sure you want to delete this Product?
        </p>
        <form id="deleteForm" method="POST">
            @csrf
            @method('DELETE')
            <div class="flex justify-end gap-4">
                <button type="button" 
                        onclick="closeDeleteModal()" 
                        class="bg-gray-500 text-white px-4 py-2 rounded-lg hover:bg-gray-600">
                    Cancel
                </button>
                <button type="submit" 
                        class="bg-red-500 text-white px-4 py-2 rounded-lg hover:bg-red-600">
                    Yes
                </button>
            </div>
        </form>
    </div>
</div>

<script>
    function openModal() {
        document.getElementById('modal').classList.remove('hidden');
    }

    function openEditModal(id, productId) {
        let url = `/purchasingitem/${id}/edit?productId=${productId}`;
        fetch(url)
        .then(response => response.json())
        .then(data => {
            document.getElementById('editroductSearch').value = data.product_name;
            document.getElementById('editSelectedProductId').value = data.product_id;
            document.getElementById('purchasingId').value = data.purchasing_id;
            document.getElementById('purchasingItemId').value = id;
            document.getElementById('price').value = Number(data.price);
            document.getElementById('qty').value = Number(data.qty);

            // Show the modal
            document.getElementById('editModal').classList.remove('hidden');
        })
        .catch(error => console.error("Error fetching data:", error));

        const editForm = document.getElementById('editForm');
        editForm.action = `/purchasingitem/${id}`;
    }

    function closeModal() {
        document.getElementById('modal').classList.add('hidden');
        document.getElementById('editModal').classList.add('hidden');
    }

    function asd() {
        document.getElementById("productList").classList.toggle("hidden");
    }

    function filterProducts() {
        let searchValue = document.getElementById("productSearch").value.toLowerCase();
        let items = document.querySelectorAll("#productList li");
        items.forEach(item => {
            item.style.display = item.innerText.toLowerCase().includes(searchValue) ? "block" : "none";
        });
    }

    function selectProduct(id, name) {
        document.getElementById("productSearch").value = `${name}`;
        document.getElementById("selectedProductId").value = id;
        document.getElementById("productList").classList.add("hidden");
    }

    function showModal() {
        document.getElementById('errorModal').classList.remove('hidden');
    }

    function closeErrorModal() {
        document.getElementById('errorModal').classList.add('hidden');
    }

    @if ($errors->has('product_id') || $errors->first('qty'))
        showModal();
    @endif

    function openDeleteModal(id, name) {
        const deleteForm = document.getElementById('deleteForm');
        deleteForm.action = `/purchasingitem/${id}`;
        const deleteMessage = document.getElementById('deleteMessage');
        deleteMessage.textContent = `Are you sure you want to delete item "${name}"?`;
        const deleteModal = document.getElementById('deleteModal');
        deleteModal.classList.remove('hidden');
    }

    function closeDeleteModal() {
        const deleteModal = document.getElementById('deleteModal');
        deleteModal.classList.add('hidden');
    }

    function openCompleteModal(id) {
        const completeForm = document.getElementById('completeForm');
        completeForm.action = `/purchasing/change-status/${id}`;
        const completeModal = document.getElementById('completeModal');
        completeModal.classList.remove('hidden');
    }

    function closeCompleteModal() {
        const completeModal = document.getElementById('completeModal');
        completeModal.classList.add('hidden');
    }
</script>
@endsection