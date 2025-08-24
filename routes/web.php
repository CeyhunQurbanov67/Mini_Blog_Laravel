<?php
use App\Http\Controllers\NewsController;
use App\Http\Controllers\AuthController;

Route::middleware(["auth"])->group(function(){
    Route::get("/news",[NewsController::class,"index"])->name("news.index");
    Route::get("/news/create",[NewsController::class,"create"])->name("news.create");
    Route::post("/news",[NewsController::class,"save"])->name("news.save");
    Route::get("/news/edit/{id}",[NewsController::class,"edit"])->name("news.edit");
    Route::post("/news/update/{id}",[NewsController::class,"update"])->name("news.update");
    Route::delete("/news/delete/{id}",[NewsController::class,"delete"])->name("news.delete");
});

Route::get("/login",[AuthController::class,"index"])->name("login");
Route::post("/login",[AuthController::class,"login_post"])->name("login.post");
Route::get("/register",[AuthController::class,"register"])->name("register.index");
Route::post("/register",[AuthController::class,"register_post"])->name("register.post");
Route::post("/cixis",[AuthController::class,"cixis"])->name("news.cixis");



