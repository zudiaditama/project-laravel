@extends('layouts.app')

@section('content')
<div class="py-12">
    <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
        <!-- Header -->
        <div class="flex justify-between items-center mb-6">
            <h1 class="text-3xl font-bold">Detail Pengaduan</h1>
            <a href="{{ route('citizen.complaints.index') }}" class="text-blue-600 hover:text-blue-800">
                <i class="fas fa-arrow-left mr-2"></i> Kembali
            </a>
        </div>

        <!-- Complaint Detail -->
        <div class="bg-white rounded-lg shadow p-6 mb-6">
            <div class="flex justify-between items-start mb-4">
                <div>
                    <h2 class="text-2xl font-bold">{{ $complaint->title }}</h2>
                    <p class="text-gray-600 mt-2">
                        <span class="font-semibold">Kategori:</span> {{ $complaint->category->name }}
                    </p>
                </div>
                <span class="px-4 py-2 rounded-full text-white text-sm font-semibold {{ $complaint->getStatusColorAttribute() }}">
                    {{ $complaint->getStatusLabelAttribute() }}
                </span>
            </div>

            <div class="border-t pt-4 mb-4">
                <div class="grid grid-cols-2 gap-4 text-sm">
                    <div>
                        <p class="text-gray-600">Dibuat Pada</p>
                        <p class="font-semibold">{{ $complaint->created_at->setTimezone(config('app.timezone'))->format('d M Y H:i') }}</p>
                    </div>
                    <div>
                        <p class="text-gray-600">Nomor Pengaduan</p>
                        <p class="font-semibold">#{{ str_pad($complaint->id, 6, '0', STR_PAD_LEFT) }}</p>
                    </div>
                    @if($complaint->processed_at)
                    <div>
                        <p class="text-gray-600">Mulai Diproses</p>
                        <p class="font-semibold">{{ $complaint->processed_at->setTimezone(config('app.timezone'))->format('d M Y H:i') }}</p>
                    </div>
                    @endif
                    @if($complaint->resolved_at)
                    <div>
                        <p class="text-gray-600">Selesai Pada</p>
                        <p class="font-semibold">{{ $complaint->resolved_at->setTimezone(config('app.timezone'))->format('d M Y H:i') }}</p>
                    </div>
                    @endif
                </div>
            </div>

            <div class="border-t pt-4">
                <h3 class="font-bold mb-2">Deskripsi</h3>
                <p class="text-gray-700 whitespace-pre-wrap">{{ $complaint->description }}</p>
            </div>

            <!-- Media -->
            @if($complaint->media()->count())
            <div class="border-t pt-4 mt-4">
                <h3 class="font-bold mb-3">Lampiran ({{ $complaint->media()->count() }})</h3>
                <div class="grid grid-cols-2 sm:grid-cols-3 gap-4">
                    @foreach($complaint->media as $media)
                        <div class="relative group">
                            @if($media->isImage())
                                <img src="{{ $media->getUrlAttribute() }}" alt="Complaint media" class="w-full h-40 object-cover rounded-lg">
                            @else
                                <div class="w-full h-40 bg-gray-200 rounded-lg flex items-center justify-center">
                                    <i class="fas fa-video text-3xl text-gray-400"></i>
                                </div>
                            @endif
                            <a href="{{ $media->getUrlAttribute() }}" target="_blank" class="absolute inset-0 bg-black bg-opacity-0 group-hover:bg-opacity-50 rounded-lg flex items-center justify-center opacity-0 group-hover:opacity-100 transition">
                                <i class="fas fa-download text-white text-2xl"></i>
                            </a>
                        </div>
                    @endforeach
                </div>
            </div>
            @endif

            <!-- Admin Response -->
                    @if($complaint->admin_response)
            <div class="border-t pt-4 mt-4 bg-blue-50 p-4 rounded-lg">
                <h3 class="font-bold mb-2 text-blue-900">Tanggapan Admin</h3>
                <p class="text-gray-700 whitespace-pre-wrap">{{ $complaint->admin_response }}</p>
                @if($complaint->processed_at)
                    <p class="text-sm text-gray-600 mt-2">
                        <i class="fas fa-info-circle mr-1"></i>
                        Diproses pada: {{ $complaint->processed_at->setTimezone(config('app.timezone'))->format('d M Y H:i') }}
                    </p>
                @endif
            </div>
            @endif

            <!-- Edit/Cancel Buttons -->
            @if($complaint->canBeEdited() || $complaint->canBeCancelled())
            <div class="border-t pt-4 mt-4 flex gap-2">
                @if($complaint->canBeEdited())
                    <a href="{{ route('citizen.complaints.edit', $complaint) }}" class="px-4 py-2 bg-yellow-600 text-white rounded-lg hover:bg-yellow-700">
                        <i class="fas fa-edit mr-2"></i> Edit
                    </a>
                @endif
                @if($complaint->canBeCancelled())
                    <form action="{{ route('citizen.complaints.cancel', $complaint) }}" method="POST" class="inline">
                        @csrf
                        <button type="submit" class="px-4 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700" onclick="return confirm('Yakin ingin membatalkan pengaduan ini?')">
                            <i class="fas fa-ban mr-2"></i> Batalkan
                        </button>
                    </form>
                @endif
            </div>
            @endif
        </div>

        <!-- Comments Section -->
        <div class="bg-white rounded-lg shadow p-6">
            <h3 class="text-xl font-bold mb-4">
                <i class="fas fa-comments mr-2"></i> Komunikasi ({{ $complaint->comments()->count() }})
            </h3>

            <div class="space-y-4 mb-6 max-h-96 overflow-y-auto">
                @forelse($complaint->comments as $comment)
                    <div class="border rounded-lg p-4 {{ $comment->user_type === 'admin' ? 'bg-blue-50' : 'bg-gray-50' }}">
                        <div class="flex justify-between items-start mb-2">
                            <div>
                                <p class="font-semibold">
                                    {{ $comment->user->name }}
                                    @if($comment->user_type === 'admin')
                                        <span class="text-xs bg-blue-200 text-blue-800 px-2 py-1 rounded-full">Admin</span>
                                    @else
                                        <span class="text-xs bg-gray-200 text-gray-800 px-2 py-1 rounded-full">Masyarakat</span>
                                    @endif
                                </p>
                                <p class="text-sm text-gray-600">{{ $comment->created_at->setTimezone(config('app.timezone'))->format('d M Y H:i') }}</p>
                            </div>
                        </div>
                        <p class="text-gray-700 whitespace-pre-wrap">{{ $comment->content }}</p>
                    </div>
                @empty
                    <p class="text-gray-600 text-center py-4">Belum ada komunikasi</p>
                @endforelse
            </div>

            <!-- Add Comment Form -->
            <div class="border-t pt-4">
                <form action="{{ route('citizen.complaints.add-comment', $complaint) }}" method="POST">
                    @csrf
                    <textarea name="content" rows="3" placeholder="Tulis balasan Anda..." required
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"></textarea>
                    @error('content')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                    <button type="submit" class="mt-2 px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">
                        <i class="fas fa-paper-plane mr-2"></i> Kirim Balasan
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
