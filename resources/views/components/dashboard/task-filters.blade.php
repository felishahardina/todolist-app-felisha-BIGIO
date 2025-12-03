<h2 class="text-lg font-semibold text-cyan-800 uppercase">🔍 Filter Tasks</h2>
<div class="flex flex-col gap-2">
    
    {{-- Helper untuk class aktif/tidak aktif --}}
    @php
        $activeClass = 'bg-cyan-800 text-white shadow-lg shadow-cyan-100';
        $inactiveClass = 'text-gray-600 bg-white hover:bg-cyan-20 hover:text-cyan-600 border border-gray-200';
    @endphp

    <a href="{{ route('dashboard', ['filter' => 'all']) }}"
        class="px-4 py-2 rounded-lg font-bold text-sm transition duration-200 text-left w-full {{ $filter === 'all' ? $activeClass : $inactiveClass }}">
        All Tasks
    </a>

    <a href="{{ route('dashboard', ['filter' => 'undone']) }}"
        class="px-4 py-2 rounded-lg font-bold text-sm transition duration-200 text-left w-full {{ $filter === 'undone' ? $activeClass : $inactiveClass }}">
        Pending Tasks
    </a>

    <a href="{{ route('dashboard', ['filter' => 'done']) }}"
        class="px-4 py-2 rounded-lg font-bold text-sm transition duration-200 text-left w-full {{ $filter === 'done' ? $activeClass : $inactiveClass }}">
        Completed Tasks
    </a>
</div>