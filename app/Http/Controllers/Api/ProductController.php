<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $validated = $request->validate([
            'type' => ['nullable', 'in:coffee,donut,other'],
        ]);

        $query = Product::query();
        if (! empty($validated['type'])) {
            $query->where('type', $validated['type']);
        }

        return $query->orderBy('name')->paginate(20);
    }

    public function show(Product $product)
    {
        return $product;
    }
}
