<?php

namespace App\View\Components\Layout;

use App\Services\BlockchainClient;
use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\Component;

class Navbar extends Component
{
    private const TOKEN_DECIMALS = 18;
    private const BALANCE_PRECISION = 2;

    public ?string $userName;

    public ?string $walletAddress;

    public string $walletDisplay;

    public string $tokenBalanceDisplay;

    /**
     * @var array<int, array{label: string, href: string, icon: string}>
     */
    public array $menuLinks = [];

    public function __construct(private readonly BlockchainClient $blockchainClient)
    {
        $user = Auth::user();

        $this->userName = $user?->name;
        $this->walletAddress = $user?->wallet_address;
        $this->walletDisplay = $this->formatWalletAddress($this->walletAddress);
        $this->tokenBalanceDisplay = $user
            ? $this->resolveTokenBalance($this->walletAddress)
            : $this->formatZeroBalance();

        if ($user) {
            $this->menuLinks = [
                [
                    "label" => "Transfer Points",
                    "href" => route("transfer"),
                    "icon" => "transfer",
                ],
                [
                    "label" => "Profile",
                    "href" => url("/profile"),
                    "icon" => "profile",
                ],
                [
                    "label" => "Order History",
                    "href" => route("order"),
                    "icon" => "orders",
                ],
            ];
        }
    }

    public function render(): View|string|Closure
    {
        return view("components.layout.navbar");
    }

    private function formatWalletAddress(?string $address): string
    {
        if (!$address) {
            return "Wallet pending";
        }

        if (strlen($address) <= 10) {
            return $address;
        }

        return substr($address, 0, 6) . "..." . substr($address, -4);
    }

    private function resolveTokenBalance(?string $walletAddress): string
    {
        if (!$walletAddress) {
            return $this->formatZeroBalance();
        }

        try {
            $raw = $this->blockchainClient->pocTokenBalanceOf($walletAddress);
            return $this->formatTokenBalance($raw);
        } catch (\Throwable $exception) {
            report($exception);

            return "—";
        }
    }

    private function formatTokenBalance(string $rawValue): string
    {
        if ($rawValue === "" || !ctype_digit($rawValue)) {
            return $rawValue;
        }

        $rawValue = ltrim($rawValue, "0");
        if ($rawValue === "") {
            return $this->formatZeroBalance();
        }

        $decimals = self::TOKEN_DECIMALS;

        if ($decimals === 0) {
            return $this->formatThousands($rawValue);
        }

        if (strlen($rawValue) <= $decimals) {
            $rawValue = str_pad($rawValue, $decimals + 1, "0", STR_PAD_LEFT);
        }

        $intPart = substr($rawValue, 0, -$decimals) ?: "0";
        $fraction = substr($rawValue, -$decimals);

        $precision = max(self::BALANCE_PRECISION, 0);
        if ($precision === 0) {
            return $this->formatThousands(ltrim($intPart, "0") ?: "0");
        }

        $fraction = substr($fraction, 0, $precision);
        $fraction = str_pad($fraction, $precision, "0");

        $intFormatted = $this->formatThousands(ltrim($intPart, "0") ?: "0");

        return $intFormatted . "." . $fraction;
    }

    private function formatZeroBalance(): string
    {
        if (self::BALANCE_PRECISION <= 0) {
            return "0";
        }

        return "0." . str_repeat("0", self::BALANCE_PRECISION);
    }

    private function formatThousands(string $value): string
    {
        return preg_replace("/\B(?=(\d{3})+(?!\d))/", ",", $value) ?? $value;
    }
}
