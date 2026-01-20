<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TorpeController;
use App\Http\Controllers\TarnaController;

Route::get('/', function () {
    return view('welcome');
});


Route::get("/torpek", [TorpeController::class, "index"])->name("torpek.index");

Route::get("/torpek/create", [TorpeController::class, "create"])->name("torpek.create");

Route::post("/torpek", [TorpeController::class, "store"])->name("torpek.store");

Route::get("/tarnak", [TarnaController::class, "index"])->name("tarnak.index");

Route::get("/tarnak/create", [TarnaController::class, "create"])->name("tarnak.create");

Route::post("/tarnak", [TarnaController::class, "store"])->name("tarnak.store");
