<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tailwind Modal</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-100 flex items-center justify-center h-screen">
    <!-- Button to Open Modal -->
    <button id="openModal" class="bg-blue-500 text-white px-4 py-2 rounded">
        Open Modal
    </button>

    <!-- Modal -->
    <div id="modal" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center hidden">
        <div class="bg-white rounded-lg shadow-lg w-96">
            <div class="p-4 border-b">
                <h2 class="text-xl font-semibold">Modal Title</h2>
                <button id="closeModal" class="text-gray-500 hover:text-gray-700 float-right">&times;</button>
            </div>
            <div class="p-4">
                <p>This is the modal content. You can add any HTML content here.</p>
            </div>
            <div class="p-4 border-t flex justify-end">
                <button id="closeModalFooter" class="bg-gray-500 text-white px-4 py-2 rounded mr-2">Close</button>
                <button class="bg-blue-500 text-white px-4 py-2 rounded">Save</button>
            </div>
        </div>
    </div>
</body>
<script>
    // JavaScript for Modal Functionality
    document.getElementById('openModal').addEventListener('click', () => {
        document.getElementById('modal').classList.remove('hidden');
    });

    document.querySelectorAll('#closeModal, #closeModalFooter').forEach(button => {
        button.addEventListener('click', () => {
            document.getElementById('modal').classList.add('hidden');
        });
    });
</script>
</html>
