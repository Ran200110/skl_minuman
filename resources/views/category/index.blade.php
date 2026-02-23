@extends('dashboard-layouts.layout')

@section('content')
<div class="max-w-3xl mx-auto p-4">

    <h1 class="text-xl font-semibold mb-4">Daftar Kategori</h1>

    @if(session('success'))
        <div class="bg-green-100 text-green-700 px-3 py-2 rounded mb-3 text-sm">
            {{ session('success') }}
        </div>
    @endif

    <!-- Form Tambah -->
    <form action="{{ route('category.store') }}" method="POST" 
          class="bg-white shadow rounded p-4 mb-4 text-sm">
        @csrf

        <label class="block mb-1 font-medium">Nama Kategori</label>

        <input 
            type="text" 
            name="name" 
            required
            class="w-full border rounded px-2 py-1.5 mb-3 focus:outline-none focus:ring-1 focus:ring-blue-400"
        >

        <button 
            type="submit"
            class="bg-blue-500 hover:bg-blue-600 text-white px-3 py-1.5 rounded text-sm transition"
        >
            Tambah
        </button>
    </form>

    <!-- Table -->
    <div class="overflow-x-auto">
        <table class="w-full border border-gray-200 rounded text-sm">
            
            <thead class="bg-gray-100">
                <tr>
                    <th class="p-2 border w-12">No</th>
                    <th class="p-2 border">Nama Kategori</th>
                    <th class="p-2 border w-56">Aksi</th>
                </tr>
            </thead>

            <tbody>
                @foreach($category as $item)
                <tr class="hover:bg-gray-50">

                    <td class="p-2 border text-center">
                        {{ $loop->iteration }}
                    </td>

                    <td class="p-2 border">
                        {{ $item->name }}
                    </td>

                    <td class="p-2 border">

                        <!-- Update -->
                        <form action="{{ route('category.update', $item->id) }}" 
                              method="POST" 
                              class="flex gap-2 mb-1">
                            @csrf
                            @method('PUT')

                            <input 
                                type="text" 
                                name="name" 
                                value="{{ $item->name }}" 
                                required
                                class="border rounded px-2 py-1 text-sm w-full focus:ring-1 focus:ring-yellow-400"
                            >

                            <button 
                                type="submit"
                                class="bg-yellow-500 hover:bg-yellow-600 text-white px-2 py-1 rounded text-xs"
                            >
                                Update
                            </button>
                        </form>

                        <!-- Delete -->
                        <form action="{{ route('category.destroy', $item->id) }}" method="POST">
                            @csrf
                            @method('DELETE')

                            <button 
                                type="submit"
                                class="bg-red-500 hover:bg-red-600 text-white px-2 py-1 rounded text-xs"
                            >
                                Delete
                            </button>
                        </form>

                    </td>
                </tr>
                @endforeach
            </tbody>

        </table>
    </div>

</div>
@endsection
