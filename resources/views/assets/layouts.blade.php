<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Simple POS')</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-white-900 antialiased h-screen flex flex-col">

    <!-- Navbar -->
    <nav class="bg-gray-800 shadow w-full">
        <div class="">
            <div class="flex justify-between h-16">
                <div class="flex">
                    <div class="shrink-0 flex items-center pl-12">
                        <a href="{{ url('/') }}" class="text-xl font-bold text-white">
                            Wahana Motor
                        </a>
                    </div>
                </div>

                <div class="flex items-center space-x-4 pr-8">
                    <p id="current-time" class="text-xl text-blue-500 hidden"></p>
                    <p id="greeting" class="text-xl font-bold text-gray-300"></p>
                </div>
            </div>
        </div>
    </nav>

    <!-- Main Layout -->
    <div class="flex-1 flex overflow-hidden">
        <!-- Sidebar -->
        <aside class="w-52 bg-gray-800 h-full overflow-auto">
            <div class="py-4">
                <ul class="space-y-2">
                    @php
                        $isMasterOpen = request()->is('listbrands') || request()->is('listcategory') || request()->is('listproduct') || request()->is('listservice');
                        $isTransactionOpen = request()->is('cashiering') || request()->is('cashiering/*') || request()->is('purchasing') || request()->is('purchasing/*') || request()->is('listcashieringitem') || request()->is('listpurchasingitem');
                        $isReportOpen = request()->is('reportcashiering') || request()->is('reportPurchasing') || request()->is('reportStock');
                    @endphp

                    <li>
                        <button type="button"
                            onclick="toggleDropdown('masterdata-dropdown')"
                            class="flex justify-between items-center w-full p-2 pl-6 text-white hover:bg-gray-700 focus:outline-none">
                            <span>Master Data</span>
                            <svg id="masterdata-arrow"
                                class="w-4 h-4 transition-transform {{ $isMasterOpen ? 'rotate-180' : '' }}"
                                fill="none" stroke="currentColor" viewBox="0 0 24 24"
                                xmlns="http://www.w3.org/2000/svg">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M19 9l-7 7-7-7"></path>
                            </svg>
                        </button>
                        <ul id="masterdata-dropdown" class="ml-4 space-y-1 mt-1 {{ $isMasterOpen ? '' : 'hidden' }}">
                            <li>
                                <a href="{{ url('/listbrands') }}"
                                    class="block p-2 pl-6 text-white hover:bg-gray-600 rounded {{ request()->is('listbrands') ? 'bg-gray-700' : '' }}">
                                    <!-- Brand -->
                                    Merek
                                </a>
                            </li>
                            <li>
                                <a href="{{ url('/listcategory') }}"
                                    class="block p-2 pl-6 text-white hover:bg-gray-600 rounded {{ request()->is('listcategory') ? 'bg-gray-700' : '' }}">
                                    <!-- Category -->
                                    Kategori
                                </a>
                            </li>
                            <li>
                                <a href="{{ url('/listproduct') }}"
                                    class="block p-2 pl-6 text-white hover:bg-gray-600 rounded {{ request()->is('listproduct') ? 'bg-gray-700' : '' }}">
                                    <!-- Product -->
                                    Produk

                                </a>
                            </li>
                            <li>
                                <a href="{{ url('/listservice') }}"
                                    class="block p-2 pl-6 text-white hover:bg-gray-600 rounded {{ request()->is('listservice') ? 'bg-gray-700' : '' }}">
                                    <!-- Service -->
                                    Jasa
                                </a>
                            </li>
                        </ul>
                    </li>

                    <li>
                        <button type="button"
                            onclick="toggleDropdown('cashiering-dropdown')"
                            class="flex justify-between items-center w-full p-2 pl-6 text-white hover:bg-gray-700 focus:outline-none">
                            <!-- <span>Transaction</span> -->
                             <span>Transaksi</span>
                            <svg id="cashiering-arrow"
                                class="w-4 h-4 transition-transform {{ $isTransactionOpen ? 'rotate-180' : '' }}"
                                fill="none" stroke="currentColor" viewBox="0 0 24 24"
                                xmlns="http://www.w3.org/2000/svg">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M19 9l-7 7-7-7"></path>
                            </svg>
                        </button>
                        <ul id="cashiering-dropdown" class="ml-4 space-y-1 mt-1 {{ $isTransactionOpen ? '' : 'hidden' }}">
                            <li>
                                <a href="{{ url('/cashiering') }}"
                                    class="block p-2 pl-6 text-white hover:bg-gray-600 rounded {{ request()->is('cashiering') ? 'bg-gray-700' : '' }}">
                                    <!-- Cashiering -->
                                    Penjualan
                                </a>
                            </li>
                            <li>
                                <a href="{{ url('/purchasing') }}"
                                    class="block p-2 pl-6 text-white hover:bg-gray-600 rounded {{ request()->is('purchasing') ? 'bg-gray-700' : '' }}">
                                    <!-- Purchasing -->
                                    Pembelian
                                </a>
                            </li>
                        </ul>
                    </li>

                    <li>
                        <button type="button"
                            onclick="toggleDropdown('report-dropdown')"
                            class="flex justify-between items-center w-full p-2 pl-6 text-white hover:bg-gray-700 focus:outline-none">
                            <!-- <span>Report</span> -->
                             <span>Report</span>
                            <svg id="report-arrow"
                                class="w-4 h-4 transition-transform {{ $isReportOpen ? 'rotate-180' : '' }}"
                                fill="none" stroke="currentColor" viewBox="0 0 24 24"
                                xmlns="http://www.w3.org/2000/svg">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M19 9l-7 7-7-7"></path>
                            </svg>
                        </button>
                        <ul id="report-dropdown" class="ml-4 space-y-1 mt-1 {{ $isReportOpen ? '' : 'hidden' }}">
                            <li>
                                <a href="{{ url('/reportcashiering') }}"
                                    class="block p-2 pl-6 text-white hover:bg-gray-600 rounded {{ request()->is('cashiering') ? 'bg-gray-700' : '' }}">
                                    <!-- Cashiering -->
                                    Report Penjualan
                                </a>
                            </li>
                            <li>
                                <a href="{{ url('/reportPurchasing') }}"
                                    class="block p-2 pl-6 text-white hover:bg-gray-600 rounded {{ request()->is('purchasing') ? 'bg-gray-700' : '' }}">
                                    <!-- Purchasing -->
                                    Report Pembelian
                                </a>
                            </li>
                            <li>
                                <a href="{{ url('/reportStock') }}"
                                    class="block p-2 pl-6 text-white hover:bg-gray-600 rounded {{ request()->is('purchasing') ? 'bg-gray-700' : '' }}">
                                    <!-- Purchasing -->
                                    Report Stok
                                </a>
                            </li>
                        </ul>
                    </li>

                    <!-- <li>
                        <a href="{{ url('/report') }}"
                            class="flex items-center p-2 pl-6 text-white hover:bg-gray-700 {{ request()->is('report') ? 'bg-gray-700' : '' }}">
                            <span>Report</span>
                        </a>
                    </li> -->
                    <!-- <li>
                        <a href="{{ url('/system') }}"
                            class="flex items-center p-2 pl-6 text-white hover:bg-gray-700 {{ request()->is('system') ? 'bg-gray-700' : '' }}">
                            <span>System</span>
                        </a>
                    </li> -->
                </ul>
            </div>
        </aside>

        <!-- Main Content -->
        <main class="flex-1 p-6 bg-gray-400">
            <div class="text-2xl mb-7">
                @yield('content_title', 'Isi content Title')
            </div>
            <div class="w-full h-[85%]">
                @yield('content')
            </div>
        </main>
    </div>

    <!-- Footer -->
    <footer class="bg-gray-800 text-center text-gray-300 p-4">
        <p>&copy; {{ date('Y') }} My Laravel App. All rights reserved.</p>
    </footer>

    <!-- Flash Notification -->
    <div id="flashNotification"
         class="fixed bottom-5 right-5 hidden bg-green-500 text-white text-sm font-medium py-2 px-4 rounded-lg shadow-lg transition-transform transform scale-0"
         role="alert">
        <span id="flashMessage"></span>
    </div>

    @yield('scripts')

    <script>
        function showFlashMessage(message, type = 'success') {
            const flashNotification = document.getElementById('flashNotification');
            const flashMessage = document.getElementById('flashMessage');
            flashMessage.textContent = message;
            flashNotification.className = `fixed bottom-5 right-5 bg-${type === 'success' ? 'green' : 'red'}-500 text-white text-sm font-medium py-2 px-4 rounded-lg shadow-lg transition-transform transform scale-0`;
            flashNotification.classList.remove('hidden', 'scale-0');
            setTimeout(() => {
                flashNotification.classList.add('scale-0');
                setTimeout(() => flashNotification.classList.add('hidden'), 300);
            }, 3000);
        }

        @if (session('message'))
        document.addEventListener('DOMContentLoaded', () => {
            showFlashMessage("{{ session('message') }}", "{{ session('type', 'success') }}");
        });
        @endif

        function updateTime() {
            const now = new Date();
            const hours = now.getHours().toString().padStart(2, '0');
            const minutes = now.getMinutes().toString().padStart(2, '0');
            const seconds = now.getSeconds().toString().padStart(2, '0');
            const timeString = `${hours}:${minutes}:${seconds}`;
            document.getElementById('current-time').textContent = timeString;

            const greetingElement = document.getElementById('greeting');
            if (hours >= 5 && hours < 12) greetingElement.textContent = "Selamat Pagi";
            else if (hours >= 12 && hours < 17) greetingElement.textContent = "Selamat Siang";
            else if (hours >= 17 && hours < 21) greetingElement.textContent = "Selamat Sore";
            else greetingElement.textContent = "Selamat Malam";
        }

        setInterval(updateTime, 1000);
        updateTime();

        function toggleDropdown(id) {
            const dropdowns = ['masterdata-dropdown', 'cashiering-dropdown', 'report-dropdown'];
            const arrows = ['masterdata-arrow', 'cashiering-arrow', 'report-arrow'];

            dropdowns.forEach((dropdownId, index) => {
                const dropdown = document.getElementById(dropdownId);
                const arrow = document.getElementById(arrows[index]);

                if (dropdownId === id) {
                    dropdown.classList.toggle("hidden");
                    arrow.classList.toggle("rotate-180");
                } else {
                    dropdown.classList.add("hidden");
                    arrow.classList.remove("rotate-180");
                }
            });
        }
    </script>
</body>
</html>
