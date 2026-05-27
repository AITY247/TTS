<?php

use App\Http\Controllers\AboutController;
use App\Http\Controllers\MainController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ProjectController;
use App\Http\Controllers\SkillController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::resource('skills', SkillController::class);
Route::resource('projects', ProjectController::class);
Route::resource('profiles', ProfileController::class);
Route::resource('abouts', AboutController::class);
Route::resource('home', MainController::class);