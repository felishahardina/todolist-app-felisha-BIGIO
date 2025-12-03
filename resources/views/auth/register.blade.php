@extends('layout')

@section('content')
<div class="min-h-screen flex flex-col items-center justify-center bg-gray-100 pt-4">

    {{-- Card Registrasi --}}
    <div class="w-full max-w-md bg-white/90 backdrop-blur-xl shadow-xl rounded-2xl p-8 border border-gray-200 mt-2">
        
        <h2 class="text-3xl font-bold text-center mb-6 text-cyan-800">
            Buat Akun Baru 
        </h2>

        <p class="text-center text-gray-500 text-sm mb-6">
            Daftar untuk mulai menggunakan aplikasi
        </p>

        <form action="{{ route('register') }}" method="POST">
            @csrf

            <div class="mb-4">
                <label class="block font-medium text-gray-700 mb-1">Username</label>
                <input type="text" name="username" placeholder="Masukkan username" 
                    class="w-full border border-gray-300 bg-gray-50 p-3 rounded-xl 
                    focus:ring-2 focus:ring-cyan-600 focus:border-cyan-600 transition" required>
                @error('username')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="mb-4">
                <label class="block font-medium text-gray-700 mb-1">Password</label>
                <input type="password" name="password" placeholder="Masukkan password"
                    class="w-full border border-gray-300 bg-gray-50 p-3 rounded-xl 
                    focus:ring-2 focus:ring-cyan-600 focus:border-cyan-600 transition" required>
                @error('password')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            <button class="w-full bg-cyan-800 hover:bg-cyan-900 transition text-white 
                        font-semibold p-3 rounded-xl shadow-md">
                Daftar
            </button>
        </form>

        <p class="mt-6 text-center text-sm text-gray-600">
            Sudah punya akun?
            <a href="{{ route('login') }}" class="text-cyan-600 font-semibold hover:underline">Login</a>
        </p>

    </div>
</div>
@endsection