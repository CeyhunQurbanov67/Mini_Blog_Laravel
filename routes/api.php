<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\ApiNewsController;

    Route::get("/news", [ApiNewsController::class, "index"])->name("api.news.index");
    Route::get("/news/{id}", [ApiNewsController::class, "show"])->name("api.news.show");
