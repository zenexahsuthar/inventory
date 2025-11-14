<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\inventory\AuthController;
use App\Http\Controllers\inventory\AdminController;
use App\Http\Controllers\inventory\AssetController;
use App\Http\Controllers\inventory\DeskController;

use App\Http\Middleware\inventory\AuthedAdmin;
use App\Http\Middleware\inventory\UnauthedAdmin;

Route::get('/', function () {
    return redirect(route('dashboard'));
});
Route::get('restricted', function () {
    return view('restricted');
})->name("restricted");
