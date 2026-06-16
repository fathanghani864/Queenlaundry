<x-app-layout>
    <div class="mb-6">
        <h2 class="text-2xl font-bold text-gray-800">Edit Layanan</h2>
        <p class="text-sm text-gray-500 mt-1">Ubah data layanan</p>
    </div>

    <div class="bg-white rounded-xl shadow p-6 max-w-2xl">
        <form action="{{ route('services.update', $service->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 mb-1">Nama Layanan</label>
                <input type="text" name="service_name" value="{{ old('service_name', $service->service_name) }}"
                    placeholder="Contoh: Cuci Setrika, Express, dll"
                    class="w-full border border-gray-300 rounded-lg px-4 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-400">
                @error('service_name')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 mb-1">Harga</label>
                <input type="number" name="price" value="{{ old('price', $service->price) }}" step="0.01"
                    placeholder="Contoh: 15000"
                    class="w-full border border-gray-300 rounded-lg px-4 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-400">
                @error('price')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="mb-6">
                <label class="block text-sm font-medium text-gray-700 mb-1">Unit</label>
                <select name="unit"
                    class="w-full border border-gray-300 rounded-lg px-4 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-400">
                    <option value="">-- Pilih Unit --</option>
                    <option value="Kg" {{ old('unit', $service->unit) == 'Kg' ? 'selected' : '' }}>Kg</option>
                    <option value="Pcs" {{ old('unit', $service->unit) == 'Pcs' ? 'selected' : '' }}>Pcs</option>
                </select>
                @error('unit')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="flex items-center gap-3">
                <button type="submit"
                    class="flex items-center gap-2 bg-blue-600 hover:bg-blue-700 text-white text-sm px-5 py-2 rounded-lg">
                    <i class="fa-solid fa-floppy-disk"></i>
                    Update
                </button>
                <a href="{{ route('services.index') }}" class="text-sm text-gray-500 hover:text-gray-700">
                    Batal
                </a>
            </div>
        </form>
    </div>
</x-app-layout>