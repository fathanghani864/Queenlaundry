<x-app-layout>
    <div class="mb-6 flex items-center justify-between">
        <div>
            <h2 class="text-2xl font-bold text-gray-800">Pelanggan</h2>
            <p class="text-sm text-gray-500 mt-1">Daftar semua pelanggan KingLaundry</p>
        </div>
        <a href="{{ route('customers.create') }}"
            class="flex items-center gap-2 bg-blue-600 hover:bg-blue-700 text-white text-sm px-4 py-2 rounded-lg">
            <i class="fa-solid fa-plus"></i>
            Tambah Pelanggan
        </a>
    </div>

    @if(session('success'))
        <div class="mb-4 flex items-center gap-2 bg-green-100 text-green-800 px-4 py-3 rounded-lg text-sm">
            <i class="fa-solid fa-circle-check"></i>
            {{ session('success') }}
        </div>
    @endif

    <div class="bg-white rounded-xl shadow overflow-hidden">
        <table class="w-full text-sm text-left">
            <thead class="bg-gray-50 text-gray-500 uppercase text-xs">
                <tr>
                    <th class="px-5 py-3">No</th>
                    <th class="px-5 py-3">Nama</th>
                    <th class="px-5 py-3">Email</th>
                    <th class="px-5 py-3">No HP</th>
                    <th class="px-5 py-3">Alamat</th>
                    <th class="px-5 py-3">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse($customers as $i => $customer)
                    <tr class="hover:bg-gray-50">
                        <td class="px-5 py-3 text-gray-400">{{ $i + 1 }}</td>
                        <td class="px-5 py-3 font-medium text-gray-800">{{ $customer->user->name }}</td>
                        <td class="px-5 py-3 text-gray-600">{{ $customer->user->email }}</td>
                        <td class="px-5 py-3 text-gray-600">{{ $customer->phone }}</td>
                        <td class="px-5 py-3 text-gray-600">{{ $customer->address }}</td>
                        <td class="px-5 py-3">
                            <div class="flex items-center gap-2">
                                <a href="{{ route('customers.edit', $customer->id) }}"
                                    class="flex items-center gap-1 text-xs bg-yellow-100 text-yellow-700 hover:bg-yellow-200 px-3 py-1.5 rounded-lg">
                                    <i class="fa-solid fa-pen"></i> Edit
                                </a>
                                <button type="button"
                                    onclick="showDeleteToast('{{ route('customers.destroy', $customer->id) }}')"
                                    class="flex items-center gap-1 text-xs bg-red-100 text-red-700 hover:bg-red-200 px-3 py-1.5 rounded-lg">
                                    <i class="fa-solid fa-trash"></i> Hapus
                                </button>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="px-5 py-8 text-center text-gray-400">
                            <i class="fa-solid fa-users text-3xl mb-2 block"></i>
                            Belum ada pelanggan
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{-- Toast Konfirmasi Hapus --}}
    <div id="deleteToast"
        class="fixed bottom-6 left-1/2 -translate-x-1/2 z-50 transition-all duration-300 ease-in-out translate-y-24 opacity-0 pointer-events-none">
        <div
            class="bg-white border border-gray-200 shadow-xl rounded-2xl px-5 py-4 flex items-center gap-4 min-w-[320px]">
            <div class="flex-shrink-0 w-9 h-9 bg-red-100 rounded-full flex items-center justify-center">
                <i class="fa-solid fa-trash text-red-500 text-sm"></i>
            </div>
            <div class="flex-1">
                <p class="text-sm font-semibold text-gray-800">Hapus Pelanggan?</p>
                <p class="text-xs text-gray-500 mt-0.5">Tindakan ini tidak dapat dibatalkan.</p>
            </div>
            <div class="flex items-center gap-2">
                <button onclick="hideDeleteToast()"
                    class="text-xs px-3 py-1.5 rounded-lg bg-gray-100 text-gray-600 hover:bg-gray-200 font-medium">
                    Batal
                </button>
                <button onclick="confirmDelete()"
                    class="text-xs px-3 py-1.5 rounded-lg bg-red-500 text-white hover:bg-red-600 font-medium flex items-center gap-1">
                    <i class="fa-solid fa-trash"></i> Hapus
                </button>
            </div>
        </div>
    </div>

    {{-- Hidden form untuk submit delete --}}
    <form id="deleteForm" method="POST" style="display:none;">
        @csrf
        <input type="hidden" name="_method" value="DELETE">
    </form>

    <script>
        let pendingDeleteUrl = null;

        function showDeleteToast(url) {
            pendingDeleteUrl = url;
            const toast = document.getElementById('deleteToast');
            toast.classList.remove('translate-y-24', 'opacity-0', 'pointer-events-none');
            toast.classList.add('translate-y-0', 'opacity-100', 'pointer-events-auto');
        }

        function hideDeleteToast() {
            pendingDeleteUrl = null;
            const toast = document.getElementById('deleteToast');
            toast.classList.remove('translate-y-0', 'opacity-100', 'pointer-events-auto');
            toast.classList.add('translate-y-24', 'opacity-0', 'pointer-events-none');
        }

        function confirmDelete() {
            if (!pendingDeleteUrl) return;
            const form = document.getElementById('deleteForm');
            form.action = pendingDeleteUrl;
            form.submit();
        }
    </script>
</x-app-layout>
```