<?php


use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TodoController;


// Redirect root ke halaman Todo
Route::get('/', function () {
return redirect()->route('todos.index');
});


// Menampilkan semua Todo
Route::get('/todos', [TodoController::class, 'index'])->name('todos.index');


// Menyimpan Todo baru
Route::post('/todos', [TodoController::class, 'store'])->name('todos.store');


// Menghapus Todo
Route::delete('/todos/{id}', [TodoController::class, 'destroy'])->name('todos.destroy');


// Toggle status selesai/belum
Route::patch('/todos/{id}/toggle', [TodoController::class, 'toggle'])->name('todos.toggle');