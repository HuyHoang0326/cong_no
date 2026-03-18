<?php

use App\Http\Controllers\CarController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DebtController;
use App\Http\Controllers\InvoiceController;
use App\Http\Controllers\InvoiceItemController;
use App\Http\Controllers\ParstController;
use App\Http\Controllers\ParstsCategoryController;
use Illuminate\Support\Facades\Route;

Route::get('/',[DashboardController::class, 'index'])->name('dashboard');
// ----------------search---------------------
Route::get('/cars/search-serial', [CarController::class, 'searchSerial']);
Route::get('/parsts/search-serial', [ParstController::class, 'searchSerial']);
Route::get('/customers/search', [CustomerController::class, 'searchName']);
// -----------resource--------------------
Route::resource('cars', CarController::class);
Route::resource('customers', CustomerController::class);
Route::resource('parsts', ParstController::class);
Route::resource('parstsCategory', ParstsCategoryController::class);
Route::resource('debts', DebtController::class);
Route::resource('invoices', InvoiceController::class);
Route::resource('invoiceItem', InvoiceItemController::class);


