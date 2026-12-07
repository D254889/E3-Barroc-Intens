<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});
Route::view('/finance/dashboard', 'Finance.dashboard')
    ->name('finance.dashboard');

Route::view('/inkoop/dashboard', 'Inkoop.dashboard')
    ->name('inkoop.dashboard');

Route::view('/maintenance/dashboard', 'Maintenance.dashboard')
    ->name('maintenance.dashboard');

Route::view('/sales/dashboard', 'Sales.dashboard')
    ->name('sales.dashboard');