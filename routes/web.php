<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MailController;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;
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
    $products = collect([
        (object)['id'=>1,'name'=>'Root Access','description'=>'Bold and energizing classic Americano coffee.','price'=>10000,'image'=>'rootaccess.jpg'],
        (object)['id'=>2,'name'=>'Arencrypt','description'=>'Creamy palm sugar coffee with Oatside milk, naturally sweet.','price'=>15000,'image'=>'arencrypt.jpg'],
        (object)['id'=>3,'name'=>'Buffer Overflow','description'=>'Ice cream coffee with a refreshing and sweet cold sensation.','price'=>20000,'image'=>'bufferoverflow.jpg'],
        (object)['id'=>4,'name'=>'Chocolate Debug','description'=>'Donuts with a rich, sweet chocolate flavor and topped with icing.','price'=>7000,'image'=>'chocolatedebug.jpg'],
        (object)['id'=>5,'name'=>'Blocknut','description'=>'A donut topped with crunchy chocolate and peanuts.','price'=>7000,'image'=>'blocknut.jpg'],
        (object)['id'=>6,'name'=>'Powder Proof','description'=>'Donuts sprinkled with powdered sugar.','price'=>7000,'image'=>'powderproof.jpg'],
        (object)['id'=>7,'name'=>'Cheese Chain','description'=>'Donuts with grated cheese and milk cream.','price'=>7000,'image'=>'cheesechain.jpg'],
    ]);
    return view('pages.order', compact('products'));  
})->name('order');

/* untuk kalau sudah jadi database
Route::get('/order', function () {
    $products = \App\Models\Product::select('id','name','description','price','stock','image')->latest()->get();
    return view('pages.order', compact('products'));
})->name('order');
*/
