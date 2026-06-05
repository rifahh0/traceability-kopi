<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Kelola Produk & QR Code (Toko/Kafe)') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            
            {{-- Notifikasi Sukses --}}
            @if(session('success'))
                <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-6">
                    {{ session('success') }}
                </div>
            @endif

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                
                {{-- 1. BAGIAN FORM INPUT (SISI KIRI) --}}
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6 h-fit">
                    <h3 class="text-lg font-medium text-gray-900 mb-4 font-bold">Input Produk Baru</h3>
                    
                    <form method="POST" action="{{ route('produk.store') }}">
                        @csrf
                        
                        <div class="mb-4">
                            <label class="block text-gray-700 text-sm font-bold mb-1">Pilih Batch Roasting</label>
                            <select name="roast_id" class="w-full rounded-md border-gray-300 shadow-sm text-sm p-2" required>
                                <option value="">-- Pilih Kode Roast --</option>
                                @foreach($daftarRoast as $roast)
                                    <option value="{{ $roast->id }}">
                                        {{ $roast->kode_batch }} ({{ $roast->level_sangrai }})
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="mb-4">
                            <label class="block text-gray-700 text-sm font-bold mb-1">Tanggal Pengemasan</label>
                            <input type="date" name="tanggal_kemas" class="w-full rounded-md border-gray-300 shadow-sm text-sm p-2" required>
                        </div>

                        <div class="mb-4">
                            <label class="block text-gray-700 text-sm font-bold mb-1">Posisi Rak</label>
                            <input type="text" name="lokasi_rak" placeholder="Contoh: Rak A-1" class="w-full rounded-md border-gray-300 shadow-sm text-sm p-2" required>
                        </div>

                        <div class="mb-4">
                            <label class="block text-gray-700 text-sm font-bold mb-1">Harga Jual (Rp)</label>
                            <input type="number" name="harga" placeholder="Contoh: 50000" class="w-full rounded-md border-gray-300 shadow-sm text-sm p-2" required>
                        </div>

                        <button type="submit" class="w-full bg-blue-600 hover:bg-blue-700 text-white font-bold py-2.5 px-4 rounded-md text-sm shadow-md transition">
                            Simpan Produk
                        </button>
                    </form>
                </div>

                {{-- 2. TABEL DAFTAR PRODUK (SISI KANAN) --}}
                <div class="md:col-span-2 bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                    <h3 class="text-lg font-medium text-gray-900 mb-4 font-bold">Daftar Produk Toko</h3>
                    
                    <table class="w-full text-left border-collapse text-sm">
                        <thead>
                            <tr class="border-b bg-gray-50">
                                <th class="py-3 px-4">Kode Produk</th>
                                <th class="py-3 px-4">Roast Batch</th>
                                <th class="py-3 px-4">Harga</th>
                                <th class="py-3 px-4 text-center">QR Code</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($items as $item)
                                <tr class="border-b hover:bg-gray-50">
                                    <td class="py-3 px-4 font-bold text-green-600">{{ $item->kode_produk }}</td>
                                    <td class="py-3 px-4">{{ $item->roast->kode_batch }}</td>
                                    <td class="py-3 px-4">Rp {{ number_format($item->harga, 0, ',', '.') }}</td>
                                    <td class="py-3 px-4 text-center">
                                        @if($item->qr_path)
                                            {{-- Menampilkan QR dari link API --}}
                                            <img src="{{ $item->qr_path }}" alt="QR Code" class="w-16 h-16 mx-auto border p-1 rounded">
                                        @else
                                            {{-- Tombol Generate --}}
                                            <form method="POST" action="{{ route('produk.qr', $item->id) }}">
                                                @csrf
                                                <button type="submit" class="bg-gray-800 hover:bg-gray-900 text-white text-xs font-bold py-1.5 px-3 rounded shadow">
                                                    Generate QR
                                                </button>
                                            </form>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="py-4 text-center text-gray-500">Belum ada data produk.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

            </div>
        </div>
    </div>
</x-app-layout>