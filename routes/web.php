<?php

use App\Http\Controllers\PostController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TitleController;

Route::get('/', function () {
    return view('welcome');
});

Route::resource('posts',PostController::class);

Route::get('form',[TitleController::class, 'viewForm'])->name('fromdata');
Route::post('store-form',[TitleController::class, 'storedata'])->name('form.store');

Route::get('index',[TitleController::class,'index'])->name('index');
Route::post('submit',[TitleController::class,'submit'])->name('submit');
Route::get('view/{id}',[TitleController::class,'view'])->name('view');
Route::get('edit/{id}',[TitleController::class,'edit'])->name('edit');
Route::post('update/{id}',[TitleController::class,'update'])->name('update');
Route::get('delete/{id}',[TitleController::class,'delete'])->name('delete');
Route::get('destroy/{id}',[TitleController::class,'destroy'])->name('destroy');
// Route::delete('/delete-file/{id}', [TitleController::class, 'deleteFile'])->name('deleteFile');
// Route::delete('destroy/{id}', [TitleController::class, 'destroy'])->name('destroy');