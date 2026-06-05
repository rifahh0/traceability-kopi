<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Histori Kopi - {{ $produk->kode_produk }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 p-6">
    <div class="max-w-2xl mx-auto bg-white p-8 rounded-lg shadow-lg">
        <h1 class="text-2xl font-bold mb-6 border-b pb-2">Histori Perjalanan Kopi</h1>
        
            <div class="space-y-6">
    <div class="border-l-4 border-blue-500 pl-4">
        <h2 class="font-bold text-blue-700">🌱 1. ASAL PANEN</h2>
        <p class="text-sm text-gray-600">Varietas: <strong>{{ $produk->roast->panen->varietas }}</strong></p>
        <p class="text-sm text-gray-600">Lokasi: {{ $produk->roast->panen->lokasi }}</p>
        <p class="text-xs text-gray-400">Panen: {{ $produk->roast->panen->tanggal_panen }}</p>
    </div>

    <div class="border-l-4 border-amber-500 pl-4">
        <h2 class="font-bold text-amber-700">🔥 2. PROSES ROASTING</h2>
        <p class="text-sm text-gray-600">Level: <strong>{{ $produk->roast->level_sangrai }}</strong></p>
        <p class="text-xs text-gray-400">Roast: {{ $produk->roast->tanggal_roast }}</p>
    </div>

    <div class="border-l-4 border-green-500 pl-4">
        <h2 class="font-bold text-green-700">🛒 3. SIAP DINIKMATI</h2>
        <p class="text-sm text-gray-600">Harga: <strong>Rp {{ number_format($produk->harga, 0, ',', '.') }}</strong></p>
        <p class="text-sm text-gray-600">Lokasi: {{ $produk->lokasi_rak }}</p>
    </div>
</div>

        <a href="/" class="block mt-8 text-center bg-gray-800 text-white py-2 rounded">Kembali ke Beranda</a>
    </div>
</body>
</html>