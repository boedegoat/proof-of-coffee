<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class RatesController extends Controller
{
    private $baseUrl = "https://pro-api.coinmarketcap.com/v2";

    public function conversion(Request $request)
    {
        $validated = $request->validate([
            'from' => ['required', 'string'],
            'to' => ['required', 'string'],
            'amount' => ['required', 'numeric'],
        ]);

        $client = Http::baseUrl($this->baseUrl)
            ->withHeader("X-CMC_PRO_API_KEY", env("COINMARKETCAP_API_KEY"))
            ->timeout(20)
            ->retry(3, 250);

        $res = $client->get("/tools/price-conversion?amount={$validated['amount']}&symbol={$validated['from']}&convert={$validated['to']}");
        $res->throw();
        return $res->json();
    }
}
