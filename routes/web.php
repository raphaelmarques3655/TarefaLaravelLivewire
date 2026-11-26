<?php

use App\Livewire\CadastroUsuario;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/cadastro', CadastroUsuario::class);
