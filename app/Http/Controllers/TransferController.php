<?php

namespace App\Http\Controllers;

use App\Services\BlockchainClient;
use App\Support\PoCTokenFormatter;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\ValidationException;

class TransferController extends Controller
{
    public function show(Request $request, BlockchainClient $blockchainClient)
    {
        $user = $request->user();
        $walletToken = $request->cookie('wallet_token');

        $rawBalance = "0";
        if ($user?->wallet_address && $walletToken) {
            try {
                $rawBalance = $blockchainClient->pocTokenBalanceOf($user->wallet_address);
            } catch (\Throwable $exception) {
                Log::warning('Unable to fetch PoC balance', ['error' => $exception->getMessage()]);
            }
        }

        $balanceDisplay = PoCTokenFormatter::format($rawBalance, 2);
        $balanceRawInt = (int) $rawBalance;
        $walletExplorerUrl = $user?->wallet_address
            ? sprintf('https://arbiscan.io/address/%s', $user->wallet_address)
            : null;

        return view('pages.transfer', [
            'balanceDisplay' => $balanceDisplay,
            'balanceRaw' => $balanceRawInt,
            'walletExplorerUrl' => $walletExplorerUrl,
            'walletAddress' => $user?->wallet_address,
        ]);
    }

    public function store(Request $request, BlockchainClient $blockchainClient)
    {
        $user = $request->user();
        $walletToken = $request->cookie('wallet_token');

        if (! $user?->wallet_address || ! $walletToken) {
            throw ValidationException::withMessages([
                'recipient' => 'Wallet session missing. Please log in again.',
            ]);
        }

        $rawBalance = "0";
        try {
            $rawBalance = $blockchainClient->pocTokenBalanceOf($user->wallet_address);
        } catch (\Throwable $exception) {
            report($exception);
        }
        $availableRaw = (int) $rawBalance;

        $validated = $request->validate([
            'recipient' => ['required', 'regex:/^0x[a-fA-F0-9]{40}$/'],
            'amount' => ['required', 'numeric', 'min:0.01'],
        ]);

        if (strcasecmp($validated['recipient'], $user->wallet_address) === 0) {
            throw ValidationException::withMessages([
                'recipient' => 'You cannot transfer tokens to the same wallet.',
            ]);
        }

        $amountRaw = $this->toRawTokenValue((float) $validated['amount']);
        if ($amountRaw > $availableRaw) {
            throw ValidationException::withMessages([
                'amount' => 'Amount exceeds available balance.',
            ]);
        }

        try {
            $permit = $blockchainClient->signTypedDataForPoCPermit(
                $walletToken,
                $user->wallet_address,
                (string) $amountRaw,
            );

            $txHash = $blockchainClient->vaultTransferUserPoints(
                $user->wallet_address,
                $validated['recipient'],
                (string) $amountRaw,
                (int) $permit['v'],
                (string) $permit['r'],
                (string) $permit['s'],
            );
        } catch (\Throwable $exception) {
            report($exception);
            throw ValidationException::withMessages([
                'recipient' => 'Transfer failed. Please try again in a moment.',
            ]);
        }

        return redirect()
            ->route('transfer')
            ->with('status', 'Transfer submitted on-chain!')
            ->with('tx_hash', $txHash);
    }

    private function toRawTokenValue(float $tokens): int
    {
        return (int) round($tokens * (10 ** PoCTokenFormatter::TOKEN_DECIMALS));
    }
}
