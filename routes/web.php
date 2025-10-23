<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
  return view('pages.home');
});

Route::get('/terms-and-conditions', function () {
  return view('pages.terms');
});

Route::get('/wallet', function () {
  return view('pages.wallet');
});
