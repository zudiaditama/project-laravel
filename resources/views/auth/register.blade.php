@extends('layouts.auth')

@section('title', 'Daftar — Pengaduan Masyarakat')

@section('content')
<div class="min-h-screen flex items-center justify-center bg-gradient-to-br from-gray-50 via-white to-indigo-50">
    <div class="w-full max-w-md mx-auto p-6">
        <div class="text-center mb-6">
            <a href="/" class="inline-flex items-center gap-2 text-2xl font-bold text-gray-800">
                <span class="inline-block w-10 h-10 bg-gradient-to-br from-indigo-600 to-blue-500 text-white rounded-xl flex items-center justify-center font-bold text-lg">SP</span>
                <span>Sistem Pengaduan</span>
            </a>
            <p class="text-base text-gray-600 font-medium mt-2">Buat akun untuk mulai mengirim pengaduan</p>
        </div>

        <div class="bg-white shadow-2xl rounded-2xl p-8 border border-gray-100">
            @if ($errors->any())
                <div class="mb-6 p-3 bg-red-50 border border-red-200 rounded-lg text-sm text-red-700">
                    <strong class="block mb-2">⚠️ Terdapat kesalahan:</strong>
                    <ul class="mt-2 list-disc list-inside space-y-1">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ route('register') }}" class="space-y-4">
                @csrf

                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Nama Lengkap</label>
                    <input type="text" name="name" value="{{ old('name') }}" required autofocus class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500" placeholder="Nama lengkap">
                </div>

                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Email</label>
                    <input type="email" name="email" value="{{ old('email') }}" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500" placeholder="email@contoh.com">
                </div>

                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Password</label>
                    <input type="password" name="password" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500" placeholder="••••••••">
                </div>

                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Konfirmasi Password</label>
                    <input type="password" name="password_confirmation" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500" placeholder="••••••••">
                </div>

                <button type="submit" class="w-full py-3 mt-4 bg-gradient-to-r from-indigo-600 to-blue-500 text-white rounded-lg font-semibold shadow-lg hover:shadow-xl transition">
                    Daftar
                </button>
            </form>

            <div class="mt-6 text-center text-sm text-gray-600">
                Sudah punya akun? <a href="{{ route('login') }}" class="text-indigo-600 hover:text-indigo-700 font-semibold">Masuk sekarang</a>
            </div>
        </div>
    </div>
</div>

@endsection
