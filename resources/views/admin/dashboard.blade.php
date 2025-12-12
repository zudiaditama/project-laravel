@extends('layouts.app')

@section('title', 'Dashboard Admin')

@section('content')
<div class="mb-8">
    <h1 class="text-3xl font-bold text-gray-900">
        <i class="fas fa-chart-line text-blue-600 mr-2"></i>Dashboard Admin
    </h1>
    <p class="text-gray-600 mt-2">Ringkasan statistik sistem pengaduan</p>
</div>

<!-- Statistics Grid -->
<div class="grid grid-cols-1 md:grid-cols-7 gap-6 mb-8">
    <div class="bg-white rounded-lg shadow p-6 border-l-4 border-purple-500">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-gray-600 text-sm">Total Pengaduan</p>
                <p class="text-3xl font-bold text-gray-900">{{ $stats['total_complaints'] }}</p>
            </div>
            <i class="fas fa-inbox text-4xl text-purple-100"></i>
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

    <div class="bg-white rounded-lg shadow p-6 border-l-4 border-green-600">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-gray-600 text-sm">Masyarakat</p>
                <p class="text-3xl font-bold text-gray-900">{{ $stats['total_citizens'] }}</p>
            </div>
            <i class="fas fa-users text-4xl text-green-100"></i>
        </div>
    </div>

    <div class="bg-white rounded-lg shadow p-6 border-l-4 border-indigo-500">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-gray-600 text-sm">Admin</p>
                <p class="text-3xl font-bold text-gray-900">{{ $stats['total_admins'] }}</p>
            </div>
            <i class="fas fa-shield-alt text-4xl text-indigo-100"></i>
        </div>
    </div>
</div>

<!-- Quick Actions -->
<div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
    <a href="{{ route('admin.complaints.index') }}" class="bg-gradient-to-br from-blue-500 to-blue-600 text-white rounded-lg p-6 hover:shadow-lg transition">
        <i class="fas fa-inbox text-3xl mb-3"></i>
        <h3 class="font-semibold text-lg">Kelola Pengaduan</h3>
        <p class="text-blue-100 text-sm mt-1">Lihat dan proses semua pengaduan</p>
    </a>

    <a href="{{ route('admin.users.index') }}" class="bg-gradient-to-br from-green-500 to-green-600 text-white rounded-lg p-6 hover:shadow-lg transition">
        <i class="fas fa-users text-3xl mb-3"></i>
        <h3 class="font-semibold text-lg">Manajemen Pengguna</h3>
        <p class="text-green-100 text-sm mt-1">Kelola data masyarakat dan admin</p>
    </a>

    <a href="{{ route('admin.categories.index') }}" class="bg-gradient-to-br from-purple-500 to-purple-600 text-white rounded-lg p-6 hover:shadow-lg transition">
        <i class="fas fa-folder text-3xl mb-3"></i>
        <h3 class="font-semibold text-lg">Manajemen Kategori</h3>
        <p class="text-purple-100 text-sm mt-1">Atur kategori pengaduan</p>
    </a>
</div>

<!-- Content Grid -->
<div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
    <!-- Complaints by Category -->
    <div class="lg:col-span-2 bg-white rounded-lg shadow">
        <div class="p-6 border-b border-gray-200">
            <h2 class="text-lg font-semibold text-gray-900">
                <i class="fas fa-chart-bar mr-2 text-blue-600"></i>Pengaduan per Kategori
            </h2>
        </div>
        <div class="p-6">
            @forelse($complaintsByCategory as $category)
                <div class="mb-6">
                    <div class="flex justify-between items-center mb-2">
                        <span class="font-semibold text-gray-900">{{ $category->name }}</span>
                        <span class="bg-blue-100 text-blue-800 px-3 py-1 rounded-full text-sm font-semibold">{{ $category->complaints_count }}</span>
                    </div>
                    <div class="w-full bg-gray-200 rounded-full h-2">
                        <div class="bg-blue-600 h-2 rounded-full" style="width: {{ ($category->complaints_count / ($complaintsByCategory->sum('complaints_count') ?: 1)) * 100 }}%"></div>
                    </div>
                </div>
            @empty
                <p class="text-center text-gray-500">Belum ada pengaduan</p>
            @endforelse
        </div>
    </div>

    <!-- Export Actions -->
    <div class="bg-white rounded-lg shadow">
        <div class="p-6 border-b border-gray-200">
            <h2 class="text-lg font-semibold text-gray-900">
                <i class="fas fa-download mr-2 text-blue-600"></i>Export Data
            </h2>
        </div>
        <div class="p-6 space-y-3">
            <a href="{{ route('admin.complaints.export-pdf') }}" class="flex items-center justify-center w-full px-4 py-2 bg-red-50 text-red-600 rounded-lg hover:bg-red-100 transition font-semibold border border-red-200">
                <i class="fas fa-file-pdf mr-2"></i>Export PDF
            </a>
            <a href="{{ route('admin.complaints.export-excel') }}" class="flex items-center justify-center w-full px-4 py-2 bg-green-50 text-green-600 rounded-lg hover:bg-green-100 transition font-semibold border border-green-200">
                <i class="fas fa-file-excel mr-2"></i>Export Excel
            </a>
            <a href="{{ route('admin.complaints.index') }}" class="flex items-center justify-center w-full px-4 py-2 bg-blue-50 text-blue-600 rounded-lg hover:bg-blue-100 transition font-semibold border border-blue-200">
                <i class="fas fa-filter mr-2"></i>Filter & Search
            </a>
        </div>
    </div>
</div>

<!-- Recent Complaints -->
<div class="mt-8 bg-white rounded-lg shadow">
    <div class="p-6 border-b border-gray-200">
        <h2 class="text-lg font-semibold text-gray-900">
            <i class="fas fa-clock mr-2 text-blue-600"></i>Pengaduan Terbaru
        </h2>
    </div>
    <div class="overflow-x-auto">
        <table class="w-full">
            <thead class="bg-gray-50 border-b border-gray-200">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-semibold text-gray-700 uppercase">No</th>
                    <th class="px-6 py-3 text-left text-xs font-semibold text-gray-700 uppercase">Judul</th>
                    <th class="px-6 py-3 text-left text-xs font-semibold text-gray-700 uppercase">Pelapor</th>
                    <th class="px-6 py-3 text-left text-xs font-semibold text-gray-700 uppercase">Kategori</th>
                    <th class="px-6 py-3 text-left text-xs font-semibold text-gray-700 uppercase">Status</th>
                    <th class="px-6 py-3 text-left text-xs font-semibold text-gray-700 uppercase">Tanggal</th>
                    <th class="px-6 py-3 text-left text-xs font-semibold text-gray-700 uppercase">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
                @forelse($recentComplaints as $key => $complaint)
                    <tr class="hover:bg-gray-50 transition">
                        <td class="px-6 py-4 text-sm text-gray-600">{{ $key + 1 }}</td>
                        <td class="px-6 py-4 text-sm font-semibold text-gray-900">{{ Str::limit($complaint->title, 30) }}</td>
                        <td class="px-6 py-4 text-sm text-gray-600">{{ $complaint->user->name }}</td>
                        <td class="px-6 py-4 text-sm">
                            <span class="px-2 py-1 bg-gray-100 text-gray-700 rounded text-xs">{{ $complaint->category->name }}</span>
                        </td>
                        <td class="px-6 py-4 text-sm">
                            <span class="px-3 py-1 rounded-full text-xs font-semibold {{ 
                                $complaint->status === 'pending' ? 'bg-yellow-100 text-yellow-800' :
                                ($complaint->status === 'processing' ? 'bg-blue-100 text-blue-800' :
                                ($complaint->status === 'resolved' ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800'))
                            }}">
                                {{ $complaint->status_label }}
                            </span>
                        </td>
                        <td class="px-6 py-4 text-sm text-gray-600">{{ $complaint->created_at->format('d M Y') }}</td>
                        <td class="px-6 py-4 text-sm">
                            <a href="{{ route('admin.complaints.show', $complaint) }}" class="text-blue-600 hover:text-blue-900 font-semibold">
                                Lihat →
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="px-6 py-8 text-center text-gray-500">
                            <i class="fas fa-inbox text-3xl mb-2 text-gray-300"></i>
                            <p>Belum ada pengaduan</p>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
