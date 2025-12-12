@extends('layouts.app')

@section('content')
<div class="py-12">
    <div class="max-w-6xl mx-auto sm:px-6 lg:px-8">
        <!-- Header -->
        <div class="mb-6 flex justify-between items-center">
            <h1 class="text-3xl font-bold">Pengaduan Saya</h1>
            <a href="{{ route('citizen.complaints.create') }}" class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">
                <i class="fas fa-plus mr-2"></i> Buat Pengaduan Baru
            </a>
        </div>

        <!-- Filter & Search -->
        <div class="bg-white rounded-lg shadow p-4 mb-6">
            <form action="{{ route('citizen.complaints.index') }}" method="GET" class="flex gap-4 flex-wrap">
                <div class="flex-1 min-w-xs">
                    <input type="text" name="search" value="{{ request('search') }}" 
                        placeholder="Cari berdasarkan judul..." class="w-full px-4 py-2 border rounded-lg">
                </div>
                <select name="status" class="px-4 py-2 border rounded-lg">
                    <option value="">Semua Status</option>
                    <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Pending</option>
                    <option value="processing" {{ request('status') == 'processing' ? 'selected' : '' }}>Sedang Diproses</option>
                    <option value="resolved" {{ request('status') == 'resolved' ? 'selected' : '' }}>Selesai</option>
                    <option value="rejected" {{ request('status') == 'rejected' ? 'selected' : '' }}>Ditolak</option>
                </select>
                <select name="category" class="px-4 py-2 border rounded-lg">
                    <option value="">Semua Kategori</option>
                    @foreach($categories as $cat)
                        <option value="{{ $cat->id }}" {{ request('category') == $cat->id ? 'selected' : '' }}>
                            {{ $cat->name }}
                        </option>
                    @endforeach
                </select>
                <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">
                    <i class="fas fa-search mr-2"></i> Cari
                </button>
                <a href="{{ route('citizen.complaints.index') }}" class="px-4 py-2 bg-gray-300 rounded-lg hover:bg-gray-400">
                    Reset
                </a>
            </form>
        </div>

        <!-- Complaints List -->
        @if($complaints->count())
            <div class="space-y-4">
                @foreach($complaints as $complaint)
                    <div class="bg-white rounded-lg shadow hover:shadow-lg transition">
                        <div class="p-6">
                            <div class="flex justify-between items-start mb-3">
                                <div class="flex-1">
                                    <h2 class="text-xl font-bold text-gray-900">
                                        <a href="{{ route('citizen.complaints.show', $complaint) }}" class="hover:text-blue-600">
                                            {{ $complaint->title }}
                                        </a>
                                    </h2>
                                    <p class="text-gray-600 text-sm mt-1">{{ Str::limit($complaint->description, 100) }}</p>
                                </div>
                                <span class="px-3 py-1 rounded-full text-white text-sm font-semibold {{ $complaint->getStatusColorAttribute() }}">
                                    {{ $complaint->getStatusLabelAttribute() }}
                                </span>
                            </div>

                            <div class="flex gap-4 text-sm text-gray-600 mb-3">
                                <span>
                                    <i class="fas fa-tag mr-1"></i>
                                    <span class="bg-gray-100 px-2 py-1 rounded">{{ $complaint->category->name }}</span>
                                </span>
                                <span>
                                    <i class="fas fa-calendar mr-1"></i>
                                    {{ $complaint->created_at->format('d M Y') }}
                                </span>
                                <span>
                                    <i class="fas fa-comments mr-1"></i>
                                    {{ $complaint->comments()->count() }} Balasan
                                </span>
                            </div>

                            <div class="flex gap-2">
                                <a href="{{ route('citizen.complaints.show', $complaint) }}" class="px-3 py-1 bg-blue-100 text-blue-700 rounded hover:bg-blue-200">
                                    <i class="fas fa-eye mr-1"></i> Lihat Detail
                                </a>
                                @if($complaint->canBeEdited())
                                    <a href="{{ route('citizen.complaints.edit', $complaint) }}" class="px-3 py-1 bg-yellow-100 text-yellow-700 rounded hover:bg-yellow-200">
                                        <i class="fas fa-edit mr-1"></i> Edit
                                    </a>
                                @endif
                                @if($complaint->canBeCancelled())
                                    <form action="{{ route('citizen.complaints.cancel', $complaint) }}" method="POST" class="inline">
                                        @csrf
                                        <button type="submit" class="px-3 py-1 bg-red-600 text-white text-sm rounded hover:bg-red-700" onclick="return confirm('Yakin?')">
                                            <i class="fas fa-ban"></i> Batalkan
                                        </button>
                                    </form>
                                @endif
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            <!-- Pagination -->
            <div class="mt-6">
                {{ $complaints->links() }}
            </div>
        @else
            <div class="bg-gray-50 rounded-lg text-center py-12">
                <i class="fas fa-inbox text-4xl text-gray-300 mb-4"></i>
                <p class="text-gray-600 mb-4">Anda belum memiliki pengaduan</p>
                <a href="{{ route('citizen.complaints.create') }}" class="px-6 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">
                    <i class="fas fa-plus mr-2"></i> Buat Pengaduan Pertama
                </a>
            </div>
        @endif
    </div>
</div>
@endsection
