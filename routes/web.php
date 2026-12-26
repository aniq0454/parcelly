<?php

use Illuminate\Support\Facades\Route;

Route::get('/', fn () => redirect()->route('login'));

Route::get('/login', fn () => view('auth.login'))->name('login');
Route::get('/dashboard', fn () => view('dashboard'))->name('dashboard');
Route::get('/courier', fn () => view('courier.index'))->name('courier');
Route::get('/terminal', fn () => view('terminal.index'))->name('terminal');
Route::get('/admin', fn () => view('admin.index'))->name('admin');