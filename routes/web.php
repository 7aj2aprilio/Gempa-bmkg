<?php

use App\Http\Controllers\GempaController;
use Illuminate\Support\Facades\Route;

Route::get('/', [GempaController::class, 'index'])->name('gempa.index');
