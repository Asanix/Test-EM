<?php

use App\Http\Controllers\ToDoController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/
Route::get('/todos', [ToDoController::class, 'index'])->name('todos.index');
Route::get('/todos/{todo}', [ToDoController::class, 'show'])->name('todos.show');
Route::post('/todos', [ToDoController::class, 'store'])->name('todos.store');
Route::put('/todos/{todo}', [ToDoController::class, 'update'])->name('todos.put');
Route::delete('/todos/{todo}', [ToDoController::class, 'destroy'])->name('todos.destroy');
