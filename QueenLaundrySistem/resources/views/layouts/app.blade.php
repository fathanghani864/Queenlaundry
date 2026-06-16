<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>QueenLaundry Admin</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>

<body class="bg-gray-100 font-sans">

    <div class="flex min-h-screen">

        {{-- SIDEBAR --}}
        <aside class="w-64 bg-blue-900 text-white flex flex-col fixed h-full shadow-xl">

            {{-- Logo --}}
            <div class="px-2 py-5 border-b border-blue-800">

                <div class="flex items-center gap-1">

                    <img src="{{ asset('images/Gemini_Generated_Image_8ieqc28ieqc28ieq-removebg-preview.png') }}" alt="QueenLaundry"
                        class="w-20 h-20 object-cover rounded-full shadow-lg">

                    <div>
                        <h1 class="text-xl font-bold tracking-wide">
                            QueenLaundry
                        </h1>
                    </div>

                </div>

            </div>

            {{-- Menu --}}
            <nav class="flex-1 px-4 py-6 space-y-2">

                <a href="{{ route('dashboard') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl text-sm transition-all duration-200
                    {{ request()->routeIs('dashboard')
    ? 'bg-blue-700 font-semibold shadow-md'
    : 'hover:bg-blue-800' }}">
                    <i class="fa-solid fa-chart-line w-4"></i>
                    Dashboard
                </a>

                <a href="{{ route('customers.index') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl text-sm transition-all duration-200
                    {{ request()->routeIs('customers.*')
    ? 'bg-blue-700 font-semibold shadow-md'
    : 'hover:bg-blue-800' }}">
                    <i class="fa-solid fa-users w-4"></i>
                    Pelanggan
                </a>

                <a href="{{ route('services.index') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl text-sm transition-all duration-200
                    {{ request()->routeIs('services.*')
    ? 'bg-blue-700 font-semibold shadow-md'
    : 'hover:bg-blue-800' }}">
                    <i class="fa-solid fa-basket-shopping w-4"></i>
                    Layanan
                </a>

                <a href="{{ route('transactions.index') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl text-sm transition-all duration-200
                                                    {{ request()->routeIs('transactions.index')
    ? 'bg-blue-700 font-semibold shadow-md'
    : 'hover:bg-blue-800' }}">
                    <i class="fa-solid fa-receipt w-4"></i>
                    Trasnsaksi
                </a>

                <a href="{{ route('transactions.report') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl text-sm transition-all duration-200
                                    {{ request()->routeIs('transactions.report')
    ? 'bg-blue-700 font-semibold shadow-md'
    : 'hover:bg-blue-800' }}">
                    <i class="fa-solid fa-receipt w-4"></i>
                    Laporan
                </a>

               

            </nav>

            {{-- User Info + Logout --}}
            <div class="px-6 py-4 border-t border-blue-800">

                <div class="flex items-center gap-3 mb-4">

                    {{-- Foto profil dengan fallback inisial --}}
                    @if(Auth::user()->profile_photo_path)
                        <img src="{{ Storage::url(Auth::user()->profile_photo_path) }}" alt="Foto Profil"
                            class="w-10 h-10 rounded-full object-cover border-2 border-blue-400 flex-shrink-0">
                    @else
                        <div
                            class="w-10 h-10 rounded-full bg-blue-600 flex items-center justify-center text-white font-bold text-sm border-2 border-blue-400 flex-shrink-0">
                            {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                        </div>
                    @endif

                    <div class="overflow-hidden">
                        <p class="text-sm font-semibold truncate">
                            {{ Auth::user()->name }}
                        </p>
                        <p class="text-xs text-blue-300 truncate">
                            {{ Auth::user()->email }}
                        </p>
                    </div>

                </div>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf

                    <button type="submit"
                        class="w-full flex items-center justify-center gap-2 text-sm bg-blue-700 hover:bg-blue-600 transition-all duration-200 px-4 py-2.5 rounded-xl shadow">
                        <i class="fa-solid fa-right-from-bracket"></i>
                        Logout
                    </button>
                </form>

            </div>

        </aside>

        {{-- MAIN CONTENT --}}
        <main class="ml-64 flex-1 p-8">

            {{ $slot }}

        </main>

    </div>

</body>

</html>