<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Customer;
use App\Models\Transaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class CustomerController extends Controller
{
    // ============ WEB METHODS (untuk Blade) ============

    public function indexWeb()
    {
        $customers = Customer::with('user')->get();
        return view('customers.index', compact('customers'));
    }

    public function createWeb()
    {
        return view('customers.create');
    }

    public function storeWeb(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string|min:6',
            'phone' => 'required|numeric|digits_between:10,15',
            'address' => 'required|string',
        ], [
            'name.required' => 'Nama lengkap wajib diisi.',
            'name.max' => 'Nama maksimal 255 karakter.',
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'email.unique' => 'Email ini sudah terdaftar, gunakan email lain.',
            'password.required' => 'Password wajib diisi.',
            'password.min' => 'Password minimal 6 karakter.',
            'phone.required' => 'Nomor HP wajib diisi.',
            'phone.numeric' => 'Nomor HP hanya boleh berisi angka.',
            'phone.digits_between' => 'Nomor HP harus antara 10-15 digit.',
            'address.required' => 'Alamat wajib diisi.',
        ]);

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => 'customer',
        ]);

        Customer::create([
            'user_id' => $user->id,
            'phone' => $request->phone,
            'address' => $request->address,
        ]);

        return redirect()->route('customers.index')->with('success', 'Pelanggan berhasil ditambahkan!');
    }

    public function editWeb($id)
    {
        $customer = Customer::with('user')->findOrFail($id);
        return view('customers.edit', compact('customer'));
    }

    public function updateWeb(Request $request, $id)
    {
        $customer = Customer::findOrFail($id);
        $user = User::findOrFail($customer->user_id);

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $user->id,
            'phone' => 'required|string|max:15',
            'address' => 'required|string',
        ]);

        $user->update([
            'name' => $request->name,
            'email' => $request->email,
        ]);

        $customer->update([
            'phone' => $request->phone,
            'address' => $request->address,
        ]);

        return redirect()->route('customers.index')->with('success', 'Customer berhasil diupdate');
    }

    /**
     * OPSI 1: Hapus customer dengan cek status pembayaran
     * - Jika ada transaksi BELUM LUNAS -> TOLAK hapus
     * - Jika semua transaksi LUNAS atau tidak punya transaksi -> BISA hapus
     */
    public function destroyWeb($id)
    {
        try {
            $customer = Customer::findOrFail($id);

            // CEK apakah ada transaksi yang BELUM LUNAS
            $unpaidTransactions = Transaction::where('customer_id', $id)
                ->where('payment_status', '!=', 'paid')  // Sesuaikan dengan status di sistem Anda
                // Jika payment_status pakai: 'pending', 'unpaid', 'processing' dll
                ->count();

            if ($unpaidTransactions > 0) {
                return redirect()->route('customers.index')
                    ->with('error', "Tidak bisa menghapus customer karena masih memiliki $unpaidTransactions transaksi yang BELUM LUNAS. Selesaikan pembayaran terlebih dahulu.");
            }

            // Hapus semua transaksi customer ini (yang sudah lunas)
            $deletedTransactions = Transaction::where('customer_id', $id)->delete();

            // Hapus customer
            $user = User::findOrFail($customer->user_id);
            $customer->delete();
            $user->delete();

            $message = 'Customer berhasil dihapus';
            if ($deletedTransactions > 0) {
                $message .= " beserta $deletedTransactions transaksinya (semua sudah lunas)";
            }

            return redirect()->route('customers.index')
                ->with('success', $message);

        } catch (\Illuminate\Database\QueryException $e) {
            if ($e->errorInfo[1] == 1451) {
                return redirect()->route('customers.index')
                    ->with('error', 'Tidak bisa menghapus customer karena masih memiliki transaksi.');
            }

            return redirect()->route('customers.index')
                ->with('error', 'Gagal menghapus customer: ' . $e->getMessage());

        } catch (\Exception $e) {
            return redirect()->route('customers.index')
                ->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    // ============ API METHODS ============

    public function index()
    {
        $customers = Customer::with('user')->get();
        return response()->json(['success' => true, 'data' => $customers]);
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string|min:6',
            'phone' => 'required|string|max:15',
            'address' => 'required|string',
        ]);

        if ($validator->fails()) {
            return response()->json(['success' => false, 'errors' => $validator->errors()], 422);
        }

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => 'customer',
        ]);

        $customer = Customer::create([
            'user_id' => $user->id,
            'phone' => $request->phone,
            'address' => $request->address,
        ]);

        return response()->json(['success' => true, 'message' => 'Customer berhasil ditambahkan', 'data' => $customer], 201);
    }

    public function show($id)
    {
        $customer = Customer::with('user')->findOrFail($id);
        return response()->json(['success' => true, 'data' => $customer]);
    }

    public function update(Request $request, $id)
    {
        $customer = Customer::findOrFail($id);
        $user = User::findOrFail($customer->user_id);

        $validator = Validator::make($request->all(), [
            'name' => 'sometimes|string|max:255',
            'phone' => 'sometimes|string|max:15',
            'address' => 'sometimes|string',
            'email' => 'sometimes|email|unique:users,email,' . $user->id,
        ]);

        if ($validator->fails()) {
            return response()->json(['success' => false, 'errors' => $validator->errors()], 422);
        }

        if ($request->has('name'))
            $user->name = $request->name;
        if ($request->has('email'))
            $user->email = $request->email;
        $user->save();

        if ($request->has('phone'))
            $customer->phone = $request->phone;
        if ($request->has('address'))
            $customer->address = $request->address;
        $customer->save();

        return response()->json(['success' => true, 'message' => 'Customer berhasil diupdate', 'data' => $customer]);
    }

    public function destroy($id)
    {
        try {
            $customer = Customer::findOrFail($id);

            // Cek transaksi belum lunas
            $unpaidTransactions = Transaction::where('customer_id', $id)
                ->where('payment_status', '!=', 'paid')
                ->count();

            if ($unpaidTransactions > 0) {
                return response()->json([
                    'success' => false,
                    'message' => "Customer memiliki $unpaidTransactions transaksi yang belum lunas"
                ], 409);
            }

            Transaction::where('customer_id', $id)->delete();
            $user = User::findOrFail($customer->user_id);
            $customer->delete();
            $user->delete();

            return response()->json(['success' => true, 'message' => 'Customer berhasil dihapus']);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
        }
    }
}