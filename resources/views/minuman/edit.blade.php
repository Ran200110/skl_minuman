@extends('dashboard-layouts.layout')

@section('content')
<div class="max-w-2xl mx-auto p-6">

    <h1 class="text-3xl font-bold mb-6">Edit Minuman</h1>

    <form action="{{ route('minuman.update', $minuman->id) }}" method="POST"
          class="bg-white shadow-md rounded-lg p-6 space-y-5">
        @csrf
        @method('PUT')

        <!-- Name -->
        <div>
            <label for="name" class="block mb-1 font-semibold">
                Nama Minuman
            </label>
            <input 
                type="text" 
                id="name" 
                name="name" 
                value="{{ $minuman->name }}"
                required
                placeholder="Nama Minuman"
                class="w-full border rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-yellow-400"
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
                rows="4"
                placeholder="Deskripsi Minuman"
                class="w-full border rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-yellow-400"
            >{{ $minuman->description }}</textarea>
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
                value="{{ $minuman->price }}"
                required
                placeholder="Harga Minuman"
                class="w-full border rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-yellow-400"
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
                class="w-full border rounded px-3 py-2 bg-white focus:outline-none focus:ring-2 focus:ring-yellow-400"
            >
                @foreach ($category as $cat)
                    <option 
                        value="{{ $cat->id }}"
                        {{ $minuman->category_id == $cat->id ? 'selected' : '' }}
                    >
                        {{ $cat->name }}
                    </option>
                @endforeach
            </select>
        </div>

        <!-- Button -->
        <div class="flex justify-end gap-3">
            <a href="{{ url()->previous() }}"
               class="bg-gray-400 hover:bg-gray-500 text-white px-5 py-2 rounded transition">
                Kembali
            </a>

            <button 
                type="submit"
                class="bg-yellow-500 hover:bg-yellow-600 text-white font-semibold px-6 py-2 rounded transition"
            >
                Update Minuman
            </button>
        </div>

    </form>
</div>
@endsection
