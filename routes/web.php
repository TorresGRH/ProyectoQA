<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\DB;

Route::get('/', function () {
    return view('welcome');
})->name('home');


Route::get('/consultaBD', function () {
    $users = DB::table('usuario')->get();
    return view('usuarios', ['users' => $users]);
});

