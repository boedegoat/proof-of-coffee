<?php

namespace App\View\Components\Layout;

use App\Services\BlockchainClient;
use App\Support\PoCTokenFormatter;
use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\Component;

class Navbar extends Component
{
    public ?string $userName;

    public ?string $walletAddress;

    public string $walletDisplay;

    public string $tokenBalanceDisplay;

    private string $tokenBalanceRaw = "0";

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
        $this->tokenBalanceRaw = $user
            ? $this->fetchTokenBalance($this->walletAddress)
            : "0";
        $this->tokenBalanceDisplay = PoCTokenFormatter::format($this->tokenBalanceRaw);

        if ($user) {
            $this->menuLinks = [
                [
                    "label" => "Profile",
                    "href" => route("profile.edit"),
                    "icon" => "profile",
                ],
                [
                    "label" => "Order History",
                    "href" => route("orders.history"),
                    "icon" => "orders",
                ],
            ];

            $isAdmin = (bool) ($user->is_admin ?? false);
            if ($isAdmin) {
                $this->menuLinks[] = [
                    "label" => "Queue",
                    "href" => route("queue"),
                    "icon" => "queue",
                ];
            }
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

    private function fetchTokenBalance(?string $walletAddress): string
    {
        if (!$walletAddress) {
            return "0";
        }

        try {
            return $this->blockchainClient->pocTokenBalanceOf($walletAddress);
        } catch (\Throwable $exception) {
            report($exception);

            return "0";
        }
    }
}
