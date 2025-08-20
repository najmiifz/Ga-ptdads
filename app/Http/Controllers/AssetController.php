<?php

namespace App\Http\Controllers;

use App\Models\Asset;
use Illuminate\Http\Request;

class AssetController extends Controller
{
    public function index(Request $request)
    {
        // Ambil semua data unik untuk filter dropdown
        $filterOptions = [
            'tipe' => Asset::distinct()->pluck('tipe'),
            'project' => Asset::distinct()->pluck('project'),
            'lokasi' => Asset::distinct()->pluck('lokasi'),
            'jenisAset' => Asset::distinct()->pluck('jenisAset'),
        ];

        // Query builder
        $assets = Asset::query();

        // Terapkan filter dari request
        if ($request->filled('search_pic')) {
            $assets->where('pic', 'like', '%' . $request->search_pic . '%');
        }
        if ($request->filled('filter_tipe') && $request->filter_tipe != 'semua') {
            $assets->where('tipe', $request->filter_tipe);
        }
        // ... tambahkan filter lainnya (project, lokasi, jenis)

        // Terapkan sorting
        if ($request->filled('sort_by')) {
            // pisahkan kolom dan arah (cth: 'merk_asc' -> 'merk', 'asc')
            [$column, $direction] = explode('_', $request->sort_by);
            $assets->orderBy($column, $direction);
        }

        // Ambil hasil dengan paginasi
        $filteredAssets = $assets->paginate(10)->withQueryString(); // withQueryString agar filter tetap ada saat pindah halaman

        return view('dashboard', [
            'assets' => $filteredAssets,
            'filterOptions' => $filterOptions,
            'request' => $request // Kirim request untuk mengisi ulang form filter
        ]);
    }

    // Method untuk halaman Kendaraan & Splicer bisa dibuat di sini
    // public function vehiclesDashboard() { ... }
    // public function splicersDashboard() { ... }

    // Method store, update, destroy untuk CRUD akan kita isi nanti
}
