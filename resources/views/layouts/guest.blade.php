<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Pesan yUU') }}</title>

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])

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
        <style>
            .bg-accent-gold { background-color: #FFD700; }
            .text-accent-gold { color: #FFD700; }
            .focus\:ring-accent-gold:focus { --tw-ring-color: rgb(255 215 0 / var(--tw-ring-opacity)); }
            body { background: linear-gradient(135deg, #FFD700 0%, #FFF8DC 50%, #FFD700 100%); min-height: 100vh; }
        </style>
    </head>
    <body class="font-sans text-gray-900 antialiased">
        <div class="min-h-screen flex items-center justify-center p-6">
            <div class="w-full max-w-md">
                <div class="text-center mb-6">
                    <a href="/" class="inline-block">
                        <div class="text-3xl font-bold text-accent-gold">Pesan yUU</div>
                        <div class="text-sm text-gray-600 mt-2">Restaurant Management</div>
                    </a>
                </div>

                <div class="bg-white shadow-xl rounded-lg px-6 py-6 border border-gray-200">
                    {{ $slot }}
                </div>
            </div>
        </div>
    </body>
</html>
