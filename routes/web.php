<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

use App\Http\Controllers\ExpenseController;

Route::resource('expenses', ExpenseController::class);


Route::get('/', [ExpenseController::class, 'index'])->name('expenses.index');
Route::post('/add', [ExpenseController::class, 'store'])->name('expenses.store');
Route::delete('/delete/{expense}', [ExpenseController::class, 'destroy'])->name('expenses.destroy');
Route::get('/edit/{expense}', [ExpenseController::class, 'edit'])->name('expenses.edit');
Route::put('/update/{expense}', [ExpenseController::class, 'update'])->name('expenses.update');

