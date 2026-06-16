<x-app-layout>
    <div class="mb-6 flex items-center justify-between flex-wrap gap-4">
        <div>
            <h2 class="text-2xl font-bold text-gray-800">Transaksi Laundry</h2>
            <p class="text-sm text-gray-500 mt-1">Daftar semua transaksi</p>
        </div>
        <div class="flex items-center gap-3">
            <a href="{{ route('transactions.report') }}"
                class="flex items-center gap-2 bg-gray-600 hover:bg-gray-700 text-white text-sm px-4 py-2 rounded-lg transition">
                <i class="fa-solid fa-chart-line"></i>
                Laporan
            </a>
            <a href="{{ route('transactions.create') }}"
                class="flex items-center gap-2 bg-blue-600 hover:bg-blue-700 text-white text-sm px-4 py-2 rounded-lg transition">
                <i class="fa-solid fa-plus"></i>
                Transaksi Baru
            </a>
        </div>
    </div>

    {{-- Filter Pencarian --}}
    <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-4 mb-6">
        <form method="GET" action="{{ route('transactions.index') }}" class="flex flex-wrap items-end gap-4">
            <div class="flex-1 min-w-[250px]">
                <label for="search" class="block text-xs font-medium text-gray-600 mb-1.5">
                    <i class="fa-solid fa-search mr-1"></i> Cari Pelanggan / Invoice
                </label>
                <div class="relative">
                    <i class="fa-solid fa-user absolute left-3 top-1/2 -translate-y-1/2 text-gray-400 text-sm"></i>
                    <input type="text" id="search" name="search" value="{{ request('search') }}"
                        placeholder="Nama pelanggan, nomor telepon, atau kode invoice..."
                        class="w-full pl-9 pr-3 py-2.5 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500 text-sm">
                </div>
                <p class="text-xs text-gray-400 mt-1">
                    <i class="fa-solid fa-info-circle"></i> Contoh: "Budi", "081234", atau "LND-0001"
                </p>
            </div>
            <div class="flex gap-2">
                <button type="submit"
                    class="px-5 py-2.5 bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium rounded-lg transition shadow-sm">
                    <i class="fa-solid fa-search mr-1"></i> Cari
                </button>
                @if(request('search'))
                    <a href="{{ route('transactions.index') }}"
                        class="px-5 py-2.5 bg-gray-100 hover:bg-gray-200 text-gray-700 text-sm font-medium rounded-lg transition">
                        <i class="fa-solid fa-rotate-left mr-1"></i> Reset
                    </a>
                @endif
            </div>
        </form>

        {{-- Info hasil pencarian --}}
        @if(request('search'))
            <div class="mt-3 p-3 bg-blue-50 rounded-lg">
                <div class="flex items-center gap-2 text-sm text-blue-800">
                    <i class="fa-solid fa-magnifying-glass"></i>
                    <span>
                        Hasil pencarian untuk: <strong>"{{ request('search') }}"</strong>
                        — Ditemukan <strong>{{ $transactions->total() }}</strong> transaksi
                    </span>
                </div>
            </div>
        @endif
    </div>

    {{-- Flash messages --}}
    @if(session('success'))
        <div x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 3000)"
            x-transition:enter="transition ease-out duration-350" x-transition:enter-start="opacity-0 translate-y-10"
            x-transition:enter-end="opacity-100 translate-y-0" x-transition:leave="transition ease-in duration-300"
            x-transition:leave-start="opacity-100 translate-y-0" x-transition:leave-end="opacity-0 translate-y-10"
            class="fixed bottom-6 left-1/2 -translate-x-1/2 z-50 flex items-center gap-2.5 bg-white border border-green-600 text-green-900 text-sm font-medium px-5 py-3 rounded-full shadow-lg">
            <span class="w-2 h-2 rounded-full bg-green-500 shrink-0"></span>
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 3000)"
            x-transition:enter="transition ease-out duration-350" x-transition:enter-start="opacity-0 translate-y-10"
            x-transition:enter-end="opacity-100 translate-y-0" x-transition:leave="transition ease-in duration-300"
            x-transition:leave-start="opacity-100 translate-y-0" x-transition:leave-end="opacity-0 translate-y-10"
            class="fixed bottom-6 left-1/2 -translate-x-1/2 z-50 flex items-center gap-2.5 bg-white border border-red-600 text-red-900 text-sm font-medium px-5 py-3 rounded-full shadow-lg">
            <span class="w-2 h-2 rounded-full bg-red-500 shrink-0"></span>
            {{ session('error') }}
        </div>
    @endif

    {{-- Tabel Transaksi --}}
    <div class="bg-white rounded-xl shadow overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="bg-gray-50 border-b border-gray-200">
                    <tr>
                        <th class="px-4 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">
                            Invoice</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">
                            Pelanggan</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">
                            Layanan</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">
                            Total</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">
                            Status</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">
                            Pembayaran</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">
                            Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($transactions as $invoiceCode => $items)
                                        @php
                                            $first = $items->first();
                                            $grandTotal = $items->sum('total_price');
                                            $customerName = $first->customer->user->name ?? 'Tidak diketahui';
                                            $customerPhone = $first->customer->phone ?? '-';

                                            // Highlight keyword pencarian
                                            $highlightedName = $customerName;
                                            $highlightedInvoice = $invoiceCode;
                                            if (request('search')) {
                                                $search = request('search');
                                                $highlightedName = str_ireplace($search, '<mark class="bg-yellow-200 px-0.5 rounded">' . $search . '</mark>', $customerName);
                                                $highlightedInvoice = str_ireplace($search, '<mark class="bg-yellow-200 px-0.5 rounded">' . $search . '</mark>', $invoiceCode);
                                            }
                                        @endphp

                                        <tr class="border-b hover:bg-gray-50 transition">
                                            <td class="px-4 py-3 font-mono text-xs font-semibold text-gray-700">
                                                {!! $highlightedInvoice !!}
                                            </td>

                                            <td class="px-4 py-3">
                                                <div class="flex items-center gap-2">
                                                    <div class="w-8 h-8 bg-blue-100 rounded-full flex items-center justify-center">
                                                        <i class="fa-solid fa-user text-blue-600 text-sm"></i>
                                                    </div>
                                                    <div>
                                                        <p class="font-medium text-gray-800">{!! $highlightedName !!}</p>
                                                        <p class="text-xs text-gray-500">
                                                            <i class="fa-solid fa-phone-alt mr-1"></i> {{ $customerPhone }}
                                                        </p>
                                                    </div>
                                                </div>
                                            </td>

                                            <td class="px-4 py-3">
                                                <div class="flex flex-col gap-1">
                                                    @foreach($items as $item)
                                                        <div class="text-xs">
                                                            <span
                                                                class="font-medium text-gray-700">{{ $item->service->service_name ?? '-' }}</span>
                                                            <span class="text-gray-400">({{ $item->service->unit ?? '-' }})</span>
                                                            <span class="text-gray-500">— Rp
                                                                {{ number_format($item->total_price, 0, ',', '.') }}</span>
                                                        </div>
                                                    @endforeach
                                                </div>
                                            </td>

                                            <td class="px-4 py-3 font-semibold text-gray-800">
                                                Rp {{ number_format($grandTotal, 0, ',', '.') }}
                                            </td>

                                            <td class="px-4 py-3">
                                                <span class="text-xs px-2.5 py-1 rounded-full font-medium
                                                        {{ $first->status == 'antrian' ? 'bg-gray-100 text-gray-600' : '' }}
                                                        {{ $first->status == 'dicuci' ? 'bg-blue-100 text-blue-700' : '' }}
                                                        {{ $first->status == 'disetrika' ? 'bg-yellow-100 text-yellow-700' : '' }}
                                                        {{ $first->status == 'siap_diambil' ? 'bg-green-100 text-green-700' : '' }}
                                                        {{ $first->status == 'diambil' ? 'bg-gray-200 text-gray-500' : '' }}">
                                                    {{ match ($first->status) {
                            'antrian' => '📋 Antrian',
                            'dicuci' => '🫧 Dicuci',
                            'disetrika' => '♨️ Disetrika',
                            'siap_diambil' => '✅ Siap Diambil',
                            'diambil' => '📦 Diambil',
                            default => ucfirst($first->status),
                        } }}
                                                </span>
                                            </td>

                                            <td class="px-4 py-3">
                                                <span
                                                    class="px-2 py-1 rounded text-xs font-medium
                                                        {{ $first->payment_status == 'paid' ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                                                    {{ $first->payment_status == 'paid' ? '✓ Lunas' : '⏳ Pending' }}
                                                </span>
                                                <br>
                                                <span class="text-xs text-gray-500">
                                                    <i class="fa-regular fa-credit-card mr-1"></i>
                                                    {{ ucfirst($first->payment_method) }}
                                                </span>
                                            </td>

                                            <td class="px-4 py-3">
                                                <div class="flex items-center gap-2">
                                                    <a href="{{ route('transactions.show', $first->id) }}"
                                                        class="inline-flex items-center gap-1 bg-blue-600 hover:bg-blue-700 text-white text-xs px-3 py-1.5 rounded-lg transition">
                                                        <i class="fa-solid fa-eye text-[10px]"></i> Detail
                                                    </a>

                                                    <form action="{{ route('transactions.destroy', $first->id) }}" method="POST"
                                                        @submit.prevent="
                                                                if (confirm('Hapus transaksi {{ $invoiceCode }}? Tindakan ini tidak bisa dibatalkan.')) {
                                                                    $el.submit()
                                                                }
                                                            ">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit"
                                                            class="inline-flex items-center gap-1 bg-red-500 hover:bg-red-600 text-white text-xs px-3 py-1.5 rounded-lg transition">
                                                            <i class="fa-solid fa-trash text-[10px]"></i> Hapus
                                                        </button>
                                                    </form>
                                                </div>
                                            </td>
                                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-4 py-12 text-center">
                                <i class="fa-solid fa-inbox text-4xl text-gray-300 mb-3 block"></i>
                                <p class="text-gray-400">
                                    @if(request('search'))
                                        Tidak ada transaksi ditemukan untuk "<strong>{{ request('search') }}</strong>"
                                    @else
                                        Belum ada transaksi
                                    @endif
                                </p>
                                @if(request('search'))
                                    <a href="{{ route('transactions.index') }}"
                                        class="text-blue-600 text-sm mt-2 inline-block hover:underline">
                                        <i class="fa-solid fa-arrow-left mr-1"></i> Lihat semua transaksi
                                    </a>
                                @endif
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- Pagination Links --}}
        @if($transactions->hasPages())
            <div class="px-4 py-3 border-t border-gray-200 bg-gray-50">
                {{ $transactions->withQueryString()->links() }}
            </div>
        @endif

        {{-- Info Pagination --}}
        <div class="px-4 py-2 bg-gray-50 border-t border-gray-200 text-xs text-gray-500 text-center">
            Menampilkan {{ $transactions->firstItem() ?? 0 }} - {{ $transactions->lastItem() ?? 0 }}
            dari total {{ $transactions->total() }} transaksi
        </div>
    </div>
</x-app-layout>