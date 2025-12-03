<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Todo;
use Illuminate\Support\Facades\Auth;

class TodoController extends Controller
{
    /**
     * Menampilkan daftar tugas (Todo) dengan opsi filter.
     */
    public function index(Request $request)
    {
        // Mendapatkan query scope tugas milik user yang sedang login
        $query = Auth::user()->todos();
        $filter = $request->query('filter', 'all'); // Default: 'all'

        // Menerapkan filter ke query database
        if ($filter === 'done') {
            $query->where('is_completed', true);
        } elseif ($filter === 'undone') {
            $query->where('is_completed', false);
        }

        $allTodos = $query->latest()->get();

        // Pisahkan data untuk tampilan (meskipun sudah difilter di query, ini berguna untuk pengelompokan di view)
        $pendingTodos = $allTodos->where('is_completed', false);
        $completedTodos = $allTodos->where('is_completed', true);

        // Kirim filter saat ini ke view untuk styling tombol
        return view('dashboard', compact('pendingTodos', 'completedTodos', 'filter'));
    }

    /**
     * Menyimpan tugas baru ke database.
     */
    public function store(Request $request)
    {
        $request->validate([
            'task' => 'required|max:255',
            'description' => 'nullable|string',
        ]);

        // Simpan data, pastikan menggunakan 'is_completed' untuk konsistensi
        Todo::create([
            'user_id' => auth()->id(),
            'task' => $request->task,
            'description' => $request->description,
            'is_completed' => false, // Menggunakan is_completed, bukan is_done
        ]);

        return redirect()->back()->with('success', 'Task berhasil dibuat!');
    }

    /**
     * Memperbarui tugas yang ada (baik status maupun konten).
     * Menggunakan Route Model Binding (Todo $todo) untuk mendapatkan instance Todo.
     */
    public function update(Request $request, Todo $todo)
    {
        // Otorisasi: Pastikan tugas ini milik pengguna yang sedang login
        if ($todo->user_id !== Auth::id()) {
            abort(403, 'Akses ditolak.');
        }

        // Jika hanya update status done/undone (biasanya pakai hidden input di form)
        if ($request->has('set_done')) {
            // Perhatikan bahwa kita menggunakan 'is_completed' di database
            $todo->update(['is_completed' => filter_var($request->set_done, FILTER_VALIDATE_BOOLEAN)]);
            return redirect()->back()->with('success', 'Status task diperbarui');
        }

        // Jika update Konten (Task & Deskripsi)
        $request->validate([
            'task' => 'required|max:255',
            'description' => 'nullable|string',
        ]);

        $todo->update([
            'task' => $request->task,
            'description' => $request->description,
        ]);

        return redirect()->back()->with('success', 'Task berhasil diperbarui!');
    }

    /**
     * Menghapus tugas.
     * Menggunakan Route Model Binding (Todo $todo) untuk mendapatkan instance Todo.
     */
    public function destroy(Todo $todo)
    {
        // Otorisasi: Pastikan tugas ini milik pengguna yang sedang login
        if ($todo->user_id !== Auth::id()) {
            abort(403, 'Akses ditolak.');
        }

        $todo->delete();
        
        return back()->with('success', 'Tugas berhasil dihapus!');
    }
}