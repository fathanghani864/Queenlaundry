<x-app-layout>
    <div class="mb-6 flex items-center justify-between">
        <div>
            <h2 class="text-2xl font-bold text-gray-800">Layanan Laundry</h2>
            <p class="text-sm text-gray-500 mt-1">Daftar semua layanan</p>
        </div>
        <a href="{{ route('services.create') }}"
            class="flex items-center gap-2 bg-blue-600 hover:bg-blue-700 text-white text-sm px-4 py-2 rounded-lg">
            <i class="fa-solid fa-plus"></i>
            Tambah Layanan
        </a>
    </div>

    @if(session('success'))
        <div class="mb-4 flex items-center gap-2 bg-green-100 text-green-800 px-4 py-3 rounded-lg text-sm">
            <i class="fa-solid fa-circle-check"></i>
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="mb-4 flex items-center gap-2 bg-red-100 text-red-800 px-4 py-3 rounded-lg text-sm">
            <i class="fa-solid fa-circle-exclamation"></i>
            {{ session('error') }}
        </div>
    @endif

    <div class="bg-white rounded-xl shadow overflow-hidden">
        <table class="w-full text-sm text-left">
            <thead class="bg-gray-50 text-gray-500 uppercase text-xs">
                <tr>
                    <th class="px-5 py-3">ID</th>
                    <th class="px-5 py-3">Nama Layanan</th>
                    <th class="px-5 py-3">Harga</th>
                    <th class="px-5 py-3">Unit</th>
                    <th class="px-5 py-3">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse($services as $service)
                    <tr class="hover:bg-gray-50">
                        <td class="px-5 py-3">{{ $service->id }}</td>
                        <td class="px-5 py-3 font-medium text-gray-800">
                            {{ $service->service_name }}
                        </td>
                        <td class="px-5 py-3 text-gray-600">Rp {{ number_format($service->price, 0, ',', '.') }}</td>
                        <td class="px-5 py-3 text-gray-600">{{ $service->unit }}</td>
                        <td class="px-5 py-3">
                            <div class="flex items-center gap-2">
                                <a href="{{ route('services.edit', $service->id) }}"
                                    class="flex items-center gap-1 text-xs bg-yellow-100 text-yellow-700 hover:bg-yellow-200 px-3 py-1.5 rounded-lg">
                                    <i class="fa-solid fa-pen"></i> Edit
                                </a>

                                <button type="button"
                                    onclick="confirmDelete({{ $service->id }}, '{{ $service->service_name }}')"
                                    class="flex items-center gap-1 text-xs bg-red-100 text-red-700 hover:bg-red-200 px-3 py-1.5 rounded-lg">
                                    <i class="fa-solid fa-trash"></i> Hapus
                                </button>

                                <form id="delete-form-{{ $service->id }}"
                                    action="{{ route('services.destroyWeb', $service->id) }}" method="POST"
                                    style="display: none;">
                                    @csrf
                                    @method('DELETE')
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="px-5 py-8 text-center text-gray-400">
                            <i class="fa-solid fa-box text-3xl mb-2 block"></i>
                            Belum ada layanan
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</x-app-layout>

<script>
    function confirmDelete(id, serviceName) {
        if (confirm(`Apakah Anda yakin ingin menghapus layanan "${serviceName}"?`)) {
            document.getElementById(`delete-form-${id}`).submit();
        }
    }
</script>