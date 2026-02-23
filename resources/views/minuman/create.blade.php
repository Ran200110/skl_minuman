@extends('dashboard-layouts.layout')

@section('content')
<div class="max-w-2xl mx-auto p-6">

    <h1 class="text-3xl font-bold mb-6">Tambah Minuman</h1>

    <form action="{{ route('minuman.store') }}" method="POST" 
          class="bg-white shadow-md rounded-lg p-6 space-y-5">
        @csrf

        <!-- Name -->
        <div>
            <label for="name" class="block mb-1 font-semibold">
                Nama Minuman
            </label>
            <input 
                type="text" 
                id="name" 
                name="name" 
                required
                placeholder="Nama Minuman"
                class="w-full border rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-400"
            >
        </div>

        <!-- Description -->
        <div>
            <label for="description" class="block mb-1 font-semibold">
                Deskripsi
            </label>
            <textarea 
                id="description" 
                name="description" 
                required
                placeholder="Deskripsi Minuman"
                rows="4"
                class="w-full border rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-400"
            ></textarea>
        </div>

        <!-- Price -->
        <div>
            <label for="price" class="block mb-1 font-semibold">
                Harga
            </label>
            <input 
                type="number" 
                id="price" 
                name="price" 
                required
                placeholder="Harga Minuman"
                class="w-full border rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-400"
            >
        </div>

        <!-- Category -->
        <div>
            <label for="category_id" class="block mb-1 font-semibold">
                Kategori
            </label>
            <select 
                name="category_id" 
                id="category_id" 
                required
                class="w-full border rounded px-3 py-2 bg-white focus:outline-none focus:ring-2 focus:ring-blue-400"
            >
                <option value="">-- Pilih Kategori --</option>
                @foreach ($category as $cat)
                    <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                @endforeach
            </select>
        </div>

        <!-- Button -->
        <div class="flex justify-end">
            <button 
                type="submit"
                class="bg-blue-500 hover:bg-blue-600 text-white font-semibold px-6 py-2 rounded transition"
            >
                Create Product
            </button>
        </div>

    </form>
</div>
@endsection
