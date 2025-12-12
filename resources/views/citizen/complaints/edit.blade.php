@extends('layouts.app')

@section('content')
<div class="py-12">
    <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
            <div class="p-6 text-gray-900">
                <h1 class="text-3xl font-bold mb-6">Edit Pengaduan</h1>

                @if ($errors->any())
                    <div class="mb-4 bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded">
                        <p class="font-bold">Terdapat kesalahan:</p>
                        <ul class="list-disc list-inside mt-2">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('citizen.complaints.update', $complaint->id) }}" method="POST" enctype="multipart/form-data" class="space-y-6">
                    @csrf
                    @method('PATCH')

                    <!-- Status Info -->
                    <div class="bg-blue-50 border border-blue-200 p-4 rounded-lg">
                        <p class="text-blue-900">
                            <strong>Status:</strong> {{ $complaint->getStatusLabelAttribute() }}
                        </p>
                        @if(!$complaint->canBeEdited())
                            <p class="text-blue-700 text-sm mt-2">
                                <i class="fas fa-info-circle mr-1"></i>
                                Pengaduan dengan status {{ $complaint->status }} tidak bisa diedit. Hanya pengaduan dengan status "Pending" yang bisa diedit.
                            </p>
                        @endif
                    </div>

                    <!-- Kategori -->
                    <div>
                        <label for="category_id" class="block text-sm font-medium text-gray-700 mb-2">
                            Kategori <span class="text-red-500">*</span>
                        </label>
                        <select id="category_id" name="category_id" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                            @foreach($categories as $category)
                                <option value="{{ $category->id }}" {{ $complaint->category_id == $category->id ? 'selected' : '' }}>
                                    {{ $category->name }}
                                </option>
                            @endforeach
                        </select>
                        @error('category_id')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Judul -->
                    <div>
                        <label for="title" class="block text-sm font-medium text-gray-700 mb-2">
                            Judul Pengaduan <span class="text-red-500">*</span>
                        </label>
                        <input type="text" id="title" name="title" value="{{ $complaint->title }}" required maxlength="255"
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                        @error('title')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Deskripsi -->
                    <div>
                        <label for="description" class="block text-sm font-medium text-gray-700 mb-2">
                            Deskripsi Detail <span class="text-red-500">*</span>
                        </label>
                        <textarea id="description" name="description" rows="8" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">{{ $complaint->description }}</textarea>
                        @error('description')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Alamat -->
                    <div>
                        <label for="address" class="block text-sm font-medium text-gray-700 mb-2">
                            Alamat (Opsional)
                        </label>
                        <input type="text" id="address" name="address" value="{{ old('address', $complaint->address) }}" maxlength="500"
                            placeholder="Masukkan alamat terkait pengaduan (mis. Jalan, RT/RW, dll)"
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                        @error('address')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Nomor HP -->
                    <div>
                        <label for="phone" class="block text-sm font-medium text-gray-700 mb-2">
                            Nomor HP (Opsional)
                        </label>
                        <input type="text" id="phone" name="phone" value="{{ old('phone', $complaint->phone) }}" maxlength="30"
                            placeholder="Masukkan nomor HP yang dapat dihubungi"
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                        @error('phone')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Current Media -->
                    @if($complaint->media()->count())
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            Lampiran Saat Ini ({{ $complaint->media()->count() }})
                        </label>
                        <div class="grid grid-cols-2 sm:grid-cols-3 gap-4">
                            @foreach($complaint->media as $media)
                                <div class="relative group">
                                    @if($media->isImage())
                                        <img src="{{ $media->getUrlAttribute() }}" alt="Media" class="w-full h-32 object-cover rounded-lg">
                                    @else
                                        <div class="w-full h-32 bg-gray-200 rounded-lg flex items-center justify-center">
                                            <i class="fas fa-video text-2xl text-gray-400"></i>
                                        </div>
                                    @endif
                                    <form action="{{ route('citizen.complaints.delete-media', $media) }}" method="POST" class="absolute top-1 right-1 opacity-0 group-hover:opacity-100 transition">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="bg-red-500 text-white rounded-full w-7 h-7 flex items-center justify-center text-sm" onclick="return confirm('Hapus file ini?')">
                                            ×
                                        </button>
                                    </form>
                                </div>
                            @endforeach
                        </div>
                    </div>
                    @endif

                    <!-- Add New Media -->
                    <div>
                        <label for="media" class="block text-sm font-medium text-gray-700 mb-2">
                            Tambah Lampiran Baru
                        </label>
                        <input type="file" id="media" name="media[]" multiple accept="image/jpeg,image/png,image/gif,video/mp4,video/webm"
                            class="block w-full text-sm text-gray-500
                                file:mr-4 file:py-2 file:px-4
                                file:rounded-md file:border-0
                                file:text-sm file:font-semibold
                                file:bg-blue-50 file:text-blue-700
                                hover:file:bg-blue-100">
                        @error('media')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                        <p class="text-gray-500 text-sm mt-2">
                            Total file: {{ $complaint->media()->count() }} / 5 (maks 5 file)
                        </p>
                    </div>

                    <!-- Tombol -->
                    <div class="flex gap-4 pt-4 border-t">
                        <button type="submit" class="px-6 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition">
                            <i class="fas fa-save mr-2"></i> Simpan Perubahan
                        </button>
                        <a href="{{ route('citizen.complaints.show', $complaint) }}" class="px-6 py-2 bg-gray-300 text-gray-700 rounded-lg hover:bg-gray-400 transition">
                            <i class="fas fa-times mr-2"></i> Batal
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
