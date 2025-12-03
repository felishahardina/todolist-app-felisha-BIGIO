<div class="flex justify-between items-start mb-6 border-b border-blue-400 pb-3">
    <h1 class="text-3xl font-extralight tracking-widest uppercase text-gray-700"> Todo List </h1>
    
    {{-- User Info & Logout --}}
    <div class="text-right flex items-center gap-3 p-2 bg-gray-50 rounded-lg border border-gray-200 shadow-sm flex-shrink-0">
        <div class="flex items-center gap-2">
            <svg class="w-4 h-4 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5.121 17.804A13.937 13.937 0 0112 16c2.5 0 4.847.655 6.879 1.804M15 10a3 3 0 11-6 0 3 3 0 016 0zm6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
            </svg>
            <span class="text-sm text-gray-700 font-semibold hidden sm:inline">
                Halo, {{ Auth::user()->username }}👋🏻
            </span>
        </div>
        
        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button class="text-xs px-3 py-1 rounded-md font-bold text-white bg-red-500 hover:bg-red-600 transition duration-200 shadow-md flex items-center gap-1">
                <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3v-3.5a3 3 0 013-3h7"></path>
                </svg>
                <span class="hidden sm:inline">Logout</span>
            </button>
        </form>
    </div>
</div>