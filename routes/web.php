<?php

use Illuminate\Support\Facades\Route;

Route::livewire('/', 'pages::user.index')->name('user.index');
Route::livewire('/create-user', 'pages::user.create')->name('user.create');
Route::livewire('/edit-user/{id}', 'pages::user.edit')->name('user.edit');
