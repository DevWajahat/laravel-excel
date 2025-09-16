<?php

use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('upload',[UserController::class,'index'])->name('users.create');
Route::post('import-users',[UserController::class,'import'])->name('users.import');

