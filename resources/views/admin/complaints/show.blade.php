@extends('layouts.app')

@section('content')
<div class="py-12">
    <div class="max-w-6xl mx-auto sm:px-6 lg:px-8">
        <!-- Header -->
        <div class="flex justify-between items-center mb-6">
            <h1 class="text-3xl font-bold">Detail Pengaduan</h1>
            <a href="{{ route('admin.complaints.index') }}" class="text-blue-600 hover:text-blue-800">
                <i class="fas fa-arrow-left mr-2"></i> Kembali
            </a>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            <!-- Main Content -->
            <div class="lg:col-span-2 space-y-6">
                <!-- Complaint Detail Card -->
                <div class="bg-white rounded-lg shadow p-6">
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
                                <p class="text-gray-600">Nomor Pengaduan</p>
                                <p class="font-semibold">#{{ str_pad($complaint->id, 6, '0', STR_PAD_LEFT) }}</p>
                            </div>
                            <div>
                                <p class="text-gray-600">Dibuat Oleh</p>
                                <p class="font-semibold">{{ $complaint->user->name }}</p>
                            </div>
                            <div>
                                <p class="text-gray-600">Alamat</p>
                                <p class="font-semibold">{{ $complaint->address ?? 'N/A' }}</p>
                            </div>
                            <div>
                                <p class="text-gray-600">Nomor HP</p>
                                <p class="font-semibold">
                                    @if($complaint->phone)
                                        <a href="tel:{{ $complaint->phone }}" class="text-blue-600 hover:underline">{{ $complaint->phone }}</a>
                                    @else
                                        N/A
                                    @endif
                                </p>
                            </div>
                            <div>
                                <p class="text-gray-600">Dibuat Pada</p>
                                <p class="font-semibold">{{ $complaint->created_at->setTimezone(config('app.timezone'))->format('d M Y H:i') }}</p>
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
                            @if($complaint->assigned_to)
                            <div>
                                <p class="text-gray-600">Ditugaskan Ke</p>
                                <p class="font-semibold">{{ $complaint->assignedAdmin->name ?? 'N/A' }}</p>
                            </div>
                            @endif
                        </div>
                    </div>

                    <div class="border-t pt-4">
                        <h3 class="font-bold mb-2">Deskripsi</h3>
                        <p class="text-gray-700 whitespace-pre-wrap">{{ $complaint->description }}</p>
                    </div>
                </div>

                <!-- Media -->
                @if($complaint->media()->count())
                <div class="bg-white rounded-lg shadow p-6">
                    <h3 class="font-bold mb-4">Lampiran ({{ $complaint->media()->count() }})</h3>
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
                <div class="bg-blue-50 border border-blue-200 rounded-lg p-6">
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

                <!-- Comments Section -->
                <div class="bg-white rounded-lg shadow p-6">
                    <h3 class="text-lg font-bold mb-4">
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
                        <form action="{{ route('admin.complaints.add-response', $complaint) }}" method="POST">
                            @csrf
                            <textarea name="content" rows="3" placeholder="Tulis tanggapan admin..." required
                                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"></textarea>
                            @error('content')
                                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                            <button type="submit" class="mt-2 px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">
                                <i class="fas fa-paper-plane mr-2"></i> Kirim Tanggapan
                            </button>
                        </form>
                    </div>
                </div>
            </div>

            <!-- Sidebar - Actions -->
            <div class="space-y-6">
                <!-- Status Update -->
                <div class="bg-white rounded-lg shadow p-6">
                    <h3 class="font-bold mb-4">Ubah Status</h3>
                    <form action="{{ route('admin.complaints.update-status', $complaint) }}" method="POST" class="space-y-3">
                        @csrf
                        @method('PATCH')
                        <select name="status" required class="w-full px-4 py-2 border border-gray-300 rounded-lg">
                            <option value="">-- Pilih Status --</option>
                            <option value="pending" {{ $complaint->status === 'pending' ? 'selected' : '' }}>Pending</option>
                            <option value="processing" {{ $complaint->status === 'processing' ? 'selected' : '' }}>Sedang Diproses</option>
                            <option value="resolved" {{ $complaint->status === 'resolved' ? 'selected' : '' }}>Selesai</option>
                            <option value="rejected" {{ $complaint->status === 'rejected' ? 'selected' : '' }}>Ditolak</option>
                        </select>
                        <textarea name="admin_response" rows="4" placeholder="Tanggapan (opsional)" maxlength="1000"
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg"></textarea>
                        <button type="submit" class="w-full px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">
                            <i class="fas fa-save mr-2"></i> Perbarui Status
                        </button>
                    </form>
                </div>

                <!-- Assign to Admin -->
                <div class="bg-white rounded-lg shadow p-6">
                    <h3 class="font-bold mb-4">Tugaskan ke Admin</h3>
                    <form action="{{ route('admin.complaints.assign', $complaint) }}" method="POST" class="space-y-3">
                        @csrf
                        @method('PATCH')
                        <select name="assigned_to" class="w-full px-4 py-2 border border-gray-300 rounded-lg">
                            <option value="">-- Pilih Admin --</option>
                            @foreach($admins as $admin)
                                <option value="{{ $admin->id }}" {{ $complaint->assigned_to === $admin->id ? 'selected' : '' }}>
                                    {{ $admin->name }}
                                </option>
                            @endforeach
                        </select>
                        <button type="submit" class="w-full px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700">
                            <i class="fas fa-check mr-2"></i> Tugaskan
                        </button>
                    </form>
                </div>

                <!-- Actions -->
                <div class="bg-white rounded-lg shadow p-6">
                    <h3 class="font-bold mb-4">Aksi</h3>
                    <div class="space-y-2">
                        @if(!$complaint->is_archived)
                            <form action="{{ route('admin.complaints.archive', $complaint) }}" method="POST">
                                @csrf
                                @method('PATCH')
                                <button type="submit" class="w-full px-4 py-2 bg-yellow-600 text-white rounded-lg hover:bg-yellow-700">
                                    <i class="fas fa-archive mr-2"></i> Arsipkan
                                </button>
                            </form>
                        @else
                            <form action="{{ route('admin.complaints.restore', $complaint) }}" method="POST">
                                @csrf
                                @method('PATCH')
                                <button type="submit" class="w-full px-4 py-2 bg-gray-600 text-white rounded-lg hover:bg-gray-700">
                                    <i class="fas fa-redo mr-2"></i> Pulihkan
                                </button>
                            </form>
                        @endif
                    </div>
                </div>

                <!-- History -->
                @if($complaint->history()->count())
                <div class="bg-white rounded-lg shadow p-6">
                    <h3 class="font-bold mb-4">Riwayat Perubahan</h3>
                    <div class="space-y-3 text-sm max-h-64 overflow-y-auto">
                        @foreach($complaint->history()->latest()->limit(10)->get() as $hist)
                            <div class="border-l-2 border-gray-300 pl-3">
                                <p class="font-semibold">{{ $hist->getActionLabelAttribute() }}</p>
                                <p class="text-gray-600">{{ $hist->description }}</p>
                                <p class="text-gray-500 text-xs">{{ $hist->created_at->setTimezone(config('app.timezone'))->format('d M Y H:i') }}</p>
                            </div>
                        @endforeach
                    </div>
                </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
