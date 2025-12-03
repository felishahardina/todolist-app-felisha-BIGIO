<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title> To-Do List </title>
    
    {{-- Token CSRF untuk keamanan Laravel --}}
    <meta name="csrf-token" content="{{ csrf_token() }}"> 
    
    <script src="https://cdn.tailwindcss.com"></script>
    
    {{-- Gaya kustom --}}
    <style>
        .shadow-soft-light {
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06);
        }
        .shadow-inner-light {
            box-shadow: inset 0 2px 4px 0 rgba(0, 0, 0, 0.1);
        }
        .shadow-input-light {
            box-shadow: 0 1px 3px 0 rgba(0, 0, 0, 0.05), 0 1px 2px 0 rgba(0, 0, 0, 0.02);
        }
    </style>
</head>

<body class="bg-gray-100 font-sans min-h-screen flex flex-col">

    {{-- Container utama untuk konten halaman --}}
    <div class="flex-grow min-h-screen flex items-center justify-center"> 
        @if (session('success'))
        <div id="flashMessage" class="fixed top-6 left-1/2 transform -translate-x-1/2 z-50 px-5 py-3 rounded-lg shadow-lg text-center text-sm font-semibold 
                                     bg-cyan-50 text-cyan-700 max-w-sm transition-opacity duration-500 ease-out opacity-100 border border-cyan-200">
            {{ session('success') }}
        </div>

        {{-- Skrip untuk menghilangkan flash message setelah 3 detik --}}
        <script>
            setTimeout(() => {
                const flash = document.getElementById('flashMessage');
                if (flash) {
                    flash.classList.remove('opacity-100');
                    flash.classList.add('opacity-0');
                    setTimeout(() => flash.remove(), 500);
                }
            }, 3000);
        </script>
        @endif

        {{-- Flash message error --}}
        @if (session('error'))
        <div class="fixed top-6 left-1/2 transform -translate-x-1/2 z-50 px-5 py-3 rounded-lg shadow-lg text-center text-sm font-semibold 
                                     bg-red-50 text-red-700 max-w-sm transition-opacity duration-500 ease-out opacity-100 border border-red-200" role="alert">
            <span class="block sm:inline">{{ session('error') }}</span>
        </div>
        @endif

        {{-- Konten spesifik halaman (yield) --}}
        @yield('content')
    </div>

    {{-- Footer --}}
    <footer class="bg-white/80 backdrop-blur-sm border-t border-gray-200 py-4 mt-auto flex-shrink-0">
        <div class="container mx-auto px-4 text-center text-gray-600 text-sm">
            <p>&copy; {{ date('Y') }} ToDoList App | Penugasan Magang di PT Bejana Investidata Globalindo | Felisha Hardina </p>
        </div>
    </footer>

</body>

</html>