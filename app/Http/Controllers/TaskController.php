<?php

namespace App\Http\Controllers;

use App\Models\Task;
use Illuminate\Http\Request;

class TaskController extends Controller
{
    // Menampilkan semua task
    public function index()
    {
        return response()->json(Task::all());
    }

    // Menambahkan task baru
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'priority' => 'required|in:Rendah,Sedang,Tinggi',
            'status' => 'required|in:Belum Dimulai,Proses,Selesai',
            'deadline' => 'nullable|date',
        ]);

        $task = Task::create($request->all());

        return response()->json($task, 201);
    }

    // Menampilkan task berdasarkan ID
    public function show(Task $task)
    {
        return response()->json($task);
    }

    // Mengupdate task
    public function update(Request $request, Task $task)
    {
        $task->update($request->all());

        return response()->json($task);
    }

    // Menghapus task
    public function destroy(Task $task)
    {
        $task->delete();

        return response()->json([
            'message' => 'Task berhasil dihapus'
        ]);
    }
}