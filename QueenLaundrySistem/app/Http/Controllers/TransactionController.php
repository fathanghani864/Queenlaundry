<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use App\Models\Customer;
use App\Models\Service;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;

class TransactionController extends Controller
{
    // ============ WEB METHODS (untuk Blade Admin) ============

    public function indexweb(Request $request)
    {
        // Ambil semua transaksi dengan relasi
        $query = Transaction::with(['customer.user', 'service']);

        // Filter pencarian
        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                // Cari berdasarkan nama user (pelanggan)
                $q->whereHas('customer.user', function ($q2) use ($search) {
                    $q2->where('name', 'LIKE', '%' . $search . '%');
                });

                // ATAU cari berdasarkan nomor telepon customer
                $q->orWhereHas('customer', function ($q2) use ($search) {
                    $q2->where('phone', 'LIKE', '%' . $search . '%');
                });

                // ATAU cari berdasarkan kode invoice
                $q->orWhere('invoice_code', 'LIKE', '%' . $search . '%');
            });
        }

        // Ambil semua data dulu, lalu group by invoice_code
        $allTransactions = $query->orderBy('created_at', 'desc')
            ->get()
            ->groupBy('invoice_code');

        // Pagination manual untuk grouped data
        $currentPage = $request->get('page', 1);
        $perPage = 10; // Limit 10 data per halaman

        // Hitung total data
        $total = $allTransactions->count();

        // Ambil data untuk halaman saat ini
        $currentItems = $allTransactions->slice(($currentPage - 1) * $perPage, $perPage);

        // Buat pagination instance
        $transactions = new \Illuminate\Pagination\LengthAwarePaginator(
            $currentItems,
            $total,
            $perPage,
            $currentPage,
            ['path' => $request->url(), 'query' => $request->query()]
        );

        return view('transactions.index', compact('transactions'));
    }

    public function showWeb($id)
    {
        $transaction = Transaction::with(['customer.user', 'service', 'admin'])->findOrFail($id);

        // Ambil semua transaksi dengan invoice code yang sama
        $invoiceTransactions = Transaction::with('service')
            ->where('invoice_code', $transaction->invoice_code)
            ->get();

        // Hitung grand total
        $grandTotal = $invoiceTransactions->sum('total_price');

        return view('transactions.show', compact('transaction', 'invoiceTransactions', 'grandTotal'));
    }

    public function createWeb()
    {
        $customers = Customer::with('user')->get();
        $services = Service::all();
        return view('transactions.create', compact('customers', 'services'));
    }

    public function storeWeb(Request $request)
    {
        \Log::info('=== STOREWEB CALLED ===');
        \Log::info($request->all());

        // Step 1: Validasi dasar
        $validator = Validator::make($request->all(), [
            'customer_id' => 'required|exists:customers,id',
            'payment_method' => 'required|in:cash,transfer',
            'services' => 'required|array|min:1',
            'services.*.service_id' => 'required|exists:services,id',
            'payment_proof' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ], [
            'customer_id.required' => 'Pelanggan wajib dipilih.',
            'payment_method.required' => 'Metode pembayaran wajib dipilih.',
            'services.required' => 'Minimal satu layanan harus dipilih.',
            'services.*.service_id.required' => 'Layanan wajib dipilih.',
            'payment_proof.image' => 'Bukti transfer harus berupa gambar.',
            'payment_proof.mimes' => 'Format gambar yang diizinkan: JPG, PNG, WebP.',
            'payment_proof.max' => 'Ukuran foto bukti transfer maksimal 2MB.',
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        // Step 2: Validasi tambahan weight/quantity per service
        $extraRules = [];
        $extraMessages = [];

        foreach ($request->services as $index => $serviceItem) {
            $service = Service::find($serviceItem['service_id']);
            if ($service) {
                if (strtolower($service->unit) === 'kg') {
                    $extraRules["services.{$index}.weight"] = 'required|numeric|min:0.01';
                    $extraMessages["services.{$index}.weight.required"] = 'Berat untuk layanan #' . ($index + 1) . ' wajib diisi.';
                    $extraMessages["services.{$index}.weight.numeric"] = 'Berat untuk layanan #' . ($index + 1) . ' harus angka.';
                    $extraMessages["services.{$index}.weight.min"] = 'Berat untuk layanan #' . ($index + 1) . ' minimal 0.01 kg.';
                } else {
                    $extraRules["services.{$index}.quantity"] = 'required|numeric|min:1';
                    $extraMessages["services.{$index}.quantity.required"] = 'Jumlah untuk layanan #' . ($index + 1) . ' wajib diisi.';
                    $extraMessages["services.{$index}.quantity.numeric"] = 'Jumlah untuk layanan #' . ($index + 1) . ' harus angka.';
                    $extraMessages["services.{$index}.quantity.min"] = 'Jumlah untuk layanan #' . ($index + 1) . ' minimal 1.';
                }
            }
        }

        $validator2 = Validator::make($request->all(), $extraRules, $extraMessages);
        if ($validator2->fails()) {
            return redirect()->back()->withErrors($validator2)->withInput();
        }

        // Step 3: Upload payment_proof jika ada
        $proofPath = null;
        if ($request->hasFile('payment_proof') && $request->payment_method === 'transfer') {
            $proofPath = $request->file('payment_proof')->store('payment_proofs', 'public');
        }

        // Step 4: Generate invoice & payment status
        $invoiceCode = $this->generateUniqueInvoiceCode();
        $paymentStatus = $request->payment_method === 'cash' ? 'paid' : 'pending';

        DB::beginTransaction();

        try {
            foreach ($request->services as $serviceItem) {
                $service = Service::findOrFail($serviceItem['service_id']);

                if (strtolower($service->unit) === 'kg') {
                    $weight = $serviceItem['weight'];
                    $quantity = null;
                    $total_price = $service->price * $weight;
                } else {
                    $weight = null;
                    $quantity = $serviceItem['quantity'];
                    $total_price = $service->price * $quantity;
                }

                Transaction::create([
                    'invoice_code' => $invoiceCode,
                    'admin_id' => Auth::id(),
                    'customer_id' => $request->customer_id,
                    'service_id' => $serviceItem['service_id'],
                    'weight' => $weight,
                    'quantity' => $quantity,
                    'total_price' => $total_price,
                    'status' => 'antrian',
                    'payment_method' => $request->payment_method,
                    'payment_status' => $paymentStatus,
                    'payment_proof' => $proofPath,
                ]);
            }

            DB::commit();

            return redirect()->route('transactions.index')
                ->with('success', 'Transaksi berhasil dibuat. Invoice: ' . $invoiceCode);

        } catch (\Exception $e) {
            DB::rollBack();

            if ($proofPath) {
                Storage::disk('public')->delete($proofPath);
            }

            return redirect()->back()
                ->with('error', 'Gagal menyimpan transaksi: ' . $e->getMessage())
                ->withInput();
        }
    }

    private function generateUniqueInvoiceCode()
    {
        $prefix = 'LND-';
        do {
            $code = $prefix . date('Ymd') . '-' . str_pad(rand(1, 999), 3, '0', STR_PAD_LEFT);
        } while (Transaction::where('invoice_code', $code)->exists());

        return $code;
    }

    public function editWeb($id)
    {
        $transaction = Transaction::with(['customer', 'service'])->findOrFail($id);
        $services = Service::all();
        return view('transactions.edit', compact('transaction', 'services'));
    }

    public function updateWeb(Request $request, $id)
    {
        $transaction = Transaction::findOrFail($id);

        // Validasi input
        $validator = Validator::make($request->all(), [
            'service_id' => 'required|exists:services,id',
            'weight' => 'nullable|numeric|min:0.01',
            'quantity' => 'nullable|numeric|min:1',
        ], [
            'service_id.required' => 'Layanan wajib dipilih.',
            'service_id.exists' => 'Layanan tidak valid.',
            'weight.min' => 'Berat minimal 0.01 kg.',
            'quantity.min' => 'Jumlah minimal 1.',
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        $service = Service::findOrFail($request->service_id);
        $isKiloan = strtolower($service->unit) === 'kg';

        // Hitung total harga berdasarkan unit
        if ($isKiloan) {
            $weight = $request->weight ?? 0;
            $quantity = null;
            $total_price = $service->price * $weight;

            if ($weight <= 0) {
                return redirect()->back()
                    ->withErrors(['weight' => 'Berat harus lebih dari 0 kg.'])
                    ->withInput();
            }
        } else {
            $quantity = $request->quantity ?? 0;
            $weight = null;
            $total_price = $service->price * $quantity;

            if ($quantity <= 0) {
                return redirect()->back()
                    ->withErrors(['quantity' => 'Jumlah harus lebih dari 0.'])
                    ->withInput();
            }
        }

        // Update transaksi
        $transaction->update([
            'service_id' => $request->service_id,
            'weight' => $weight,
            'quantity' => $quantity,
            'total_price' => $total_price,
        ]);

        // Redirect ke halaman show dengan invoice yang sama
        return redirect()->route('transactions.show', $transaction->id)
            ->with('success', 'Transaksi berhasil diperbarui.');
    }

    public function updateStatusWeb(Request $request, $id)
    {
        $request->validate([
            'status' => 'sometimes|required|in:antrian,dicuci,disetrika,siap_diambil,diambil',
            'payment_status' => 'sometimes|nullable|in:paid,pending',
            'update_type' => 'sometimes|in:all_status,payment_status',
        ]);

        $transaction = Transaction::findOrFail($id);

        // Jika update_type = all_status, update semua layanan
        if ($request->update_type === 'all_status' && $request->has('status')) {
            Transaction::where('invoice_code', $transaction->invoice_code)
                ->update(['status' => $request->status]);

            return redirect()
                ->route('transactions.show', $id)
                ->with('success', 'Status semua layanan berhasil diperbarui menjadi ' . $this->getStatusLabel($request->status));
        }

        // Jika update_type = payment_status
        if ($request->update_type === 'payment_status' && $request->has('payment_status')) {
            // Update payment status untuk semua transaksi dengan invoice code yang sama
            Transaction::where('invoice_code', $transaction->invoice_code)
                ->update([
                    'payment_status' => $request->payment_status,
                    'paid_at' => $request->payment_status === 'paid' ? now() : null
                ]);

            $message = $request->payment_status === 'paid'
                ? 'Status pembayaran berhasil diupdate menjadi LUNAS'
                : 'Status pembayaran berhasil diupdate menjadi PENDING';

            return redirect()
                ->route('transactions.show', $id)
                ->with('success', $message);
        }

        return redirect()
            ->route('transactions.show', $id)
            ->with('error', 'Tidak ada data yang diupdate.');
    }

    private function getStatusLabel($status)
    {
        return match ($status) {
            'antrian' => '📋 Antrian',
            'dicuci' => '🫧 Dicuci',
            'disetrika' => '♨️ Disetrika',
            'siap_diambil' => '✅ Siap Diambil',
            'diambil' => '📦 Diambil',
            default => $status,
        };
    }

    public function destroyWeb($id)
    {
        $transaction = Transaction::findOrFail($id);
        $invoiceCode = $transaction->invoice_code;
        $transaction->delete();

        // Cek apakah masih ada layanan lain dalam invoice yang sama
        $remaining = Transaction::where('invoice_code', $invoiceCode)->first();

        if ($remaining) {
            return redirect()->route('transactions.show', $remaining->id)
                ->with('success', 'Layanan berhasil dihapus.');
        }

        return redirect()->route('transactions.index')
            ->with('success', 'Transaksi berhasil dihapus.');
    }

    // ============ API METHODS (untuk Mobile) ============

    public function index()
    {
        $transactions = Transaction::with(['customer', 'service'])->get();
        return response()->json(['success' => true, 'data' => $transactions]);
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'customer_id' => 'required|exists:customers,id',
            'service_id' => 'required|exists:services,id',
            'weight' => 'nullable|numeric|min:0.01',
            'quantity' => 'nullable|numeric|min:1',
            'payment_method' => 'required|in:cash,transfer',
            'payment_proof' => 'required_if:payment_method,transfer|nullable|image|mimes:jpg,png|max:2048',
        ]);

        if ($validator->fails()) {
            return response()->json(['success' => false, 'errors' => $validator->errors()], 422);
        }

        $service = Service::findOrFail($request->service_id);
        $isKiloan = (strtolower($service->unit) === 'kg');

        if ($isKiloan) {
            $qty = $request->weight ?? 0;
            $weight = $qty;
            $quantity = null;
        } else {
            $qty = $request->quantity ?? 0;
            $weight = null;
            $quantity = $qty;
        }

        if ($qty <= 0) {
            return response()->json(['success' => false, 'message' => 'Jumlah atau berat tidak valid'], 422);
        }

        $total_price = $service->price * $qty;
        $proofPath = null;

        if ($request->hasFile('payment_proof')) {
            $proofPath = $request->file('payment_proof')->store('payment_proofs', 'public');
        }

        $invoiceCode = $this->generateUniqueInvoiceCode();

        $transaction = Transaction::create([
            'invoice_code' => $invoiceCode,
            'admin_id' => auth()->id(),
            'customer_id' => $request->customer_id,
            'service_id' => $request->service_id,
            'weight' => $weight,
            'quantity' => $quantity,
            'total_price' => $total_price,
            'status' => 'antrian',
            'payment_method' => $request->payment_method,
            'payment_status' => $request->payment_method === 'cash' ? 'paid' : 'pending',
            'payment_proof' => $proofPath,
        ]);

        return response()->json(['success' => true, 'data' => $transaction], 201);
    }

    public function updateStatus(Request $request, $id)
    {
        $validator = Validator::make($request->all(), [
            'status' => 'required|in:antrian,dicuci,disetrika,siap_diambil,diambil',
        ]);

        if ($validator->fails()) {
            return response()->json(['success' => false, 'errors' => $validator->errors()], 422);
        }

        $transaction = Transaction::findOrFail($id);
        $transaction->update(['status' => $request->status]);

        return response()->json(['success' => true, 'data' => $transaction]);
    }

    public function statusLaundry(Request $request)
    {
        $user = $request->user();
        $customer = Customer::where('user_id', $user->id)->first();

        if (!$customer) {
            return response()->json([
                'success' => false,
                'message' => 'Data pelanggan tidak ditemukan.'
            ], 404);
        }

        $transactions = Transaction::where('customer_id', $customer->id)
            ->with('service')
            ->latest()
            ->get();

        return response()->json(['success' => true, 'data' => $transactions]);
    }

    public function uploadPaymentProof(Request $request, $id)
    {
        $validator = Validator::make($request->all(), [
            'payment_proof' => 'required|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        if ($validator->fails()) {
            return response()->json(['success' => false, 'errors' => $validator->errors()], 422);
        }

        $transaction = Transaction::findOrFail($id);

        if ($transaction->payment_proof) {
            Storage::disk('public')->delete($transaction->payment_proof);
        }

        $path = $request->file('payment_proof')->store('payment_proofs', 'public');

        // Update payment proof dan set payment status ke pending (menunggu konfirmasi admin)
        $transaction->update([
            'payment_proof' => $path,
            'payment_status' => 'pending',
        ]);

        return response()->json(['success' => true, 'data' => $transaction]);
    }

    public function reportWeb(Request $request)
    {
        $query = Transaction::with(['customer.user', 'service', 'admin']);

        if ($request->filled('start_date')) {
            $query->whereDate('created_at', '>=', $request->start_date);
        }
        if ($request->filled('end_date')) {
            $query->whereDate('created_at', '<=', $request->end_date);
        }
        if ($request->filled('payment_status')) {
            $query->where('payment_status', $request->payment_status);
        }

        $transactions = $query->latest()->get();
        $total_income = $transactions->where('payment_status', 'paid')->sum('total_price');

        $dailyIncome = $transactions
            ->where('payment_status', 'paid')
            ->groupBy(fn($t) => $t->created_at->format('d/m'))
            ->map(fn($group) => $group->sum('total_price'))
            ->sortKeys();

        return view('transactions.report', compact('transactions', 'total_income', 'dailyIncome'));
    }

    // ============ PERBAIKAN METHOD updatePaymentStatus ============
    public function updatePaymentStatus(Request $request, $id)
    {
        \Log::info('=== updatePaymentStatus CALLED ===');
        \Log::info('Transaction ID: ' . $id);
        \Log::info('Request Method: ' . $request->method());
        \Log::info('All Request Data: ', $request->all());

        try {
            $validator = Validator::make($request->all(), [
                'payment_status' => 'required|in:paid,pending',
                'payment_proof' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            ]);

            if ($validator->fails()) {
                return redirect()->back()
                    ->withErrors($validator)
                    ->withInput();
            }

            $transaction = Transaction::findOrFail($id);

            // Jika ingin update ke paid
            if ($request->payment_status === 'paid') {
                // Jika payment_method adalah transfer, wajib upload bukti
                if ($transaction->payment_method === 'transfer') {
                    $validatorProof = Validator::make($request->all(), [
                        'payment_proof' => 'required|image|mimes:jpg,jpeg,png,webp|max:2048',
                    ], [
                        'payment_proof.required' => 'Foto bukti transfer wajib diupload untuk konfirmasi lunas.',
                        'payment_proof.image' => 'File harus berupa gambar.',
                        'payment_proof.mimes' => 'Format gambar harus JPG, JPEG, PNG, atau WEBP.',
                        'payment_proof.max' => 'Ukuran foto maksimal 2MB.',
                    ]);

                    if ($validatorProof->fails()) {
                        return redirect()->back()
                            ->withErrors($validatorProof)
                            ->withInput();
                    }

                    // Upload bukti transfer
                    if ($request->hasFile('payment_proof')) {
                        // Hapus bukti lama jika ada
                        if ($transaction->payment_proof) {
                            Storage::disk('public')->delete($transaction->payment_proof);
                        }

                        $path = $request->file('payment_proof')->store('payment_proofs', 'public');
                        $transaction->payment_proof = $path;
                    }
                }

                // Update status pembayaran dan waktu pembayaran
                $transaction->payment_status = 'paid';
                $transaction->paid_at = now();
                $transaction->save();

                // Update semua transaksi dengan invoice code yang sama
                Transaction::where('invoice_code', $transaction->invoice_code)
                    ->where('id', '!=', $transaction->id)
                    ->update([
                        'payment_status' => 'paid',
                        'paid_at' => now()
                    ]);

                return redirect()
                    ->route('transactions.show', $transaction->id)
                    ->with('success', '✅ Status pembayaran berhasil diupdate menjadi LUNAS');
            }

            // Jika update ke pending
            if ($request->payment_status === 'pending') {
                $transaction->payment_status = 'pending';
                $transaction->paid_at = null;
                $transaction->save();

                // Update semua transaksi dengan invoice code yang sama
                Transaction::where('invoice_code', $transaction->invoice_code)
                    ->where('id', '!=', $transaction->id)
                    ->update([
                        'payment_status' => 'pending',
                        'paid_at' => null
                    ]);

                return redirect()
                    ->route('transactions.show', $transaction->id)
                    ->with('warning', '⏳ Status pembayaran dikembalikan ke PENDING');
            }

            return redirect()
                ->route('transactions.show', $transaction->id)
                ->with('error', '❌ Gagal mengupdate status pembayaran');

        } catch (\Exception $e) {
            \Log::error('Error in updatePaymentStatus: ' . $e->getMessage());
            \Log::error($e->getTraceAsString());

            return redirect()
                ->back()
                ->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }
}