<?php

use Illuminate\Support\Facades\Route;
use App\Models\role;
use App\Models\Users;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\UserController;



Route::get('/', function () {
    return view('pages.dashBoard');
});
Route::get('/dashBoard', function () {
    return view('pages.dashBoard');
});




Route::get('/units', [UnitController::class, 'index'])->name('units.index');
Route::get('/units/create', [UnitController::class, 'create'])->name('units.create');
Route::post('/units', [UnitController::class, 'store'])->name('units.store');
Route::get('/units/show/{id}', [UnitController::class, 'show'])->name('units.show');
Route::get('/units/edit/{id}', [UnitController::class, 'edit'])->name('units.edit');
Route::patch('/units/update/{id}', [UnitController::class, 'update'])->name('units.update');
Route::delete('/units/{id}', [UnitController::class, 'destroy'])->name('units.destroy');

