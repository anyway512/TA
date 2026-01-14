@extends('assets/layouts')

@section('title', 'System')

@section('content_title', 'System - Add New User')

@section('content')
<div class="bg-gray-800 h-full overflow-auto">
    <form class="mx-16 pt-8 pb-8" action="{{ route('users.store') }}" method="POST" id="userForm">
        @csrf
        <div class="grid">
            <div class="mb-5">
                <label for="name" class="block mb-2 text-sm font-medium text-white">User Name</label>
                <input type="text" id="name" name="name" class="shadow-sm bg-gray-700 border border-gray-600 text-sm rounded-lg block w-full p-2.5 text-white placeholder-gray-400 focus:ring-blue-500 focus:border-blue-500" required />
            </div>
            <div class="mb-5">
                <label for="email" class="block mb-2 text-sm font-medium text-white">User Email</label>
                <input type="text" id="email" name="email" class="shadow-sm bg-gray-700 border border-gray-600 text-sm rounded-lg block w-full p-2.5 text-white placeholder-gray-400 focus:ring-blue-500 focus:border-blue-500" required />
            </div>
            <div class="mb-5">
                <label for="password" class="block mb-2 text-sm font-medium text-white">User Password</label>
                <input type="text" id="password" name="password" class="shadow-sm bg-gray-700 border border-gray-600 text-sm rounded-lg block w-full p-2.5 text-white placeholder-gray-400 focus:ring-blue-500 focus:border-blue-500" />
            </div>
            <div class="mb-5">
                <label for="role" class="block mb-2 text-sm font-medium text-white">Product Unit</label>
                <select id="role" name="role" class="shadow-sm bg-gray-700 border border-gray-600 text-sm rounded-lg block w-full p-2.5 text-white focus:ring-blue-500 focus:border-blue-500" required>
                    <option value="admin">admin</option>
                    <option value="kasir">kasir</option>
                </select>
            </div>
            <div class="flex justify-end">
                <button type="submit" class="text-white bg-blue-700 hover:bg-blue-800 focus:ring-4 focus:outline-none focus:ring-blue-300 font-medium rounded-lg text-lg px-12 py-2 text-center">
                    Save
                </button>
            </div>
        </div>
    </form>

    <!-- Modal -->
    <div id="confirmationModal" class="hidden fixed inset-0 bg-gray-800 bg-opacity-75 flex justify-center items-center z-50">
        <div class="bg-white rounded-lg shadow-lg w-96 p-6">
            <h2 id="modalMessage" class="text-lg font-semibold text-gray-800 mb-4"></h2>
            <h2 class="text-lg font-semibold text-gray-800 mb-4">Do you want to create another User?</h2>
            <div class="flex justify-end space-x-4">
                <button id="stayButton" class="bg-blue-500 hover:bg-blue-600 text-white font-semibold py-2 px-4 rounded">Yes, stay</button>
                <button id="leaveButton" class="bg-gray-500 hover:bg-gray-600 text-white font-semibold py-2 px-4 rounded">No, go to list</button>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    const form = document.getElementById('userForm');
    const modal = document.getElementById('confirmationModal');
    const modalContent = document.getElementById('modalMessage');
    const stayButton = document.getElementById('stayButton');
    const leaveButton = document.getElementById('leaveButton');

    form.addEventListener('submit', async function (e) {
        e.preventDefault();
        const formData = new FormData(form);
        try {
            const response = await fetch(form.action, {
                method: 'POST',
                body: formData,
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                },
            });

            const result = await response.json();

            if (response.ok) {
                modalContent.textContent = result.message;

                form.reset();

                modal.classList.remove('hidden');
            } else {
                modalContent.textContent = result.message;
                modal.classList.remove('hidden');
            }
        } catch (error) {
            console.error('An error occurred:', error);
        }
    });

    stayButton.addEventListener('click', () => {
        modal.classList.add('hidden');
    });

    leaveButton.addEventListener('click', () => {
        window.location.href = '{{ url('/listuser') }}';
    });
</script>
@endsection
