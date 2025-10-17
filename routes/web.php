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


Route::controller(ServicesController::class)->group(function () {
    Route::get('/Services', 'index')->name('services.index');
    Route::get('/Services/create', 'create')->name('services.create');
    Route::post('/Services', 'store')->name('services.store');
    Route::get('/Services/{id}/edit', 'edit')->name('services.edit');
    Route::patch('/Services/{id}', 'update')->name('services.update');
});



Route::controller(CategoriesController::class)->group(function () {
    Route::get('/Categories', 'index')->name('categories.index');
    Route::get('/Categories/create', 'create')->name('categories.create');
    Route::post('/Categories', 'store')->name('categories.store');
    Route::get('/Categories/{id}/edit', 'edit')->name('categories.edit');
    Route::patch('/Categories/{id}', 'update')->name('categories.update');
    Route::delete('/Categories/{id}', 'destroy')->name('categories.destroy');
});


Route::controller(ProjectsController::class)->group(function () {
    Route::get('/Projects', 'index')->name('projects.index');
    Route::get('/projects/{id}',  'show')->name('projects.show');
    Route::get('/Projects/create', 'create')->name('projects.create');
    Route::post('/Projects', 'store')->name('projects.store');
    Route::delete('projects/{id}', 'destroy')->name('projects.destroy');
});


Route::controller(ImageController::class)->group(function () {
    Route::get('/projects/{id}/images/create',  'create')->name('images.create');
    Route::delete('/projects/images/{image}',  'destroy')->name('images.destroy');
    Route::post('/projects/{id}/images', 'store')->name('images.store');
});


Route::controller(BriefController::class)->group(function () {
    Route::get('/Brief', 'index')->name('brief.index');
    Route::get('/Brief/{id}',  'show')->name('brief.show');
    Route::get('/brief/{id}/export',  'exportPdf')->name('brief.export');
    Route::get('/brief/{id}/pdf',  'exportPdf_Desinger')->name('brief_desinger.export');
    Route::post('/briefs/delete',  'delete')->name('brief.delete');
});


Route::controller(MessageController::class)->group(function () {
    Route::get('/messages',  'index')->name('messages.index');
    Route::get('/brief/export',  'exportPdf')->name('messages.export');
    Route::post('/messages/delete',  'destroy')->name('messages.destroy');
});



Route::controller(ClientController::class)->group(function () {
    Route::get('/client', 'index')->name('clients.index');
    Route::get('/client/create', 'create')->name('clients.create');
    Route::post('/client', 'store')->name('clients.store');
    Route::post('/client/delete', 'destroy')->name('clients.destroy');
});
