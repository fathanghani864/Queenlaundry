<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin - Queen Laundry</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-slate-900 min-h-screen flex items-center justify-center p-4">
    <div class="w-full max-w-md">
        <!-- Header / Logo Area -->
        <div class="text-center mb-8">
            <div
                class="inline-flex items-center justify-center w-16 h-16 rounded-2xl bg-white/10 text-3xl mb-3 shadow-inner">
                👑
            </div>
            <h1 class="text-3xl font-extrabold text-white tracking-tight">Queen Laundry</h1>
            <p class="text-slate-400 text-sm mt-1">Laundry bersih, hidup nyaman</p>
        </div>

        <!-- Main Card -->
        <div class="bg-white rounded-2xl shadow-xl border border-slate-100 p-8">
            <div class="mb-6">
                <h2 class="text-xl font-bold text-slate-900">Masuk ke Akun Admin</h2>
                <p class="text-xs text-slate-500 mt-1">Silakan login menggunakan kredensial Anda untuk melanjutkan</p>
            </div>

            {{-- Flash message error global --}}
            @if(session('error'))
                <div
                    class="bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-xl mb-5 flex items-center gap-2 text-sm">
                    <svg class="w-5 h-5 shrink-0 text-red-500" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd"
                            d="M18 10A8 8 0 11 2 10a8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z"
                            clip-rule="evenodd" />
                    </svg>
                    <span>{{ session('error') }}</span>
                </div>
            @endif

            <!-- Form Form dengan Alpine.js State -->
            <form method="POST" action="{{ route('login.post') }}" x-data="{ loading: false, showPassword: false }"
                @submit="loading = true">
                @csrf

                {{-- Field Email --}}
                <div class="mb-4">
                    <label
                        class="block text-slate-700 text-xs font-semibold uppercase tracking-wider mb-2">Email</label>
                    <div class="relative">
                        <span class="absolute inset-y-0 left-0 flex items-center pl-3 text-slate-400 text-sm">
                            ✉️
                        </span>
                        <input type="email" name="email" value="{{ old('email') }}" placeholder="contoh@email.com"
                            autocomplete="email" required
                            class="w-full border rounded-xl pl-9 pr-4 py-2.5 text-sm text-slate-900 focus:outline-none focus:ring-2 focus:border-transparent transition-all
                                {{ $errors->has('email') ? 'border-red-300 focus:ring-red-200 bg-red-50/50' : 'border-slate-200 bg-slate-50/50 focus:ring-blue-500/20 focus:border-blue-600' }}">
                    </div>
                    @error('email')
                        <p class="text-red-500 text-xs mt-1.5 flex items-center gap-1">
                            <svg class="w-3 h-3" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd"
                                    d="M18 10A8 8 0 11 2 10a8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z"
                                    clip-rule="evenodd" />
                            </svg>
                            {{ $message }}
                        </p>
                    @enderror
                </div>

                {{-- Field Password --}}
                <div class="mb-6">
                    <label
                        class="block text-slate-700 text-xs font-semibold uppercase tracking-wider mb-2">Password</label>
                    <div class="relative">
                        <span class="absolute inset-y-0 left-0 flex items-center pl-3 text-slate-400 text-sm">
                            🔒
                        </span>
                        <input :type="showPassword ? 'text' : 'password'" name="password"
                            placeholder="Masukkan password" required
                            class="w-full border rounded-xl pl-9 pr-10 py-2.5 text-sm text-slate-900 focus:outline-none focus:ring-2 focus:border-transparent transition-all
                                {{ $errors->has('password') ? 'border-red-300 focus:ring-red-200 bg-red-50/50' : 'border-slate-200 bg-slate-50/50 focus:ring-blue-500/20 focus:border-blue-600' }}">

                        <!-- Toggle Show/Hide Password Button -->
                        <button type="button" @click="showPassword = !showPassword"
                            class="absolute inset-y-0 right-0 flex items-center pr-3 text-slate-400 hover:text-slate-600 transition focus:outline-none text-base">
                            <span x-show="!showPassword">👁️</span>
                            <span x-show="showPassword" x-cloak>🙈</span>
                        </button>
                    </div>
                    @error('password')
                        <p class="text-red-500 text-xs mt-1.5 flex items-center gap-1">
                            <svg class="w-3 h-3" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd"
                                    d="M18 10A8 8 0 11 2 10a8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z"
                                    clip-rule="evenodd" />
                            </svg>
                            {{ $message }}
                        </p>
                    @enderror
                </div>

                {{-- Tombol Submit --}}
                <button type="submit" class="w-full bg-blue-700 hover:bg-blue-800 text-white font-bold py-2.5 px-4 rounded-xl shadow-lg shadow-blue-700/20
                        disabled:opacity-60 disabled:cursor-not-allowed transition-all text-sm" :disabled="loading">
                    <span x-show="!loading">Masuk</span>
                    <span x-show="loading" class="flex items-center justify-center gap-2" x-cloak>
                        <svg class="animate-spin h-4 w-4 text-white" fill="none" viewBox="0 0 24 24">
                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4" />
                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8z" />
                        </svg>
                        Memproses...
                    </span>
                </button>
            </form>
        </div>

        <!-- Footer -->
        <p class="text-center text-xs text-slate-500 mt-8">
            &copy; 2025 Queen Laundry &middot; All rights reserved
        </p>
    </div>

    {{-- Alpine.js untuk loading & toggle password state --}}
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
</body>

</html>