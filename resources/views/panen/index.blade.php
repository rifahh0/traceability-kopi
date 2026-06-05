<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Kelola Kelola Batch Panen Kopi (All-in-One)') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            
            @if(session('success'))
                <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-6">
                    {{ session('success') }}
                </div>
            @endif

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6 h-fit">
                    <h3 class="text-lg font-medium text-gray-900 mb-4 font-bold">Tambah Data Panen</h3>
                    
                    <form method="POST" action="{{ route('panen.store') }}">
                        @csrf
                        
                        <div class="mb-4">
                            <label class="block text-gray-700 text-sm font-bold mb-1">Varietas Kopi</label>
                            <input type="text" name="varietas" placeholder="Contoh: Arabika Gayo, Robusta" class="w-full rounded-md border-gray-300 shadow-sm text-sm" required>
                        </div>

                        <div class="mb-4">
                            <label class="block text-gray-700 text-sm font-bold mb-1">Lokasi Lahan</label>
                            <input type="text" name="lokasi" placeholder="Contoh: Takengon, Aceh" class="w-full rounded-md border-gray-300 shadow-sm text-sm" required>
                        </div>

                        <div class="mb-4">
                            <label class="block text-gray-700 text-sm font-bold mb-1">Tanggal Panen</label>
                            <input type="date" name="tanggal_panen" class="w-full rounded-md border-gray-300 shadow-sm text-sm" required>
                        </div>

                        <div class="mb-4">
                            <label class="block text-gray-700 text-sm font-bold mb-1">Catatan (Opsional)</label>
                            <textarea name="catatan" placeholder="Catatan tambahan..." class="w-full rounded-md border-gray-300 shadow-sm text-sm"></textarea>
                        </div>

                        <div class="mt-6">
                            <button type="submit" class="w-full bg-slate-900 hover:bg-slate-800 text-white font-semibold py-3 px-4 rounded-lg text-sm shadow-lg transition duration-200">
                                Simpan Data Panen
                            </button>
                        </div>
                    </form>
                </div>

                <div class="md:col-span-2 bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                    <h3 class="text-lg font-medium text-gray-900 mb-4 font-bold">Riwayat Batch Panen</h3>
                    
                    <table class="w-full text-left border-collapse text-sm">
                        <thead>
                            <tr class="border-b bg-gray-50">
                                <th class="py-3 px-4">Kode Batch</th>
                                <th class="py-3 px-4">Varietas</th>
                                <th class="py-3 px-4">Lokasi</th>
                                <th class="py-3 px-4">Tanggal Panen</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($items as $item)
                                <tr class="border-b hover:bg-gray-50">
                                    <td class="py-3 px-4 font-bold text-blue-600">{{ $item->kode_batch }}</td>
                                    <td class="py-3 px-4">{{ $item->varietas }}</td>
                                    <td class="py-3 px-4">{{ $item->lokasi }}</td>
                                    <td class="py-3 px-4">{{ $item->tanggal_panen }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="py-4 text-center text-gray-500">Belum ada data batch panen.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

            </div>
        </div>
    </div>
</x-app-layout>