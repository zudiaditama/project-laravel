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

                <h2 class="text-2xl font-bold mb-6">Edit Profil</h2>

                <form action="{{ route('citizen.profile.update') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
                    @csrf
                    @method('PATCH')

                    <!-- Foto Profil -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Foto Profil</label>
                        <div class="flex items-center gap-4">
                            <div>
                                @if(auth()->user()->photo)
                                    <img src="{{ Storage::url(auth()->user()->photo) }}" alt="Foto" class="h-20 w-20 rounded-full object-cover">
                                @else
                                    <div class="h-20 w-20 rounded-full bg-gray-300 flex items-center justify-center">
                                        <i class="fas fa-user text-2xl text-gray-600"></i>
                                    </div>
                                @endif
                            </div>
                            <div class="flex-1">
                                <input type="file" name="photo" accept="image/jpeg,image/png,image/gif"
                                    class="block w-full text-sm text-gray-500
                                        file:mr-4 file:py-2 file:px-4
                                        file:rounded-md file:border-0
                                        file:text-sm file:font-semibold
                                        file:bg-blue-50 file:text-blue-700
                                        hover:file:bg-blue-100">
                                <p class="text-gray-500 text-sm mt-1">JPG, PNG, atau GIF (Max 5MB)</p>
                            </div>
                        </div>
                    </div>

                    <!-- Nama Lengkap -->
                    <div>
                        <label for="name" class="block text-sm font-medium text-gray-700 mb-2">Nama Lengkap</label>
                        <input type="text" id="name" name="name" value="{{ old('name', auth()->user()->name) }}" required
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                        @error('name')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Email -->
                    <div>
                        <label for="email" class="block text-sm font-medium text-gray-700 mb-2">Email</label>
                        <input type="email" id="email" name="email" value="{{ old('email', auth()->user()->email) }}" required
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                        @error('email')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Nomor Telepon -->
                    <div>
                        <label for="phone" class="block text-sm font-medium text-gray-700 mb-2">Nomor Telepon</label>
                        <input type="tel" id="phone" name="phone" value="{{ old('phone', auth()->user()->phone) }}"
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                        @error('phone')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Alamat -->
                    <div>
                        <label for="address" class="block text-sm font-medium text-gray-700 mb-2">Alamat</label>
                        <textarea id="address" name="address" rows="3"
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">{{ old('address', auth()->user()->address) }}</textarea>
                        @error('address')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Bio -->
                    <div>
                        <label for="bio" class="block text-sm font-medium text-gray-700 mb-2">Bio</label>
                        <textarea id="bio" name="bio" rows="3" maxlength="500"
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">{{ old('bio', auth()->user()->bio) }}</textarea>
                        @error('bio')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Tombol -->
                    <div class="flex gap-4 pt-4 border-t">
                        <button type="submit" class="px-6 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">
                            <i class="fas fa-save mr-2"></i> Simpan Perubahan
                        </button>
                        <a href="{{ route('citizen.profile.show') }}" class="px-6 py-2 bg-gray-300 text-gray-700 rounded-lg hover:bg-gray-400">
                            <i class="fas fa-times mr-2"></i> Batal
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
