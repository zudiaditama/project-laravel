@extends('layouts.app')

@section('content')
<div class="py-12">
    <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
        <div class="flex justify-between items-center mb-6">
            <h1 class="text-2xl font-bold">Detail Pengguna</h1>
            <div class="flex gap-2">
                <a href="{{ route('admin.users.edit', $user) }}" class="px-3 py-2 bg-yellow-600 text-white rounded">Edit</a>
                <form action="{{ route('admin.users.destroy', $user) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus pengguna ini?')">
                    @csrf
                    @method('DELETE')
                    <button class="px-3 py-2 bg-red-600 text-white rounded">Hapus</button>
                </form>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow p-6 space-y-4">
            <div class="flex items-center gap-6">
                <div class="w-24 h-24 bg-gray-100 rounded-full overflow-hidden">
                    @if($user->photo)
                        <img src="{{ asset('storage/' . $user->photo) }}" alt="Photo" class="w-full h-full object-cover">
                    @else
                        <div class="w-full h-full flex items-center justify-center text-gray-400">No Photo</div>
                    @endif
                </div>
                <div>
                    <h2 class="text-xl font-semibold">{{ $user->name }}</h2>
                    <p class="text-sm text-gray-600">{{ $user->email }}</p>
                    <p class="text-sm text-gray-600">{{ $user->phone ?? '-' }}</p>
                    <p class="text-sm text-gray-600">Role: {{ $user->role ?? 'citizen' }}</p>
                    <p class="text-sm text-gray-600">Status: {{ ucfirst($user->status) }}</p>
                </div>
            </div>

            <div>
                <h3 class="font-bold mb-2">Alamat</h3>
                <p class="text-gray-700">{{ $user->address ?? '-' }}</p>
            </div>

            <div>
                <h3 class="font-bold mb-2">Bio</h3>
                <p class="text-gray-700 whitespace-pre-wrap">{{ $user->bio ?? '-' }}</p>
            </div>

            <div>
                <h3 class="font-bold mb-2">Pengaduan Terbaru</h3>
                @if($user->complaints->count())
                    <ul class="space-y-2">
                        @foreach($user->complaints as $complaint)
                            <li class="border rounded p-3 flex justify-between items-center">
                                <div>
                                    <a href="{{ route('admin.complaints.show', $complaint) }}" class="font-semibold text-blue-600">#{{ $complaint->id }} - {{ Str::limit($complaint->title, 80) }}</a>
                                    <p class="text-sm text-gray-600">{{ $complaint->created_at->setTimezone(config('app.timezone'))->format('d M Y H:i') }}</p>
                                </div>
                                <div class="text-sm text-gray-700">{{ $complaint->getStatusLabelAttribute() }}</div>
                            </li>
                        @endforeach
                    </ul>
                @else
                    <p class="text-gray-600">Belum ada pengaduan</p>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
