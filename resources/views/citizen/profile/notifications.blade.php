@extends('layouts.app')

@section('content')
<div class="py-12">
    <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white rounded-lg shadow">
            <!-- Nav Tabs -->
            <div class="flex border-b">
                <a href="{{ route('citizen.profile.show') }}" class="px-6 py-3 {{ request()->routeIs('citizen.profile.show') ? 'border-b-2 border-blue-600 text-blue-600 font-semibold' : 'text-gray-600' }}">
                    <i class="fas fa-user mr-2"></i> Profil
                </a>
                <a href="{{ route('citizen.profile.edit') }}" class="px-6 py-3 {{ request()->routeIs('citizen.profile.edit') ? 'border-b-2 border-blue-600 text-blue-600 font-semibold' : 'text-gray-600' }}">
                    <i class="fas fa-edit mr-2"></i> Edit Profil
                </a>
                <a href="{{ route('citizen.profile.edit-password') }}" class="px-6 py-3 {{ request()->routeIs('citizen.profile.edit-password') ? 'border-b-2 border-blue-600 text-blue-600 font-semibold' : 'text-gray-600' }}">
                    <i class="fas fa-key mr-2"></i> Ubah Password
                </a>
                <a href="{{ route('citizen.notifications') }}" class="px-6 py-3 {{ request()->routeIs('citizen.notifications') ? 'border-b-2 border-blue-600 text-blue-600 font-semibold' : 'text-gray-600' }}">
                    <i class="fas fa-bell mr-2"></i> Notifikasi
                </a>
            </div>

            <div class="p-6">
                <div class="flex justify-between items-center mb-6">
                    <h2 class="text-2xl font-bold">Notifikasi</h2>
                    @if(auth()->user()->notifications()->where('is_read', false)->count())
                        <form action="{{ route('citizen.profile.mark-notifications-read') }}" method="POST" class="inline">
                            @csrf
                            <button type="submit" class="text-sm text-blue-600 hover:text-blue-800">
                                <i class="fas fa-check mr-1"></i> Tandai Semua Sudah Dibaca
                            </button>
                        </form>
                    @endif
                </div>

                @if($notifications->count())
                    <div class="space-y-3">
                        @foreach($notifications as $notification)
                            <div class="border rounded-lg p-4 {{ !$notification->is_read ? 'bg-blue-50 border-blue-200' : 'bg-gray-50' }} hover:shadow transition">
                                <div class="flex justify-between items-start">
                                    <div class="flex-1">
                                        <div class="flex items-center gap-2">
                                            <h3 class="font-semibold text-gray-900">{{ $notification->title }}</h3>
                                            @if(!$notification->is_read)
                                                <span class="inline-block w-2 h-2 bg-blue-600 rounded-full"></span>
                                            @endif
                                        </div>
                                        <p class="text-gray-700 mt-1">{{ $notification->message }}</p>
                                        <div class="flex gap-3 mt-3 text-sm text-gray-600">
                                            <span>
                                                <i class="fas fa-calendar mr-1"></i>
                                                    {{ $notification->created_at->setTimezone(config('app.timezone'))->format('d M Y H:i') }}
                                            </span>
                                            @if($notification->complaint_id)
                                                <a href="{{ route('citizen.complaints.show', $notification->complaint_id) }}" class="text-blue-600 hover:text-blue-800">
                                                    <i class="fas fa-external-link-alt mr-1"></i> Lihat Pengaduan
                                                </a>
                                            @endif
                                        </div>
                                    </div>
                                    @if(!$notification->is_read)
                                        <form action="{{ route('citizen.profile.mark-notification-read', $notification) }}" method="POST" class="inline">
                                            @csrf
                                            <button type="submit" class="text-blue-600 hover:text-blue-800" title="Tandai Sudah Dibaca">
                                                <i class="fas fa-check-circle"></i>
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            </div>
                        @endforeach
                    </div>

                    <!-- Pagination -->
                    <div class="mt-6">
                        {{ $notifications->links() }}
                    </div>
                @else
                    <div class="bg-gray-50 rounded-lg text-center py-12">
                        <i class="fas fa-bell text-4xl text-gray-300 mb-4"></i>
                        <p class="text-gray-600">Tidak ada notifikasi</p>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
