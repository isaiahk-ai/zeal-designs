<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\FurnitureController;
use App\Http\Controllers\EnquiryController;
use App\Http\Controllers\ProjectController;
use App\Http\Controllers\Admin\LoginController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\EnquiryController as AdminEnquiryController;
use App\Http\Controllers\Admin\ProjectController as AdminProjectController;


Route::view('/', 'pages.home')->name('home');
Route::view('/about', 'pages.about')->name('about');
Route::get('/interior-solutions', function () {
    return view('pages.interior', [
        'showcase' => App\Models\Project::whereIn('category', ['Interiors', 'Bathrooms'])
            ->orderBy('sort_order')
            ->take(6)
            ->get(),
    ]);
})->name('interior');
Route::view('/repairs', 'pages.repairs')->name('repairs');
Route::get('/our-work', [ProjectController::class, 'index'])->name('work');
Route::get('/our-work/{project}', [ProjectController::class, 'show'])->name('work.show');
Route::get('/contact', [EnquiryController::class, 'create'])->name('contact');
Route::post('/contact', [EnquiryController::class, 'store'])
    ->middleware('throttle:5,60')
    ->name('contact.store');
   

Route::middleware('auth')->prefix('admin')->name('admin.')->group(function () {
Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
Route::get('/enquiries', [AdminEnquiryController::class, 'index'])->name('enquiries.index');
Route::get('/enquiries/{enquiry}', [AdminEnquiryController::class, 'show'])->name('enquiries.show');
Route::delete('/enquiries/{enquiry}', [AdminEnquiryController::class, 'destroy'])->name('enquiries.destroy');
Route::get('/projects', [AdminProjectController::class, 'index'])->name('projects.index');
Route::get('/projects/create', [AdminProjectController::class, 'create'])->name('projects.create');
Route::post('/projects', [AdminProjectController::class, 'store'])->name('projects.store');
Route::get('/projects/{project}/edit', [AdminProjectController::class, 'edit'])->name('projects.edit');
Route::put('/projects/{project}', [AdminProjectController::class, 'update'])->name('projects.update');
Route::delete('/projects/{project}', [AdminProjectController::class, 'destroy'])->name('projects.destroy');

});

Route::get('/admin/login', [LoginController::class, 'create'])->name('login');
Route::post('/admin/login', [LoginController::class, 'store'])
    ->middleware('throttle:5,1');

Route::post('/admin/logout', [LoginController::class, 'destroy'])
    ->middleware('auth')
    ->name('logout');
// Temporary. Milestone 2 replaces this with a controller and database.
Route::get('/furniture', [FurnitureController::class, 'index'])->name('furniture.index');
Route::view('/privacy', 'pages.privacy')->name('privacy');