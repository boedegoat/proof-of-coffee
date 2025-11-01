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

Route::get('/queue', function () {
  return view('pages.queue');
})->name('queue');

Route::post('/queue/advance', function (Request $request) {
  // TODO: Update status order di database
  return redirect()->route('queue')->with('status', 'Order status updated');
})->name('queue.advance');

Route::post('/queue/reset', function (Request $request) {
  // TODO: Reset status order ke Waiting di database
  return redirect()->route('queue')->with('status', 'Order status reset');
})->name('queue.reset');

Route::get('/transfer', function () {
  return view('pages.transfer');
})->name('transfer');

Route::post('/transfer', function (Request $request) {
  // Validasi
  $balance = 1500.50; // TODO: Ambil dari database/user wallet

  $request->validate([
    'recipient' => 'required|string',
    'amount' => ['required', 'numeric', 'min:0.01', 'max:' . $balance],
  ], [
    'amount.max' => 'Amount cannot exceed your available balance.',
  ]);

  // TODO: Integrate with blockchain/backend API untuk transfer ERC-20

  return redirect()->route('transfer')->with('status', 'Transfer successful! Transaction pending confirmation.');
})->name('transfer.submit');

Route::get('/order', function () {
  $products = \App\Models\Product::select('id', 'name', 'description', 'price_cents', 'image_url')
    ->orderBy('id')
    ->get()
    ->map(function ($p) {
      return (object) [
        'id' => (int) $p->id,
        'name' => $p->name,
        'description' => $p->description,
        // View expects `price` as an integer amount; use price_cents directly (IDR minor unit)
        'price' => (int) $p->price_cents,
        // View expects `image`; store filenames or paths in image_url
        'image' => $p->image_url,
      ];
    });

  return view('pages.order', compact('products'));
})->name('order');

/* untuk kalau sudah jadi database
Route::get('/order', function () {
    $products = \App\Models\Product::select('id','name','description','price','stock','image')->latest()->get();
    return view('pages.order', compact('products'));
})->name('order');
*/
