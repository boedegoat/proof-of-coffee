<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;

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

Route::get('/order', function () {
    $products = collect([
        (object)['id'=>1,'name'=>'Americano','description'=>'Bold espresso with hot water.','price'=>25000,'stock'=>12,'image'=>null],
        (object)['id'=>2,'name'=>'Latte','description'=>'Espresso with silky steamed milk.','price'=>32000,'stock'=>7,'image'=>null],
        (object)['id'=>3,'name'=>'Cappuccino','description'=>'Espresso, foam and milk.','price'=>30000,'stock'=>5,'image'=>null],
        (object)['id'=>4,'name'=>'Mocha','description'=>'Chocolate + espresso + milk.','price'=>35000,'stock'=>5,'image'=>null],
        (object)['id'=>5,'name'=>'Cold Brew','description'=>'12h slow brewed coffee.','price'=>28000,'stock'=>3,'image'=>null],
        (object)['id'=>6,'name'=>'Croissant','description'=>'Buttery, flaky pastry.','price'=>18000,'stock'=>10,'image'=>null],
    ]);

    return view('pages.order', compact('products'));
})->name('order');

/* untuk kalau sudah jadi database
Route::get('/order', function () {
    $products = \App\Models\Product::select('id','name','description','price','stock','image')->latest()->get();
    return view('pages.order', compact('products'));
})->name('order');
*/