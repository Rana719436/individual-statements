<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\InvoiceController;

Route::get('/', function () {
return view('welcome');
});

Route::get('/services', function () {
$services = \Illuminate\Support\Facades\DB::table('services')->get();
return view('services', ['services' => $services]);
});

Route::prefix('admin')->name('invoices.')->group(function () {
Route::get('/invoices/pending', [InvoiceController::class, 'pending'])->name('pending');
Route::get('/invoices/confirm/{invoice}', [InvoiceController::class, 'confirm'])->name('confirm');
Route::post('/invoices/confirm/{invoice}', [InvoiceController::class, 'doConfirm'])->name('doConfirm');
Route::get('/invoices', [InvoiceController::class, 'index'])->name('index');
Route::get('/invoices/create', [InvoiceController::class, 'create'])->name('create');
Route::post('/invoices', [InvoiceController::class, 'store'])->name('store');
Route::get('/invoices/{invoice}/edit', [InvoiceController::class, 'edit'])->name('edit');
Route::put('/invoices/{invoice}', [InvoiceController::class, 'update'])->name('update');
Route::delete('/invoices/{invoice}', [InvoiceController::class, 'destroy'])->name('destroy');
});