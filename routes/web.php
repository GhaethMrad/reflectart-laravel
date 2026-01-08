<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Web\BriefController;
use App\Http\Controllers\Web\CategoriesController;
use App\Http\Controllers\Web\ClientController;
use App\Http\Controllers\Web\InformationController;
use App\Http\Controllers\Web\ProjectsController;
use App\Http\Controllers\Web\ServicesController;
use App\Http\Controllers\Web\ImageController;
use App\Http\Controllers\Web\PublicController;
use App\Http\Middleware\Authenticate;
use App\Http\Controllers\Web\MessageController;



Route::controller(PublicController::class)->group(function () {
    Route::get('/', 'index')->middleware(Authenticate::class)->name('home');
});


Route::controller(LoginController::class)->group(function () {
    Route::get('/login',  'showLoginForm')->name('login');
    Route::post('/login', 'login');
    Route::post('/logout', 'logout')->name('logout');
});


Route::controller(InformationController::class)->group(function () {
    Route::get('/public_information', 'index')->name('public_information.index');
    Route::patch('/public_information/{Information}', 'update')->name('public_information.update');
});


Route::resource('services', ServicesController::class)->except(['show','destroy']);



Route::controller(CategoriesController::class)->group(function () {
    // legacy grouped routes replaced by resource route below
});

Route::resource('categories', CategoriesController::class)->except(['show']);


Route::resource('projects', ProjectsController::class)->except(['edit', 'update']);


Route::resource('projects.images', ImageController::class)->only(['create','store','destroy']);


Route::resource('briefs', BriefController::class)->only(['index','show']);
Route::get('briefs/{brief}/export', [BriefController::class, 'exportPdf'])->name('briefs.export');
Route::get('briefs/{brief}/designer-export', [BriefController::class, 'exportPdf_Desinger'])->name('briefs.export_designer');
Route::post('briefs/delete', [BriefController::class, 'delete'])->name('briefs.delete');


Route::controller(MessageController::class)->group(function () {
    // legacy group replaced below
});

Route::resource('messages', MessageController::class)->only(['index']);
Route::get('messages/export', [MessageController::class, 'exportPdf'])->name('messages.export');
Route::post('messages/delete', [MessageController::class, 'destroy'])->name('messages.destroy');


Route::resource('clients', ClientController::class)->only(['index','create','store','destroy']);
