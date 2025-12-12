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

                @if (session('status') === 'password-updated')
                    <div class="mb-4 bg-green-50 border border-green-200 text-green-700 px-4 py-3 rounded">
                        <i class="fas fa-check-circle mr-2"></i> Password berhasil diubah!
                    </div>
                @endif

                <h2 class="text-2xl font-bold mb-6">Ubah Password</h2>

                <form action="{{ route('citizen.profile.update-password') }}" method="POST" class="space-y-6 max-w-md">
                    @csrf
                    @method('PATCH')

                    <!-- Password Saat Ini -->
                    <div>
                        <label for="current_password" class="block text-sm font-medium text-gray-700 mb-2">
                            Password Saat Ini <span class="text-red-500">*</span>
                        </label>
                        <input type="password" id="current_password" name="current_password" required
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                        @error('current_password')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Password Baru -->
                    <div>
                        <label for="password" class="block text-sm font-medium text-gray-700 mb-2">
                            Password Baru <span class="text-red-500">*</span>
                        </label>
                        <input type="password" id="password" name="password" required
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                        @error('password')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                        <p class="text-gray-500 text-sm mt-1">Minimal 8 karakter</p>
                    </div>

                    <!-- Konfirmasi Password -->
                    <div>
                        <label for="password_confirmation" class="block text-sm font-medium text-gray-700 mb-2">
                            Konfirmasi Password <span class="text-red-500">*</span>
                        </label>
                        <input type="password" id="password_confirmation" name="password_confirmation" required
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                        @error('password_confirmation')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Tombol -->
                    <div class="flex gap-4 pt-4 border-t">
                        <button type="submit" class="px-6 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">
                            <i class="fas fa-save mr-2"></i> Ubah Password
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
