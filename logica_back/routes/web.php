<?php


use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MerchController;

Route::get('/merch', [MerchController::class, 'mostrar'])->name('merch.mostrar');
Route::post('/merch', [MerchController::class, 'procesar'])->name('merch.procesar');

?>
