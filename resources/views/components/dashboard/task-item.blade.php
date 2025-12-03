{{-- 
    Komponen ini menerima variabel: 
    - $todo (objek model)
    - $status (string: 'pending' atau 'completed')
--}}

@php
    $isCompleted = $status === 'completed';
    // Tentukan style container berdasarkan status
    $containerClasses = $isCompleted 
        ? 'bg-gray-100 shadow-inner-light opacity-80 border-cyan-500' 
        : 'bg-gray-50 shadow-soft-light hover:bg-gray-100 border-yellow-400';
    
    // Tentukan parameter tanggal untuk fungsi onclick modal
    $updatedAtParam = ($todo->updated_at != $todo->created_at || $isCompleted) ? $todo->updated_at->format('d M Y, H:i') : '';
@endphp

<div class="{{ $containerClasses }} p-4 rounded-lg transition duration-200 border-l-4 flex flex-col md:flex-row justify-between items-start gap-3 cursor-pointer"
    onclick="showTaskDetail('{{ $todo->task }}', '{{ $todo->description }}', '{{ $todo->created_at->format('d M Y, H:i') }}', '{{ $updatedAtParam }}', '{{ $status }}')">

    {{-- TASK CONTENT SECTION --}}
    <div class="flex-1 w-full mr-2 flex items-start gap-3">
        
        @if($isCompleted)
            {{-- Completed Check Icon --}}
            <svg class="w-5 h-5 text-cyan-600 flex-shrink-0 mt-1" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
            </svg>
        @endif

        <div class="flex-grow">
            {{-- Normal View (Read) --}}
            <div class="task-text-{{ $todo->id }}">
                {{-- Task Title --}}
                <div class="{{ $isCompleted ? 'line-through text-gray-500 italic' : 'text-gray-800' }} font-bold text-base break-words">
                    {{ $todo->task }}
                </div>
                {{-- Task Description --}}
                @if($todo->description)
                    <div class="{{ $isCompleted ? 'text-gray-400' : 'text-gray-600' }} text-sm mt-1 break-words leading-relaxed truncate">
                        {{ $todo->description }}
                    </div>
                @endif
                
                {{-- Date Info --}}
                <div class="text-xs text-gray-400 mt-2 flex flex-wrap gap-x-4 gap-y-1">
                    @if(!$isCompleted)
                        <span title="{{ $todo->created_at }}">📅 Dibuat: {{ $todo->created_at->format('d M Y, H:i') }}</span>
                        @if($todo->updated_at != $todo->created_at)
                            <span class="text-blue-400 italic" title="{{ $todo->updated_at }}">✏️ Diedit: {{ $todo->updated_at->diffForHumans() }}</span>
                        @endif
                    @else
                         ✅ Selesai: {{ $todo->updated_at->format('d M Y, H:i') }}
                    @endif
                </div>
            </div>

            {{-- Inline Edit Form (Hidden by default) --}}
            <form action="{{ route('todos.update', $todo->id) }}" method="POST"
                    class="hidden edit-form-{{ $todo->id }} flex flex-col gap-2 w-full mt-1 {{ $isCompleted ? 'absolute left-0 right-0 z-10 p-4 bg-white shadow-lg rounded-lg' : '' }}"
                    onclick="event.stopPropagation()"> 
                @csrf @method('PATCH')
                
                <input type="text" name="task" value="{{ $todo->task }}"
                    class="bg-white border border-gray-300 text-gray-700 p-2 rounded-md w-full text-sm font-bold focus:border-blue-500">
                
                <textarea name="description" rows="2"
                    class="bg-white border border-gray-300 text-gray-700 p-2 rounded-md w-full text-sm focus:border-blue-500 resize-none"
                    placeholder="Deskripsi task...">{{ $todo->description }}</textarea>

                <div class="flex gap-2">
                    <button class="bg-blue-500 text-white px-3 py-1.5 rounded-md text-xs font-semibold hover:bg-blue-600 transition duration-150">Save Changes</button>
                    <button type="button" onclick="toggleEdit({{ $todo->id }})" class="bg-gray-300 text-gray-700 px-3 py-1.5 rounded-md text-xs hover:bg-gray-400 transition duration-150">Cancel</button>
                </div>
            </form>
        </div>
    </div>

    {{-- ACTION BUTTONS SECTION --}}
    <div class="flex gap-2 justify-end task-actions-{{ $todo->id }} flex-shrink-0 w-full md:w-auto mt-1 md:mt-0"
        onclick="event.stopPropagation()"> {{-- Prevent modal trigger --}}
        
        <button onclick="toggleEdit({{ $todo->id }})" class="text-xs bg-gray-300 hover:bg-gray-400 text-gray-700 px-3 py-1.5 rounded-md transition duration-150 flex-grow md:flex-grow-0">Edit</button>
        
        <form action="{{ route('todos.destroy', $todo->id) }}" method="POST" onsubmit="return confirm('Yakin hapus tugas ini?')">
            @csrf @method('DELETE')
            <button class="text-xs bg-red-500 hover:bg-red-600 text-white px-3 py-1.5 rounded-md transition duration-150 flex-grow md:flex-grow-0">Delete</button>
        </form>
        
        {{-- Done/Undone Button based on status --}}
        <form action="{{ route('todos.update', $todo->id) }}" method="POST">
            @csrf @method('PATCH')
            <input type="hidden" name="set_done" value="{{ $isCompleted ? 'false' : 'true' }}">
            <button class="text-xs {{ $isCompleted ? 'bg-cyan-400 hover:bg-cyan-500' : 'bg-cyan-500 hover:bg-cyan-600 font-bold' }} text-white px-3 py-1.5 rounded-md transition duration-150 flex-grow md:flex-grow-0">
                {{ $isCompleted ? 'Undone' : 'Done' }}
            </button>
        </form>
    </div>
</div>