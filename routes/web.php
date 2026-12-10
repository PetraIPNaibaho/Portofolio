<?php

use App\Http\Controllers\PortfolioController;
use Illuminate\Support\Facades\Route;

Route::get('/', [PortfolioController::class, 'index'])->name('portfolio.index');
Route::post('/comments', [PortfolioController::class, 'storeComment'])->name('portfolio.comments.store');
Route::post('/contact', [PortfolioController::class, 'storeMessage'])->name('portfolio.contact.store');
