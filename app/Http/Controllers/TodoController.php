<?php

namespace App\Http\Controllers;

use App\Models\Todo;
use Illuminate\Http\Request;

class TodoController extends Controller
{
    // Tampilkan semua Todo
    public function index()
    {
        $todos = Todo::latest()->get();
        return view('todos.index', compact('todos'));
    }

    // Simpan Todo baru
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
        ]);

        Todo::create([
            'title' => $request->title,
            'description' => $request->description,
        ]);

        return redirect()->back()->with('success', 'Todo berhasil ditambahkan!');
    }

    // Hapus Todo
    public function destroy($id)
    {
        $todo = Todo::findOrFail($id);
        $todo->delete();

        return redirect()->back()->with('success', 'Todo berhasil dihapus!');
    }

    // Toggle status selesai/belum
    public function toggle($id)
    {
        $todo = Todo::findOrFail($id);
        $todo->status = !$todo->status;
        $todo->save();

        return redirect()->back();
    }
}