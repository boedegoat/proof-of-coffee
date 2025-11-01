<?php

use Illuminate\Support\Facades\Route;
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

Route::post('/payment-proof', function (Request $request) {
    $validated = $request->validate([
        'method'        => 'required|in:qris',
        'amount_idr'    => 'required|integer|min:0',
        'proof'         => 'required|image|mimes:jpeg,png,jpg,webp|max:5120', // max 5MB
        'address'       => 'nullable|string|max:120',
        'network'       => 'nullable|string|max:80',
        'amount_crypto' => 'nullable|string|max:40',
    ]);

    // Simpan file ke disk 'public' → storage/app/public/payment_proofs/...
    $path = $request->file('proof')->store('payment_proofs', 'public');

    // Simpan meta sebagai log JSONL (tidak perlu DB)
    $meta = [
        'method'        => $validated['method'],
        'amount_idr'    => $validated['amount_idr'],
        'address'       => $request->input('address'),
        'network'       => $request->input('network'),
        'amount_crypto' => $request->input('amount_crypto'),
        'stored_at'     => now()->toISOString(),
        'file'          => $path,
        'ip'            => $request->ip(),
        'ua'            => $request->userAgent(),
    ];
    Storage::disk('local')->append('payment_proofs/log.jsonl', json_encode($meta));

    return response()->json([
        'ok'       => true,
        'file_url' => asset('storage/'.$path),
    ]);
});