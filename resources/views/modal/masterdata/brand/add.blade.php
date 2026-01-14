<!-- resources/views/components/modal.blade.php -->
<div id="brandModal" class="hidden fixed inset-0 z-50 flex items-center justify-center bg-gray-900 bg-opacity-50">
    <div class="bg-white rounded-lg shadow-lg dark:bg-gray-800 p-6 w-1/3">
        <h2 class="text-xl font-bold mb-4 text-gray-900 dark:text-white">Add New Brand</h2>
        <form>
            <div class="mb-4">
                <label for="brandName" class="block text-gray-700 dark:text-gray-300">Brand Name:</label>
                <input type="text" id="brandName" name="brandName" class="w-full border border-gray-300 rounded-lg p-2 dark:bg-gray-700 dark:border-gray-600 dark:text-white" placeholder="Enter brand name">
            </div>
            <div class="flex justify-end">
                <button type="button" onclick="closeModal('brandModal')" class="px-4 py-2 bg-gray-500 text-white rounded-lg mr-2">Cancel</button>
                <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded-lg">Save</button>
            </div>
        </form>
    </div>
</div>