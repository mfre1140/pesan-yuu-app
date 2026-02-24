<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Pesan yUU')</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        'primary-krem': '#F5F5DC',
                        'accent-gold': '#FFD700',
                        'success-green': '#28a745',
                        'danger-red': '#dc3545',
                        'info-blue': '#17a2b8',
                    }
                }
            }
        }
    </script>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    <style>
        .bg-accent-gold { background-color: #FFD700; }
        .text-accent-gold { color: #FFD700; }
        .focus\:ring-accent-gold:focus { --tw-ring-color: rgb(255 215 0 / var(--tw-ring-opacity)); }
        @media print {
            aside { display: none !important; }
            main { margin-left: 0 !important; padding: 0 !important; width: 100% !important; }
        }
    </style>
</head>
<body class="bg-primary-krem">
    <div class="min-h-screen">
        <!-- Sidebar -->
        <aside class="fixed top-0 left-0 w-64 bg-white shadow-lg flex flex-col min-h-screen z-10">
            <div class="p-6">
                <h1 class="text-2xl font-bold text-accent-gold">Pesan yUU</h1>
                <p class="text-gray-600">Restaurant Management</p>
            </div>
            <nav class="mt-6 flex-1 overflow-y-auto">
                <ul>
                    <li class="px-6 py-3 {{ request()->routeIs('menu.*') ? 'bg-accent-gold text-white' : 'hover:bg-gray-100' }}">
                        <a href="{{ route('menu.index') }}" class="flex items-center">
                            <i class="bi bi-list-ul mr-3"></i> Menu
                        </a>
                    </li>
            <li class="px-6 py-3 {{ request()->routeIs('pesanan.*') ? 'bg-accent-gold text-white' : 'hover:bg-gray-100' }}">
                        <a href="{{ route('pesanan.index') }}" class="flex items-center">
                            <i class="bi bi-receipt mr-3"></i> Pesanan
                        </a>
                    </li>
                    <li class="px-6 py-3 {{ request()->routeIs('meja.*') ? 'bg-accent-gold text-white' : 'hover:bg-gray-100' }}">
                        <a href="{{ route('meja.index') }}" class="flex items-center">
                            <i class="bi bi-table mr-3"></i> Meja
                        </a>
                    </li>
                    <li class="px-6 py-3 {{ request()->routeIs('bahanbaku.*') ? 'bg-accent-gold text-white' : 'hover:bg-gray-100' }}">
                        <a href="{{ route('bahanbaku.index') }}" class="flex items-center">
                            <i class="bi bi-box-seam mr-3"></i> Bahan Baku
                        </a>
                    </li>
                    <li class="px-6 py-3 {{ request()->routeIs('laporankeuangan.*') ? 'bg-accent-gold text-white' : 'hover:bg-gray-100' }}">
                        <a href="{{ route('laporankeuangan.index') }}" class="flex items-center">
                            <i class="bi bi-graph-up mr-3"></i> Laporan Keuangan
                        </a>
                    </li>
                </ul>
            </nav>
            <div class="mt-auto p-6">
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="w-full bg-danger-red hover:bg-red-600 text-white py-2 rounded">
                        Logout
                    </button>
                </form>
            </div>
        </aside>

        <!-- Main Content -->
        <main class="ml-64 p-6">
            @yield('content')
        </main>
    </div>

    <!-- Scripts -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script>
        // Search functionality
        document.getElementById('searchMenu')?.addEventListener('input', function() {
            const searchTerm = this.value.toLowerCase();
            const rows = document.querySelectorAll('#menuTableBody tr');
            rows.forEach(row => {
                const cells = row.querySelectorAll('td');
                const match = Array.from(cells).some(cell => cell.textContent.toLowerCase().includes(searchTerm));
                row.style.display = match ? '' : 'none';
            });
        });

        // Modal functions
        function openModal(modalId) {
            document.getElementById(modalId).classList.remove('hidden');
        }

        function closeModal(modalId) {
            document.getElementById(modalId).classList.add('hidden');
        }

        // Close modal on outside click
        window.addEventListener('click', function(event) {
            if (event.target.classList.contains('modal-overlay')) {
                closeModal(event.target.id.replace('Modal', ''));
            }
        });
    </script>
</body>
</html>
