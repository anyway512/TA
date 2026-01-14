<!-- Add Modal -->
<div id="addModal" class="fixed inset-0 hidden bg-gray-800 bg-opacity-75 flex items-center justify-center z-50">
    <div class="bg-white dark:bg-gray-800 rounded-lg shadow-lg p-6 w-1/3">
        <!-- <h2 class="text-lg font-bold text-gray-900 dark:text-white mb-4">Add Category</h2> -->
        <h2 class="text-lg font-bold text-gray-900 dark:text-white mb-4">Tambah Kategori</h2>
        <form id="addForm" method="POST">
            @csrf
            @method('POST')

            <div class="mb-4">
                <!-- <label for="addCategoryName" class="block mb-1 text-sm font-medium text-gray-900 dark:text-white">Category Name</label> -->
                <label for="addCategoryName" class="block mb-1 text-sm font-medium text-gray-900 dark:text-white">Nama Kategori</label>
                <input 
                    type="text" 
                    name="name" 
                    id="addCategoryName" 
                    class="w-full px-3 py-2 border rounded-lg bg-gray-100 dark:bg-gray-700 text-black dark:text-white" 
                    required>
            </div>

            <div class="mb-4">
                <!-- <label for="addCategoryDescription" class="block mb-1 text-sm font-medium text-gray-900 dark:text-white">Description</label> -->
                <label for="addCategoryDescription" class="block mb-1 text-sm font-medium text-gray-900 dark:text-white">Deskripsi</label>
                <textarea 
                    name="description" 
                    id="addCategoryDescription" 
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
        <!-- <h2 class="text-lg font-bold text-gray-900 dark:text-white mb-4">Edit Category</h2> -->
        <h2 class="text-lg font-bold text-gray-900 dark:text-white mb-4">Sunting Kategori</h2>
        <form id="editForm" method="POST">
            @csrf
            @method('PUT')

            <div class="mb-4">
                <!-- <label for="editCategoryName" class="block text-sm font-medium text-gray-700 dark:text-white mb-1">Name</label> -->
                <label for="editCategoryName" class="block mb-1 text-sm font-medium text-gray-900 dark:text-white">Nama Kategori</label>
                <input 
                    type="text" 
                    id="editCategoryName" 
                    name="name" 
                    class="w-full px-4 py-2 border rounded-lg bg-gray-700 text-white" 
                    required>
            </div>

            <div class="mb-4">
                <!-- <label for="editCategoryDescription" class="block text-sm font-medium text-gray-700 dark:text-white mb-1">Description</label> -->
                <label for="editCategoryDescription" class="block mb-1 text-sm font-medium text-gray-900 dark:text-white">Deskripsi</label>
                <textarea 
                    id="editCategoryDescription" 
                    name="description" 
                    class="w-full px-4 py-2 border rounded-lg bg-gray-700 text-white" 
                    rows="3"></textarea>
            </div>

            <div class="flex justify-end gap-4">
                <button type="button" onclick="closeEditModal()" class="bg-gray-500 text-white px-4 py-2 rounded-lg hover:bg-gray-600">
                    <!-- Cancel -->
                    Batal
                </button>
                <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700">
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
        <h2 class="text-lg font-bold text-gray-900 dark:text-white mb-4">Konfirmasi nonaktif</h2>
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
        <h2 class="text-lg font-bold text-gray-900 dark:text-white mb-4">Konfrimasi pengaktifan</h2>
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
    function openAddModal() {
        const addForm = document.getElementById('addForm');
        addForm.action = `/category`;
        document.getElementById('addModal').classList.remove('hidden');
    }

    function closeAddModal() {
        document.getElementById('addModal').classList.add('hidden');
    }
    
    function openEditModal(categoryId) {
        fetch(`/category/${categoryId}/edit`)
            .then(response => response.json())
            .then(data => {
                const category = data.category;
            document.getElementById('editCategoryName').value = category.name;
            document.getElementById('editCategoryDescription').value = category.description;

                document.getElementById('editForm').action = `/category/${category.id}`;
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
        deactivateForm.action = `/category/${id}/deactivate`;
        const deactivateMessage = document.getElementById('deactivateMessage');
        // deactivateMessage.textContent = `Are you sure you want to deactivate the category "${name}"?`;
        deactivateMessage.textContent = `Apakah anda yakin ingin menonaktifkan kategori "${name}"?`;
        const deactivateModal = document.getElementById('deactivateModal');
        deactivateModal.classList.remove('hidden');
    }

    function closeDeactivateModal() {
        const deactivateModal = document.getElementById('deactivateModal');
        deactivateModal.classList.add('hidden');
    }

    function openActivateModal(id, name) {
        const activateForm = document.getElementById('activateForm');
        activateForm.action = `/category/${id}/activate`;
        const activateMessage = document.getElementById('activateMessage');
        // activateMessage.textContent = `Are you sure you want to activate the category "${name}"?`;
        activateMessage.textContent = `Apakah anda yakin ingin mengaktifkan kategori "${name}"?`;
        const activateModal = document.getElementById('activateModal');
        activateModal.classList.remove('hidden');
    }

    function closeActivateModal() {
        const activateModal = document.getElementById('activateModal');
        activateModal.classList.add('hidden');
    }

    function openDeleteModal(id, name) {
        const deleteForm = document.getElementById('deleteForm');
        deleteForm.action = `/category/${id}`;
        // document.getElementById('deleteMessage').textContent = `Are you sure you want to delete the category "${name}"?`;
        document.getElementById('deleteMessage').textContent = `Apakah anda yakin ingin menghapus kategori "${name}"?`;
        document.getElementById('deleteModal').classList.remove('hidden');
    }

    function closeDeleteModal() {
        document.getElementById('deleteModal').classList.add('hidden');
    }
</script>
