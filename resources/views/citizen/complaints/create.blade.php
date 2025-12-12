@extends('layouts.app')

@section('content')
<div class="py-12">
    <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
            <div class="p-6 text-gray-900">
                <h1 class="text-3xl font-bold mb-6">Buat Pengaduan Baru</h1>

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

                <form action="{{ route('citizen.complaints.store') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
                    @csrf

                    <!-- Kategori -->
                    <div>
                        <label for="category_id" class="block text-sm font-medium text-gray-700 mb-2">
                            Kategori <span class="text-red-500">*</span>
                        </label>
                        <select id="category_id" name="category_id" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                            <option value="">-- Pilih Kategori --</option>
                            @foreach($categories as $category)
                                <option value="{{ $category->id }}" {{ old('category_id') == $category->id ? 'selected' : '' }}>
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
                        <input type="text" id="title" name="title" value="{{ old('title') }}" required 
                            placeholder="Masukkan judul pengaduan" maxlength="255"
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                        @error('title')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                        <p class="text-gray-500 text-sm mt-1">Minimal 5 karakter, maksimal 255 karakter</p>
                    </div>

                    <!-- Deskripsi -->
                    <div>
                        <label for="description" class="block text-sm font-medium text-gray-700 mb-2">
                            Deskripsi Detail <span class="text-red-500">*</span>
                        </label>
                        <textarea id="description" name="description" rows="8" required 
                            placeholder="Jelaskan masalah atau pengaduan Anda secara detail..."
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">{{ old('description') }}</textarea>
                        @error('description')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                        <p class="text-gray-500 text-sm mt-1">Minimal 10 karakter, maksimal 5000 karakter</p>
                    </div>

                    <!-- Alamat -->
                    <div>
                        <label for="address" class="block text-sm font-medium text-gray-700 mb-2">
                            Alamat (Opsional)
                        </label>
                        <input type="text" id="address" name="address" value="{{ old('address') }}" maxlength="500"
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
                        <input type="text" id="phone" name="phone" value="{{ old('phone') }}" maxlength="30"
                            placeholder="Masukkan nomor HP yang dapat dihubungi"
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                        @error('phone')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Media Upload -->
                    <div>
                        <label for="media" class="block text-sm font-medium text-gray-700 mb-2">
                            Lampiran (Foto/Video)
                        </label>
                        <div class="mt-2">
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
                                Format: JPG, PNG, GIF, MP4, WebM | Maksimal: 5 file | Ukuran: maks 5 MB per file
                            </p>
                        </div>
                        <div id="preview-files" class="mt-4 grid grid-cols-2 sm:grid-cols-3 gap-4"></div>
                    </div>

                    <!-- Tombol -->
                    <div class="flex gap-4 pt-4 border-t">
                        <button type="submit" class="px-6 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition">
                            <i class="fas fa-paper-plane mr-2"></i> Kirim Pengaduan
                        </button>
                        <a href="{{ route('citizen.complaints.index') }}" class="px-6 py-2 bg-gray-300 text-gray-700 rounded-lg hover:bg-gray-400 transition">
                            <i class="fas fa-times mr-2"></i> Batal
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
document.getElementById('media').addEventListener('change', function(e) {
    const preview = document.getElementById('preview-files');
    preview.innerHTML = '';
    
    Array.from(this.files).forEach((file, index) => {
        const div = document.createElement('div');
        div.className = 'relative bg-gray-100 rounded-lg overflow-hidden';
        
        if (file.type.startsWith('image/')) {
            const reader = new FileReader();
            reader.onload = (event) => {
                div.innerHTML = `
                    <img src="${event.target.result}" alt="Preview" class="w-full h-40 object-cover">
                    <div class="absolute top-1 right-1 bg-red-500 text-white rounded-full w-6 h-6 flex items-center justify-center cursor-pointer" onclick="this.parentElement.remove()">×</div>
                `;
                preview.appendChild(div);
            };
            reader.readAsDataURL(file);
        } else {
            div.innerHTML = `
                <div class="w-full h-40 flex items-center justify-center bg-gray-200">
                    <div class="text-center">
                        <i class="fas fa-video text-2xl text-gray-400"></i>
                        <p class="text-xs text-gray-600 mt-1">${file.name}</p>
                    </div>
                </div>
                <div class="absolute top-1 right-1 bg-red-500 text-white rounded-full w-6 h-6 flex items-center justify-center cursor-pointer" onclick="this.parentElement.remove()">×</div>
            `;
            preview.appendChild(div);
        }
    });
});
</script>
@endsection
