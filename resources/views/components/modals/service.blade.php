<!-- Add Modal -->
<div id="addModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 hidden flex justify-center items-center z-50">
    <div class="bg-gray-800 p-6 rounded-lg max-w-lg w-full relative">
        <button onclick="closeAddModal()" class="text-white absolute top-2 right-2 text-2xl">&times;</button>

        <form action="#" method="POST" id="addForm" class="space-y-6">
            @csrf
            @method('POST')

            <div>
                <label for="name" class="block text-sm font-medium text-white">
                    <!-- Service Name -->
                    Nama Jasa
                </label>
                <input type="text" name="name" id="name" class="w-full mt-1 p-2 bg-gray-700 text-white border-gray-600 rounded" required>
            </div>

            <div>
                <label for="price" class="block text-sm font-medium text-white">
                    <!-- Price -->
                    Harga
                </label>
                <input type="text" name="price" id="price" class="w-full mt-1 p-2 bg-gray-700 text-white border-gray-600 rounded" required>
            </div>

            <div>
                <label for="code" class="block text-sm font-medium text-white">
                    <!-- Code -->
                    Kode
                </label>
                <input type="text" name="code" id="code" class="w-full mt-1 p-2 bg-gray-700 text-white border-gray-600 rounded" required>
            </div>

            <div>
                <label for="description" class="block text-sm font-medium text-white">
                    <!-- Description -->
                    Deskripsi
                </label>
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
                    <!-- Service Name -->
                    Nama Jasa
                </label>
                <input type="text" name="name" id="edit_name" class="w-full mt-1 p-2 bg-gray-700 text-white border-gray-600 rounded" required>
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
        addForm.action = `/service`;
        document.getElementById('addModal').classList.remove('hidden');
    }

    function closeAddModal() {
        document.getElementById('addModal').classList.add('hidden');
    }
    
    function openEditModal(serviceId) {
        fetch(`/service/${serviceId}/edit`)
            .then(response => response.json())
            .then(data => {
                const service = data.service;
                document.getElementById('edit_name').value = service.name;
                document.getElementById('edit_price').value = service.price;
                document.getElementById('edit_code').value = service.code;
                document.getElementById('edit_description').value = service.description;

                document.getElementById('editForm').action = `/service/${service.id}`;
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
        deactivateForm.action = `/service/${id}/deactivate`;
        const deactivateMessage = document.getElementById('deactivateMessage');
        // deactivateMessage.textContent = `Are you sure you want to deactivate the service "${name}"?`;
        deactivateMessage.textContent = `Apakah anda yakin ingin menonaktifkan jasa "${name}"?`;
        const deactivateModal = document.getElementById('deactivateModal');
        deactivateModal.classList.remove('hidden');
    }

    function closeDeactivateModal() {
        const deactivateModal = document.getElementById('deactivateModal');
        deactivateModal.classList.add('hidden');
    }

    function openActivateModal(id, name) {
        const activateForm = document.getElementById('activateForm');
        activateForm.action = `/service/${id}/activate`;
        const activateMessage = document.getElementById('activateMessage');
        // activateMessage.textContent = `Are you sure you want to activate the service "${name}"?`;
        activateMessage.textContent = `Apakah anda yakin ingin mengaktifkan jasa "${name}"?`;
        const activateModal = document.getElementById('activateModal');
        activateModal.classList.remove('hidden');
    }

    function closeActivateModal() {
        const activateModal = document.getElementById('activateModal');
        activateModal.classList.add('hidden');
    }

    function openDeleteModal(id, name) {
        const deleteForm = document.getElementById('deleteForm');
        deleteForm.action = `/service/${id}`;
        const deleteMessage = document.getElementById('deleteMessage');
        // deleteMessage.textContent = `Are you sure you want to delete the brand "${name}"?`;
        deleteMessage.textContent = `Apakah anda yakin ingin menghapus jasa "${name}"?`;
        const deleteModal = document.getElementById('deleteModal');
        deleteModal.classList.remove('hidden');
    }

    function closeDeleteModal() {
        const deleteModal = document.getElementById('deleteModal');
        deleteModal.classList.add('hidden');
    }
</script>