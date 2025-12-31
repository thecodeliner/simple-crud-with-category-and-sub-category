<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\NoteController;
use App\Http\Controllers\CategoryController;

Route::get('/', [NoteController::class, 'index'])->name('notes.index');
Route::get('/create', [NoteController::class, 'create'])->name('notes.create');

Route::post('/create', [NoteController::class, 'store'])->name('notes.store');

Route::get('/edit/{note}', [NoteController::class, 'edit'])->name('notes.edit');
Route::get('/show/{note}', [NoteController::class, 'show'])->name('notes.show');
Route::put('/update/{note}', [NoteController::class, 'update'])->name('notes.update');
Route::delete('/delete/{note}', [NoteController::class, 'destroy'])->name('notes.delete');

//category
Route::get('/add-category', [CategoryController::class, 'create'])->name('category.create');
Route::post('/add-category', [CategoryController::class, 'store'])->name('category.store');

Route::get('/all-categories/', [CategoryController::class, 'index'])->name('category.index');
Route::get('/category/edit/{category}', [CategoryController::class, 'edit'])->name('category.edit');


