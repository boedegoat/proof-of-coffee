<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MailController;
use Illuminate\Http\Request;

Route::get('/', function () {
  return view('pages.home');
});

Route::get('/terms-and-conditions', function () {
  return view('pages.terms');
});

Route::get('/login', function () {
  return view('auth.login');
});

Route::post('/login', function (Request $r) {
    // TODO: ganti dengan logic auth
    return back()->with('status', 'Login form submitted');
});

Route::get('/register', function () {
  return view('auth.register');
});

Route::post('/register', function (Request $r) {
    // TODO: ganti dengan logic register
    return back()->with('status', 'Register form submitted');
});

Route::get("/send-mail", [MailController::class, "index"]);
