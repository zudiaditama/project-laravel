@extends('layouts.app')

@section('content')
<div class="py-12">
    <div class="max-w-6xl mx-auto sm:px-6 lg:px-8">
        <div class="flex justify-between items-center mb-6">
            <h1 class="text-2xl font-bold">Daftar Pengaduan</h1>
            <a href="{{ route('admin.complaints.export-pdf') }}" class="px-3 py-2 bg-gray-800 text-white rounded">Export PDF</a>
        </div>

        <div class="bg-white rounded-lg shadow p-6">
            <form method="GET" class="mb-4 flex gap-3">
                <select name="status" class="px-3 py-2 border rounded">
                    <option value="">Semua Status</option>
                    <option value="pending">Pending</option>
                    <option value="processing">Sedang Diproses</option>
                    <option value="resolved">Selesai</option>
                    <option value="rejected">Ditolak</option>
                </select>
                <select name="category_id" class="px-3 py-2 border rounded">
                    <option value="">Semua Kategori</option>
                    @foreach($categories as $cat)
                        <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                    @endforeach
                </select>
                <input type="text" name="search" placeholder="Cari judul..." class="px-3 py-2 border rounded flex-1">
                <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded">Filter</button>
            </form>

            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">#</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Judul</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Pelapor</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Kategori</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Dibuat</th>
                            <th class="px-6 py-3"></th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @forelse($complaints as $complaint)
                        <tr>
                            <td class="px-6 py-4 whitespace-nowrap">#{{ $complaint->id }}</td>
                            <td class="px-6 py-4 whitespace-nowrap">{{ Str::limit($complaint->title, 60) }}</td>
                            <td class="px-6 py-4 whitespace-nowrap">{{ $complaint->user->name ?? '-' }}</td>
                            <td class="px-6 py-4 whitespace-nowrap">{{ $complaint->category->name ?? '-' }}</td>
                            <td class="px-6 py-4 whitespace-nowrap">{{ $complaint->getStatusLabelAttribute() }}</td>
                            <td class="px-6 py-4 whitespace-nowrap">{{ $complaint->created_at->format('d M Y') }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-right">
                                <a href="{{ route('admin.complaints.show', $complaint) }}" class="px-3 py-1 bg-blue-600 text-white rounded">Lihat</a>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="7" class="px-6 py-4 text-center text-gray-500">Tidak ada pengaduan</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-4">
                {{ $complaints->withQueryString()->links() }}
            </div>
        </div>
    </div>
</div>
@endsection
