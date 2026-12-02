
<?php

use App\Http\Controllers\DebtorController;
use App\Http\Controllers\LoanController;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/loans');

Route::get('/loans', [LoanController::class, 'index'])
    ->name('loans.index');

Route::get('/loans/{loan}', [LoanController::class, 'show'])
    ->name('loans.show');

Route::resource('debtors', DebtorController::class)
    ->only(['index', 'show']);
