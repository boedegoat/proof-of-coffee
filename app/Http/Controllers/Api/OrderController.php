<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class OrderController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();

        $query = Order::with('items.product')->orderByDesc('id');

        if (! $user->is_admin) {
            $query->where('user_id', $user->id);
        }

        return $query->paginate(20);
    }

    public function show(Request $request, Order $order)
    {
        $user = $request->user();
        if (! $user->is_admin && $order->user_id !== $user->id) {
            abort(403);
        }

        return $order->load('items.product');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'pickup_option' => ['required', Rule::in(['asap', 'later_today', 'tomorrow'])],
            'pickup_at' => ['nullable', 'date'],
            'items' => ['required', 'array', 'min:1'],
            'items.*.product_id' => ['required', 'integer', 'exists:products,id'],
            'items.*.quantity' => ['required', 'integer', 'min:1', 'max:50'],
        ]);

        $user = $request->user();

        return DB::transaction(function () use ($validated, $user) {
            $productIds = collect($validated['items'])->pluck('product_id')->all();
            $products = Product::whereIn('id', $productIds)->get()->keyBy('id');

            $subtotal = 0;
            foreach ($validated['items'] as $item) {
                $product = $products[$item['product_id']];
                $subtotal += $product->price_cents * $item['quantity'];
            }

            $order = Order::create([
                'user_id' => $user->id,
                'pickup_option' => $validated['pickup_option'],
                'pickup_at' => $validated['pickup_at'] ?? null,
                'status' => 'received',
                'subtotal_cents' => $subtotal,
                'total_cents' => $subtotal, // no taxes/fees yet
            ]);

            $itemsToCreate = [];
            foreach ($validated['items'] as $item) {
                $product = $products[$item['product_id']];
                $line = $product->price_cents * $item['quantity'];
                $itemsToCreate[] = [
                    'order_id' => $order->id,
                    'product_id' => $product->id,
                    'unit_price_cents' => $product->price_cents,
                    'quantity' => $item['quantity'],
                    'line_total_cents' => $line,
                    'created_at' => now(),
                    'updated_at' => now(),
                ];
            }

            OrderItem::insert($itemsToCreate);

            return $order->load('items.product');
        });
    }

    public function updateStatus(Request $request, Order $order)
    {
        $request->validate([
            'status' => ['required', Rule::in(['received', 'processed', 'completed'])],
        ]);

        $order->update(['status' => $request->input('status')]);

        return $order;
    }
}
