@extends('layouts.app')

@section('title', 'Dashboard - Masyarakat')

@section('content')
<div class="mb-8">
    <h1 class="text-3xl font-bold text-gray-900">
        <i class="fas fa-home text-blue-600 mr-2"></i>Selamat Datang, {{ auth()->user()->name }}!
    </h1>
    <p class="text-gray-600 mt-2">Kelola laporan pengaduan Anda dari sini</p>
</div>

<!-- Statistics -->
<div class="grid grid-cols-1 md:grid-cols-5 gap-6 mb-8">
    <div class="bg-white rounded-lg shadow p-6 border-l-4 border-blue-500">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-gray-600 text-sm">Total Laporan</p>
                <p class="text-3xl font-bold text-gray-900">{{ $stats['total_complaints'] }}</p>
            </div>
            <i class="fas fa-inbox text-4xl text-blue-100"></i>
        </div>
    </div>

    <div class="bg-white rounded-lg shadow p-6 border-l-4 border-yellow-500">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-gray-600 text-sm">Menunggu</p>
                <p class="text-3xl font-bold text-gray-900">{{ $stats['pending_complaints'] }}</p>
            </div>
            <i class="fas fa-hourglass-start text-4xl text-yellow-100"></i>
        </div>
    </div>

    <div class="bg-white rounded-lg shadow p-6 border-l-4 border-blue-600">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-gray-600 text-sm">Diproses</p>
                <p class="text-3xl font-bold text-gray-900">{{ $stats['processing_complaints'] }}</p>
            </div>
            <i class="fas fa-spinner text-4xl text-blue-100"></i>
        </div>
    </div>

    <div class="bg-white rounded-lg shadow p-6 border-l-4 border-green-500">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-gray-600 text-sm">Selesai</p>
                <p class="text-3xl font-bold text-gray-900">{{ $stats['resolved_complaints'] }}</p>
            </div>
            <i class="fas fa-check-circle text-4xl text-green-100"></i>
        </div>
    </div>

    <div class="bg-white rounded-lg shadow p-6 border-l-4 border-red-500">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-gray-600 text-sm">Ditolak</p>
                <p class="text-3xl font-bold text-gray-900">{{ $stats['rejected_complaints'] }}</p>
            </div>
            <i class="fas fa-times-circle text-4xl text-red-100"></i>
        </div>
    </div>
</div>

<!-- Quick Actions -->
<div class="bg-blue-50 border border-blue-200 rounded-lg p-6 mb-8">
    <h2 class="text-lg font-semibold text-gray-900 mb-4">Aksi Cepat</h2>
    <div class="flex flex-col sm:flex-row gap-4">
        <a href="{{ route('citizen.complaints.create') }}" class="flex items-center justify-center px-6 py-3 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition font-semibold">
            <i class="fas fa-plus mr-2"></i>Buat Laporan Baru
        </a>
        <a href="{{ route('citizen.complaints.index') }}" class="flex items-center justify-center px-6 py-3 bg-white text-blue-600 border border-blue-600 rounded-lg hover:bg-blue-50 transition font-semibold">
            <i class="fas fa-list mr-2"></i>Lihat Semua Laporan
        </a>
        <a href="{{ route('citizen.profile.show') }}" class="flex items-center justify-center px-6 py-3 bg-white text-blue-600 border border-blue-600 rounded-lg hover:bg-blue-50 transition font-semibold">
            <i class="fas fa-user mr-2"></i>Profil Saya
        </a>
    </div>
</div>

<!-- Recent Complaints -->
<div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
    <div class="lg:col-span-2">
        <div class="bg-white rounded-lg shadow">
            <div class="p-6 border-b border-gray-200">
                <h2 class="text-lg font-semibold text-gray-900">
                    <i class="fas fa-clock mr-2 text-blue-600"></i>Laporan Terbaru
                </h2>
            </div>
            <div class="divide-y divide-gray-200">
                @forelse($recentComplaints as $complaint)
                    <a href="{{ route('citizen.complaints.show', $complaint) }}" class="p-6 hover:bg-gray-50 transition block">
                        <div class="flex justify-between items-start">
                            <div class="flex-1">
                                <h3 class="font-semibold text-gray-900">{{ $complaint->title }}</h3>
                                <p class="text-sm text-gray-600 mt-1">
                                    <span class="inline-block px-2 py-1 bg-gray-100 rounded mr-2">{{ $complaint->category->name }}</span>
                                    <span class="text-gray-500">{{ $complaint->created_at->setTimezone(config('app.timezone'))->format('d M Y H:i') }}</span>
                                </p>
                            </div>
                            <span class="px-3 py-1 rounded-full text-xs font-semibold {{ 
                                $complaint->status === 'pending' ? 'bg-yellow-100 text-yellow-800' :
                                ($complaint->status === 'processing' ? 'bg-blue-100 text-blue-800' :
                                ($complaint->status === 'resolved' ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800'))
                            }}">
                                {{ $complaint->status_label }}
                            </span>
                        </div>
                        <p class="text-sm text-gray-600 mt-2 line-clamp-2">{{ $complaint->description }}</p>
                        @if($complaint->comments->count() > 0)
                            <p class="text-xs text-blue-600 mt-2">
                                <i class="fas fa-comments mr-1"></i>{{ $complaint->comments->count() }} komentar
                            </p>
                        @endif
                    </a>
                @empty
                    <div class="p-6 text-center text-gray-500">
                        <i class="fas fa-inbox text-3xl mb-2 text-gray-300"></i>
                        <p>Belum ada laporan. <a href="{{ route('citizen.complaints.create') }}" class="text-blue-600 font-semibold">Buat sekarang</a></p>
                    </div>
                @endforelse
            </div>
        </div>
    </div>

    <!-- Notifications -->
    <div class="bg-white rounded-lg shadow">
        <div class="p-6 border-b border-gray-200">
            <h2 class="text-lg font-semibold text-gray-900">
                <i class="fas fa-bell mr-2 text-blue-600"></i>Notifikasi Terbaru
            </h2>
        </div>
        <div class="divide-y divide-gray-200 max-h-96 overflow-y-auto">
            @forelse($recentNotifications as $notif)
                <div class="p-4 hover:bg-gray-50 transition {{ !$notif->is_read ? 'bg-blue-50' : '' }}">
                    <p class="font-semibold text-sm text-gray-900">{{ $notif->title }}</p>
                    <p class="text-xs text-gray-600 mt-1">{{ $notif->message }}</p>
                    <p class="text-xs text-gray-400 mt-1">{{ $notif->created_at->diffForHumans() }}</p>
                </div>
            @empty
                <div class="p-6 text-center text-gray-500">
                    <i class="fas fa-bell-slash text-3xl mb-2 text-gray-300"></i>
                    <p>Tidak ada notifikasi</p>
                </div>
            @endforelse
        </div>
        @if(auth()->user()->notifications()->count() > 0)
            <div class="p-4 border-t border-gray-200">
                <a href="{{ route('citizen.notifications') }}" class="text-blue-600 font-semibold text-sm hover:underline">
                    Lihat Semua Notifikasi →
                </a>
            </div>
        @endif
    </div>
</div>
@endsection
