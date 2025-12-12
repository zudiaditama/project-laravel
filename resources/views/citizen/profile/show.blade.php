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
                <!-- Profile Info -->
                <div class="space-y-6">
                    <div class="flex items-center gap-6">
                        <div class="flex-shrink-0">
                            @if($user->photo)
                                <img src="{{ Storage::url($user->photo) }}" alt="{{ $user->name }}" class="h-24 w-24 rounded-full object-cover">
                            @else
                                <div class="h-24 w-24 rounded-full bg-gray-300 flex items-center justify-center">
                                    <i class="fas fa-user text-4xl text-gray-600"></i>
                                </div>
                            @endif
                        </div>
                        <div class="flex-1">
                            <h1 class="text-3xl font-bold">{{ $user->name }}</h1>
                            <p class="text-gray-600 mt-1">{{ $user->email }}</p>
                            <p class="text-sm text-gray-500 mt-2">
                                <i class="fas fa-shield-alt mr-1"></i> Masyarakat / Citizen
                            </p>
                        </div>
                    </div>

                    <div class="border-t pt-6">
                        <h2 class="text-lg font-bold mb-4">Informasi Pribadi</h2>
                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <p class="text-gray-600 text-sm">Nama Lengkap</p>
                                <p class="font-semibold">{{ $user->name }}</p>
                            </div>
                            <div>
                                <p class="text-gray-600 text-sm">Email</p>
                                <p class="font-semibold">{{ $user->email }}</p>
                            </div>
                            <div>
                                <p class="text-gray-600 text-sm">Nomor Telepon</p>
                                <p class="font-semibold">{{ $user->phone ?? 'Belum diisi' }}</p>
                            </div>
                            <div>
                                <p class="text-gray-600 text-sm">Status</p>
                                <p class="font-semibold">
                                    @if($user->status === 'active')
                                        <span class="text-green-600">Aktif</span>
                                    @else
                                        <span class="text-red-600">Nonaktif</span>
                                    @endif
                                </p>
                            </div>
                            <div class="col-span-2">
                                <p class="text-gray-600 text-sm">Alamat</p>
                                <p class="font-semibold">{{ $user->address ?? 'Belum diisi' }}</p>
                            </div>
                            <div class="col-span-2">
                                <p class="text-gray-600 text-sm">Bio</p>
                                <p class="font-semibold">{{ $user->bio ?? 'Belum diisi' }}</p>
                            </div>
                        </div>
                    </div>

                    <div class="border-t pt-6">
                        <h2 class="text-lg font-bold mb-4">Statistik</h2>
                        <div class="grid grid-cols-2 sm:grid-cols-4 gap-4">
                            <div class="bg-blue-50 p-4 rounded-lg text-center">
                                <p class="text-2xl font-bold text-blue-600">{{ $user->complaints()->count() }}</p>
                                <p class="text-sm text-gray-600">Total Pengaduan</p>
                            </div>
                            <div class="bg-yellow-50 p-4 rounded-lg text-center">
                                <p class="text-2xl font-bold text-yellow-600">{{ $user->complaints()->where('status', 'pending')->count() }}</p>
                                <p class="text-sm text-gray-600">Pending</p>
                            </div>
                            <div class="bg-purple-50 p-4 rounded-lg text-center">
                                <p class="text-2xl font-bold text-purple-600">{{ $user->complaints()->where('status', 'processing')->count() }}</p>
                                <p class="text-sm text-gray-600">Diproses</p>
                            </div>
                            <div class="bg-green-50 p-4 rounded-lg text-center">
                                <p class="text-2xl font-bold text-green-600">{{ $user->complaints()->where('status', 'resolved')->count() }}</p>
                                <p class="text-sm text-gray-600">Selesai</p>
                            </div>
                        </div>
                    </div>

                    <div class="border-t pt-6">
                        <a href="{{ route('citizen.profile.edit') }}" class="px-6 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">
                            <i class="fas fa-edit mr-2"></i> Edit Profil
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
