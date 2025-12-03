@extends('layout')

@section('content')

<div class="antialiased bg-white text-gray-800">

    {{-- Session Alert Notification --}}
    @include('components.dashboard.alert')

    {{-- Main Container --}}
    <div class="container mx-auto p-6 lg:p-10 max-w-6xl bg-white shadow-lg min-h-[80vh]">

        {{-- Header Section --}}
        @include('components.dashboard.header')

        {{-- Main Grid Layout --}}
        <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
            
            {{-- Sidebar: Input & Filters (1/4 width) --}}
            <div class="md:col-span-1 space-y-8 bg-gray-50 p-6 rounded-lg shadow-input-light border border-gray-200 h-fit">
                @include('components.dashboard.new-task-form')
                <hr class="border-gray-300">
                @include('components.dashboard.task-filters')
            </div>

            {{-- Main Content: Task Lists (3/4 width) --}}
            <div class="md:col-span-3 space-y-6">

                {{-- Pending Tasks Section --}}
                @if ($filter !== 'done')
                    @if ($pendingTodos->isNotEmpty())
                    <h2 class="text-xl font-light text-gray-700 border-l-4 border-yellow-400 pl-4 tracking-wider uppercase">
                        Pending <span class="text-yellow-500 font-medium">({{ $pendingTodos->count() }})</span>
                    </h2>
                    @endif
                
                    <div class="space-y-3">
                        @forelse ($pendingTodos as $todo)
                            @include('components.dashboard.task-item', ['todo' => $todo, 'status' => 'pending'])
                        @empty
                            @if ($filter !== 'undone')
                                <p class="text-center text-gray-500 py-8 text-lg bg-gray-50 rounded-lg shadow-soft-light border-l-4 border-yellow-400">🎉 All done! Time for a break.</p>
                            @endif
                        @endforelse
                    </div>
                @endif
                
                {{-- Completed Tasks Section --}}
                @if ($filter !== 'undone' && $completedTodos->isNotEmpty())
                    <h2 class="text-xl font-light text-gray-700 mt-6 border-l-4 border-cyan-300 pl-4 tracking-wider uppercase">
                        Completed <span class="text-cyan-500 font-medium">({{ $completedTodos->count() }})</span>
                    </h2>
                @endif

                @if ($filter !== 'undone')
                    <div class="space-y-3">
                        @forelse ($completedTodos as $todo)
                             {{-- Menggunakan komponen task-item untuk status completed --}}
                            @include('components.dashboard.task-item', ['todo' => $todo, 'status' => 'completed'])
                        @empty
                            @if ($filter === 'done')
                                <p class="text-center text-gray-500 py-8 text-lg bg-gray-50 rounded-lg shadow-soft-light border-l-4 border-cyan-500">No archived tasks found.</p>
                            @endif
                        @endforelse
                    </div>
                @endif

            </div> {{-- End Main Content Column --}}

        </div> {{-- End Main Grid --}}

    </div> {{-- End Container --}}

</div>

{{-- Task Detail Modal Component --}}
@include('components.dashboard.task-detail-modal')

{{-- Page Specific Styles --}}
<style>
    .shadow-soft-light { box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06); }
    .shadow-inner-light { box-shadow: inset 0 2px 4px 0 rgba(0, 0, 0, 0.1); }
    .shadow-input-light { box-shadow: 0 1px 3px 0 rgba(0, 0, 0, 0.05), 0 1px 2px 0 rgba(0, 0, 0, 0.02); }
    .min-h-\[80vh\] { min-height: 80vh; }
</style>

{{-- Page Specific Scripts --}}
<script>
    // Toggle inline edit mode on task cards
    function toggleEdit(id) {
        document.querySelector(`.task-text-${id}`).classList.toggle('hidden');
        document.querySelector(`.edit-form-${id}`).classList.toggle('hidden');
        document.querySelector(`.task-actions-${id}`).classList.toggle('hidden');
    }

    // Show Detail Modal
    function showTaskDetail(task, description, createdAt, updatedAt, status) {
        const modal = document.getElementById('task-detail-modal');
        const statusIndicator = document.getElementById('modal-status-indicator');
        const updatedContainer = document.getElementById('modal-updated-at-container');
        const updatedLabel = document.getElementById('modal-updated-label');

        // Populate modal data
        document.getElementById('modal-task-title').innerText = task;
        document.getElementById('modal-task-description').innerText = description || "Tidak ada deskripsi.";
        document.getElementById('modal-created-at').innerText = createdAt;

        // Set status specific styling
        if (status === 'pending') {
            statusIndicator.innerText = 'PENDING';
            statusIndicator.className = 'text-sm font-bold uppercase py-1 px-3 rounded-full bg-yellow-100 text-yellow-700';
            updatedLabel.innerText = 'TERAKHIR DIUBAH';
            
            if (updatedAt) {
                document.getElementById('modal-updated-at').innerText = updatedAt;
                updatedContainer.classList.remove('hidden');
            } else {
                updatedContainer.classList.add('hidden');
            }
        } else if (status === 'completed') {
            statusIndicator.innerText = 'COMPLETED';
            statusIndicator.className = 'text-sm font-bold uppercase py-1 px-3 rounded-full bg-cyan-100 text-cyan-700';
            updatedLabel.innerText = 'SELESAI PADA';
            document.getElementById('modal-updated-at').innerText = updatedAt;
            updatedContainer.classList.remove('hidden');
        }

        // Show modal transition
        modal.classList.remove('hidden', 'opacity-0');
        modal.classList.add('opacity-100');
    }

    // Hide Detail Modal
    function hideTaskDetail() {
        const modal = document.getElementById('task-detail-modal');
        modal.classList.remove('opacity-100');
        modal.classList.add('opacity-0');
        setTimeout(() => {
            modal.classList.add('hidden');
        }, 300);
    }
</script>

@endsection