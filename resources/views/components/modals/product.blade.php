<!-- Add Modal -->
<div id="addModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 hidden flex justify-center items-center z-50">
    <div class="bg-gray-800 p-6 rounded-lg max-w-lg w-full relative">
        <button onclick="closeAddModal()" class="text-white absolute top-2 right-2 text-2xl">&times;</button>

        <form action="#" method="POST" id="addForm" class="space-y-6">
            @csrf
            @method('POST')

            <div>
                <!-- <label for="name" class="block text-sm font-medium text-white">Product Name</label> -->
                <label for="name" class="block text-sm font-medium text-white">Nama Produk</label>
                <input type="text" name="name" id="name" class="w-full mt-1 p-2 bg-gray-700 text-white border-gray-600 rounded" required>
            </div>

            <!-- Searchable Category -->
            <div class="mb-5">
                <!-- <label class="block mb-2 text-sm font-medium text-white">Category</label> -->
                <label class="block mb-2 text-sm font-medium text-white">Kategori</label>
                <div class="relative" id="category_dropdown_wrapper">
                    <input type="text" id="category_search" placeholder="Search Category..." class="w-full p-2.5 bg-gray-700 text-white border border-gray-600 rounded" autocomplete="off">
                    <div id="category_list" class="absolute z-10 w-full bg-gray-700 text-white border border-gray-600 rounded mt-1 max-h-40 overflow-y-auto hidden"></div>
                    <input type="hidden" name="category_id" id="category_id">
                </div>
            </div>

            <!-- Searchable Brand -->
            <div class="mb-5">
                <!-- <label class="block mb-2 text-sm font-medium text-white">Brand</label> -->
                <label class="block mb-2 text-sm font-medium text-white">Merek</label>
                <div class="relative" id="brand_dropdown_wrapper">
                    <input type="text" id="brand_search" placeholder="Search Brand..." class="w-full p-2.5 bg-gray-700 text-white border border-gray-600 rounded" autocomplete="off">
                    <div id="brand_list" class="absolute z-10 w-full bg-gray-700 text-white border border-gray-600 rounded mt-1 max-h-40 overflow-y-auto hidden"></div>
                    <input type="hidden" name="brand_id" id="brand_id">
                </div>
            </div>

            <div>
                <!-- <label for="price" class="block text-sm font-medium text-white">Price</label> -->
                <label for="price" class="block text-sm font-medium text-white">Harga</label>
                <input type="text" name="price" id="price" class="w-full mt-1 p-2 bg-gray-700 text-white border-gray-600 rounded" required>
            </div>

            <div>
                <!-- <label for="code" class="block text-sm font-medium text-white">Code</label> -->
                <label for="code" class="block text-sm font-medium text-white">Kode</label>
                <input type="text" name="code" id="code" class="w-full mt-1 p-2 bg-gray-700 text-white border-gray-600 rounded" required>
            </div>

            <div class="mb-5">
                <!-- <label for="unit" class="block mb-2 text-sm font-medium text-white">Product Unit</label> -->
                <label for="unit" class="block mb-2 text-sm font-medium text-white">Satuan Produk</label>
                <select id="unit" name="unit" class="w-full p-2.5 text-white bg-gray-700 border-gray-600 rounded" required>
                    <option value="pcs">pcs</option>
                    <option value="set">set</option>
                </select>
            </div>

            <div>
                <!-- <label for="description" class="block text-sm font-medium text-white">Description</label> -->
                <label for="description" class="block text-sm font-medium text-white">Deskripsi</label>
                <textarea name="description" id="description" class="w-full mt-1 p-2 bg-gray-700 text-white border-gray-600 rounded"></textarea>
            </div>

            <div class="text-right">
                <button type="submit" class="bg-blue-600 hover:bg-blue-500 text-white px-4 py-2 rounded">
                    <!-- Save -->
                    Simpan
                </button>
                <button type="button" onclick="closeAddModal()" class="bg-gray-600 hover:bg-gray-500 text-white px-4 py-2 rounded">
                    <!-- Cancel -->
                    Batal
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Edit Modal -->
<div id="editModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 hidden flex justify-center items-center z-50">
    <div class="bg-gray-800 p-6 rounded-lg max-w-lg w-full relative">
        <button onclick="closeEditModal()" class="text-white absolute top-2 right-2 text-2xl">&times;</button>

        <form action="#" method="POST" id="editForm" class="space-y-6">
            @csrf
            @method('PUT')

            <div>
                <label for="edit_name" class="block text-sm font-medium text-white">
                    <!-- Product Name -->
                    Nama Produk
                </label>
                <input type="text" name="name" id="edit_name" class="w-full mt-1 p-2 bg-gray-700 text-white border-gray-600 rounded" required>
            </div>

            <!-- Searchable Category -->
            <div class="mb-5">
                <label class="block mb-2 text-sm font-medium text-white">
                    <!-- Category -->
                    Kategori
                </label>
                <div class="relative" id="edit_category_dropdown_wrapper">
                    <input type="text" id="edit_category_search" placeholder="Search Category..." class="w-full p-2.5 bg-gray-700 text-white border border-gray-600 rounded" autocomplete="off">
                    <div id="edit_category_list" class="absolute z-10 w-full bg-gray-700 text-white border border-gray-600 rounded mt-1 max-h-40 overflow-y-auto hidden"></div>
                    <input type="hidden" name="category_id" id="edit_category_id">
                </div>
            </div>

            <!-- Searchable Brand -->
            <div class="mb-5">
                <label class="block mb-2 text-sm font-medium text-white">
                    <!-- Brand -->
                    Merek
                </label>
                <div class="relative" id="edit_brand_dropdown_wrapper">
                    <input type="text" id="edit_brand_search" placeholder="Search Brand..." class="w-full p-2.5 bg-gray-700 text-white border border-gray-600 rounded" autocomplete="off">
                    <div id="edit_brand_list" class="absolute z-10 w-full bg-gray-700 text-white border border-gray-600 rounded mt-1 max-h-40 overflow-y-auto hidden"></div>
                    <input type="hidden" name="brand_id" id="edit_brand_id">
                </div>
            </div>

            <div>
                <label for="edit_price" class="block text-sm font-medium text-white">
                    <!-- Price -->
                    Harga
                </label>
                <input type="text" name="price" id="edit_price" class="w-full mt-1 p-2 bg-gray-700 text-white border-gray-600 rounded" required>
            </div>

            <div>
                <label for="edit_code" class="block text-sm font-medium text-white">
                    <!-- Code -->
                    Kode
                </label>
                <input type="text" name="code" id="edit_code" class="w-full mt-1 p-2 bg-gray-700 text-white border-gray-600 rounded" required>
            </div>

            <div class="mb-5">
                <label for="edit_unit" class="block mb-2 text-sm font-medium text-white">
                    <!-- Product Unit -->
                    Satuan Produk
                </label>
                <select id="edit_unit" name="unit" class="w-full p-2.5 text-white bg-gray-700 border-gray-600 rounded" required>
                    <option value="pcs">pcs</option>
                    <option value="set">set</option>
                </select>
            </div>

            <div>
                <label for="edit_description" class="block text-sm font-medium text-white">
                    <!-- Description -->
                    Deskripsi
                </label>
                <textarea name="description" id="edit_description" class="w-full mt-1 p-2 bg-gray-700 text-white border-gray-600 rounded"></textarea>
            </div>

            <div class="text-right">
                <button type="submit" class="bg-blue-600 hover:bg-blue-500 text-white px-4 py-2 rounded">
                    <!-- Save -->
                    Simpan Perubahan
                </button>
                <button type="button" onclick="closeEditModal()" class="bg-gray-600 hover:bg-gray-500 text-white px-4 py-2 rounded">
                    <!-- Cancel -->
                    Batal
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Deactivate Modal -->
<div id="deactivateModal" class="fixed inset-0 hidden bg-gray-800 bg-opacity-75 flex items-center justify-center z-50">
    <div class="bg-white dark:bg-gray-800 rounded-lg shadow-lg p-6 w-1/3">
        <h2 class="text-lg font-bold text-gray-900 dark:text-white mb-4">
            <!-- Confirm Deactivate -->
            Konfirmasi Nonaktif
        </h2>
        <p class="text-sm text-gray-600 dark:text-gray-400 mb-6" id="deactivateMessage"></p>
        <form id="deactivateForm" method="POST">
            @csrf
            @method('PATCH')
            <div class="flex justify-end gap-4">
                <button type="button" onclick="closeDeactivateModal()" class="bg-gray-500 text-white px-4 py-2 rounded-lg hover:bg-gray-600">
                    <!-- Cancel -->
                    Batal
                </button>
                <button type="submit" class="bg-red-500 text-white px-4 py-2 rounded-lg hover:bg-red-600">
                    <!-- Yes -->
                    Ya
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Activate Modal -->
<div id="activateModal" class="fixed inset-0 hidden bg-gray-800 bg-opacity-75 flex items-center justify-center z-50">
    <div class="bg-white dark:bg-gray-800 rounded-lg shadow-lg p-6 w-1/3">
        <h2 class="text-lg font-bold text-gray-900 dark:text-white mb-4">
            <!-- Confirm Activate -->
            Konfrimasi Pengaktifan
        </h2>
        <p class="text-sm text-gray-600 dark:text-gray-400 mb-6" id="activateMessage"></p>
        <form id="activateForm" method="POST">
            @csrf
            @method('PATCH')
            <div class="flex justify-end gap-4">
                <button type="button" 
                        onclick="closeActivateModal()" 
                        class="bg-gray-500 text-white px-4 py-2 rounded-lg hover:bg-gray-600">
                    <!-- Cancel -->
                    Batal
                </button>
                <button type="submit" 
                        class="bg-red-500 text-white px-4 py-2 rounded-lg hover:bg-red-600">
                    <!-- Yes -->
                    Ya
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Delete Modal -->
<div id="deleteModal" class="fixed inset-0 hidden bg-gray-800 bg-opacity-75 flex items-center justify-center z-50">
    <div class="bg-white dark:bg-gray-800 rounded-lg shadow-lg p-6 w-1/3">
        <h2 class="text-lg font-bold text-gray-900 dark:text-white mb-4">
            <!-- Confirm Delete -->
            Konfirmasi Hapus
        </h2>
        <p class="text-sm text-gray-600 dark:text-gray-400 mb-6" id="deleteMessage"></p>
        <form id="deleteForm" method="POST">
            @csrf
            @method('DELETE')
            <div class="flex justify-end gap-4">
                <button type="button" onclick="closeDeleteModal()" class="bg-gray-500 text-white px-4 py-2 rounded-lg hover:bg-gray-600">
                    <!-- Cancel -->
                    Batal
                </button>
                <button type="submit" class="bg-red-500 text-white px-4 py-2 rounded-lg hover:bg-red-600">
                    <!-- Yes -->
                    Ya
                </button>
            </div>
        </form>
    </div>
</div>

<script>
    let allCategories = [];
    let allBrands = [];

    function openAddModal() {
        fetch(`/product/add`)
            .then(response => response.json())
            .then(data => {
                allCategories = data.categories;
                allBrands = data.brands;

                setupSearchableDropdown(
                    'category_search',
                    'category_list',
                    'category_id',
                    allCategories,
                    0
                );

                setupSearchableDropdown(
                    'brand_search',
                    'brand_list',
                    'brand_id',
                    allBrands,
                    0
                );

                document.getElementById('addForm').action = `/product`;
                document.getElementById('addModal').classList.remove('hidden');
            })
            .catch(error => {
                console.error('Error:', error);
                alert(`Error: ${error.message || 'Something went wrong.'}`);
            });
    }

    function closeAddModal() {
        document.getElementById('addModal').classList.add('hidden');
    }

    function openEditModal(productId) {
        fetch(`/product/${productId}/edit`)
            .then(response => response.json())
            .then(data => {
                const product = data.product;
                allCategories = data.categories;
                allBrands = data.brands;

                document.getElementById('edit_name').value = product.name;
                document.getElementById('edit_price').value = product.price;
                document.getElementById('edit_code').value = product.code;
                document.getElementById('edit_unit').value = product.unit;
                document.getElementById('edit_description').value = product.description;

                setupSearchableDropdown(
                    'edit_category_search',
                    'edit_category_list',
                    'edit_category_id',
                    allCategories,
                    product.category_id
                );

                setupSearchableDropdown(
                    'edit_brand_search',
                    'edit_brand_list',
                    'edit_brand_id',
                    allBrands,
                    product.brand_id
                );

                document.getElementById('editForm').action = `/product/${product.id}`;
                document.getElementById('editModal').classList.remove('hidden');
            })
            .catch(error => {
                console.error('Error:', error);
                alert(`Error: ${error.message || 'Something went wrong.'}`);
            });
    }

    function closeEditModal() {
        document.getElementById('editModal').classList.add('hidden');
    }

    function openDeactivateModal(id, name) {
        const deactivateForm = document.getElementById('deactivateForm');
        deactivateForm.action = `/product/${id}/deactivate`;
        const deactivateMessage = document.getElementById('deactivateMessage');
        // deactivateMessage.textContent = `Are you sure you want to deactivate the product "${name}"?`;
        deactivateMessage.textContent = `Apakah anda yakin ingin menonaktifkan produk "${name}"?`;
        const deactivateModal = document.getElementById('deactivateModal');
        deactivateModal.classList.remove('hidden');
    }

    function closeDeactivateModal() {
        const deactivateModal = document.getElementById('deactivateModal');
        deactivateModal.classList.add('hidden');
    }
    
    function openActivateModal(id, name) {
        const activateForm = document.getElementById('activateForm');
        activateForm.action = `/product/${id}/activate`;
        const activateMessage = document.getElementById('activateMessage');
        // activateMessage.textContent = `Are you sure you want to activate the product "${name}"?`;
        activateMessage.textContent = `Apakah anda yakin ingin mengaktifkan produk "${name}"?`;
        const activateModal = document.getElementById('activateModal');
        activateModal.classList.remove('hidden');
    }

    function closeActivateModal() {
        const activateModal = document.getElementById('activateModal');
        activateModal.classList.add('hidden');
    }

    function openDeleteModal(id, name) {
        document.getElementById('deleteForm').action = `/product/${id}`;
        // document.getElementById('deleteMessage').textContent = `Are you sure you want to delete the product "${name}"?`;
        document.getElementById('deleteMessage').textContent = `Apakah anda yakin ingin menghapus produk "${name}"?`;
        document.getElementById('deleteModal').classList.remove('hidden');
    }

    function closeDeleteModal() {
        document.getElementById('deleteModal').classList.add('hidden');
    }

    function setupSearchableDropdown(inputId, listId, hiddenId, dataList, selectedId) {
        const input = document.getElementById(inputId);
        const list = document.getElementById(listId);
        const hidden = document.getElementById(hiddenId);

        input.value = '';
        list.innerHTML = '';
        hidden.value = '';

        // Pre-fill value
        const selectedItem = dataList.find(item => item.id === selectedId);
        if (selectedItem) {
            input.value = selectedItem.name;
            hidden.value = selectedItem.id;
        }

        input.addEventListener('input', () => {
            const keyword = input.value.toLowerCase();
            const filtered = dataList.filter(item => item.name.toLowerCase().includes(keyword));

            list.innerHTML = '';
            filtered.forEach(item => {
                const div = document.createElement('div');
                div.className = 'px-3 py-1 hover:bg-gray-600 cursor-pointer';
                div.textContent = item.name;
                div.dataset.id = item.id;
                div.addEventListener('click', () => {
                    input.value = item.name;
                    hidden.value = item.id;
                    list.classList.add('hidden');
                });
                list.appendChild(div);
            });

            list.classList.remove('hidden');
        });

        input.addEventListener('focus', () => {
            input.dispatchEvent(new Event('input'));
        });
    }

    document.addEventListener('click', (e) => {
        if (!document.getElementById('edit_category_dropdown_wrapper').contains(e.target)) {
            document.getElementById('edit_category_list').classList.add('hidden');
        }
        if (!document.getElementById('edit_brand_dropdown_wrapper').contains(e.target)) {
            document.getElementById('edit_brand_list').classList.add('hidden');
        }
        if (!document.getElementById('category_dropdown_wrapper').contains(e.target)) {
            document.getElementById('category_list').classList.add('hidden');
        }
        if (!document.getElementById('brand_dropdown_wrapper').contains(e.target)) {
            document.getElementById('brand_list').classList.add('hidden');
        }
    });
</script>
