<?php

namespace App\Http\Controllers;

use App\Models\Service;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class ServiceController extends Controller
{
    // ============ WEB METHODS (untuk Blade) ============

    public function indexWeb()
    {
        $services = Service::all();
        return view('services.index', compact('services'));
    }

    public function createWeb()
    {
        return view('services.create');
    }

    public function storeWeb(Request $request)
    {
        $request->validate([
            'service_name' => 'required|string|max:100',
            'price' => 'required|numeric|min:0',
            'unit' => 'required|in:Kg,Pcs',
        ]);

        Service::create($request->all());

        return redirect()->route('services.index')->with('success', 'Service berhasil ditambahkan');
    }

    public function editWeb($id)
    {
        $service = Service::findOrFail($id);
        return view('services.edit', compact('service'));
    }

    public function updateWeb(Request $request, $id)
    {
        $service = Service::findOrFail($id);
        $request->validate([
            'service_name' => 'required|string|max:100',
            'price' => 'required|numeric|min:0',
            'unit' => 'required|in:Kg,Pcs',
        ]);

        $service->update($request->all());

        return redirect()->route('services.index')->with('success', 'Service berhasil diupdate');
    }

    public function destroyWeb($id)
    {
        try {
            $service = Service::findOrFail($id);

            // Cek apakah masih dipakai di transactions
            if ($service->transactions()->count() > 0) {
                return redirect()->route('services.index')->with('error', 'Service tidak bisa dihapus karena masih digunakan di transaksi!');
            }

            $service->delete();

            return redirect()->route('services.index')->with('success', 'Service berhasil dihapus');
        } catch (\Exception $e) {
            return redirect()->route('services.index')->with('error', 'Gagal menghapus service: ' . $e->getMessage());
        }
    }

    // ============ API METHODS (untuk Mobile/Postman) ============

    public function index()
    {
        $services = Service::all();
        return response()->json([
            'success' => true,
            'data' => $services
        ]);
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'service_name' => 'required|string|max:100',
            'price' => 'required|numeric|min:0',
            'unit' => 'required|in:Kg,Pcs',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validasi gagal',
                'errors' => $validator->errors()
            ], 422);
        }

        $service = Service::create($request->all());

        return response()->json([
            'success' => true,
            'message' => 'Service berhasil ditambahkan',
            'data' => $service
        ], 201);
    }

    public function show($id)
    {
        $service = Service::findOrFail($id);
        return response()->json([
            'success' => true,
            'data' => $service
        ]);
    }

    public function update(Request $request, $id)
    {
        $service = Service::findOrFail($id);

        $validator = Validator::make($request->all(), [
            'service_name' => 'sometimes|string|max:100',
            'price' => 'sometimes|numeric|min:0',
            'unit' => 'sometimes|in:Kg,Pcs',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors()
            ], 422);
        }

        $service->update($request->all());

        return response()->json([
            'success' => true,
            'message' => 'Service berhasil diupdate',
            'data' => $service
        ]);
    }

    public function destroy($id)
    {
        $service = Service::findOrFail($id);

        if ($service->transactions()->count() > 0) {
            return response()->json([
                'success' => false,
                'message' => 'Service tidak bisa dihapus karena masih digunakan di transaksi!'
            ], 422);
        }

        $service->delete();

        return response()->json([
            'success' => true,
            'message' => 'Service berhasil dihapus'
        ]);
    }
}