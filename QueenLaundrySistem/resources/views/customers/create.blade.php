<x-app-layout>
    <div class="mb-6">
        <h2 class="text-2xl font-bold text-gray-800">Tambah Pelanggan</h2>
        <p class="text-sm text-gray-500 mt-1">Isi form berikut untuk menambah pelanggan baru</p>
    </div>

    <div class="bg-white rounded-xl shadow p-6 w-full">
        <form action="{{ route('customers.store') }}" method="POST" x-data="{ loading: false }"
            @submit="loading = true">
            @csrf

            {{-- Nama --}}
            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 mb-1">Nama Lengkap</label>
                <input type="text" name="name" value="{{ old('name') }}" placeholder="Contoh: Budi Santoso"
                    class="w-full border rounded-lg px-4 py-2 text-sm focus:outline-none focus:ring-2
                        {{ $errors->has('name') ? 'border-red-400 focus:ring-red-300 bg-red-50' : 'border-gray-300 focus:ring-blue-400' }}">
                @error('name')
                    <p class="text-red-500 text-xs mt-1 flex items-center gap-1">
                        <i class="fa-solid fa-circle-exclamation"></i> {{ $message }}
                    </p>
                @enderror
            </div>

            {{-- Email --}}
            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 mb-1">Email</label>
                <input type="email" name="email" value="{{ old('email') }}" placeholder="contoh@email.com"
                    class="w-full border rounded-lg px-4 py-2 text-sm focus:outline-none focus:ring-2
                        {{ $errors->has('email') ? 'border-red-400 focus:ring-red-300 bg-red-50' : 'border-gray-300 focus:ring-blue-400' }}">
                @error('email')
                    <p class="text-red-500 text-xs mt-1 flex items-center gap-1">
                        <i class="fa-solid fa-circle-exclamation"></i> {{ $message }}
                    </p>
                @enderror
            </div>

            {{-- Password --}}
            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 mb-1">Password</label>
                <div class="relative">
                    <input type="password" name="password" id="password" placeholder="Minimal 6 karakter"
                        class="w-full border rounded-lg px-4 py-2 text-sm focus:outline-none focus:ring-2 pr-10
                            {{ $errors->has('password') ? 'border-red-400 focus:ring-red-300 bg-red-50' : 'border-gray-300 focus:ring-blue-400' }}">
                    <button type="button" id="togglePassword"
                        class="absolute inset-y-0 right-0 flex items-center pr-3 text-gray-500 hover:text-gray-700">
                        <i id="passwordIcon" class="fa-solid fa-eye"></i>
                    </button>
                </div>
                @error('password')
                    <p class="text-red-500 text-xs mt-1 flex items-center gap-1">
                        <i class="fa-solid fa-circle-exclamation"></i> {{ $message }}
                    </p>
                @enderror
            </div>

            {{-- No HP --}}
            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 mb-1">No HP (WhatsApp)</label>
                <input type="text" name="phone" value="{{ old('phone') }}" placeholder="Contoh: 08123456789"
                    class="w-full border rounded-lg px-4 py-2 text-sm focus:outline-none focus:ring-2
                        {{ $errors->has('phone') ? 'border-red-400 focus:ring-red-300 bg-red-50' : 'border-gray-300 focus:ring-blue-400' }}">
                @error('phone')
                    <p class="text-red-500 text-xs mt-1 flex items-center gap-1">
                        <i class="fa-solid fa-circle-exclamation"></i> {{ $message }}
                    </p>
                @enderror
            </div>

            {{-- Alamat --}}
            <div class="mb-6">
                <label class="block text-sm font-medium text-gray-700 mb-1">Alamat</label>
                <textarea name="address" rows="3" placeholder="Masukkan alamat lengkap"
                    class="w-full border rounded-lg px-4 py-2 text-sm focus:outline-none focus:ring-2
                        {{ $errors->has('address') ? 'border-red-400 focus:ring-red-300 bg-red-50' : 'border-gray-300 focus:ring-blue-400' }}">{{ old('address') }}</textarea>
                @error('address')
                    <p class="text-red-500 text-xs mt-1 flex items-center gap-1">
                        <i class="fa-solid fa-circle-exclamation"></i> {{ $message }}
                    </p>
                @enderror
            </div>

            {{-- Tombol --}}
            <div class="flex items-center gap-3">
                <button type="submit"
                    class="flex items-center gap-2 bg-blue-600 hover:bg-blue-700 text-white text-sm px-5 py-2 rounded-lg disabled:opacity-60 disabled:cursor-not-allowed transition"
                    :disabled="loading">
                    <template x-if="!loading">
                        <span class="flex items-center gap-2">
                            <i class="fa-solid fa-floppy-disk"></i> Simpan
                        </span>
                    </template>
                    <template x-if="loading">
                        <span class="flex items-center gap-2">
                            <svg class="animate-spin h-4 w-4" fill="none" viewBox="0 0 24 24">
                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor"
                                    stroke-width="4" />
                                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8z" />
                            </svg>
                            Menyimpan...
                        </span>
                    </template>
                </button>
                <a href="{{ route('customers.index') }}" class="text-sm text-gray-500 hover:text-gray-700">
                    Batal
                </a>
            </div>
        </form>
    </div>
</x-app-layout>

<script>
    const togglePassword = document.getElementById('togglePassword');
    const passwordInput = document.getElementById('password');
    const passwordIcon = document.getElementById('passwordIcon');

    togglePassword.addEventListener('click', function () {
        const type = passwordInput.getAttribute('type') === 'password' ? 'text' : 'password';
        passwordInput.setAttribute('type', type);
        passwordIcon.classList.toggle('fa-eye');
        passwordIcon.classList.toggle('fa-eye-slash');
    });
</script>