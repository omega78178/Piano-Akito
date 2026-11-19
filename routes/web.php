<?php

use App\Http\Controllers\ContactController;
use App\Http\Controllers\NewsController;
use App\Http\Controllers\SheetController;
use App\Http\Controllers\Admin\SheetController as AdminSheetController;
use App\Http\Controllers\Admin\NewsController as AdminNewsController;
use App\Models\News;
use Illuminate\Support\Facades\Route;


Route::get('/', function () {
    $news = News::all();
    return view('welcome', compact('news'));
});

Route::get('/about', function () {
    return view('about');
});

Route::get('/contact', function () {
    return view('contact');
});

Route::post('/contact', [ContactController::class, 'submit'])->middleware('throttle:5,1');

Route::resource('news', NewsController::class)->only(['index', 'show']);

Route::resource('sheets', SheetController::class)->only(['index', 'show']);
Route::get('sheet-search', [SheetController::class, 'search'])->name('sheet.search');


Route::prefix('admin')
        ->name('admin.')
        ->middleware('admin.basic')
        ->group(function () {
        Route::get('/', function () {
            return view('admin.dashboard', [
                'newsCount'    => News::count(),
                'sheetCount'   => \App\Models\Sheet::count(),
                'latestNews'   => News::latest()->take(5)->get(),
                'latestSheets' => \App\Models\Sheet::latest()->take(5)->get(),
            ]);
        })->name('dashboard');

        Route::resource('sheets', AdminSheetController::class)->except(['show']);
        Route::resource('news', AdminNewsController::class)->except(['show']);
    });



