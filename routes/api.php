<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\ProductController;
use App\Http\Controllers\Api\OrderController;

Route::prefix("v1")->group(function () {
    // Products
    Route::get("/products", [ProductController::class, "index"]);
    Route::get("/products/{product}", [ProductController::class, "show"]);

    Route::middleware(["require-bearer-token", "auth:sanctum"])->group(
        function () {
            Route::post("/auth/logout", [AuthController::class, "logout"]);
            // Orders - user scoped
            Route::get("/orders", [OrderController::class, "index"]);
            Route::post("/orders", [OrderController::class, "store"]);
            Route::get("/orders/{order}", [OrderController::class, "show"]);

            // Orders - admin actions
            Route::middleware("can:manage-orders")->group(function () {
                Route::patch("/orders/{order}/status", [
                    OrderController::class,
                    "updateStatus",
                ]);
            });
        },
    );
});
