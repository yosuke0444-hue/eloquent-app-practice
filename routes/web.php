<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PostController;

Route::get('/posts',[PostController::class,'index'])->name('in');
Route::get('/posts/create',[PostController::class,'create']);
Route::Post('/posts',[PostController::class,'store']);
Route::get('/posts/{id}/edit',[PostController::class,'edit']);
Route::put('/posts/{id}',[PostController::class,'update']);
Route::delete('/posts/{id}',[PostController::class,'destroy']);
