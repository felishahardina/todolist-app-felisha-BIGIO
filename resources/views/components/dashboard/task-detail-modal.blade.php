<div id="task-detail-modal" class="fixed inset-0 bg-gray-900 bg-opacity-70 flex items-center justify-center z-50 hidden transition-opacity duration-300" onclick="hideTaskDetail()">
    <div class="bg-white rounded-xl shadow-2xl w-full max-w-lg p-6 mx-4 transform transition-all duration-300 scale-95" onclick="event.stopPropagation()">
        {{-- Modal Header --}}
        <div class="border-b pb-3 mb-4 flex justify-between items-center">
            <h3 id="modal-status-indicator" class="text-sm font-bold uppercase py-1 px-3 rounded-full"></h3>
            <button onclick="hideTaskDetail()" class="text-gray-400 hover:text-gray-700 transition">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                </svg>
            </button>
        </div>
        
        {{-- Modal Content --}}
        <div class="space-y-4">
            <h2 id="modal-task-title" class="text-2xl font-extrabold text-gray-800 break-words"></h2>
            
            <div>
                <p class="text-xs font-semibold uppercase text-gray-500 mb-1">Deskripsi</p>
                <p id="modal-task-description" class="text-gray-700 whitespace-pre-wrap break-words"></p>
            </div>

            <div class="grid grid-cols-2 gap-4 text-sm pt-2 border-t border-gray-100">
                <div>
                    <p class="text-xs font-semibold uppercase text-gray-500">Dibuat Pada</p>
                    <p id="modal-created-at" class="text-gray-600"></p>
                </div>
                <div id="modal-updated-at-container">
                    <p id="modal-updated-label" class="text-xs font-semibold uppercase text-gray-500">Terakhir Diubah/Selesai</p>
                    <p id="modal-updated-at" class="text-gray-600"></p>
                </div>
            </div>
        </div>
    </div>
</div>