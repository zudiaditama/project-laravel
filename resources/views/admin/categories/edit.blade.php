@extends('layouts.app')

@section('content')
<div class="py-12">
    <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white rounded-lg shadow p-6">
            <div class="flex items-center justify-between mb-4">
                <h1 class="text-2xl font-bold">Edit Kategori</h1>
                <a href="{{ route('admin.categories.index') }}" class="text-blue-600 hover:underline">Kembali</a>
            </div>

            <form action="{{ route('admin.categories.update', $category) }}" method="POST">
                @csrf
                @method('PATCH')

                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700">Nama</label>
                    <input type="text" name="name" value="{{ old('name', $category->name) }}" required class="mt-1 block w-full border px-3 py-2 rounded">
                    @error('name') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
                </div>

                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700">Deskripsi</label>
                    <textarea name="description" rows="4" class="mt-1 block w-full border px-3 py-2 rounded">{{ old('description', $category->description) }}</textarea>
                    @error('description') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
                </div>

                <div class="mb-4 grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Urutan</label>
                        <input type="number" name="order" value="{{ old('order', $category->order ?? 0) }}" class="mt-1 block w-full border px-3 py-2 rounded">
                        @error('order') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Aktif</label>
                        <select name="is_active" class="mt-1 block w-full border px-3 py-2 rounded">
                            <option value="1" {{ old('is_active', $category->is_active) ? 'selected' : '' }}>Ya</option>
                            <option value="0" {{ !old('is_active', $category->is_active) ? 'selected' : '' }}>Tidak</option>
                        </select>
                        @error('is_active') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
                    </div>
                </div>

                <div class="flex justify-end gap-2">
                    <a href="{{ route('admin.categories.index') }}" class="px-4 py-2 bg-gray-200 rounded">Batal</a>
                    <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded">Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
