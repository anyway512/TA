@extends('assets/layouts')

@section('title', 'System')

@section('content_title', 'System - List User')

@section('content')
<div class="bg-gray-800 h-full overflow-auto p-4">
    <!-- Filter Options -->
    <div class="flex justify-between items-center mb-4">
        <form method="GET" class="flex items-center gap-4" id="searchForm">
            <!-- Search Bar -->
            <input 
                type="text" 
                name="search" 
                value="{{ request('search') }}" 
                placeholder="Search..." 
                class="px-4 py-2 border border-gray-300 rounded-lg bg-gray-700 text-white"
                oninput="submitForm()"
            />

            <!-- Items Per Page Dropdown -->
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

        <!-- New Button -->
        <a href="{{ url('/adduser') }}" 
        class="ml-auto bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700">
            Add New User
        </a>
    </div>

    <!-- Table -->
    <table class="w-full text-sm text-left rtl:text-right text-gray-400">
        <thead class="text-xs uppercase bg-gray-700 text-gray-400">
            <tr>
                <th scope="col" class="px-6 py-3" style="width: 20px;">No</th>
                <th scope="col" class="px-6 py-3">Name</th>
                <th scope="col" class="px-6 py-3">Email</th>
                <th scope="col" class="px-6 py-3">Role</th>
                <th scope="col" class="px-6 py-3">Status</th>
                <th scope="col" class="px-6 py-3 text-center">Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($users as $index => $user)
                <tr class="border-b bg-gray-800 border-gray-700">
                    <td class="px-3 py-4 font-medium whitespace-nowrap text-white">
                        {{ $users->firstItem() + $index }}
                    </td>
                    <th scope="row" class="px-6 py-4 font-medium whitespace-nowrap text-white">
                        {{ $user->name }}
                    </th>
                    <td class="px-6 py-4">
                        {{ $user->email}}
                    </td>
                    <td class="px-6 py-4">
                        {{ $user->role}}
                    </td>
                    <td class="px-6 py-4">
                        {{ $user->data_status == '1' ? 'Active' : 'Inactive' }}
                    </td>
                    <td class="px-6 py-4 text-center">
                        <a href="{{ url('/user/' . $user->id . '/edit') }}" class="hover:underline text-blue-400">Edit</a>
                        <button 
                            class="hover:underline text-red-400" 
                            onclick="openDeleteModal({{ $user->id }}, '{{ $user->name }}')">
                            Delete
                        </button>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <!-- Pagination Links -->
    <div class="mt-4">
        {{ $users->appends(request()->query())->links('pagination::tailwind') }}
    </div>
</div>

<!-- Delete Modal -->
<div id="deleteModal" class="fixed inset-0 hidden bg-gray-800 bg-opacity-75 flex items-center justify-center z-50">
    <div class="bg-white dark:bg-gray-800 rounded-lg shadow-lg p-6 w-1/3">
        <h2 class="text-lg font-bold text-gray-900 dark:text-white mb-4">Confirm Delete</h2>
        <p class="text-sm text-gray-600 dark:text-gray-400 mb-6" id="deleteMessage">
            Are you sure you want to delete this User?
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
    function submitForm() {
        document.getElementById('searchForm').submit();
    }

    function openDeleteModal(id, name) {
        const deleteForm = document.getElementById('deleteForm');
        deleteForm.action = `/user/${id}`;
        const deleteMessage = document.getElementById('deleteMessage');
        deleteMessage.textContent = `Are you sure you want to delete the brand "${name}"?`;
        const deleteModal = document.getElementById('deleteModal');
        deleteModal.classList.remove('hidden');
    }

    function closeDeleteModal() {
        const deleteModal = document.getElementById('deleteModal');
        deleteModal.classList.add('hidden');
    }
</script>
@endsection
