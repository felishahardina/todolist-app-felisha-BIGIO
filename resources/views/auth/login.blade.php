@extends('layout')

@section('content')
<div class="bg-gray-100 p-4 min-h-screen flex items-center justify-center">

    {{-- Card Login --}}
    <div class="w-full max-w-md bg-white/90 backdrop-blur-xl shadow-xl rounded-2xl p-8 border border-gray-200">

        <h2 class="text-3xl font-bold text-center mb-6 text-cyan-800">
            Selamat Datang 👋
        </h2>
        <p class="text-center text-gray-500 text-sm mb-6">
            Silakan login untuk melanjutkan
        </p>

        <form action="{{ route('login') }}" method="POST">
            @csrf

            <div class="mb-4">
                <label class="block font-medium text-gray-700 mb-1">Username</label>
                <input
                    type="text"
                    name="username"
                    placeholder="Masukkan username"
                    autocomplete="username"
                    class="w-full border border-gray-300 p-3 rounded-xl bg-gray-50 focus:ring-2 focus:ring-cyan-600 focus:border-cyan-600 transition"
                    required>

                @error('username')
                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="mb-4">
                <label class="block font-medium text-gray-700 mb-1">Password</label>
                <input
                    type="password"
                    name="password"
                    autocomplete="current-password"
                    placeholder="Masukkan password"
                    class="w-full border border-gray-300 p-3 rounded-xl bg-gray-50 focus:ring-2 focus:ring-cyan-600 focus:border-cyan-600 transition"
                    required>
                @error('password')
                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            <button
                class="w-full bg-cyan-800 hover:bg-cyan-900 transition text-white font-semibold p-3 rounded-xl shadow-md">
                Login
            </button>
        </form>

        <p class="mt-6 text-center text-sm text-gray-600">
            Belum punya akun?
            <a href="{{ route('register') }}" class="text-cyan-800 font-semibold hover:underline">
                Daftar
            </a>
        </p>

    </div>
</div>
@endsection