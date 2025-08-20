{{-- resources/views/dashboard.blade.php --}}
<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dasbor & Tabel Aset') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">

                    {{-- Letakkan semua konten dari #assets-view Anda di sini --}}
                    {{-- Contoh: Form Filter --}}
                    <form action="{{ route('dashboard') }}" method="GET">
                        <div class="flex flex-wrap items-end gap-4 w-full mb-6">
                            <div>
                                <label for="search-pic" class="block text-sm font-medium text-gray-700 mb-1">Cari PIC</label>
                                <input type="text" name="search_pic" id="search-pic" value="{{ $request->search_pic }}" class="w-full p-2 border border-gray-300 rounded-md">
                            </div>

                            <div>
                                <label for="filter-tipe" class="block text-sm font-medium text-gray-700 mb-1">Filter Tipe</label>
                                <select name="filter_tipe" id="filter-tipe" class="w-full p-2 border border-gray-300 rounded-md">
                                    <option value="semua">Semua Tipe</option>
                                    @foreach($filterOptions['tipe'] as $tipe)
                                        <option value="{{ $tipe }}" {{ $request->filter_tipe == $tipe ? 'selected' : '' }}>{{ $tipe }}</option>
                                    @endforeach
                                </select>
                            </div>
                            {{-- ... Tambah filter lainnya ... --}}
                            <button type="submit" class="px-4 py-2 bg-red-600 text-white rounded-md">Filter</button>
                        </div>
                    </form>

                    {{-- Tabel Aset --}}
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200">
                            {{-- Header Tabel --}}
                            <thead>
                                <tr>
                                    {{-- Isi dengan <th> dari HTML Anda --}}
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Tipe</th>
                                    {{-- ... th lainnya ... --}}
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Aksi</th>
                                </tr>
                            </thead>
                            {{-- Body Tabel --}}
                            <tbody class="bg-white divide-y divide-gray-200">
                                @forelse($assets as $asset)
                                    <tr>
                                        <td class="px-6 py-4">{{ $asset->tipe }}</td>
                                        <td class="px-6 py-4">{{ $asset->jenisAset }}</td>
                                        {{-- ... td lainnya ... --}}
                                        <td>
                                            {{-- Tombol Edit/Hapus --}}
                                            @if(auth()->user()->role == 'admin')
                                                <button class="text-indigo-600 hover:text-indigo-900">Edit</button>
                                                <form action="{{ route('assets.destroy', $asset->id) }}" method="POST" class="inline">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="text-red-600 hover:text-red-900 ml-2">Hapus</button>
                                                </form>
                                            @endif
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="100%" class="text-center p-4">Tidak ada data ditemukan.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    {{-- Paginasi --}}
                    <div class="mt-4">
                        {{ $assets->links() }}
                    </div>

                </div>
            </div>
        </div>
    </div>
</x-app-layout>
