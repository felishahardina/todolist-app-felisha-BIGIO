<h2 class="text-lg font-semibold text-cyan-800 uppercase">➕ Add New Task</h2>
<form action="{{ route('todos.store') }}" method="POST" class="flex flex-col gap-3">
    @csrf
    <input type="text" name="task"
        placeholder="Judul Tugas..."
        class="bg-white border border-gray-300 text-gray-700 p-2.5 rounded-lg w-full focus:border-blue-500 focus:ring-2 focus:ring-blue-500 transition duration-200 text-sm placeholder-gray-400 font-semibold"
        required>

    <textarea name="description"
        placeholder="Deskripsi / Detail (Opsional)..."
        rows="3"
        class="bg-white border border-gray-300 text-gray-700 p-2.5 rounded-lg w-full focus:border-blue-500 focus:ring-2 focus:ring-blue-500 transition duration-200 text-sm placeholder-gray-400 resize-none"></textarea>

    <button class="bg-cyan-800 hover:bg-cyan-900 text-white px-5 py-2.5 rounded-lg shadow-md font-bold transition duration-200 uppercase text-sm w-full">
        Add Task
    </button>
</form>