<?php

namespace Database\Seeders;

use App\Models\Service;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        Service::insert([
            [
                'nama_layanan' => 'Laundry Kiloan (Cuci + Setrika)',
                'satuan' => 'kg',
                'harga' => 7000,
                'estimasi_hari' => 2,
            ],
            [
                'nama_layanan' => 'Laundry Kiloan Express (Kilat)',
                'satuan' => 'kg',
                'harga' => 12000,
                'estimasi_hari' => 1,
            ],
            [
                'nama_layanan' => 'Laundry Selimut & Bed Cover',
                'satuan' => 'pcs',
                'harga' => 25000,
                'estimasi_hari' => 3,
            ],
            [
                'nama_layanan' => 'Laundry Sepatu (Deep Clean)',
                'satuan' => 'pasang',
                'harga' => 30000,
                'estimasi_hari' => 3,
            ],
        ]);
    }
}