<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\OrderController as WebOrderController;
use App\Http\Controllers\WelcomeController;
use App\Http\Controllers\ProfileController;
use App\Services\BlockchainClient;
use App\Support\PoCTokenFormatter;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::get("/", function () {
    return view("pages.home");
});

Route::get("/terms-and-conditions", function () {
    return view("pages.terms");
});

// AUTH
Route::get("/login", function () {
    return view("auth.login");
})->name("login");
Route::get("/verify-otp", function () {
    return view("auth.verify-otp");
})->name("verify-otp");

Route::post("/auth/login-otp", [AuthController::class, "loginOtp"]);
Route::post("/auth/verify-otp", [AuthController::class, "verifyOtp"]);
Route::post("/auth/logout", [AuthController::class, "logout"]);

// ORDER
Route::get("/order", function () {
    $products = \App\Models\Product::select(
        "id",
        "name",
        "description",
        "price_cents",
        "image_url",
        "type"
    )
        ->orderBy("id")
        ->get()
        ->map(function ($p) {
            return (object) [
                "id" => (int) $p->id,
                "name" => $p->name,
                "description" => $p->description,
                "price" => (int) $p->price_cents,
                "image" => $p->image_url,
                "type" => $p->type,
            ];
        });

    $pocTokenBalance = 0;
    $pocBalanceDisplay = "0.00";

    $user = Auth::user();
    if ($user && $user->wallet_address) {
        try {
            $rawBalance = app(BlockchainClient::class)->pocTokenBalanceOf(
                $user->wallet_address,
            );
            $pocTokenBalance = PoCTokenFormatter::toWholeTokens($rawBalance);
            $pocBalanceDisplay = PoCTokenFormatter::format($rawBalance);
        } catch (\Throwable $exception) {
            report($exception);
        }
    }

    return view("pages.order", compact("products", "pocTokenBalance", "pocBalanceDisplay"));
})->middleware("auth")->name("order");

Route::middleware("auth")->group(function () {
    Route::get("/welcome", [WelcomeController::class, "index"])->name("welcome");
    Route::post("/welcome", [WelcomeController::class, "store"])->name("welcome.store");
    Route::get("/profile", [ProfileController::class, "edit"])->name("profile.edit");
    Route::post("/profile", [ProfileController::class, "update"])->name("profile.update");
    Route::post("/orders", [WebOrderController::class, "store"])->name("orders.store");
    Route::get("/order-history", [WebOrderController::class, "history"])->name("orders.history");
    Route::get("/orders/{order}", [WebOrderController::class, "show"])->name("orders.show");
});


Route::get("/queue", function () {
    return view("pages.queue");
})->name("queue");

Route::post("/queue/advance", function (Request $request) {
    // TODO: Update status order di database
    return redirect()->route("queue")->with("status", "Order status updated");
})->name("queue.advance");

Route::post("/queue/reset", function (Request $request) {
    // TODO: Reset status order ke Waiting di database
    return redirect()->route("queue")->with("status", "Order status reset");
})->name("queue.reset");

Route::get("/transfer", function () {
    return view("pages.transfer");
})->name("transfer");

Route::post("/transfer", function (Request $request) {
    // Validasi
    $balance = 1500.5; // TODO: Ambil dari database/user wallet

    $request->validate(
        [
            "recipient" => "required|string",
            "amount" => ["required", "numeric", "min:0.01", "max:" . $balance],
        ],
        [
            "amount.max" => "Amount cannot exceed your available balance.",
        ],
    );

    // TODO: Integrate with blockchain/backend API untuk transfer ERC-20

    return redirect()
        ->route("transfer")
        ->with(
            "status",
            "Transfer successful! Transaction pending confirmation.",
        );
})->name("transfer.submit");
