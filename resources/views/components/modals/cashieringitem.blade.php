<!-- Modal for Adding Product -->
<div id="modal" class="hidden fixed inset-0 bg-gray-900 bg-opacity-50 flex justify-center items-center">
    <div class="bg-gray-800 p-6 rounded-lg w-1/3">
        <h2 class="text-lg font-bold text-white mb-4">Add Cashiering Item</h2>

        <div class="mb-4">
            <label for="type" class="text-white block mb-1">Type</label>
            <select id="type" onchange="switchType()" class="w-full px-4 py-2 border border-gray-300 rounded-lg bg-gray-700 text-white">
                <option value="product" selected>Product</option>
                <option value="service">Service</option>
            </select>
        </div>

        <!-- Searchable Dropdown -->
        <div class="relative">
            <label for="name" class="text-white block mb-1">Item</label>
            <input type="text" id="productSearch" placeholder="Search item..." 
                   class="w-full px-4 py-2 border border-gray-300 rounded-lg bg-gray-700 text-white" 
                   oninput="filterProducts()" onclick="showProduct()">
            
            <ul id="productList" class="absolute w-full max-h-40 overflow-auto bg-gray-700 text-white rounded-lg hidden">
                @foreach ($products as $product)
                    <li class="p-2 cursor-pointer hover:bg-gray-600" onclick="selectProduct('{{ $product->id }}', '{{ $product->name }}', '{{ $product->price }}', 'product')">
                        {{ $product->name }}
                    </li>
                @endforeach
            </ul>

            <!-- Service List -->
            <ul id="serviceList" class="absolute w-full max-h-40 overflow-auto bg-gray-700 text-white rounded-lg hidden">
                @foreach ($services as $service)
                    <li class="p-2 cursor-pointer hover:bg-gray-600" onclick="selectProduct('{{ $service->id }}', '{{ $service->name }}', '{{ $service->price }}', 'service')">
                        {{ $service->name }}
                    </li>
                @endforeach
            </ul>
        </div>

        <form method="POST" action="{{ url('/addcashieringitem') }}" id="asd">
            @csrf
            <input type="hidden" id="selectedProductId" name="item_id">
            <input type="hidden" id="selectedItemType" name="item_type">
            <input type="hidden" id="cashieringId" name="cashieringId" value="{{ $cashieringId }}">

            <div class="mt-4">
                <label class="text-white">Price</label>
                <input type="number" id="selectedProductPrice" name="price" min="1" class="w-full px-4 py-2 border border-gray-300 rounded-lg bg-gray-700 text-white" readonly>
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

<!-- Modal edit item-->
 <div id="editModal" class="hidden fixed inset-0 bg-gray-900 bg-opacity-50 flex justify-center items-center">
    <div class="bg-gray-800 p-6 rounded-lg w-1/3">
        <h2 class="text-lg font-bold text-white mb-4">Edit Cashiering Item</h2>

        <!-- Searchable Dropdown -->
        <div class="relative">
            <input type="text" id="editroductSearch" placeholder="Search product..." 
                   class="w-full px-4 py-2 border border-gray-300 rounded-lg bg-gray-700 text-white" readonly>
        </div>

        <form id="editForm" method="POST">
            @csrf
            @method('PUT')
            <input type="hidden" id="editSelectedProductId" name="item_id">
            <input type="hidden" id="cashieringItemId" name="cashiering_item_id">
            <input type="hidden" id="cashieringId" name="cashieringId" value="{{ $cashieringId }}">

            <div class="mt-4">
                <label class="text-white">Price</label>
                <input type="number" id="price" name="price" min="1" class="w-full px-4 py-2 border border-gray-300 rounded-lg bg-gray-700 text-white" readonly>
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

<!-- Modal Error -->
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

<!-- Complete Payment Modal -->
<div id="completeModal" class="fixed inset-0 hidden bg-gray-800 bg-opacity-75 flex items-center justify-center z-50">
    <div class="bg-white rounded-lg shadow-lg p-6 w-1/3">
        <h2 class="text-lg font-bold text-gray-900 mb-4 text-center">Confirm Payment</h2>

        @php
            $total = $cashieringItems->sum('total_price');
        @endphp

        <div class="text-sm text-gray-600 mb-6 overflow-x-auto">
            <table class="w-full border-collapse border border-gray-300 text-xs mx-auto">
                <thead>
                    <tr class="bg-gray-200 text-gray-700">
                        <th class="px-4 py-2 border border-gray-300 text-center">Product Name</th>
                        <th class="px-4 py-2 border border-gray-300 text-center">Qty</th>
                        <th class="px-4 py-2 border border-gray-300 text-center">Price</th>
                        <th class="px-4 py-2 border border-gray-300 text-center">Total</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($cashieringItems as $cashieringItem)
                        <tr class="border border-gray-300 bg-gray-50 text-gray-800">
                            <td class="px-4 py-2 border border-gray-300 text-center">
                                {{ $cashieringItem->product ? $cashieringItem->product->name : 'No Product' }}
                            </td>
                            <td class="px-4 py-2 border border-gray-300 text-center">
                                {{ $cashieringItem->qty }}
                            </td>
                            <td class="px-4 py-2 border border-gray-300 text-center">
                                {{ $cashieringItem->price }}
                            </td>
                            <td class="px-4 py-2 border border-gray-300 text-center">
                                {{ $cashieringItem->total_price }}
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <!-- Form -->
        <form id="completeForm" method="POST" onsubmit="return validateForm()">
            @csrf
            @method('POST')

            <!-- Total Section inside the Form -->
            <div class="flex justify-between bg-gray-100 p-3 rounded-lg mb-2">
                <span class="text-sm font-medium">Total:</span>
                <span class="text-sm font-bold text-gray-900" id="totalAmount">
                    Rp. {{ number_format($total, 0, ',', '.') }}
                </span>
                <input type="hidden" id="totalValue" value="{{ $total }}">
            </div>

            <div class="flex justify-between bg-gray-100 p-2 rounded-lg mb-2">
                <span class="text-sm font-medium">Paid:</span>
                <div class="flex items-center gap-1">
                    <span class="text-sm font-bold text-gray-900">Rp.</span>
                    <input type="number" 
                        name="paid" 
                        id="paidAmount"
                        class="text-sm font-bold text-gray-900 w-24 text-right border border-gray-300 rounded px-2"
                        oninput="calculateChange()">
                </div>
            </div>
            
            <div class="flex justify-between bg-gray-100 p-2 rounded-lg mb-2">
                <span class="text-sm font-medium">Changed:</span>
                <div class="flex items-center gap-1">
                    <span class="text-sm font-bold text-gray-900">Rp.</span>
                    <input type="text" 
                        id="changeAmount"
                        class="text-sm font-bold text-gray-900 w-24 text-right border border-gray-300 rounded px-2"
                        readonly>
                </div>
            </div>

            <!-- Buttons aligned to the right -->
            <div class="flex justify-end gap-3">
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

<script>
    document.addEventListener('DOMContentLoaded', function() {
        switchType(); // Ensure correct list shows up on load

        // const completeForm = document.getElementById('completeForm');

        // completeForm.addEventListener('submit', function (event) {
        //     const paidInput = document.getElementById('paidAmount');
        //     const paidAmount = parseFloat(paidInput.value) || 0;

        //     alert('Paid Amount on Submit: Rp. ' + paidAmount.toLocaleString('id-ID'));
        // });
    });

    function openModal() {
        document.getElementById('modal').classList.remove('hidden');
    }    
    
    function openEditModal(id, itemId, itemType) {
        let url = `/cashieringitem/${id}/edit?itemId=${itemId}&itemType=${itemType}`;
        fetch(url)
        .then(response => response.json())
        .then(data => {
            document.getElementById('editroductSearch').value = data.name;
            document.getElementById('editSelectedProductId').value = data.item_id;
            document.getElementById('cashieringId').value = data.cashiering_id;
            document.getElementById('cashieringItemId').value = id;
            document.getElementById('price').value = Number(data.price);
            document.getElementById('qty').value = Number(data.qty);

            // Show the modal
            document.getElementById('editModal').classList.remove('hidden');
        })
        .catch(error => console.error("Error fetching data:", error));

        const editForm = document.getElementById('editForm');
        editForm.action = `/cashieringitem/${id}`;
    }

    function closeModal() {
        document.getElementById('modal').classList.add('hidden');
        document.getElementById('editModal').classList.add('hidden');
    }

    function showProduct() {
        const selectedType = document.getElementById('type').value;

        // Show the list only after search is clicked
        if (selectedType === 'product') {
            document.getElementById('productList').classList.remove('hidden');
            document.getElementById('serviceList').classList.add('hidden');
        } else {
            document.getElementById('productList').classList.add('hidden');
            document.getElementById('serviceList').classList.remove('hidden');
        }

        filterProducts(); // Apply any existing filter on open
    }

    function filterProducts() {
        const selectedType = document.getElementById('type').value;
        const searchValue = document.getElementById("productSearch").value.toLowerCase();

        const list = selectedType === 'product'
            ? document.querySelectorAll("#productList li")
            : document.querySelectorAll("#serviceList li");

        list.forEach(item => {
            item.style.display = item.innerText.toLowerCase().includes(searchValue) ? "block" : "none";
        });
    }

    function selectProduct(id, name, price, type) {
        document.getElementById("productSearch").value = name;
        document.getElementById("selectedProductId").value = id;
        document.getElementById("selectedItemType").value = type;
        document.getElementById("selectedProductPrice").value = price;

        document.getElementById("productList").classList.add("hidden");
        document.getElementById("serviceList").classList.add("hidden");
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
        deleteForm.action = `/cashieringitem/${id}`;
        const deleteMessage = document.getElementById('deleteMessage');
        deleteMessage.textContent = `Are you sure you want to delete item "${name}"?`;
        const deleteModal = document.getElementById('deleteModal');
        deleteModal.classList.remove('hidden');
    }

    function closeDeleteModal() {
        const deleteModal = document.getElementById('deleteModal');
        deleteModal.classList.add('hidden');
    }

    function openPaymentModal(id) {
        const completeForm = document.getElementById('completeForm');
        const paidInput = document.getElementById('paidAmount');
        
        const paidAmount = parseFloat(paidInput.value) || 0;

        completeForm.action = `/cashiering/payment/${id}?paid=${paidAmount}`;

        const completeModal = document.getElementById('completeModal');
        completeModal.classList.remove('hidden');
    }

    function closeCompleteModal() {
        const completeModal = document.getElementById('completeModal');
        completeModal.classList.add('hidden');
    }

    function calculateChange() {
        let total = parseFloat(document.getElementById('totalValue').value) || 0;
        let paid = parseFloat(document.getElementById('paidAmount').value) || 0;
        let change = paid - total;

        document.getElementById('changeAmount').value = change.toLocaleString('id-ID');
    }

    function validateForm() {
        let change = parseFloat(document.getElementById('changeAmount').value.replace(/,/g, '')) || 0;
        
        if (change < 0) {
            alert("Paid amount is not enough!");
            return false; // Prevent form submission
        }
        return true; // Allow form submission
    }

    function switchType() {
        const searchInput = document.getElementById('productSearch');
        document.getElementById('selectedProductId').value = '';
        document.getElementById('selectedProductPrice').value = '';
        searchInput.value = '';

        document.getElementById('productList').classList.add('hidden');
        document.getElementById('serviceList').classList.add('hidden');
        
        const type = document.getElementById("type").value;
        const qtyInput = document.querySelector('input[name="qty"]');

        if (type === "service") {
        qtyInput.value = 1;
        qtyInput.readOnly = true;
        } else {
            qtyInput.value = "";
            qtyInput.readOnly = false;
        }
    }
    
    document.addEventListener('click', function (event) {
        const searchInput = document.getElementById('productSearch');
        const productList = document.getElementById('productList');
        const serviceList = document.getElementById('serviceList');

        // Check if the clicked element is outside the search input and the lists
        if (
            !searchInput.contains(event.target) &&
            !productList.contains(event.target) &&
            !serviceList.contains(event.target)
        ) {
            productList.classList.add('hidden');
            serviceList.classList.add('hidden');
        }
    });
</script>