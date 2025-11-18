<?php

namespace App\Services;

use App\Support\Eip712;
use Illuminate\Support\Facades\Http;

class BlockchainClient
{
    public function __construct(
        private readonly string $baseUrl,
        private readonly string $clientSecret,
        private readonly string $rpcUrl,
        private readonly string $chainId,
        private readonly string $pocVaultAddress,
        private readonly string $pocTokenAddress,
        private readonly string $pocTokenName,
        private readonly string $pocTokenVersion,
        private readonly string $ownerPrivateKey,
        private readonly string $ownerAddress,
    ) {}

    public static function make(): self
    {
        return new self(
            baseUrl: rtrim(
                (string) config("services.blockchain.xellar_base_url"),
                "/",
            ),
            clientSecret: config("services.blockchain.xellar_client_secret"),
            rpcUrl: config("services.blockchain.rpc_url"),
            chainId: config("services.blockchain.chain_id"),
            pocVaultAddress: config("services.blockchain.poc_vault_address"),
            pocTokenAddress: config("services.blockchain.poc_token_address"),
            pocTokenName: config("services.blockchain.poc_token_name"),
            pocTokenVersion: config("services.blockchain.poc_token_version"),
            ownerPrivateKey: config("services.blockchain.owner_private_key"),
            ownerAddress: config("services.blockchain.owner_address"),
        );
    }

    public function login(string $email)
    {
        $req = [
            "email" => $email,
        ];

        $client = Http::baseUrl($this->baseUrl)
            ->withHeader("x-client-secret", $this->clientSecret)
            ->timeout(20)
            ->retry(3, 250);

        $res = $client->post("/auth/login-otp", $req);
        $res->throw();
        return $res->json("data");
    }

    public function verifyOtp(string $verificationToken, string $otp)
    {
        $req = [
            "verificationToken" => $verificationToken,
            "otp" => $otp,
        ];

        $client = Http::baseUrl($this->baseUrl)
            ->withHeader("x-client-secret", $this->clientSecret)
            ->timeout(20)
            ->retry(3, 250);

        $res = $client->post("/auth/verify-otp", $req);
        $res->throw();
        return $res->json("data");
    }

    public function createWallet(string $accessToken)
    {
        $client = Http::baseUrl($this->baseUrl)
            ->withToken($accessToken)
            ->withHeader("x-client-secret", $this->clientSecret)
            ->timeout(20)
            ->retry(3, 250);

        $res = $client->send("POST", "/account/create", [
            "json" => new \stdClass(),
        ]);
        $res->throw();
        return $res->json("data");
    }

    public function getWallet(string $walletToken)
    {
        $client = Http::baseUrl($this->baseUrl)
            ->withToken($walletToken)
            ->withHeader("x-client-secret", $this->clientSecret)
            ->timeout(20)
            ->retry(3, 250);

        $res = $client->get("/wallet/address");
        $res->throw();
        return $res->json("data");
    }

    public function signTypedDataForPoCPermit(
        string $walletToken,
        string $owner,
        string $value,
    ) {
        $nonce = $this->pocTokenNonces($owner);

        $typedJson = Eip712::buildPermitTypedDataJson(
            $this->chainId,
            $this->pocTokenAddress,
            $owner,
            $this->pocVaultAddress,
            $value,
            $nonce,
            "0xffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffff", // deadline
            $this->pocTokenName,
            $this->pocTokenVersion,
        );

        $req = [
            "data" => $typedJson,
            "chainId" => $this->chainId,
        ];

        $client = Http::baseUrl($this->baseUrl)
            ->withToken($walletToken)
            ->withHeader("x-client-secret", $this->clientSecret)
            ->timeout(20)
            ->retry(3, 250);

        $res = $client->post("/wallet/sign-typed-data", $req);
        $res->throw();
        $sig = (string) $res->json("data.signature");

        $hex = strtolower(substr($sig, 2));
        $bin = hex2bin($hex);
        if ($bin === false || strlen($bin) < 65) {
            throw new \RuntimeException("Invalid signature returned");
        }
        $r = "0x" . bin2hex(substr($bin, 0, 32));
        $s = "0x" . bin2hex(substr($bin, 32, 32));
        $v = ord(substr($bin, 64, 1));

        return [
            "v" => $v,
            "r" => $r,
            "s" => $s,
            "signature" => "0x" . $hex,
        ];
    }

    public function pocTokenBalanceOf(string $owner): string
    {
        return (string) $this->callPoCToken("balanceOf", [$owner]);
    }

    public function pocTokenNonces(string $owner): string
    {
        return (string) $this->callPoCToken("nonces", [$owner]);
    }

    public function vaultUsePoints(
        string $user,
        string $points,
        int|string $v,
        string $r,
        string $s,
        array $overrides = [],
    ): string {
        $rHex = str_starts_with($r, "0x") ? $r : "0x" . $r;
        $sHex = str_starts_with($s, "0x") ? $s : "0x" . $s;
        return $this->sendPoCVault(
            "usePoints",
            [$user, (string) $points, (int) $v, $rHex, $sHex],
            $overrides,
        );
    }

    public function vaultMarkOrderCompleted(
        string $user,
        string $claimAmount,
        string $burnAmount,
        array $overrides = [],
    ): string {
        return $this->sendPoCVault(
            "markOrderCompleted",
            [$user, (string) $claimAmount, (string) $burnAmount],
            $overrides,
        );
    }

    public function vaultTransferUserPoints(
        string $from,
        string $to,
        string $amount,
        int|string $v,
        string $r,
        string $s,
        array $overrides = [],
    ): string {
        $rHex = str_starts_with($r, "0x") ? $r : "0x" . $r;
        $sHex = str_starts_with($s, "0x") ? $s : "0x" . $s;
        return $this->sendPoCVault(
            "transferUserPoints",
            [$from, $to, (string) $amount, (int) $v, $rHex, $sHex],
            $overrides,
        );
    }

    public function callPoCToken(string $method, array $params): string
    {
        $result = $this->callContract(
            __DIR__ . "/../../abis/PoCToken.abi.json",
            $this->pocTokenAddress,
            $method,
            $params,
        );
        // web3p returns array of BigNumber or string
        if (is_array($result) && isset($result[0])) {
            $v = $result[0];
            if (is_object($v) && method_exists($v, "toString")) {
                return (string) $v->toString();
            }
            return (string) $v;
        }
        if (is_object($result) && method_exists($result, "toString")) {
            return (string) $result->toString();
        }
        return (string) $result;
    }

    public function sendPoCVault(
        string $method,
        array $params,
        array $overrides = [],
    ): string {
        $abi = __DIR__ . "/../../abis/PoCVault.abi.json";
        return $this->sendContract(
            $abi,
            $this->pocVaultAddress,
            $method,
            $params,
            $overrides,
        );
    }

    public function callContract(
        string $abiPathOrJson,
        string $contractAddress,
        string $method,
        array $params = [],
    ) {
        if (!class_exists("Web3\\Web3")) {
            throw new \RuntimeException(
                "Missing web3p/web3.php. Install: composer require web3p/web3.php",
            );
        }
        [$provider, $contract] = $this->makeWeb3Contract($abiPathOrJson);
        $c = $contract->at($contractAddress);
        $result = null;
        $error = null;
        $args = $params;
        $args[] = function ($err, $res) use (&$result, &$error) {
            if ($err !== null) {
                $error = $err;
                return;
            }
            $result = $res;
        };
        $c->call($method, ...$args);
        if ($error) {
            throw new \RuntimeException(
                is_string($error) ? $error : json_encode($error),
            );
        }
        return $result;
    }

    public function sendContract(
        string $abiPathOrJson,
        string $contractAddress,
        string $method,
        array $params = [],
        array $overrides = [],
    ): string {
        if (!class_exists("Web3\\Web3")) {
            throw new \RuntimeException(
                "Missing web3p/web3.php. Install: composer require web3p/web3.php",
            );
        }
        [$provider, $contract] = $this->makeWeb3Contract($abiPathOrJson);
        $c = $contract->at($contractAddress);
        $data = $c->getData($method, ...$params);
        if (!str_starts_with($data, "0x") && !str_starts_with($data, "0X")) {
            $data = "0x" . $data;
        }

        $from = (string) ($overrides["from"] ?? ($this->ownerAddress ?? ""));
        if ($from === "") {
            throw new \RuntimeException(
                "OWNER_ADDRESS missing in config/services.blockchain.owner_address",
            );
        }

        // Fetch nonce/gasPrice/gas if not provided
        $nonce =
            $overrides["nonce"] ??
            $this->rpc("eth_getTransactionCount", [$from, "pending"]);
        $gasPrice = $overrides["gasPriceWei"] ?? $this->rpc("eth_gasPrice", []);
        $estimate =
            $overrides["gas"] ??
            $this->rpc("eth_estimateGas", [
                [
                    "from" => $from,
                    "to" => $contractAddress,
                    "data" => $data,
                ],
            ]);

        return $this->signAndSendLegacyTransaction([
            "nonce" => $nonce,
            "to" => $contractAddress,
            "valueWei" => $overrides["valueWei"] ?? "0x0",
            "gas" => $estimate,
            "gasPriceWei" => $gasPrice,
            "data" => $data,
        ]);
    }

    public function signAndSendLegacyTransaction(array $tx): string
    {
        $priv = $this->ownerPrivateKey;

        if (!class_exists("Web3p\\EthereumTx\\Transaction")) {
            throw new \RuntimeException(
                "Missing web3p/ethereum-tx. Install: composer require web3p/ethereum-tx",
            );
        }

        $nonceHex = self::to0xHex($tx["nonce"] ?? null);
        $to = (string) ($tx["to"] ?? "");
        $valueHex = self::to0xHex($tx["valueWei"] ?? "0");
        $gasHex = self::to0xHex($tx["gas"] ?? null);
        $gasPriceHex = self::to0xHex($tx["gasPriceWei"] ?? null);
        $data = (string) ($tx["data"] ?? "0x");
        if ($nonceHex === null || $gasHex === null || $gasPriceHex === null) {
            throw new \InvalidArgumentException(
                "nonce, gas, and gasPriceWei are required",
            );
        }

        $params = [
            "nonce" => $nonceHex,
            "to" => $to,
            "value" => $valueHex,
            "gas" => $gasHex,
            "gasPrice" => $gasPriceHex,
            "data" => $data,
            "chainId" => (int) $this->chainId,
        ];

        $cls = "Web3p\\EthereumTx\\Transaction";
        /** @var object $txObj */
        $txObj = new $cls($params);
        $signed = "0x" . $txObj->sign($priv);

        // Broadcast
        $payload = [
            "jsonrpc" => "2.0",
            "id" => 1,
            "method" => "eth_sendRawTransaction",
            "params" => [$signed],
        ];

        $req = Http::withHeaders($this->rpcHeaders())
            ->timeout(20)
            ->retry(3, 250)
            ->post($this->rpcUrl, $payload);

        $req->throw();
        $body = $req->json();
        if (isset($body["error"])) {
            throw new \RuntimeException(
                "eth_sendRawTransaction error: " . json_encode($body["error"]),
            );
        }
        return (string) ($body["result"] ?? "");
    }

    private function makeWeb3Contract(string $abiPathOrJson): array
    {
        $rmCls = "Web3\\RequestManagers\\HttpRequestManager";
        $provCls = "Web3\\Providers\\HttpProvider";
        $web3Cls = "Web3\\Web3";
        $contractCls = "Web3\\Contract";

        $manager = new $rmCls($this->rpcUrl, 20);
        $provider = new $provCls($manager);
        $web3 = new $web3Cls($provider);

        $abi = $this->loadAbi($abiPathOrJson);
        $contract = new $contractCls($web3->getProvider(), $abi);
        return [$provider, $contract];
    }

    private function loadAbi(string $abiPathOrJson): string
    {
        if (
            str_starts_with($abiPathOrJson, "{") ||
            str_starts_with($abiPathOrJson, "[")
        ) {
            return $abiPathOrJson;
        }
        if (is_file($abiPathOrJson)) {
            $json = file_get_contents($abiPathOrJson);
            if ($json === false) {
                throw new \RuntimeException(
                    "Failed to read ABI file: " . $abiPathOrJson,
                );
            }
            return $json;
        }
        throw new \InvalidArgumentException(
            "ABI must be JSON string or path to file",
        );
    }

    private function rpc(string $method, array $params)
    {
        $payload = [
            "jsonrpc" => "2.0",
            "id" => 1,
            "method" => $method,
            "params" => $params,
        ];
        $req = Http::withHeaders($this->rpcHeaders())
            ->timeout(20)
            ->retry(3, 250)
            ->post($this->rpcUrl, $payload);
        $req->throw();
        $body = $req->json();
        if (isset($body["error"])) {
            throw new \RuntimeException(
                $method . " error: " . json_encode($body["error"]),
            );
        }
        return $body["result"] ?? null;
    }

    private function rpcHeaders(): array
    {
        $headers = ["Content-Type" => "application/json"];
        $clientId =
            (string) (config("services.blockchain.rpc_client_id") ?? "");
        if ($clientId !== "") {
            $headers["x-client-id"] = $clientId;
        }
        $extra = (string) (config("services.blockchain.rpc_headers") ?? "");
        if ($extra !== "") {
            $decoded = json_decode($extra, true);
            if (is_array($decoded)) {
                $headers = array_merge($headers, $decoded);
            }
        }
        return $headers;
    }

    private static function to0xHex($v): ?string
    {
        if ($v === null) {
            return null;
        }
        if (
            is_string($v) &&
            (str_starts_with($v, "0x") || str_starts_with($v, "0X"))
        ) {
            return $v;
        }
        if (is_int($v)) {
            return "0x" . dechex($v);
        }
        $s = trim((string) $v);
        if ($s === "") {
            return "0x0";
        }
        if (ctype_digit($s)) {
            if (function_exists("gmp_init")) {
                return "0x" . gmp_strval(gmp_init($s, 10), 16);
            }
            return "0x" . dechex((int) $s);
        }
        return $s; // assume already hex
    }
}
