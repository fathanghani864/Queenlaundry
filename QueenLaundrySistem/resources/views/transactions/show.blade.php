<x-app-layout>

    <style>
        @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=JetBrains+Mono:wght@400;600&display=swap');

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
        }

        .step {
            position: relative;
            padding-left: 2rem;
            padding-bottom: 1.5rem;
        }

        .step:not(:last-child)::before {
            content: '';
            position: absolute;
            left: .6rem;
            top: 1.4rem;
            width: 2px;
            bottom: 0;
            background: #e2e8f0;
        }

        .step-dot {
            position: absolute;
            left: 0;
            top: .2rem;
            width: 1.25rem;
            height: 1.25rem;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: .55rem;
            font-weight: 700;
        }

        .step-dot.done {
            background: #2563eb;
            color: #fff;
        }

        .step-dot.active {
            background: #fff;
            color: #2563eb;
            border: 2px solid #2563eb;
        }

        .step-dot.idle {
            background: #e2e8f0;
            color: #94a3b8;
        }

        .action-btn {
            transition: transform .15s, box-shadow .15s;
        }

        .action-btn:hover {
            transform: translateY(-1px);
            box-shadow: 0 4px 12px rgba(0, 0, 0, .1);
        }

        select.status-select {
            appearance: none;
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='16' height='16' viewBox='0 0 24 24' fill='none' stroke='%2364748b' stroke-width='2'%3E%3Cpath d='M6 9l6 6 6-6'/%3E%3C/svg%3E");
            background-repeat: no-repeat;
            background-position: right .75rem center;
            padding-right: 2.5rem;
        }

        .service-card {
            cursor: pointer;
            border: 2px solid #e5e7eb;
            border-radius: 1rem;
            padding: 1rem;
            transition: border-color .15s, background .15s;
        }

        .service-card:hover {
            border-color: #93c5fd;
            background: #f0f9ff;
        }

        .service-card.selected {
            border-color: #2563eb;
            background: #eff6ff;
        }

        .panel-update {
            display: none;
        }

        .panel-update.show {
            display: block;
            animation: fadeIn .2s ease;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(-6px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @media print {
            body * {
                visibility: hidden !important;
                margin: 0;
            }

            #receipt,
            #receipt * {
                visibility: visible !important;
            }

            #receipt {
                position: fixed;
                inset: 0;
                display: flex;
                align-items: center;
                justify-content: center;
            }

            .no-print {
                display: none !important;
            }
        }
    </style>

    {{-- ══ HEADER ══ --}}
    <div class="mb-6 flex flex-wrap items-center justify-between gap-3 no-print">
        <div class="flex items-center gap-3">
            <a href="{{ route('transactions.index') }}"
                class="w-9 h-9 rounded-lg border border-gray-200 flex items-center justify-center text-gray-500 hover:bg-gray-50 transition">
                <i class="fa-solid fa-arrow-left text-sm"></i>
            </a>
            <div>
                <h2 class="text-2xl font-bold text-gray-800">Detail Transaksi</h2>
                <p class="text-sm text-gray-400 font-mono">{{ $transaction->invoice_code }}</p>
            </div>
        </div>

        <div class="flex items-center gap-2">
            @if($transaction->payment_status == 'paid')
                <button onclick="printReceipt()"
                    class="action-btn flex items-center gap-2 bg-gray-800 hover:bg-gray-900 text-white text-sm px-4 py-2 rounded-lg">
                    <i class="fa-solid fa-print text-xs"></i> Cetak Struk
                </button>
            @else
                <button disabled
                    class="flex items-center gap-2 bg-gray-300 text-gray-500 text-sm px-4 py-2 rounded-lg cursor-not-allowed">
                    <i class="fa-solid fa-lock text-xs"></i> Cetak Struk
                </button>
            @endif

            @if($transaction->customer->user->phone ?? false)
                <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $transaction->customer->user->phone) }}?text={{ urlencode('Halo ' . $transaction->customer->user->name . ', laundry Anda (' . $transaction->invoice_code . ') sedang diproses. Terima kasih!') }}"
                    target="_blank"
                    class="action-btn flex items-center gap-2 bg-green-500 hover:bg-green-600 text-white text-sm px-4 py-2 rounded-lg">
                    <i class="fa-brands fa-whatsapp text-xs"></i> Notif WA
                </a>
            @endif
        </div>
    </div>

    @if(session('success'))
        <div
            class="mb-4 bg-green-50 border border-green-200 text-green-800 px-4 py-3 rounded-xl flex items-center gap-2 no-print">
            <i class="fa-solid fa-circle-check text-green-500"></i> {{ session('success') }}
        </div>
    @endif
    @if(session('error'))
        <div
            class="mb-4 bg-red-50 border border-red-200 text-red-800 px-4 py-3 rounded-xl flex items-center gap-2 no-print">
            <i class="fa-solid fa-circle-xmark text-red-500"></i> {{ session('error') }}
        </div>
    @endif

    {{-- ══ MAIN GRID ══ --}}
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-5 no-print">

        {{-- ── SISI KIRI (lg:col-span-2) ── --}}
        <div class="lg:col-span-2 flex flex-col gap-5">

            {{-- Informasi Transaksi --}}
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
                <div class="px-6 py-4 border-b border-gray-100 flex items-center justify-between">
                    <h3 class="font-bold text-gray-800 flex items-center gap-2">
                        <i class="fa-solid fa-receipt text-blue-500 text-sm"></i> Informasi Transaksi
                    </h3>
                    <span class="text-xs font-mono text-gray-400">
                        {{ $transaction->created_at->format('d M Y, H:i') }}
                    </span>
                </div>

                <div class="px-6 py-5 grid grid-cols-2 gap-x-8 gap-y-4 text-sm">
                    <div>
                        <p class="text-gray-400 text-xs uppercase tracking-wide mb-1">No. Invoice</p>
                        <p class="font-mono font-semibold text-gray-800">{{ $transaction->invoice_code }}</p>
                    </div>
                    <div>
                        <p class="text-gray-400 text-xs uppercase tracking-wide mb-1">Pelanggan</p>
                        <p class="font-semibold text-gray-800">{{ $transaction->customer->user->name }}</p>
                    </div>
                    <div>
                        <p class="text-gray-400 text-xs uppercase tracking-wide mb-1">Admin</p>
                        <p class="font-semibold text-gray-800">{{ $transaction->admin->name ?? '-' }}</p>
                    </div>
                    <div>
                        <p class="text-gray-400 text-xs uppercase tracking-wide mb-1">Tanggal Masuk</p>
                        <p class="font-semibold text-gray-800">{{ $transaction->created_at->format('d M Y') }}</p>
                    </div>
                    @if($transaction->paid_at)
                        <div>
                            <p class="text-gray-400 text-xs uppercase tracking-wide mb-1">Tanggal Bayar</p>
                            <p class="font-semibold text-gray-800">{{ $transaction->paid_at->format('d M Y, H:i') }}</p>
                        </div>
                    @endif
                </div>

                {{-- Tabel Rincian Layanan --}}
                <div class="px-6 pb-5">
                    <p class="text-gray-400 text-xs uppercase tracking-wide mb-3">Rincian Layanan</p>
                    <div class="rounded-xl border border-gray-100 overflow-hidden">
                        <table class="w-full text-sm">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-4 py-2.5 text-left text-xs text-gray-500 font-semibold">Layanan</th>
                                    <th class="px-4 py-2.5 text-left text-xs text-gray-500 font-semibold">Qty / Berat</th>
                                    <th class="px-4 py-2.5 text-left text-xs text-gray-500 font-semibold">Harga Satuan</th>
                                    <th class="px-4 py-2.5 text-left text-xs text-gray-500 font-semibold">Status</th>
                                    <th class="px-4 py-2.5 text-right text-xs text-gray-500 font-semibold">Subtotal</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($invoiceTransactions as $item)
                                    @php
                                        $statusColor = match ($item->status) {
                                            'antrian' => 'bg-gray-100 text-gray-600',
                                            'dicuci' => 'bg-blue-100 text-blue-700',
                                            'disetrika' => 'bg-yellow-100 text-yellow-700',
                                            'siap_diambil' => 'bg-green-100 text-green-700',
                                            'diambil' => 'bg-gray-200 text-gray-500',
                                            default => 'bg-gray-100 text-gray-600',
                                        };
                                        $statusLabel = match ($item->status) {
                                            'antrian' => '📋 Antrian',
                                            'dicuci' => '🫧 Dicuci',
                                            'disetrika' => '♨️ Disetrika',
                                            'siap_diambil' => '✅ Siap Diambil',
                                            'diambil' => '📦 Diambil',
                                            default => ucfirst($item->status),
                                        };
                                    @endphp
                                    <tr class="border-t border-gray-100">
                                        <td class="px-4 py-3 font-medium text-gray-800">
                                            {{ $item->service->service_name }}
                                            <span class="text-gray-400 font-normal text-xs">({{ $item->service->unit }})</span>
                                        </td>
                                        <td class="px-4 py-3 text-gray-700">
                                            @if($item->weight)
                                                {{ $item->weight }} Kg
                                            @elseif($item->quantity)
                                                {{ $item->quantity }} Pcs
                                            @else -
                                            @endif
                                        </td>
                                        <td class="px-4 py-3 text-gray-700">
                                            Rp {{ number_format($item->service->price, 0, ',', '.') }}
                                        </td>
                                        <td class="px-4 py-3">
                                            <span class="text-xs px-2 py-1 rounded-full font-medium {{ $statusColor }}">
                                                {{ $statusLabel }}
                                            </span>
                                        </td>
                                        <td class="px-4 py-3 text-right font-semibold text-gray-800">
                                            Rp {{ number_format($item->total_price, 0, ',', '.') }}
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>

                {{-- Bukti Bayar --}}
                <div class="px-6 pb-5">
                    <p class="text-gray-400 text-xs uppercase tracking-wide mb-2">Bukti Transfer</p>
                    @if($transaction->payment_proof)
                        <a href="{{ Storage::url($transaction->payment_proof) }}" target="_blank">
                            <img src="{{ Storage::url($transaction->payment_proof) }}" alt="Bukti Transfer"
                                class="w-full max-h-72 rounded-xl border border-gray-200 object-contain bg-gray-50 hover:opacity-90 transition cursor-zoom-in">
                        </a>
                        <p class="text-xs text-gray-400 mt-1.5 flex items-center gap-1">
                            <i class="fa-solid fa-magnifying-glass-plus"></i> Klik gambar untuk memperbesar
                        </p>
                    @else
                        <div
                            class="flex items-center gap-3 border border-dashed border-gray-200 bg-gray-50 rounded-xl px-4 py-5 text-gray-400">
                            <i class="fa-solid fa-image text-2xl"></i>
                            <div>
                                <p class="text-sm font-medium text-gray-500">Belum ada bukti transfer</p>
                                <p class="text-xs mt-0.5">Belum diunggah oleh pelanggan</p>
                            </div>
                        </div>
                    @endif
                </div>

                {{-- Total bar --}}
                <div class="mx-6 mb-6 bg-blue-600 rounded-xl px-5 py-4 flex items-center justify-between text-white">
                    <div>
                        <p class="text-blue-200 text-xs uppercase tracking-wide">Total Tagihan</p>
                        <p class="text-2xl font-extrabold">Rp {{ number_format($grandTotal, 0, ',', '.') }}</p>
                    </div>
                    <div class="text-right">
                        <p class="text-blue-200 text-xs uppercase tracking-wide">Metode</p>
                        <p class="font-bold capitalize">{{ $transaction->payment_method }}</p>
                        <span
                            class="mt-1 inline-block text-xs px-2 py-0.5 rounded-full font-semibold
                            {{ $transaction->payment_status == 'paid' ? 'bg-green-400 text-green-900' : 'bg-red-400 text-red-900' }}">
                            {{ $transaction->payment_status == 'paid' ? '✓ Lunas' : '⏳ Pending' }}
                        </span>
                    </div>
                </div>
            </div>

            {{-- Data Pelanggan --}}
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100">
                <div class="px-6 py-4 border-b border-gray-100">
                    <h3 class="font-bold text-gray-800 flex items-center gap-2">
                        <i class="fa-solid fa-user text-purple-500 text-sm"></i> Data Pelanggan
                    </h3>
                </div>
                <div class="px-6 py-5 flex items-center gap-4">
                    <div
                        class="w-12 h-12 rounded-full bg-gradient-to-br from-purple-400 to-blue-500 flex items-center justify-center text-white font-bold text-lg shrink-0">
                        {{ strtoupper(substr($transaction->customer->user->name, 0, 1)) }}
                    </div>
                    <div class="flex-1 grid grid-cols-2 gap-x-8 gap-y-2 text-sm">
                        <div>
                            <p class="text-gray-400 text-xs">Nama</p>
                            <p class="font-semibold text-gray-800">{{ $transaction->customer->user->name }}</p>
                        </div>
                        <div>
                            <p class="text-gray-400 text-xs">Email</p>
                            <p class="font-medium text-gray-700">{{ $transaction->customer->user->email ?? '-' }}</p>
                        </div>
                        <div>
                            <p class="text-gray-400 text-xs">No. HP</p>
                            <p class="font-semibold text-gray-800">
                                {{ $transaction->customer->phone ?? $transaction->customer->user->phone ?? '-' }}</p>
                        </div>
                        <div>
                            <p class="text-gray-400 text-xs">Alamat</p>
                            <p class="font-medium text-gray-700">{{ $transaction->customer->address ?? '-' }}</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- ── SISI KANAN (lg:col-span-1) ── --}}
        <div class="flex flex-col gap-5">

            {{-- Update Status Laundry --}}
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100">
                <div class="px-6 py-4 border-b border-gray-100">
                    <h3 class="font-bold text-gray-800 flex items-center gap-2">
                        <i class="fa-solid fa-sliders text-orange-500 text-sm"></i> Update Status Laundry
                    </h3>
                    <p class="text-xs text-gray-400 mt-0.5">Update status untuk SEMUA layanan sekaligus</p>
                </div>
                
                <form action="{{ route('transactions.updateStatus', $transaction->id) }}" method="POST" class="px-6 py-5">
                    @csrf
                    @method('PUT')
                    
                    <input type="hidden" name="update_type" value="all_status">

                    <label class="block text-xs text-gray-500 uppercase tracking-wide mb-2">Status Laundry</label>
                    <select name="status" id="select-status-all"
                        class="status-select w-full border border-gray-200 rounded-xl px-3 py-2.5 text-sm text-gray-800 focus:outline-none focus:ring-2 focus:ring-blue-500 mb-5">
                        <option value="antrian">📋 Antrian</option>
                        <option value="dicuci">🫧 Dicuci</option>
                        <option value="disetrika">♨️ Disetrika</option>
                        <option value="siap_diambil">✅ Siap Diambil</option>
                        <option value="diambil">📦 Diambil</option>
                    </select>

                    <div class="mb-5 p-3 bg-blue-50 rounded-lg">
                        <p class="text-xs text-blue-700 flex items-center gap-1">
                            <i class="fa-solid fa-info-circle"></i>
                            Info: Status akan diupdate untuk semua layanan ({{ count($invoiceTransactions) }} layanan)
                        </p>
                    </div>

                    <button type="submit"
                        class="w-full bg-blue-600 hover:bg-blue-700 text-white font-semibold text-sm py-2.5 rounded-xl transition">
                        <i class="fa-solid fa-floppy-disk mr-1"></i> Update Semua Status
                    </button>
                </form>
            </div>

            {{-- Progress Tracker --}}
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100">
                <div class="px-6 py-4 border-b border-gray-100">
                    <h3 class="font-bold text-gray-800 flex items-center gap-2">
                        <i class="fa-solid fa-list-check text-blue-500 text-sm"></i> Progress Keseluruhan
                    </h3>
                </div>
                <div class="px-6 py-5" id="progress-steps">
                    {{-- Diisi oleh JS --}}
                </div>
            </div>

            {{-- Status Pembayaran Utama (FIXED) --}}
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100">
    <div class="px-6 py-4 border-b border-gray-100">
        <h3 class="font-bold text-gray-800 flex items-center gap-2">
            <i class="fa-solid fa-money-bill text-green-500 text-sm"></i> Status Pembayaran
        </h3>
    </div>
    
    {{-- Status saat ini --}}
    <div class="px-6 py-3 bg-gray-50 border-b border-gray-100">
        <div class="flex items-center justify-between">
            <span class="text-sm text-gray-600">Status Saat Ini:</span>
            @if($transaction->payment_status == 'paid')
                <span class="px-3 py-1 rounded-full text-sm font-semibold bg-green-100 text-green-800">
                    ✅ LUNAS
                </span>
            @else
                <span class="px-3 py-1 rounded-full text-sm font-semibold bg-yellow-100 text-yellow-800">
                    ⏳ PENDING
                </span>
            @endif
        </div>
        @if($transaction->paid_at && $transaction->payment_status == 'paid')
            <div class="text-xs text-gray-500 mt-1">
                Dibayar: {{ $transaction->paid_at->format('d/m/Y H:i') }}
            </div>
        @endif
    </div>
    
    {{-- Form untuk transfer (belum lunas) --}}
    @if($transaction->payment_method == 'transfer' && $transaction->payment_status != 'paid')
    <div class="px-6 py-4 border-b border-gray-100">
        <h4 class="text-sm font-semibold text-gray-700 mb-3">Konfirmasi Pembayaran Transfer</h4>
        <form action="{{ route('transactions.updatePaymentStatus', $transaction->id) }}" 
              method="POST" 
              enctype="multipart/form-data">
            @csrf
            @method('PATCH')
            
            <input type="hidden" name="payment_status" value="paid">
            
            <div class="mb-4">
                <label for="payment_proof" class="block text-xs text-gray-500 uppercase tracking-wide mb-2">
                    Bukti Transfer <span class="text-red-500">*</span>
                </label>
                <input type="file" 
                       class="w-full border border-gray-200 rounded-xl px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-green-500 @error('payment_proof') is-invalid @enderror" 
                       id="payment_proof" 
                       name="payment_proof" 
                       accept="image/jpeg,image/png,image/jpg,image/webp"
                       required>
                <small class="text-xs text-gray-400">Format: JPG, JPEG, PNG, WEBP. Maksimal 2MB</small>
                @error('payment_proof')
                    <div class="text-red-500 text-xs mt-1">{{ $message }}</div>
                @enderror
            </div>
            
            <button type="submit"
                    class="w-full bg-green-600 hover:bg-green-700 text-white font-semibold text-sm py-2.5 rounded-xl transition">
                <i class="fa-solid fa-check-circle mr-1"></i> Konfirmasi Pembayaran LUNAS
            </button>
        </form>
    </div>
    @endif
    
    {{-- Form untuk cash (belum lunas) --}}
    @if($transaction->payment_method == 'cash' && $transaction->payment_status != 'paid')
    <div class="px-6 py-4 border-b border-gray-100">
        <h4 class="text-sm font-semibold text-gray-700 mb-3">Konfirmasi Pembayaran Cash</h4>
        <form action="{{ route('transactions.updatePaymentStatus', $transaction->id) }}" method="POST">
            @csrf
            @method('PATCH')
            
            <input type="hidden" name="payment_status" value="paid">
            
            <div class="mb-4 p-3 bg-blue-50 rounded-lg">
                <p class="text-xs text-blue-700 flex items-center gap-1">
                    <i class="fa-solid fa-info-circle"></i>
                    Konfirmasi bahwa pembayaran cash sudah diterima.
                </p>
            </div>
            
            <button type="submit"
                    class="w-full bg-green-600 hover:bg-green-700 text-white font-semibold text-sm py-2.5 rounded-xl transition">
                <i class="fa-solid fa-check-circle mr-1"></i> Konfirmasi Pembayaran LUNAS
            </button>
        </form>
    </div>
    @endif
    
    {{-- Form untuk kembali ke pending (jika sudah lunas) --}}
    @if($transaction->payment_status == 'paid')
    <div class="px-6 py-4">
        <h4 class="text-sm font-semibold text-gray-700 mb-3 text-red-600">Batalkan Konfirmasi</h4>
        <form action="{{ route('transactions.updatePaymentStatus', $transaction->id) }}" method="POST">
            @csrf
            @method('PATCH')
            
            <input type="hidden" name="payment_status" value="pending">
            
            <div class="mb-4 p-3 bg-red-50 rounded-lg">
                <p class="text-xs text-red-700 flex items-center gap-1">
                    <i class="fa-solid fa-exclamation-triangle"></i>
                    Peringatan: Mengembalikan ke PENDING akan membatalkan status LUNAS.
                </p>
            </div>
            
            <button type="submit"
                    class="w-full bg-red-600 hover:bg-red-700 text-white font-semibold text-sm py-2.5 rounded-xl transition"
                    onclick="return confirm('Yakin ingin mengembalikan status pembayaran ke PENDING?')">
                <i class="fa-solid fa-undo mr-1"></i> Kembalikan ke PENDING
            </button>
        </form>
    </div>
    @endif
</div>
        </div>
    </div>

    {{-- ══ STRUK KERTAS (PRINT ONLY) ══ --}}
    <div id="receipt" style="display:none;">
        <div style="width:320px; font-family:'Courier New',monospace; font-size:12px; padding:20px; border:1px dashed #aaa; margin:auto; background:#fff;">
            <div style="text-align:center; border-bottom:1px dashed #aaa; padding-bottom:12px; margin-bottom:12px;">
                <div style="font-size:18px; font-weight:900; letter-spacing:2px;">🧺 LAUNDRY</div>
                <div style="font-size:10px; color:#555; margin-top:2px;">Struk Transaksi Resmi</div>
            </div>

            <div style="display:flex; justify-content:space-between; margin-bottom:4px;">
                <span style="color:#555;">Invoice</span>
                <span style="font-weight:700;">{{ $transaction->invoice_code }}</span>
            </div>
            <div style="display:flex; justify-content:space-between; margin-bottom:12px;">
                <span style="color:#555;">Tanggal</span>
                <span>{{ $transaction->created_at->format('d/m/Y H:i') }}</span>
            </div>

            <div style="border-top:1px dashed #aaa; padding-top:10px; margin-bottom:10px;">
                <div style="color:#555; font-size:10px; text-transform:uppercase; margin-bottom:5px;">Pelanggan</div>
                <div style="font-weight:700;">{{ $transaction->customer->user->name }}</div>
                @if($transaction->customer->user->phone ?? false)
                    <div>{{ $transaction->customer->user->phone }}</div>
                @endif
                @if($transaction->customer->address ?? false)
                    <div style="color:#555; font-size:10px;">{{ $transaction->customer->address }}</div>
                @endif
            </div>

            <div style="border-top:1px dashed #aaa; padding:10px 0; margin-bottom:8px;">
                <div style="color:#555; font-size:10px; text-transform:uppercase; margin-bottom:5px;">Rincian Layanan</div>
                @foreach($invoiceTransactions as $item)
                    <div style="margin-bottom:8px; padding-bottom:8px; border-bottom:1px dotted #eee;">
                        <div style="display:flex; justify-content:space-between;">
                            <span style="font-weight:700;">{{ $item->service->service_name }}</span>
                            <span style="color:#555;">{{ $item->service->unit }}</span>
                        </div>
                        @if($item->weight)
                            <div style="display:flex; justify-content:space-between; margin-top:2px;">
                                <span style="color:#555; font-size:10px;">Berat</span>
                                <span>{{ $item->weight }} Kg</span>
                            </div>
                        @elseif($item->quantity)
                            <div style="display:flex; justify-content:space-between; margin-top:2px;">
                                <span style="color:#555; font-size:10px;">Jumlah</span>
                                <span>{{ $item->quantity }} Pcs</span>
                            </div>
                        @endif
                        <div style="display:flex; justify-content:space-between; margin-top:2px;">
                            <span style="color:#555; font-size:10px;">Harga Satuan</span>
                            <span>Rp {{ number_format($item->service->price, 0, ',', '.') }}</span>
                        </div>
                        <div style="display:flex; justify-content:space-between; margin-top:2px;">
                            <span style="color:#555; font-size:10px;">Subtotal</span>
                            <span style="font-weight:700;">Rp {{ number_format($item->total_price, 0, ',', '.') }}</span>
                        </div>
                        <div style="display:flex; justify-content:space-between; margin-top:2px;">
                            <span style="color:#555; font-size:10px;">Status</span>
                            <span style="font-size:10px;">
                                @switch($item->status)
                                    @case('antrian') 📋 Antrian @break
                                    @case('dicuci') 🫧 Dicuci @break
                                    @case('disetrika') ♨️ Disetrika @break
                                    @case('siap_diambil') ✅ Siap Diambil @break
                                    @case('diambil') 📦 Diambil @break
                                    @default {{ $item->status }}
                                @endswitch
                            </span>
                        </div>
                    </div>
                @endforeach
            </div>

            <div style="border-top:1px dashed #aaa; padding-top:10px; margin-bottom:10px;">
                <div style="display:flex; justify-content:space-between; font-size:14px; font-weight:900;">
                    <span>TOTAL</span>
                    <span>Rp {{ number_format($grandTotal, 0, ',', '.') }}</span>
                </div>
                <div style="display:flex; justify-content:space-between; margin-top:4px; color:#555;">
                    <span>Metode</span>
                    <span style="text-transform:uppercase;">{{ $transaction->payment_method }}</span>
                </div>
                <div style="display:flex; justify-content:space-between; margin-top:2px;">
                    <span>Status</span>
                    <span style="font-weight:700; color:{{ $transaction->payment_status == 'paid' ? '#15803d' : '#dc2626' }};">
                        {{ $transaction->payment_status == 'paid' ? 'LUNAS' : 'PENDING' }}
                    </span>
                </div>
                @if($transaction->paid_at)
                    <div style="display:flex; justify-content:space-between; margin-top:2px; color:#555; font-size:10px;">
                        <span>Dibayar pada</span>
                        <span>{{ $transaction->paid_at->format('d/m/Y H:i') }}</span>
                    </div>
                @endif
            </div>

            <div style="border-top:1px dashed #aaa; padding-top:12px; text-align:center; color:#555; font-size:10px; line-height:1.7;">
                <div>Terima kasih telah mempercayakan</div>
                <div>cucian Anda kepada kami 🙏</div>
                <div style="margin-top:6px; font-size:9px; color:#aaa;">Dicetak: {{ now()->format('d/m/Y H:i') }}</div>
            </div>
        </div>
    </div>

    {{-- ══ JAVASCRIPT ══ --}}
    <script>
        const STEPS = [
            { key: 'antrian', label: 'Antrian', icon: '📋' },
            { key: 'dicuci', label: 'Dicuci', icon: '🫧' },
            { key: 'disetrika', label: 'Disetrika', icon: '♨️' },
            { key: 'siap_diambil', label: 'Siap Diambil', icon: '✅' },
            { key: 'diambil', label: 'Diambil', icon: '📦' },
        ];

        // Hitung progress berdasarkan status semua item
        function calculateOverallProgress() {
            const items = @json($invoiceTransactions);
            const statuses = items.map(item => item.status);
            
            // Cari status tertinggi yang dicapai (berdasarkan urutan STEPS)
            let highestIndex = -1;
            statuses.forEach(status => {
                const idx = STEPS.findIndex(s => s.key === status);
                if (idx > highestIndex) highestIndex = idx;
            });
            
            return highestIndex;
        }

        function renderProgress() {
            const container = document.getElementById('progress-steps');
            if (!container) return;
            
            const currentIdx = calculateOverallProgress();
            let html = '';

            STEPS.forEach((step, idx) => {
                const state = idx < currentIdx ? 'done' : (idx === currentIdx ? 'active' : 'idle');
                let dotContent = '';
                
                if (state === 'done') {
                    dotContent = '<i class="fa-solid fa-check" style="font-size:.5rem"></i>';
                } else if (state === 'active') {
                    dotContent = '●';
                } else {
                    dotContent = '○';
                }
                
                const textColor = state !== 'idle' ? 'text-gray-800' : 'text-gray-400';
                let subText = '';
                
                if (state === 'active') {
                    subText = '<p class="text-xs text-blue-600 font-medium">● Sedang berjalan</p>';
                } else if (state === 'done') {
                    subText = '<p class="text-xs text-green-600">✓ Selesai</p>';
                }
                
                const isLast = idx === STEPS.length - 1;

                html += `
                    <div class="step${isLast ? ' last' : ''}">
                        <div class="step-dot ${state}">${dotContent}</div>
                        <div class="${textColor}">
                            <p class="font-semibold text-sm leading-tight">${step.icon} ${step.label}</p>
                            ${subText}
                        </div>
                    </div>`;
            });

            container.innerHTML = html;
        }

        function printReceipt() {
            const receipt = document.getElementById('receipt');
            if (receipt) {
                receipt.style.display = 'block';
                window.print();
                setTimeout(() => {
                    receipt.style.display = 'none';
                }, 100);
            } else {
                window.print();
            }
        }

        // Render progress saat halaman dimuat
        document.addEventListener('DOMContentLoaded', function() {
            renderProgress();
        });
    </script>
</x-app-layout>