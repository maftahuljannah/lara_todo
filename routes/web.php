<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TodoController;

Route::get('/', [TodoController::class, 'homepage'])->name('home');
Route::get('/todos', [TodoController::class, 'allTodos'])->name('myTodos');

Route::post('/store', [TodoController::class, 'storeTodo'])->name('store');
Route::get('/delete/{id}', [TodoController::class, 'deleteTodo'])->name('delete');
Route::get('/edit/{id}', [TodoController::class, 'edit'])->name('edit');
Route::post('/update/{id}', [TodoController::class, 'updateTodo'])->name('update');
