<?php

use App\Livewire\FormBuilder;
use App\Livewire\FormViewer;
use App\Livewire\FormList;
use Illuminate\Support\Facades\Route;

Route::get('/', FormList::class)->name('forms');
Route::get('/builder', FormBuilder::class)->name('builder');
Route::get('/form/{form}', FormViewer::class)->name('form.view');
