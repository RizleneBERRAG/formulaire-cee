<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\FormulaireCeeController;

Route::get('/', [FormulaireCeeController::class, 'index'])->name('formulaire.index');

Route::post('/generer-pdf', [FormulaireCeeController::class, 'genererPdf'])->name('formulaire.pdf');
