<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class BatchPanenSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
        public function run(): void
{
    $varietasList = ['Arabika Gayo', 'Robusta Temanggung', 'Liberika Tungkal', 'Arabika Kintamani', 'Excelsa Jombang'];
    $lokasiList = ['Aceh Tengah', 'Jawa Tengah', 'Jambi', 'Bali', 'Jawa Timur'];

    foreach ($varietasList as $index => $varietas) {
        \App\Models\BatchPanen::create([
            'kode_batch'    => 'PANEN-' . strtoupper(\Illuminate\Support\Str::random(5)),
            'varietas'      => $varietas,
            'lokasi'        => $lokasiList[$index],
            'tanggal_panen' => now()->subDays(rand(1, 30)),
            'petani_id'     => 1, // Tambahkan baris ini!
        ]);
    }
}
}