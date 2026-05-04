<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\ProprieteController;

Route::get('/', function () {
    return view('welcome');
});
Route::prefix('admin')->name('admin.')->group(function () {
    Route::resource('propriete', ProprieteController::class);
});
Route::prefix('client')->name('client.')->group(function (){

});
