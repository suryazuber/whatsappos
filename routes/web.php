<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\SimulatorController;
use App\Http\Controllers\WebEntryController;

Route::get('/', [SimulatorController::class, 'index']);
Route::get('/simulate', function () {
    return redirect('/');
});
Route::post('/simulate', [SimulatorController::class, 'simulate'])->name('simulate');

// Alternate UI Routes
Route::get('/entries', [WebEntryController::class, 'index'])->name('entries.index');
Route::post('/entries/sale', [WebEntryController::class, 'storeSale'])->name('entries.sale.store');
Route::post('/entries/due', [WebEntryController::class, 'storeDue'])->name('entries.due.store');
Route::post('/entries/due/{due}/pay', [WebEntryController::class, 'markPaid'])->name('entries.due.pay');
