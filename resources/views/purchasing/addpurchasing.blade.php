@extends('assets/layouts')

@section('title', 'Purchasing')

@section('content_title', 'Purchasing - Add New Purchasing')

@section('content')
<div class="bg-gray-800 h-full overflow-auto">
    <form class="mx-16 pt-8 pb-8" action="{{ route('purchasing.store') }}" method="POST" id="purchasingForm">
        @csrf
        <div class="grid">
            <div class="mb-5">
                <label for="no" class="block mb-2 text-sm font-medium text-white">No</label>
                <input type="text" id="no" name="no" class="shadow-sm bg-gray-700 border border-gray-600 text-sm rounded-lg block w-full p-2.5 text-white placeholder-gray-400 focus:ring-blue-500 focus:border-blue-500" required readonly />
            </div>
            <div class="mb-5">
                <label for="date" class="block mb-2 text-sm font-medium text-white">Tanggal Transaksi</label>
                <input type="date" id="date" name="date" class="shadow-sm bg-gray-700 border border-gray-600 text-sm rounded-lg block w-full p-2.5 text-white placeholder-gray-400 focus:ring-blue-500 focus:border-blue-500" required />
            </div>
            <div class="mb-5">
                <label for="user_id" class="block mb-2 text-sm font-medium text-white">User</label>
                <select id="user_id" name="user_id" class="shadow-sm bg-gray-700 border border-gray-600 text-sm rounded-lg block w-full p-2.5 text-white focus:ring-blue-500 focus:border-blue-500" required>
                    <option value="">Select User</option>
                    @foreach($users as $user)
                        <option value="{{ $user->id }}">{{ $user->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="flex justify-end">
                <button type="submit" class="text-white bg-blue-700 hover:bg-blue-800 focus:ring-4 focus:outline-none focus:ring-blue-300 font-medium rounded-lg text-lg px-12 py-2 text-center">
                    Save
                </button>
            </div>
        </div>
    </form>
</div>
@endsection

@section('scripts')
<script>
    // Function to generate the "No" field value
    function generateNoValue() {
        const months = ["Jan", "Feb", "Mar", "Apr", "May", "Jun", "Jul", "Aug", "Sep", "Oct", "Nov", "Dec"];
        const now = new Date();
        const month = months[now.getMonth()]; // Get the current month (e.g., Jan, Feb)
        const day = String(now.getDate()).padStart(2, '0'); // Get the current day, ensure it's two digits
        const timestamp = now.getTime(); // Get current timestamp in milliseconds

        return `${month}-${day}${timestamp}`;
    }

    // Set the "No" field value when the page loads
    window.onload = function() {
        document.getElementById('no').value = generateNoValue();
    };
</script>
@endsection
