<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\ArticleController;

Route::get('/', function () {
    return redirect()->route('articles.index');
});

Auth::routes();

Route::middleware('auth')->group(function () {
    Route::resource('articles', ArticleController::class);
});
