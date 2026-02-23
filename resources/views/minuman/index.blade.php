@extends('dashboard-layouts.layout')

@section('content')
<div class="max-w-6xl mx-auto p-6">

    <!-- Header -->
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-3xl font-bold">Daftar Menu Minuman</h1>

        <a href="{{ route('minuman.create') }}"
           class="bg-blue-500 hover:bg-blue-600 text-white px-5 py-2 rounded shadow transition">
            + Tambah Minuman
        </a>
    </div>

    <!-- Table -->
    <div class="bg-white shadow rounded-lg overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                
                <!-- Head -->
                <thead class="bg-gray-100 text-gray-700">
                    <tr>
                        <th class="p-3">No</th>
                        <th class="p-3">Nama</th>
                        <th class="p-3">Deskripsi</th>
                        <th class="p-3">Harga</th>
                        <th class="p-3">Kategori</th>
                        <th class="p-3 text-center">Aksi</th>
                    </tr>
                </thead>

                <!-- Body -->
                <tbody>
                    @foreach ($minuman as $item)
                    <tr class="border-t hover:bg-gray-50">

                        <td class="p-3">{{ $loop->iteration }}</td>

                        <td class="p-3 font-medium">
                            {{ $item->name }}
                        </td>

                        <td class="p-3">
                            {{ $item->description }}
                        </td>

                        <td class="p-3">
                            Rp {{ number_format($item->price, 0, ',', '.') }}
                        </td>

                        <td class="p-3">
                            <span class="bg-blue-100 text-blue-700 px-3 py-1 rounded text-xs">
                                {{ $item->category->name }}
                            </span>
                        </td>

                        <td class="p-3">
                            <div class="flex justify-center gap-2">

                                <!-- Edit -->
                                <a href="{{ route('minuman.edit', $item->id) }}"
                                   class="bg-yellow-500 hover:bg-yellow-600 text-white px-3 py-1 rounded text-sm">
                                    Edit
                                </a>

                                <!-- Delete -->
                                <form action="{{ route('minuman.destroy', $item->id) }}" method="POST">
                                    @csrf
                                    @method('DELETE')

                                    <button type="submit"
                                        onclick="return confirm('Yakin hapus data ini?')"
                                        class="bg-red-500 hover:bg-red-600 text-white px-3 py-1 rounded text-sm">
                                        Delete
                                    </button>
                                </form>

                            </div>
                        </td>

                    </tr>
                    @endforeach
                </tbody>

            </table>
        </div>
    </div>

</div>
@endsection
