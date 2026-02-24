<x-guest-layout>
    <h2 class="text-2xl font-bold text-center mb-6 text-accent-gold">Daftar Akun Baru</h2>

    <form method="POST" action="{{ route('register') }}">
        @csrf

        <!-- Name -->
        <div>
            <label for="name" class="block text-sm font-medium text-gray-700 mb-2">Nama</label>
            <div class="relative">
                <input id="name" class="block mt-1 w-full focus:border-accent-gold focus:ring-accent-gold pl-10 pr-4 py-2 border border-gray-300 rounded-md" type="text" name="name" :value="old('name')" required autofocus autocomplete="name" />
                <i class="bi bi-person absolute left-3 top-1/2 transform -translate-y-1/2 text-gray-400"></i>
            </div>
            <x-input-error :messages="$errors->get('name')" class="mt-2" />
        </div>

        <!-- Email Address -->
        <div class="mt-4">
            <label for="email" class="block text-sm font-medium text-gray-700 mb-2">Email</label>
            <div class="relative">
                <input id="email" class="block mt-1 w-full focus:border-accent-gold focus:ring-accent-gold pl-10 pr-4 py-2 border border-gray-300 rounded-md" type="email" name="email" :value="old('email')" required autocomplete="username" />
                <i class="bi bi-envelope absolute left-3 top-1/2 transform -translate-y-1/2 text-gray-400"></i>
            </div>
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <!-- Password -->
        <div class="mt-4">
            <label for="password" class="block text-sm font-medium text-gray-700 mb-2">Password</label>
            <div class="relative">
                <input id="password" class="block mt-1 w-full focus:border-accent-gold focus:ring-accent-gold pl-10 pr-10 py-2 border border-gray-300 rounded-md" type="password" name="password" required autocomplete="new-password" />
                <i class="bi bi-lock absolute left-3 top-1/2 transform -translate-y-1/2 text-gray-400"></i>
                <button type="button" onclick="togglePassword()" class="absolute right-3 top-1/2 transform -translate-y-1/2 text-gray-400 hover:text-gray-600">
                    <i id="eye-icon" class="bi bi-eye"></i>
                </button>
            </div>
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <!-- Confirm Password -->
        <div class="mt-4">
            <label for="password_confirmation" class="block text-sm font-medium text-gray-700 mb-2">Konfirmasi Password</label>
            <div class="relative">
                <input id="password_confirmation" class="block mt-1 w-full focus:border-accent-gold focus:ring-accent-gold pl-10 pr-10 py-2 border border-gray-300 rounded-md" type="password" name="password_confirmation" required autocomplete="new-password" />
                <i class="bi bi-lock absolute left-3 top-1/2 transform -translate-y-1/2 text-gray-400"></i>
                <button type="button" onclick="toggleConfirmPassword()" class="absolute right-3 top-1/2 transform -translate-y-1/2 text-gray-400 hover:text-gray-600">
                    <i id="confirm-eye-icon" class="bi bi-eye"></i>
                </button>
            </div>
            <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
        </div>

        <div class="flex items-center justify-between mt-6">
            <a class="underline text-sm text-gray-600 hover:text-gray-900 rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-accent-gold" href="{{ route('login') }}">
                {{ __('Already registered?') }}
            </a>

            <button type="submit" class="w-full bg-accent-gold hover:bg-yellow-600 text-white font-bold py-2 px-4 rounded focus:ring-2 focus:ring-accent-gold">
                Daftar
            </button>
        </div>
    </form>

    <script>
    function togglePassword() {
        const input = document.getElementById('password');
        const icon = document.getElementById('eye-icon');
        if (input.type === 'password') {
            input.type = 'text';
            icon.className = 'bi bi-eye-slash';
        } else {
            input.type = 'password';
            icon.className = 'bi bi-eye';
        }
    }
    function toggleConfirmPassword() {
        const input = document.getElementById('password_confirmation');
        const icon = document.getElementById('confirm-eye-icon');
        if (input.type === 'password') {
            input.type = 'text';
            icon.className = 'bi bi-eye-slash';
        } else {
            input.type = 'password';
            icon.className = 'bi bi-eye';
        }
    }
    </script>
</x-guest-layout>
