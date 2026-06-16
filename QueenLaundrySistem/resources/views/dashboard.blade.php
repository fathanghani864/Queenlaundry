<x-app-layout>
    <div class="py-8 px-6">
        <h2 class="text-xl font-semibold text-gray-800 mb-1">
            Dashboard QueenLaundry
        </h2>
        <p class="text-sm text-gray-400 mb-6">{{ now()->translatedFormat('l, d F Y') }}</p>

        {{-- Widget Ringkasan Hari Ini --}}
        <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-8">
            <div class="bg-white rounded-xl shadow p-5">
                <p class="text-sm text-gray-500">Total Transaksi Hari Ini</p>
                <p class="text-3xl font-bold text-blue-600 mt-1">{{ $totalTransaksi }}</p>
            </div>
            <div class="bg-white rounded-xl shadow p-5">
                <p class="text-sm text-gray-500">Pendapatan Hari Ini</p>
                <p class="text-2xl font-bold text-green-600 mt-1">
                    Rp {{ number_format($totalPendapatan, 0, ',', '.') }}
                </p>
            </div>
            <div class="bg-white rounded-xl shadow p-5">
                <p class="text-sm text-gray-500">Antrian</p>
                <p class="text-3xl font-bold text-yellow-500 mt-1">{{ $antrian }}</p>
            </div>
            <div class="bg-white rounded-xl shadow p-5">
                <p class="text-sm text-gray-500">Selesai</p>
                <p class="text-3xl font-bold text-gray-500 mt-1">{{ $selesai }}</p>
            </div>
        </div>

        {{-- Statistik Grafik --}}
        <h3 class="text-lg font-medium text-gray-700 mb-3">📈 Statistik</h3>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-8">

            {{-- Line Chart Pendapatan 7 Hari --}}
            <div class="bg-white rounded-xl shadow p-5 md:col-span-2">
                <p class="text-sm font-semibold text-gray-600 mb-3">Pendapatan 7 Hari Terakhir</p>
                <canvas id="chartPendapatan" height="120"></canvas>
            </div>

            {{-- Donut Chart Status --}}
            <div class="bg-white rounded-xl shadow p-5 flex flex-col justify-between">
                <p class="text-sm font-semibold text-gray-600 mb-3">Distribusi Status Transaksi</p>
                <div class="flex justify-center">
                    <canvas id="chartStatus" height="200"></canvas>
                </div>
                <div class="mt-4 flex flex-col gap-2 text-xs text-gray-500">
                    <div class="flex items-center gap-2">
                        <span class="w-3 h-3 rounded-full bg-yellow-400 inline-block"></span>
                        Antrian: {{ $statStatus['antrian'] ?? 0 }}
                    </div>
                    <div class="flex items-center gap-2">
                        <span class="w-3 h-3 rounded-full bg-blue-400 inline-block"></span>
                        Dicuci: {{ $statStatus['dicuci'] ?? 0 }}
                    </div>
                    <div class="flex items-center gap-2">
                        <span class="w-3 h-3 rounded-full bg-purple-400 inline-block"></span>
                        Disetrika: {{ $statStatus['disetrika'] ?? 0 }}
                    </div>
                </div>
            </div>
        </div>

        {{-- Tabel Transaksi Masuk Hari Ini --}}
        <h3 class="text-lg font-medium text-gray-700 mb-3">Transaksi Masuk Hari Ini</h3>
        <div class="bg-white rounded-xl shadow overflow-hidden mb-8">
            <table class="w-full text-sm text-left">
                <thead class="bg-gray-50 text-gray-500 uppercase text-xs">
                    <tr>
                        <th class="px-4 py-3">Invoice</th>
                        <th class="px-4 py-3">Pelanggan</th>
                        <th class="px-4 py-3">Status</th>
                        <th class="px-4 py-3">Total</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse(\App\Models\Transaction::with('customer.user')
                        ->whereDate('created_at', today())
                        ->latest()
                        ->get() as $trx)
                        <tr class="hover:bg-gray-50">
                            <td class="px-4 py-3 font-mono text-blue-600">{{ $trx->invoice_code }}</td>
                            <td class="px-4 py-3">{{ $trx->customer->user->name }}</td>
                            <td class="px-4 py-3">
                                @php
                                    $statusColor = match($trx->status) {
                                        'antrian'   => 'bg-yellow-100 text-yellow-700',
                                        'dicuci'    => 'bg-blue-100 text-blue-700',
                                        'disetrika' => 'bg-purple-100 text-purple-700',
                                        default     => 'bg-gray-100 text-gray-600',
                                    };
                                @endphp
                                <span class="px-2 py-1 rounded-full text-xs font-medium {{ $statusColor }}">
                                    {{ ucfirst($trx->status) }}
                                </span>
                            </td>
                            <td class="px-4 py-3">Rp {{ number_format($trx->total_price, 0, ',', '.') }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="px-4 py-6 text-center text-gray-400">
                                Belum ada transaksi hari ini.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- Tabel Belum Dicuci --}}
        <h3 class="text-lg font-medium text-gray-700 mb-3">
            🕐 Belum Dicuci
            @if($antrian > 0)
                <span class="ml-2 px-2 py-0.5 bg-yellow-100 text-yellow-700 text-xs rounded-full font-semibold">
                    {{ $antrian }} antrian
                </span>
            @endif
        </h3>
        <div class="bg-white rounded-xl shadow overflow-hidden">
            <table class="w-full text-sm text-left">
                <thead class="bg-yellow-50 text-yellow-700 uppercase text-xs">
                    <tr>
                        <th class="px-4 py-3">Invoice</th>
                        <th class="px-4 py-3">Pelanggan</th>
                        <th class="px-4 py-3">Berat</th>
                        <th class="px-4 py-3">Total</th>
                        <th class="px-4 py-3">Masuk</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse(\App\Models\Transaction::with('customer.user')
                        ->where('status', 'antrian')
                        ->oldest()
                        ->get() as $trx)
                        <tr class="hover:bg-yellow-50">
                            <td class="px-4 py-3 font-mono text-blue-600">{{ $trx->invoice_code }}</td>
                            <td class="px-4 py-3">{{ $trx->customer->user->name }}</td>
                            <td class="px-4 py-3">{{ $trx->weight ?? '-' }} kg</td>
                            <td class="px-4 py-3">Rp {{ number_format($trx->total_price, 0, ',', '.') }}</td>
                            <td class="px-4 py-3 text-gray-400">{{ $trx->created_at->format('H:i') }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-4 py-6 text-center text-gray-400">
                                ✅ Semua cucian hari ini sudah diproses.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

    </div>

    {{-- Chart.js CDN --}}
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        const labelsPendapatan = @json($chartLabels);
        const dataPendapatan   = @json($chartPendapatan);
        const dataStatus       = @json($statStatus);

        // Line Chart - Pendapatan 7 Hari Terakhir
        new Chart(document.getElementById('chartPendapatan'), {
            type: 'line',
            data: {
                labels: labelsPendapatan,
                datasets: [{
                    label: 'Pendapatan (Rp)',
                    data: dataPendapatan,
                    borderColor: '#3b82f6',
                    backgroundColor: 'rgba(59,130,246,0.1)',
                    borderWidth: 2,
                    pointBackgroundColor: '#3b82f6',
                    tension: 0.4,
                    fill: true,
                }]
            },
            options: {
                responsive: true,
                plugins: { legend: { display: false } },
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            callback: val => 'Rp ' + val.toLocaleString('id-ID')
                        }
                    }
                }
            }
        });

        // Donut Chart - Distribusi Status
        new Chart(document.getElementById('chartStatus'), {
            type: 'doughnut',
            data: {
                labels: ['Antrian', 'Dicuci', 'Disetrika'],
                datasets: [{
                    data: [
                        dataStatus.antrian   ?? 0,
                        dataStatus.dicuci    ?? 0,
                        dataStatus.disetrika ?? 0,
                    ],
                    backgroundColor: ['#facc15', '#60a5fa', '#c084fc'],
                    borderWidth: 2,
                    borderColor: '#fff'
                }]
            },
            options: {
                responsive: true,
                cutout: '65%',
                plugins: {
                    legend: { display: false },
                    tooltip: {
                        callbacks: {
                            label: ctx => ` ${ctx.label}: ${ctx.raw} transaksi`
                        }
                    }
                }
            }
        });
    </script>
</x-app-layout>