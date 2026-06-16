<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <h2 class="text-xl font-semibold text-gray-800 dark:text-gray-200 leading-tight">
                    {{ __('Laporan & Statistik Transaksi') }}
                </h2>
                <p class="text-sm text-gray-500 dark:text-gray-400 mt-0.5">Queen Laundry — Analisis lengkap transaksi
                    laundry</p>
            </div>
            <div class="flex items-center gap-2 no-print">
                <a href="{{ route('transactions.index') }}"
                    class="inline-flex items-center gap-1.5 px-3 py-2 bg-white dark:bg-gray-700 border border-gray-300 dark:border-gray-600 text-gray-700 dark:text-gray-300 text-sm font-medium rounded-lg hover:bg-gray-50 dark:hover:bg-gray-600 transition shadow-sm">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                    </svg>
                    Kembali
                </a>
                <button onclick="window.print()"
                    class="inline-flex items-center gap-1.5 px-3 py-2 bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium rounded-lg transition shadow-sm">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z" />
                    </svg>
                    Cetak Laporan
                </button>
            </div>
        </div>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">

            {{-- Flash Messages --}}
            @if(session('success'))
                <div
                    class="flex items-center gap-3 px-4 py-3 bg-green-50 dark:bg-green-900/30 border border-green-200 dark:border-green-700 text-green-700 dark:text-green-400 rounded-xl text-sm no-print">
                    <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                    </svg>
                    {{ session('success') }}
                </div>
            @endif

            @if(session('error'))
                <div
                    class="flex items-center gap-3 px-4 py-3 bg-red-50 dark:bg-red-900/30 border border-red-200 dark:border-red-700 text-red-700 dark:text-red-400 rounded-xl text-sm no-print">
                    <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                    {{ session('error') }}
                </div>
            @endif

            {{-- Filter Periode --}}
            <div
                class="bg-white dark:bg-gray-800 shadow-sm rounded-xl border border-gray-200 dark:border-gray-700 no-print overflow-hidden">
                <div class="px-6 py-4 border-b border-gray-200 dark:border-gray-700 bg-gray-50 dark:bg-gray-800/50">
                    <h3 class="text-sm font-semibold text-gray-700 dark:text-gray-300 flex items-center gap-2">
                        <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2a1 1 0 01-.293.707L13 13.414V19a1 1 0 01-.553.894l-4 2A1 1 0 017 21v-7.586L3.293 6.707A1 1 0 013 6V4z" />
                        </svg>
                        Filter Periode
                    </h3>
                </div>
                <div class="px-6 py-5">
                    <form method="GET" action="{{ route('transactions.report') }}"
                        class="flex flex-wrap items-end gap-4">
                        <div class="flex-1 min-w-[160px]">
                            <label for="start_date"
                                class="block text-xs font-medium text-gray-600 dark:text-gray-400 mb-1.5">
                                Tanggal Mulai
                            </label>
                            <input type="date" id="start_date" name="start_date" value="{{ request('start_date') }}"
                                class="block w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-300 text-sm shadow-sm focus:ring-blue-500 focus:border-blue-500 transition">
                        </div>
                        <div class="flex-1 min-w-[160px]">
                            <label for="end_date"
                                class="block text-xs font-medium text-gray-600 dark:text-gray-400 mb-1.5">
                                Tanggal Akhir
                            </label>
                            <input type="date" id="end_date" name="end_date" value="{{ request('end_date') }}"
                                class="block w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-300 text-sm shadow-sm focus:ring-blue-500 focus:border-blue-500 transition">
                        </div>
                        <div class="flex gap-2">
                            <x-primary-button class="px-5 py-2">
                                Tampilkan
                            </x-primary-button>
                            @if(request('start_date') || request('end_date'))
                                <a href="{{ route('transactions.report') }}"
                                    class="inline-flex items-center px-4 py-2 bg-gray-100 dark:bg-gray-700 text-gray-700 dark:text-gray-300 text-sm font-medium rounded-lg hover:bg-gray-200 dark:hover:bg-gray-600 transition shadow-sm">
                                    Reset
                                </a>
                            @endif
                        </div>
                    </form>
                </div>
            </div>

            {{-- Print Header --}}
            <div class="hidden print:block text-center py-6 border-b-2 border-gray-300 mb-6">
                <h1 class="text-2xl font-bold">Queen Laundry</h1>
                <p class="text-gray-600 mt-1">Laporan & Statistik Transaksi</p>
                <p class="text-sm text-gray-500 mt-2">
                    Periode:
                    {{ request('start_date') ? \Carbon\Carbon::parse(request('start_date'))->format('d/m/Y') : 'Semua' }}
                    s/d
                    {{ request('end_date') ? \Carbon\Carbon::parse(request('end_date'))->format('d/m/Y') : 'Semua' }}
                </p>
            </div>

            {{-- Kartu Statistik Utama --}}
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5">

                {{-- Total Pendapatan --}}
                <div
                    class="bg-gradient-to-br from-emerald-500 to-emerald-600 rounded-xl shadow-lg p-5 text-white transition-transform hover:scale-[1.02] duration-200">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-xs font-medium text-emerald-100 uppercase tracking-wide">
                                Total Pendapatan
                            </p>
                            <p class="text-2xl font-bold mt-2 tracking-tight">
                                Rp {{ number_format($total_income, 0, ',', '.') }}
                            </p>
                            <p class="text-xs text-emerald-200 mt-2">✓ Hanya transaksi lunas</p>
                        </div>
                        <div class="w-12 h-12 bg-white/20 rounded-xl flex items-center justify-center backdrop-blur-sm">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                        </div>
                    </div>
                </div>

                {{-- Total Transaksi --}}
                <div
                    class="bg-gradient-to-br from-blue-500 to-blue-600 rounded-xl shadow-lg p-5 text-white transition-transform hover:scale-[1.02] duration-200">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-xs font-medium text-blue-100 uppercase tracking-wide">
                                Total Transaksi
                            </p>
                            <p class="text-2xl font-bold mt-2">
                                {{ $transactions->count() }}
                            </p>
                            <p class="text-xs text-blue-200 mt-2">📋 Transaksi tercatat</p>
                        </div>
                        <div class="w-12 h-12 bg-white/20 rounded-xl flex items-center justify-center backdrop-blur-sm">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                            </svg>
                        </div>
                    </div>
                </div>

                {{-- Belum Lunas --}}
                <div
                    class="bg-gradient-to-br from-amber-500 to-amber-600 rounded-xl shadow-lg p-5 text-white transition-transform hover:scale-[1.02] duration-200">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-xs font-medium text-amber-100 uppercase tracking-wide">
                                Belum Lunas
                            </p>
                            <p class="text-2xl font-bold mt-2">
                                {{ $transactions->where('payment_status', 'pending')->count() }}
                            </p>
                            <p class="text-xs text-amber-200 mt-2">
                                Tagihan: Rp
                                {{ number_format($transactions->where('payment_status', 'pending')->sum('total_price'), 0, ',', '.') }}
                            </p>
                        </div>
                        <div class="w-12 h-12 bg-white/20 rounded-xl flex items-center justify-center backdrop-blur-sm">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Statistik Detail --}}
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-5">

                {{-- Metode Pembayaran --}}
                <div
                    class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700 overflow-hidden transition hover:shadow-md">
                    <div class="px-5 py-4 border-b border-gray-200 dark:border-gray-700 bg-gray-50 dark:bg-gray-800/50">
                        <div class="flex items-center gap-2">
                            <div
                                class="w-8 h-8 bg-blue-100 dark:bg-blue-900/30 rounded-lg flex items-center justify-center">
                                <svg class="w-4 h-4 text-blue-600 dark:text-blue-400" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z" />
                                </svg>
                            </div>
                            <h3 class="text-sm font-semibold text-gray-700 dark:text-gray-300">Metode Pembayaran</h3>
                        </div>
                    </div>
                    <div class="p-5">
                        @php
                            $cashCount = $transactions->where('payment_method', 'cash')->count();
                            $transferCount = $transactions->where('payment_method', 'transfer')->count();
                            $cashTotal = $transactions->where('payment_method', 'cash')->where('payment_status', 'paid')->sum('total_price');
                            $transferTotal = $transactions->where('payment_method', 'transfer')->where('payment_status', 'paid')->sum('total_price');
                            $totalCount = $transactions->count();
                            $cashPercent = $totalCount > 0 ? round(($cashCount / $totalCount) * 100) : 0;
                            $transferPercent = $totalCount > 0 ? round(($transferCount / $totalCount) * 100) : 0;
                        @endphp

                        <div class="space-y-4">
                            <div>
                                <div class="flex justify-between text-sm mb-1.5">
                                    <span class="text-gray-600 dark:text-gray-400">💵 Tunai (Cash)</span>
                                    <span class="font-semibold text-gray-700 dark:text-gray-300">{{ $cashCount }}
                                        transaksi ({{ $cashPercent }}%)</span>
                                </div>
                                <div class="w-full bg-gray-200 dark:bg-gray-700 rounded-full h-2">
                                    <div class="bg-emerald-500 h-2 rounded-full transition-all"
                                        style="width: {{ $cashPercent }}%"></div>
                                </div>
                                <p class="text-xs text-gray-500 mt-2">Total lunas: Rp
                                    {{ number_format($cashTotal, 0, ',', '.') }}</p>
                            </div>

                            <div>
                                <div class="flex justify-between text-sm mb-1.5">
                                    <span class="text-gray-600 dark:text-gray-400">🏦 Transfer</span>
                                    <span class="font-semibold text-gray-700 dark:text-gray-300">{{ $transferCount }}
                                        transaksi ({{ $transferPercent }}%)</span>
                                </div>
                                <div class="w-full bg-gray-200 dark:bg-gray-700 rounded-full h-2">
                                    <div class="bg-blue-500 h-2 rounded-full transition-all"
                                        style="width: {{ $transferPercent }}%"></div>
                                </div>
                                <p class="text-xs text-gray-500 mt-2">Total lunas: Rp
                                    {{ number_format($transferTotal, 0, ',', '.') }}</p>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Status Laundry --}}
                <div
                    class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700 overflow-hidden transition hover:shadow-md">
                    <div class="px-5 py-4 border-b border-gray-200 dark:border-gray-700 bg-gray-50 dark:bg-gray-800/50">
                        <div class="flex items-center gap-2">
                            <div
                                class="w-8 h-8 bg-orange-100 dark:bg-orange-900/30 rounded-lg flex items-center justify-center">
                                <svg class="w-4 h-4 text-orange-600 dark:text-orange-400" fill="none"
                                    stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                                </svg>
                            </div>
                            <h3 class="text-sm font-semibold text-gray-700 dark:text-gray-300">Status Laundry</h3>
                        </div>
                    </div>
                    <div class="p-5">
                        @php
                            $statusStats = [
                                'antrian' => $transactions->where('status', 'antrian')->count(),
                                'dicuci' => $transactions->where('status', 'dicuci')->count(),
                                'disetrika' => $transactions->where('status', 'disetrika')->count(),
                                'siap_diambil' => $transactions->where('status', 'siap_diambil')->count(),
                                'diambil' => $transactions->where('status', 'diambil')->count(),
                            ];
                            $statusLabels = [
                                'antrian' => '📋 Antrian',
                                'dicuci' => '🫧 Dicuci',
                                'disetrika' => '♨️ Disetrika',
                                'siap_diambil' => '✅ Siap Diambil',
                                'diambil' => '📦 Diambil',
                            ];
                            $progressCount = $statusStats['antrian'] + $statusStats['dicuci'] + $statusStats['disetrika'] + $statusStats['siap_diambil'];
                        @endphp

                        <div class="space-y-3">
                            @foreach($statusStats as $key => $count)
                                @if($count > 0)
                                    <div class="flex justify-between items-center text-sm">
                                        <span class="text-gray-600 dark:text-gray-400">{{ $statusLabels[$key] }}</span>
                                        <span
                                            class="font-semibold text-gray-700 dark:text-gray-300 bg-gray-100 dark:bg-gray-700 px-2 py-0.5 rounded-full text-xs">{{ $count }}</span>
                                    </div>
                                @endif
                            @endforeach

                            <div class="mt-4 pt-3 border-t border-gray-200 dark:border-gray-700">
                                <div class="flex justify-between text-sm">
                                    <span class="text-emerald-600 dark:text-emerald-400 font-medium">✓ Selesai
                                        (Diambil)</span>
                                    <span
                                        class="font-bold text-emerald-600 dark:text-emerald-400">{{ $statusStats['diambil'] }}</span>
                                </div>
                                <div class="flex justify-between text-sm mt-2">
                                    <span class="text-amber-600 dark:text-amber-400 font-medium">⏳ Dalam Proses</span>
                                    <span
                                        class="font-bold text-amber-600 dark:text-amber-400">{{ $progressCount }}</span>
                                </div>
                                @if($progressCount > 0)
                                    <div class="w-full bg-gray-200 dark:bg-gray-700 rounded-full h-1.5 mt-2">
                                        <div class="bg-amber-500 h-1.5 rounded-full transition-all"
                                            style="width: {{ ($progressCount / max(array_sum($statusStats), 1)) * 100 }}%">
                                        </div>
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Layanan Terlaris --}}
                <div
                    class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700 overflow-hidden transition hover:shadow-md">
                    <div class="px-5 py-4 border-b border-gray-200 dark:border-gray-700 bg-gray-50 dark:bg-gray-800/50">
                        <div class="flex items-center gap-2">
                            <div
                                class="w-8 h-8 bg-purple-100 dark:bg-purple-900/30 rounded-lg flex items-center justify-center">
                                <svg class="w-4 h-4 text-purple-600 dark:text-purple-400" fill="none"
                                    stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6" />
                                </svg>
                            </div>
                            <h3 class="text-sm font-semibold text-gray-700 dark:text-gray-300">Layanan Terlaris</h3>
                        </div>
                    </div>
                    <div class="p-5">
                        @php
                            $serviceStats = [];
                            foreach ($transactions as $t) {
                                $serviceName = $t->service->service_name ?? 'Tidak diketahui';
                                if (!isset($serviceStats[$serviceName])) {
                                    $serviceStats[$serviceName] = 0;
                                }
                                $serviceStats[$serviceName]++;
                            }
                            arsort($serviceStats);
                            $topServices = array_slice($serviceStats, 0, 5, true);
                            $maxCount = !empty($serviceStats) ? max($serviceStats) : 1;
                        @endphp

                        <div class="space-y-3">
                            @forelse($topServices as $name => $count)
                                <div>
                                    <div class="flex justify-between items-center text-sm mb-1">
                                        <span class="text-gray-600 dark:text-gray-400 truncate flex-1">{{ $name }}</span>
                                        <span class="font-semibold text-gray-700 dark:text-gray-300 ml-2">{{ $count }}
                                            transaksi</span>
                                    </div>
                                    <div class="w-full bg-gray-200 dark:bg-gray-700 rounded-full h-1.5">
                                        <div class="bg-purple-500 h-1.5 rounded-full transition-all"
                                            style="width: {{ ($count / $maxCount) * 100 }}%"></div>
                                    </div>
                                </div>
                            @empty
                                <div class="text-center py-6">
                                    <svg class="w-10 h-10 mx-auto text-gray-300 dark:text-gray-600 mb-2" fill="none"
                                        stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                            d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4" />
                                    </svg>
                                    <p class="text-sm text-gray-500">Belum ada data transaksi</p>
                                </div>
                            @endforelse
                        </div>
                    </div>
                </div>
            </div>

            {{-- Statistik Pendapatan Bulanan --}}
            @php
                $monthlyStats = [];
                foreach ($transactions->where('payment_status', 'paid') as $t) {
                    $month = $t->created_at->format('F Y');
                    if (!isset($monthlyStats[$month])) {
                        $monthlyStats[$month] = 0;
                    }
                    $monthlyStats[$month] += $t->total_price;
                }
            @endphp

            @if(count($monthlyStats) > 0)
                <div
                    class="bg-white dark:bg-gray-800 shadow-sm rounded-xl border border-gray-200 dark:border-gray-700 overflow-hidden">
                    <div class="px-6 py-4 border-b border-gray-200 dark:border-gray-700 bg-gray-50 dark:bg-gray-800/50">
                        <h3 class="text-sm font-semibold text-gray-700 dark:text-gray-300 flex items-center gap-2">
                            <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
                            </svg>
                            Pendapatan per Bulan
                        </h3>
                    </div>
                    <div class="p-5">
                        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-3">
                            @foreach($monthlyStats as $month => $total)
                                <div
                                    class="bg-gradient-to-r from-gray-50 to-gray-100 dark:from-gray-700/40 dark:to-gray-800/40 rounded-lg p-4 border border-gray-100 dark:border-gray-700">
                                    <div class="flex justify-between items-center">
                                        <span class="text-sm font-medium text-gray-600 dark:text-gray-400">{{ $month }}</span>
                                        <span class="text-base font-bold text-emerald-600 dark:text-emerald-400">
                                            Rp {{ number_format($total, 0, ',', '.') }}
                                        </span>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            @endif

            {{-- Tabel Transaksi --}}
            <div
                class="bg-white dark:bg-gray-800 shadow-sm rounded-xl border border-gray-200 dark:border-gray-700 overflow-hidden">
                <div
                    class="px-6 py-4 border-b border-gray-200 dark:border-gray-700 bg-gray-50 dark:bg-gray-800/50 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2">
                    <h3 class="text-sm font-semibold text-gray-700 dark:text-gray-300 flex items-center gap-2">
                        <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M4 6h16M4 10h16M4 14h16M4 18h16" />
                        </svg>
                        Daftar Transaksi
                    </h3>
                    <span
                        class="text-xs text-gray-400 dark:text-gray-500 bg-gray-100 dark:bg-gray-700 px-2 py-1 rounded-full">
                        {{ $transactions->count() }} data ditemukan
                    </span>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-sm">
                        <thead>
                            <tr class="bg-gray-50 dark:bg-gray-700/50 border-b border-gray-200 dark:border-gray-700">
                                <th
                                    class="px-4 py-3 text-left text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase tracking-wider">
                                    No</th>
                                <th
                                    class="px-4 py-3 text-left text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase tracking-wider">
                                    Invoice</th>
                                <th
                                    class="px-4 py-3 text-left text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase tracking-wider">
                                    Tanggal</th>
                                <th
                                    class="px-4 py-3 text-left text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase tracking-wider">
                                    Pelanggan</th>
                                <th
                                    class="px-4 py-3 text-left text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase tracking-wider">
                                    Layanan</th>
                                <th
                                    class="px-4 py-3 text-right text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase tracking-wider">
                                    Total</th>
                                <th
                                    class="px-4 py-3 text-left text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase tracking-wider">
                                    Status Laundry</th>
                                <th
                                    class="px-4 py-3 text-left text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase tracking-wider">
                                    Pembayaran</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100 dark:divide-gray-700">
                            @forelse($transactions as $i => $t)
                                                    <tr class="hover:bg-gray-50 dark:hover:bg-gray-700/40 transition-colors">
                                                        <td class="px-4 py-3 text-gray-400 dark:text-gray-500 text-sm">
                                                            {{ $i + 1 }}
                                                        </td>
                                                        <td class="px-4 py-3">
                                                            <span
                                                                class="font-mono text-xs font-semibold text-gray-700 dark:text-gray-300 bg-gray-100 dark:bg-gray-700 px-2 py-1 rounded">
                                                                {{ $t->invoice_code }}
                                                            </span>
                                                        </td>
                                                        <td class="px-4 py-3 text-xs text-gray-500 dark:text-gray-400 whitespace-nowrap">
                                                            {{ $t->created_at->format('d/m/Y') }}
                                                            <span class="text-gray-400 text-xs block">{{ $t->created_at->format('H:i') }}</span>
                                                        </td>
                                                        <td class="px-4 py-3 font-medium text-gray-800 dark:text-gray-200 text-sm">
                                                            {{ $t->customer->user->name ?? '-' }}
                                                        </td>
                                                        <td class="px-4 py-3">
                                                            <span
                                                                class="text-gray-700 dark:text-gray-300 text-sm">{{ $t->service->service_name ?? '-' }}</span>
                                                            <span class="text-xs text-gray-400 block">{{ $t->service->unit ?? '-' }}</span>
                                                        </td>
                                                        <td
                                                            class="px-4 py-3 text-right font-semibold text-gray-800 dark:text-gray-200 whitespace-nowrap text-sm">
                                                            Rp {{ number_format($t->total_price, 0, ',', '.') }}
                                                        </td>
                                                        <td class="px-4 py-3">
                                                            @php
                                                                $statusConfig = [
                                                                    'antrian' => ['bg-gray-100 text-gray-700 dark:bg-gray-700 dark:text-gray-300', '📋 Antrian'],
                                                                    'dicuci' => ['bg-blue-100 text-blue-700 dark:bg-blue-900/40 dark:text-blue-400', '🫧 Dicuci'],
                                                                    'disetrika' => ['bg-yellow-100 text-yellow-700 dark:bg-yellow-900/40 dark:text-yellow-400', '♨️ Disetrika'],
                                                                    'siap_diambil' => ['bg-green-100 text-green-700 dark:bg-green-900/40 dark:text-green-400', '✅ Siap Diambil'],
                                                                    'diambil' => ['bg-gray-100 text-gray-600 dark:bg-gray-700 dark:text-gray-400', '📦 Diambil'],
                                                                ];
                                                                [$bgClass, $label] = $statusConfig[$t->status] ?? ['bg-gray-100 text-gray-600', ucfirst($t->status)];
                                                            @endphp
                                                            <span
                                                                class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium {{ $bgClass }}">
                                                                {{ $label }}
                                                            </span>
                                                        </td>
                                                        <td class="px-4 py-3">
                                                            <div class="space-y-1">
                                                                <span
                                                                    class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium
                                                                        {{ $t->payment_status === 'paid'
                                ? 'bg-emerald-100 text-emerald-700 dark:bg-emerald-900/40 dark:text-emerald-400'
                                : 'bg-red-100 text-red-700 dark:bg-red-900/40 dark:text-red-400' }}">
                                                                    {{ $t->payment_status === 'paid' ? '✓ Lunas' : '⏳ Pending' }}
                                                                </span>
                                                                <p class="text-xs text-gray-400 dark:text-gray-500 capitalize">
                                                                    {{ $t->payment_method === 'cash' ? '💵 Tunai' : '🏦 Transfer' }}
                                                                </p>
                                                                @if($t->payment_proof)
                                                                    <a href="{{ Storage::url($t->payment_proof) }}" target="_blank"
                                                                        class="no-print inline-flex items-center gap-1 text-xs text-blue-500 hover:text-blue-700 underline">
                                                                        📎 Lihat nota
                                                                    </a>
                                                                @endif
                                                            </div>
                                                        </td>
                                                    </tr>
                            @empty
                                <tr>
                                    <td colspan="8" class="px-4 py-16 text-center">
                                        <svg class="w-12 h-12 mx-auto text-gray-300 dark:text-gray-600 mb-3" fill="none"
                                            stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                                d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                                        </svg>
                                        <p class="text-sm text-gray-400 dark:text-gray-500">Belum ada transaksi pada periode
                                            ini</p>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>

                        @if($transactions->isNotEmpty())
                            <tfoot class="bg-gray-50 dark:bg-gray-700/50 border-t border-gray-200 dark:border-gray-700">
                                <tr>
                                    <td colspan="5"
                                        class="px-4 py-3 text-right text-sm font-bold text-gray-700 dark:text-gray-300">
                                        Grand Total
                                    </td>
                                    <td
                                        class="px-4 py-3 text-right text-sm font-bold text-blue-600 dark:text-blue-400 whitespace-nowrap">
                                        Rp {{ number_format($transactions->sum('total_price'), 0, ',', '.') }}
                                    </td>
                                    <td colspan="2"></td>
                                </tr>
                            </tfoot>
                        @endif
                    </table>
                </div>

                <div class="px-6 py-3 border-t border-gray-100 dark:border-gray-700 bg-gray-50 dark:bg-gray-800/30">
                    <p class="text-xs text-gray-400 dark:text-gray-500">
                        📄 Dicetak pada: {{ now()->format('d/m/Y H:i:s') }} — Queen Laundry System
                    </p>
                </div>
            </div>

        </div>
    </div>

    {{-- Print Styles --}}
    <style>
        @media print {
            .no-print {
                display: none !important;
            }

            nav,
            header,
            footer,
            .shadow-sm,
            .shadow-lg {
                box-shadow: none !important;
            }

            body {
                background: white;
                padding: 0;
                margin: 0;
            }

            .max-w-7xl {
                max-width: 100% !important;
                margin: 0 !important;
                padding: 0 !important;
            }

            .rounded-xl,
            .rounded-lg,
            .rounded-full {
                border-radius: 0 !important;
            }

            .border,
            .border-b,
            .border-t {
                border-color: #e5e7eb !important;
            }

            .bg-gradient-to-br,
            .bg-white,
            .dark\:bg-gray-800 {
                background: white !important;
                color: black !important;
            }

            .text-white {
                color: black !important;
            }

            .bg-emerald-500,
            .bg-blue-500,
            .bg-amber-500 {
                background: #f3f4f6 !important;
            }

            table {
                width: 100%;
                border-collapse: collapse;
            }

            th,
            td {
                border: 1px solid #e5e7eb;
                padding: 8px;
            }
        }
    </style>
</x-app-layout>