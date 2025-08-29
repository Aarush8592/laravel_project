<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BatmanController;
use App\Http\Controllers\SpecialWeaponController;

Route::get('/', function () {
    return view('welcome');
});
Route::get('/batman',[BatmanController::class,'index'])->name('batman.index');
Route::get('/batman/create',[BatmanController::class,'create'])->name('batman.create');
Route::get('/batman/{batman}',[BatmanController::class,'show'])->name('batman.show');
Route::post('/batman',[BatmanController::class,'store'])->name('batman.store');
Route::patch('/batman/{batman}',[BatmanController::class,'update'])->name('batman.update');
Route::get('/batman/update/{batman}',[BatmanController::class,'edit'])->name('batman.edit');
Route::delete('/batman/{batman}',[BatmanController::class,'delete'])->name('batman.delete');

Route::get('/weapon',[SpecialWeaponController::class,'index'])->name('weapon.index');
Route::get('/weapon/create',[SpecialWeaponController::class,'create'])->name('weapon.create');
Route::get('/weapon/{weapon}',[SpecialWeaponController::class,'show'])->name('weapon.show');
Route::get('/weapon/edit/{weapon}',[SpecialWeaponController::class,'edit'])->name('weapon.edit');
Route::patch('/weapon/{weapon}',[SpecialWeaponController::class,'update'])->name('weapon.update');
Route::post('/weapon',[SpecialWeaponController::class,'store'])->name('weapon.store');
Route::delete('/weapon/{weapon}',[SpecialWeaponController::class,'delete'])->name('weapon.delete');

