<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Kelola Proses Sangrai Kopi (Roaster)') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            
            @if(session('success'))
                <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-6">
                    {{ session('success') }}
                </div>
            @endif

           <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6 h-fit">
    <h3 class="text-lg font-medium text-gray-900 mb-4 font-bold">Catat Proses Sangrai</h3>
    
    <form method="POST" action="{{ route('roast.store') }}">
        @csrf
        
        <div class="mb-3">
            <label class="block text-gray-700 text-sm font-bold mb-1">Pilih Batch Panen</label>
            <select name="panen_id" class="w-full rounded-md border-gray-300 shadow-sm text-sm p-2" required>
                <option value="">-- Pilih Kode Panen --</option>
                @foreach($daftarPanen as $panen)
                    <option value="{{ $panen->id }}">
                        {{ $panen->kode_batch }} ({{ $panen->varietas }})
                    </option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label class="block text-gray-700 text-sm font-bold mb-1">Level Sangrai</label>
            <select name="level_sangrai" class="w-full rounded-md border-gray-300 shadow-sm text-sm p-2" required>
                <option value="Light">Light Roast</option>
                <option value="Medium">Medium Roast</option>
                <option value="Dark">Dark Roast</option>
            </select>
        </div>

        <div class="mb-3">
            <label class="block text-gray-700 text-sm font-bold mb-1">Tanggal Roasting</label>
            <input type="date" name="tanggal_roast" class="w-full rounded-md border-gray-300 shadow-sm text-sm p-2" required>
        </div>

        <div class="mb-3">
            <label class="block text-gray-700 text-sm font-bold mb-1">Suhu Maksimal (°C)</label>
            <input type="number" name="suhu_roast" placeholder="Contoh: 200" class="w-full rounded-md border-gray-300 shadow-sm text-sm p-2">
        </div>

        <div class="mb-4">
            <label class="block text-gray-700 text-sm font-bold mb-1">Catatan</label>
            <input type="text" name="catatan" placeholder="Profil roasting singkat" class="w-full rounded-md border-gray-300 shadow-sm text-sm p-2">
        </div>

        <button type="submit" class="w-full bg-blue-600 hover:bg-blue-700 text-white font-bold py-2.5 px-4 rounded-md text-sm shadow-md transition duration-150 block text-center">
            Simpan Data Sangrai
        </button>
    </form>
</div>

                <div class="md:col-span-2 bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                    <h3 class="text-lg font-medium text-gray-900 mb-4 font-bold">Riwayat Roasting</h3>
                    
                    <table class="w-full text-left border-collapse text-sm">
                        <thead>
                            <tr class="border-b bg-gray-50">
                                <th class="py-3 px-4">Kode Roast</th>
                                <th class="py-3 px-4">Asal Kopi (Panen)</th>
                                <th class="py-3 px-4">Level</th>
                                <th class="py-3 px-4">Tanggal Roast</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($items as $item)
                                <tr class="border-b hover:bg-gray-50">
                                    <td class="py-3 px-4 font-bold text-amber-700">{{ $item->kode_batch }}</td>
                                    <td class="py-3 px-4 text-gray-600">
                                        {{ $item->panen->kode_batch }} <span class="text-xs">({{ $item->panen->varietas }})</span>
                                    </td>
                                    <td class="py-3 px-4">
                                        <span class="px-2 py-1 rounded text-xs font-semibold bg-amber-100 text-amber-800">
                                            {{ $item->level_sangrai }}
                                        </span>
                                    </td>
                                    <td class="py-3 px-4">{{ $item->tanggal_roast }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="py-4 text-center text-gray-500">Belum ada data riwayat roasting.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

            </div>
        </div>
    </div>
</x-app-layout>