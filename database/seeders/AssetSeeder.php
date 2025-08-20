<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Asset;

class AssetSeeder extends Seeder
{
    public function run(): void
    {
        // Data dari JS diubah ke format array PHP
        $assets = [
            [
                'asset_data' => ['tipe' => 'Kendaraan', 'jenisAset' => 'Mobil', /*...data lainnya...*/ 'hargaSewa' => 10186667],
                'pajak_data' => ['tanggal' => '2025-08-25', 'jumlah' => 7500000, 'status' => 'Lunas'],
                'servis_data' => [
                    ['tanggal' => '2025-07-10', 'keterangan' => 'Servis rutin 10.000km, ganti oli', 'biaya' => 750000, 'bengkel' => 'Auto2000 Pasteur', 'bukti' => 'servis_rutin_q3_2025.pdf'],
                    ['tanggal' => '2025-01-15', 'keterangan' => 'Servis pertama 1.000km', 'biaya' => 0, 'bengkel' => 'Auto2000 Pasteur', 'bukti' => '']
                ]
            ],
            // ... Tambahkan data aset lainnya di sini ...
        ];

        foreach ($assets as $data) {
            // Buat Aset utama
            $asset = Asset::create($data['asset_data']);

            // Jika ada data pajak, buat relasinya
            if (isset($data['pajak_data'])) {
                $asset->pajak()->create($data['pajak_data']);
            }

            // Jika ada data servis, buat relasinya
            if (isset($data['servis_data'])) {
                $asset->servisHistories()->createMany($data['servis_data']);
            }
        }
    }
}
