<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\inventory\AdminController;
use App\Http\Controllers\inventory\AssetController;
use App\Http\Controllers\inventory\DeskController;
use Barryvdh\DomPDF\Facade\Pdf;
Route::get("",function(){
    return redirect(route('auth'));
});
Route::any('auth',[AuthController::class, 'login'])->middleware(['web','unAuthedUser'])->name("auth");
Route::any('migration',function(){
    Artisan::call('migrate');
});
Route::any('link',function(){
    Artisan::call('storage:link');
});
Route::get('restricted', function () {
    return view('restricted');
})->name("restricted"); 
Route::prefix('main')->middleware(['web','authedUser'])->controller(AdminController::class)->group(function () {
    Route::get('', 'dashboard')->name('dashboard');
    Route::get("logout",[AuthController::class, 'logout'])->name("logout");
    Route::get('ticket', 'ticket')->name('ticket');
    Route::prefix('category')->group(function () {
        Route::any('','category')->name('category');
        Route::get('delete/{id}', 'remove_category')->name('remove_category');
    });
    Route::prefix('maker')->group(function () {
        Route::any('','brand')->name('brand');
        Route::get('delete/{id}', 'remove_brand')->name('remove_brand');
    });
    Route::prefix('assets')->controller(AssetController::class)->group(function () {
        Route::get('','all')->name('assets');
        Route::any('add', 'add')->name('add_asset');
        Route::get('{id}/view', 'view')->name('asset_view');
        Route::any('{id}/manage/{asset_id}', 'history')->name('history_asset');
    });
    Route::prefix('desk')->controller(DeskController::class)->group(function () {
        Route::any('','get')->name('desk');
        Route::any('add', 'add')->name('add_desk');
        Route::prefix('manage/{id}')->group(function () {
            Route::get('', 'manage')->name('manage_desk');
            Route::any('move-desk', 'move')->name('move_desk');
            Route::any('unassign-desk', 'unassign_desk')->name('unassign_desk');
            Route::any('assign-desk', 'assign_desk')->name('assign_desk');
            Route::any('assign-assets', 'assign_assets')->name('assign_assets');
            Route::any('unassign-assets', 'unassign_assets')->name('unassign_assets');
            Route::any('relocate-desk', 'relocate_desk')->name('relocate_desk');
        });
    });
});