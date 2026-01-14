<!-- Add Modal -->
<div id="addModal" class="fixed inset-0 hidden bg-gray-800 bg-opacity-75 flex items-center justify-center z-50">
    <div class="bg-white dark:bg-gray-800 rounded-lg shadow-lg p-6 w-1/3">
        <!-- <h2 class="text-lg font-bold text-gray-900 dark:text-white mb-4">Add Brand</h2> -->
        <h2 class="text-lg font-bold text-gray-900 dark:text-white mb-4">Tambah Merek</h2>
        <form id="addForm" method="POST">
            @csrf
            @method('POST')

            <div class="mb-4">
                <!-- <label for="addBrandName" class="block mb-1 text-sm font-medium text-gray-900 dark:text-white">Brand Name</label> -->
                <label for="addBrandName" class="block mb-1 text-sm font-medium text-gray-900 dark:text-white">Nama Merek</label>
                <input 
                    type="text" 
                    name="name" 
                    id="addBrandName" 
                    class="w-full px-3 py-2 border rounded-lg bg-gray-100 dark:bg-gray-700 text-black dark:text-white" 
                    required>
            </div>

            <div class="mb-4">
                <!-- <label for="addBrandDescription" class="block mb-1 text-sm font-medium text-gray-900 dark:text-white">Description</label> -->
                <label for="addBrandDescription" class="block mb-1 text-sm font-medium text-gray-900 dark:text-white">Deskripsi</label>
                <textarea 
                    name="description" 
                    id="addBrandDescription" 
                    class="w-full px-3 py-2 border rounded-lg bg-gray-100 dark:bg-gray-700 text-black dark:text-white"
                    rows="3"></textarea>
            </div>

            <div class="flex justify-end gap-4">
                <button 
                    type="button" 
                    onclick="closeAddModal()" 
                    class="bg-gray-500 text-white px-4 py-2 rounded-lg hover:bg-gray-600">
                    <!-- Cancel -->
                    Batal
                </button>
                <button 
                    type="submit" 
                    class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-green-700">
                    <!-- Save -->
                    Simpan
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Edit Modal -->
<div id="editModal" class="fixed inset-0 hidden bg-gray-800 bg-opacity-75 flex items-center justify-center z-50">
    <div class="bg-white dark:bg-gray-800 rounded-lg shadow-lg p-6 w-1/3">
        <!-- <h2 class="text-lg font-bold text-gray-900 dark:text-white mb-4">Edit Brand</h2> -->
        <h2 class="text-lg font-bold text-gray-900 dark:text-white mb-4">Sunting Merek</h2>
        <form id="editForm" method="POST">
            @csrf
            @method('PUT')

            <input type="hidden" name="id" id="editBrandId">

            <div class="mb-4">
                <!-- <label for="editBrandName" class="block mb-1 text-sm font-medium text-gray-900 dark:text-white">Brand Name</label> -->
                <label for="editBrandName" class="block mb-1 text-sm font-medium text-gray-900 dark:text-white">Nama Merek</label>
                <input 
                    type="text" 
                    name="name" 
                    id="editBrandName" 
                    class="w-full px-3 py-2 border rounded-lg bg-gray-100 dark:bg-gray-700 text-black dark:text-white" 
                    required>
            </div>

            <div class="mb-4">
                <!-- <label for="editBrandDescription" class="block mb-1 text-sm font-medium text-gray-900 dark:text-white">Description</label> -->
                <label for="editBrandDescription" class="block mb-1 text-sm font-medium text-gray-900 dark:text-white">Deskripsi</label>
                <textarea 
                    name="description" 
                    id="editBrandDescription" 
                    class="w-full px-3 py-2 border rounded-lg bg-gray-100 dark:bg-gray-700 text-black dark:text-white"
                    rows="3"></textarea>
            </div>

            <div class="flex justify-end gap-4">
                <button 
                    type="button" 
                    onclick="closeEditModal()" 
                    class="bg-gray-500 text-white px-4 py-2 rounded-lg hover:bg-gray-600">
                    <!-- Cancel -->
                    Batal
                </button>
                <button 
                    type="submit" 
                    class="bg-green-600 text-white px-4 py-2 rounded-lg hover:bg-green-700">
                    <!-- Save Changes -->
                    Simpan Perubahan
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Deactivate Modal -->
<div id="deactivateModal" class="fixed inset-0 hidden bg-gray-800 bg-opacity-75 flex items-center justify-center z-50">
    <div class="bg-white dark:bg-gray-800 rounded-lg shadow-lg p-6 w-1/3">
        <!-- <h2 class="text-lg font-bold text-gray-900 dark:text-white mb-4">Confirm Deactivate</h2> -->
        <h2 class="text-lg font-bold text-gray-900 dark:text-white mb-4">Konfirmasi Nonaktif</h2>
        <p class="text-sm text-gray-600 dark:text-gray-400 mb-6" id="deactivateMessage"></p>
        <form id="deactivateForm" method="POST">
            @csrf
            @method('PATCH')
            <div class="flex justify-end gap-4">
                <button type="button" 
                        onclick="closeDeactivateModal()" 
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

<!-- Activate Modal -->
<div id="activateModal" class="fixed inset-0 hidden bg-gray-800 bg-opacity-75 flex items-center justify-center z-50">
    <div class="bg-white dark:bg-gray-800 rounded-lg shadow-lg p-6 w-1/3">
        <!-- <h2 class="text-lg font-bold text-gray-900 dark:text-white mb-4">Confirm Activate</h2> -->
        <h2 class="text-lg font-bold text-gray-900 dark:text-white mb-4">Konfrimasi Pengaktifan</h2>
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
        <!-- <h2 class="text-lg font-bold text-gray-900 dark:text-white mb-4">Confirm Delete</h2> -->
        <h2 class="text-lg font-bold text-gray-900 dark:text-white mb-4">Konfirmasi Hapus</h2>
        <p class="text-sm text-gray-600 dark:text-gray-400 mb-6" id="deleteMessage"></p>
        <form id="deleteForm" method="POST">
            @csrf
            @method('DELETE')
            <div class="flex justify-end gap-4">
                <button type="button" 
                        onclick="closeDeleteModal()" 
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

<script>
    function openAddModal() {
        const addForm = document.getElementById('addForm');
        addForm.action = `/brands`;
        document.getElementById('addModal').classList.remove('hidden');
    }

    function closeAddModal() {
        document.getElementById('addModal').classList.add('hidden');
    }
    
    function openEditModal(brandId) {
        fetch(`/brands/${brandId}/edit`)
            .then(response => response.json())
            .then(data => {
                const brands = data.brands;
                document.getElementById('editBrandName').value = brands.name;
                document.getElementById('editBrandDescription').value = brands.description;

                document.getElementById('editForm').action = `/brands/${brands.id}`;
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
        deactivateForm.action = `/brands/${id}/deactivate`;
        const deactivateMessage = document.getElementById('deactivateMessage');
        // deactivateMessage.textContent = `Are you sure you want to deactivate the brand "${name}"?`;
        deactivateMessage.textContent = `Apakah anda yakin ingin menonaktifkan merek "${name}"?`;
        const deactivateModal = document.getElementById('deactivateModal');
        deactivateModal.classList.remove('hidden');
    }

    function closeDeactivateModal() {
        const deactivateModal = document.getElementById('deactivateModal');
        deactivateModal.classList.add('hidden');
    }
    
    function openActivateModal(id, name) {
        const activateForm = document.getElementById('activateForm');
        activateForm.action = `/brands/${id}/activate`;
        const activateMessage = document.getElementById('activateMessage');
        // activateMessage.textContent = `Are you sure you want to activate the brand "${name}"?`;
        activateMessage.textContent = `Apakah anda yakin ingin mengaktifkan merek "${name}"?`;
        const activateModal = document.getElementById('activateModal');
        activateModal.classList.remove('hidden');
    }

    function closeActivateModal() {
        const activateModal = document.getElementById('activateModal');
        activateModal.classList.add('hidden');
    }
    
    function openDeleteModal(id, name) {
        const deleteForm = document.getElementById('deleteForm');
        deleteForm.action = `/brands/${id}`;
        const deleteMessage = document.getElementById('deleteMessage');
        // deleteMessage.textContent = `Are you sure you want to delete the brand "${name}"?`;
        deleteMessage.textContent = `Apakah anda yakin ingin menghapus merek "${name}"?`;
        const deleteModal = document.getElementById('deleteModal');
        deleteModal.classList.remove('hidden');
    }

    function closeDeleteModal() {
        const deleteModal = document.getElementById('deleteModal');
        deleteModal.classList.add('hidden');
    }
</script>
