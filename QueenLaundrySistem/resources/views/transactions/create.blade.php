<x-app-layout>
    <link href="https://cdn.jsdelivr.net/npm/tom-select@2.2.2/dist/css/tom-select.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/tom-select@2.2.2/dist/js/tom-select.complete.min.js"></script>

    <style>
        .ts-wrapper .ts-control {
            border-radius: 0.5rem !important;
            padding: 0.5rem 1rem !important;
            border-color: #d1d5db !important;
        }
        .ts-wrapper.focus .ts-control {
            box-shadow: 0 0 0 2px rgba(59,130,246,0.5) !important;
            border-color: #3b82f6 !important;
        }
        .ts-dropdown { border-radius: 0.5rem !important; margin-top: 4px !important; }

        .service-row {
            background: #f9fafb;
            border: 1px solid #e5e7eb;
            border-radius: 1rem;
            padding: 1rem;
            position: relative;
            transition: box-shadow 0.15s;
        }
        .service-row:hover { box-shadow: 0 2px 8px rgba(0,0,0,0.06); }

        .service-row .row-number {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 1.5rem;
            height: 1.5rem;
            background: #3b82f6;
            color: #fff;
            border-radius: 50%;
            font-size: 0.7rem;
            font-weight: 700;
            flex-shrink: 0;
        }

        .remove-row-btn {
            width: 2rem;
            height: 2rem;
            border-radius: 0.5rem;
            border: 1px solid #fca5a5;
            background: #fff;
            color: #ef4444;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: background 0.15s, color 0.15s;
            flex-shrink: 0;
        }
        .remove-row-btn:hover { background: #fee2e2; }

        .grand-total-box {
            background: linear-gradient(135deg, #1d4ed8 0%, #3b82f6 100%);
            border-radius: 1rem;
            padding: 1rem 1.25rem;
            color: #fff;
        }

        @keyframes rowIn {
            from { opacity: 0; transform: translateY(-8px); }
            to   { opacity: 1; transform: translateY(0); }
        }
        .service-row { animation: rowIn 0.2s ease; }
    </style>

    {{-- Header --}}
    <div class="mb-6 flex items-center gap-3">
        <a href="{{ route('transactions.index') }}"
           class="w-9 h-9 rounded-lg border border-gray-200 flex items-center justify-center text-gray-500 hover:bg-gray-50 transition">
            <i class="fa-solid fa-arrow-left text-sm"></i>
        </a>
        <div>
            <h2 class="text-2xl font-bold text-gray-800">Transaksi Baru</h2>
            <p class="text-sm text-gray-400 mt-0.5">Isi semua data di bawah ini</p>
        </div>
    </div>

    @if($errors->any())
        <div class="mb-4 bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-xl text-sm">
            <ul class="list-disc list-inside space-y-1">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    @if(session('error'))
        <div class="mb-4 bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-xl text-sm">
            {{ session('error') }}
        </div>
    @endif

    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 w-full">
        <form action="{{ route('transactions.store') }}" method="POST" id="transaction-form">
            @csrf

            {{-- Pelanggan --}}
            <div class="mb-5">
                <label class="block text-sm font-semibold text-gray-700 mb-1.5">
                    Pelanggan <span class="text-red-500">*</span>
                </label>
                <select name="customer_id" id="select-customer">
                    <option value="">Pilih Pelanggan...</option>
                    @foreach($customers as $customer)
                        <option value="{{ $customer->id }}" {{ old('customer_id') == $customer->id ? 'selected' : '' }}>
                            {{ $customer->user->name }} - {{ $customer->phone }}
                        </option>
                    @endforeach
                </select>
            </div>

            {{-- Layanan (Multi) --}}
            <div class="mb-5">
                <div class="flex items-center justify-between mb-2">
                    <label class="block text-sm font-semibold text-gray-700">
                        Layanan <span class="text-red-500">*</span>
                    </label>
                    <span class="text-xs text-gray-400" id="service-count-label">1 layanan</span>
                </div>

                <div id="service-rows" class="flex flex-col gap-3"></div>

                <button type="button" id="add-service-btn"
                    class="mt-3 w-full flex items-center justify-center gap-2 border-2 border-dashed border-blue-200 text-blue-500 hover:border-blue-400 hover:text-blue-700 rounded-xl py-2.5 text-sm font-semibold transition">
                    <i class="fa-solid fa-plus"></i> Tambah Layanan
                </button>
            </div>

            {{-- Grand Total --}}
            <div id="grand_total_wrap" class="mb-5" style="display:none;">
                <div class="grand-total-box flex items-center justify-between">
                    <div>
                        <p class="text-blue-100 text-xs font-medium mb-0.5">Total Semua Layanan</p>
                        <p class="text-white font-bold text-xl" id="grand_total_label">Rp 0</p>
                    </div>
                    <i class="fa-solid fa-receipt text-blue-300 text-2xl"></i>
                </div>
            </div>

            {{-- Metode Pembayaran --}}
            <div class="mb-5">
                <label class="block text-sm font-semibold text-gray-700 mb-1.5">
                    Metode Pembayaran <span class="text-red-500">*</span>
                </label>
                <div class="flex gap-3">
                    <label class="flex-1 flex items-center gap-3 border border-gray-200 rounded-xl px-4 py-3 cursor-pointer hover:border-blue-400 transition" id="label-cash">
                        <input type="radio" name="payment_method" value="cash" class="accent-blue-600"
                            {{ old('payment_method', 'cash') === 'cash' ? 'checked' : '' }}>
                        <div>
                            <p class="font-semibold text-sm text-gray-800">Tunai (Cash)</p>
                            <p class="text-xs text-gray-400">Otomatis lunas</p>
                        </div>
                    </label>
                    <label class="flex-1 flex items-center gap-3 border border-gray-200 rounded-xl px-4 py-3 cursor-pointer hover:border-blue-400 transition" id="label-transfer">
                        <input type="radio" name="payment_method" value="transfer" class="accent-blue-600"
                            {{ old('payment_method') === 'transfer' ? 'selected' : '' }}>
                        <div>
                            <p class="font-semibold text-sm text-gray-800">Transfer</p>
                            <p class="text-xs text-gray-400">Status pending, upload bukti nanti</p>
                        </div>
                    </label>
                </div>
            </div>

            {{-- Informasi untuk transfer --}}
            <div id="transfer-info" class="mb-5 p-4 bg-blue-50 rounded-xl" style="display: none;">
                <div class="flex items-start gap-3">
                    <i class="fa-solid fa-info-circle text-blue-500 text-lg mt-0.5"></i>
                    <div>
                        <p class="text-sm font-semibold text-blue-800">Informasi Pembayaran Transfer</p>
                        <p class="text-xs text-blue-600 mt-1">
                            Bukti transfer dapat diupload nanti di halaman detail transaksi.<br>
                            Status pembayaran akan tetap <strong>PENDING</strong> sampai admin mengkonfirmasi bukti transfer.
                        </p>
                    </div>
                </div>
            </div>

            {{-- Actions --}}
            <div class="flex gap-3 pt-2 border-t border-gray-100">
                <button type="submit" id="submit-btn"
                    class="flex items-center gap-2 bg-blue-600 hover:bg-blue-700 text-white font-semibold px-6 py-2.5 rounded-xl transition text-sm">
                    <i class="fa-solid fa-floppy-disk"></i> Simpan Transaksi
                </button>
                <a href="{{ route('transactions.index') }}"
                   class="flex items-center gap-2 text-gray-500 hover:text-gray-700 py-2.5 text-sm transition">
                    Batal
                </a>
            </div>
        </form>
    </div>

    @php
        $servicesArray = $services->map(fn($s) => [
            'id'    => $s->id,
            'name'  => $s->service_name,
            'price' => $s->price,
            'unit'  => $s->unit,
        ])->values()->toArray();
    @endphp

    <script>
    const SERVICES = @json($servicesArray);
    </script>

    <script>
    document.addEventListener("DOMContentLoaded", function () {

        // ── Tom Select: Pelanggan ─────────────────────────────────────────────
        new TomSelect("#select-customer", {
            create: false,
            sortField: { field: "text", direction: "asc" }
        });

        // ── Toggle informasi transfer ─────────────────────────────────────────
        const transferInfo = document.getElementById('transfer-info');
        const paymentInputs = document.querySelectorAll('input[name="payment_method"]');
        
        function toggleTransferInfo() {
            const selected = document.querySelector('input[name="payment_method"]:checked');
            if (selected && selected.value === 'transfer') {
                transferInfo.style.display = 'block';
            } else {
                transferInfo.style.display = 'none';
            }
        }
        
        toggleTransferInfo();
        paymentInputs.forEach(input => {
            input.addEventListener('change', toggleTransferInfo);
        });

        // ── State ─────────────────────────────────────────────────────────────
        let rowCounter = 0;
        const rowsEl   = document.getElementById('service-rows');

        // ── Helpers ───────────────────────────────────────────────────────────
        function formatRupiah(num) {
            return 'Rp ' + Math.round(num).toLocaleString('id-ID');
        }

        function updateGrandTotal() {
            let grand = 0;
            document.querySelectorAll('.service-row').forEach(row => {
                grand += parseFloat(row.dataset.subtotal || 0);
            });

            const wrap = document.getElementById('grand_total_wrap');
            const rows = document.querySelectorAll('.service-row');

            if (grand > 0) {
                wrap.style.display = 'block';
                document.getElementById('grand_total_label').textContent = formatRupiah(grand);
            } else {
                wrap.style.display = 'none';
            }

            const count = rows.length;
            document.getElementById('service-count-label').textContent =
                count + ' layanan';
        }

        function updateRowNumbers() {
            const rows = document.querySelectorAll('.service-row');
            rows.forEach((row, i) => {
                const badge = row.querySelector('.row-number');
                if (badge) badge.textContent = i + 1;

                const headerSpan = row.querySelector('.row-title');
                if (headerSpan) headerSpan.textContent = `Layanan #${i + 1}`;
            });

            rows.forEach(row => {
                const btn = row.querySelector('.remove-row-btn');
                if (btn) btn.style.display = rows.length > 1 ? 'flex' : 'none';
            });
        }

        // ── Buat satu baris layanan ───────────────────────────────────────────
        function createRow(index) {
            const row = document.createElement('div');
            row.className = 'service-row';
            row.dataset.subtotal = 0;
            row.dataset.index    = index;

            const header = document.createElement('div');
            header.className = 'flex items-center gap-2 mb-3';
            header.innerHTML = `
                <span class="row-number">${index + 1}</span>
                <span class="text-xs font-semibold text-gray-500 flex-1 row-title">Layanan #${index + 1}</span>
                <button type="button" class="remove-row-btn" title="Hapus baris ini" style="display:none;">
                    <i class="fa-solid fa-xmark text-xs"></i>
                </button>
            `;
            row.appendChild(header);

            // Perubahan Layout Dinamis: Memanfaatkan full-width dengan grid 3 kolom jika input aktif
            const formGrid = document.createElement('div');
            formGrid.className = 'grid grid-cols-1 md:grid-cols-3 gap-4 items-end';

            const selectWrap = document.createElement('div');
            selectWrap.className = 'md:col-span-2';
            const selectEl = document.createElement('select');
            selectEl.name      = `services[${index}][service_id]`;
            selectEl.id        = `select_service_${index}`;
            selectEl.className = 'service-select';
            selectEl.innerHTML = '<option value="">Pilih Layanan...</option>';

            SERVICES.forEach(s => {
                const opt = document.createElement('option');
                opt.value = s.id;
                opt.setAttribute('data-price', s.price);
                opt.setAttribute('data-unit',  s.unit);
                opt.textContent = s.name + ' — ' + formatRupiah(s.price) + '/' + s.unit;
                selectEl.appendChild(opt);
            });

            selectWrap.appendChild(selectEl);
            formGrid.appendChild(selectWrap);

            const inputContainer = document.createElement('div');
            inputContainer.className = 'w-full';

            const weightDiv = document.createElement('div');
            weightDiv.className = 'weight-field';
            weightDiv.style.display = 'none';
            weightDiv.innerHTML = `
                <label class="block text-xs font-semibold text-gray-600 mb-1">
                    Berat <span class="text-red-500">*</span> <span class="text-gray-400 font-normal">(Kg)</span>
                </label>
                <input type="number" step="0.01" min="0.01"
                    name="services[${index}][weight]"
                    class="weight-input w-full border border-gray-200 rounded-xl px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500"
                    placeholder="Contoh: 1.3">
            `;

            const qtyDiv = document.createElement('div');
            qtyDiv.className = 'qty-field';
            qtyDiv.style.display = 'none';
            qtyDiv.innerHTML = `
                <label class="block text-xs font-semibold text-gray-600 mb-1">
                    Jumlah <span class="text-red-500">*</span> <span class="text-gray-400 font-normal">(Pcs)</span>
                </label>
                <input type="number" step="1" min="1"
                    name="services[${index}][quantity]"
                    class="qty-input w-full border border-gray-200 rounded-xl px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500"
                    placeholder="Contoh: 5">
            `;

            inputContainer.appendChild(weightDiv);
            inputContainer.appendChild(qtyDiv);
            formGrid.appendChild(inputContainer);
            row.appendChild(formGrid);

            const previewDiv = document.createElement('div');
            previewDiv.className = 'preview-wrap mt-3';
            previewDiv.style.display = 'none';
            previewDiv.innerHTML = `
                <div class="bg-blue-50 border border-blue-100 rounded-lg px-3 py-2 flex items-center justify-between">
                    <span class="text-xs text-blue-600 preview-calc"></span>
                    <span class="text-blue-800 font-bold text-sm preview-total"></span>
                </div>
            `;
            row.appendChild(previewDiv);

            rowsEl.appendChild(row);

            new TomSelect(`#select_service_${index}`, {
                create: false,
                onChange: function(value) {
                    const weightField = row.querySelector('.weight-field');
                    const qtyField    = row.querySelector('.qty-field');
                    const preview     = row.querySelector('.preview-wrap');
                    const weightInput = row.querySelector('.weight-input');
                    const qtyInput    = row.querySelector('.qty-input');

                    weightField.style.display = 'none';
                    qtyField.style.display    = 'none';
                    preview.style.display     = 'none';
                    if (weightInput) weightInput.value = '';
                    if (qtyInput)    qtyInput.value    = '';
                    row.dataset.subtotal = 0;
                    row.dataset.price    = 0;
                    row.dataset.unit     = '';
                    updateGrandTotal();

                    if (!value) return;

                    const opt   = selectEl.querySelector(`option[value="${value}"]`);
                    const price = parseFloat(opt.getAttribute('data-price'));
                    const unit  = opt.getAttribute('data-unit') || '';

                    row.dataset.price = price;
                    row.dataset.unit  = unit;

                    if (unit.toLowerCase() === 'kg') {
                        weightField.style.display = 'block';
                        if (weightInput) weightInput.focus();
                    } else {
                        qtyField.style.display = 'block';
                        if (qtyInput) qtyInput.focus();
                    }
                }
            });

            const weightInput = row.querySelector('.weight-input');
            const qtyInput    = row.querySelector('.qty-input');

            function updatePreview() {
                const price = parseFloat(row.dataset.price || 0);
                const unit  = (row.dataset.unit || '').toLowerCase();
                let qty     = 0;

                if (unit === 'kg') {
                    qty = parseFloat(weightInput?.value || 0);
                } else {
                    qty = parseInt(qtyInput?.value || 0);
                }

                const preview      = row.querySelector('.preview-wrap');
                const previewCalc  = row.querySelector('.preview-calc');
                const previewTotal = row.querySelector('.preview-total');

                if (price > 0 && qty > 0) {
                    const subtotal           = price * qty;
                    row.dataset.subtotal     = subtotal;
                    previewCalc.textContent  = formatRupiah(price) + ' × ' + qty + ' ' + unit;
                    previewTotal.textContent = '= ' + formatRupiah(subtotal);
                    preview.style.display    = 'block';
                } else {
                    row.dataset.subtotal  = 0;
                    preview.style.display = 'none';
                }
                updateGrandTotal();
            }

            if (weightInput) weightInput.addEventListener('input', updatePreview);
            if (qtyInput)    qtyInput.addEventListener('input', updatePreview);

            const removeBtn = header.querySelector('.remove-row-btn');
            removeBtn.addEventListener('click', function() {
                row.remove();
                reIndexRows();
                updateGrandTotal();
            });

            updateRowNumbers();
            return row;
        }

        function reIndexRows() {
            document.querySelectorAll('.service-row').forEach((r, newIndex) => {
                r.dataset.index = newIndex;
                r.querySelectorAll('select, input').forEach(el => {
                    if (el.name) {
                        el.name = el.name.replace(/services\[\d+\]/, `services[${newIndex}]`);
                    }
                    if (el.id) {
                        el.id = el.id.replace(/_\d+$/, `_${newIndex}`);
                    }
                });
            });
            updateRowNumbers();
        }

        createRow(rowCounter++);

        document.getElementById('add-service-btn').addEventListener('click', function() {
            createRow(rowCounter++);
        });

        // ── Validasi & Submit ─────────────────────────────────────────────────
        document.getElementById('transaction-form').addEventListener('submit', function(e) {
            const customerSelect = document.querySelector('select[name="customer_id"]');
            if (!customerSelect || !customerSelect.value) {
                e.preventDefault();
                alert('Pelanggan wajib dipilih!');
                return false;
            }

            let hasError = false;
            let errorMsg = '';

            document.querySelectorAll('.service-row').forEach((row, i) => {
                if (hasError) return;

                const select = row.querySelector('.service-select');
                if (!select || !select.value) {
                    hasError = true;
                    errorMsg = `Layanan #${i + 1} belum dipilih!`;
                    return;
                }

                const unit = (row.dataset.unit || '').toLowerCase();

                if (unit === 'kg') {
                    const weightInput = row.querySelector('.weight-input');
                    if (!weightInput || !weightInput.value || parseFloat(weightInput.value) <= 0) {
                        hasError = true;
                        errorMsg = `Harap isi berat untuk Layanan #${i + 1}!`;
                        if (weightInput) weightInput.focus();
                    }
                } else if (unit) {
                    const qtyInput = row.querySelector('.qty-input');
                    if (!qtyInput || !qtyInput.value || parseInt(qtyInput.value) <= 0) {
                        hasError = true;
                        errorMsg = `Harap isi jumlah untuk Layanan #${i + 1}!`;
                        if (qtyInput) qtyInput.focus();
                    }
                } else {
                    hasError = true;
                    errorMsg = `Layanan #${i + 1} belum dipilih!`;
                }
            });

            if (hasError) {
                e.preventDefault();
                alert(errorMsg);
                return false;
            }

            const submitBtn = document.getElementById('submit-btn');
            submitBtn.disabled = true;
            submitBtn.innerHTML = '<i class="fa-solid fa-spinner fa-spin"></i> Menyimpan...';

            return true;
        });
    });
    </script>
</x-app-layout>