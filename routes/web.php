<?php

use App\Http\Controllers\TodoController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::prefix("todo")->group(function () {
    Route::get("/", [TodoController::class, "index"]);
    Route::post("/", [TodoController::class, "store"]);
    Route::post("/{todo}", [TodoController::class, "update"]);
    Route::delete("/{todo}", [TodoController::class, "destroy"]);
    
});

