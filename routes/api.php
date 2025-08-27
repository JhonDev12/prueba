<?php

use App\Http\Controllers\TaskController;
use App\Http\Controllers\UsuarioController;
use Illuminate\Support\Facades\Route;


Route::get('usuarios',[UsuarioController::class,'index']);


Route::resource('tareas', TaskController::class)->except('edit','show','create');





