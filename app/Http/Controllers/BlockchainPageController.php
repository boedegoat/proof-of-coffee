<?php

namespace App\Http\Controllers;

use App\Services\BlockchainClient;
use Illuminate\Http\Request;

class BlockchainPageController extends Controller
{
    public function __invoke(Request $request, BlockchainClient $blockchainClient)
    {
        $user = $request->user();
        $walletAddress = $user?->wallet_address ?? null;
        $walletExplorerUrl = $walletAddress
            ? sprintf('https://arbiscan.io/address/%s', $walletAddress)
            : null;

        return view('pages.blockchain', [
            'userAddress' => $walletAddress,
            'userExplorerUrl' => $walletExplorerUrl,
            'vaultAddress' => config('services.blockchain.poc_vault_address'),
            'tokenAddress' => config('services.blockchain.poc_token_address'),
        ]);
    }
}
