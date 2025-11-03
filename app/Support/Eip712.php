<?php

namespace App\Support;

class Eip712
{
    /**
     * Build EIP-2612 Permit digest: keccak256("\x19\x01" || domainSeparator || structHash)
     *
     * @param string $domainSeparatorHex 0x-prefixed 32-byte hex from token DOMAIN_SEPARATOR()
     * @param string $owner Address (0x-prefixed)
     * @param string $spender Address (0x-prefixed)
     * @param string|int $value Token amount (uint256). Accepts decimal string/int or 0x-hex string
     * @param string|int $nonce Current nonce (uint256). Accepts decimal string/int or 0x-hex string
     * @param string|int $deadline Unix timestamp (uint256). Accepts decimal string/int or 0x-hex string
     * @return string 0x-prefixed 32-byte hex digest
     */
    public static function buildPermitDigest(
        string $domainSeparatorHex,
        string $owner,
        string $spender,
        string|int $value,
        string|int $nonce,
        string|int $deadline
    ): string {
        $typeString = 'Permit(address owner,address spender,uint256 value,uint256 nonce,uint256 deadline)';

        $typeHashHex = self::keccak256Hex($typeString); // 64 hex chars

        $enc = '';
        $enc .= self::hexToWord($typeHashHex);
        $enc .= self::encodeAddressWord($owner);
        $enc .= self::encodeAddressWord($spender);
        $enc .= self::encodeUintWord($value);
        $enc .= self::encodeUintWord($nonce);
        $enc .= self::encodeUintWord($deadline);

        // $enc is already a binary-encoded ABI word sequence; hash directly
        $structHashHex = self::keccak256Hex($enc);

        $domainSepBin = self::hex2binStrict(self::strip0x($domainSeparatorHex));
        if (strlen($domainSepBin) !== 32) {
            throw new \InvalidArgumentException('domainSeparator must be 32 bytes');
        }

        $digestHex = self::keccak256Hex("\x19\x01" . $domainSepBin . self::hex2binStrict($structHashHex));
        return '0x' . $digestHex;
    }

    /**
     * Build JSON.stringify()-ready EIP-712 typed data (Permit) in one line for sign-typed-data APIs.
     *
     * @return string JSON string with keys: types, domain, primaryType, message
     */
    public static function buildPermitTypedDataJson(
        int|string $chainId,
        string $verifyingContract,
        string $owner,
        string $spender,
        string|int $value,
        string|int $nonce,
        string|int $deadline,
        string $name = 'ERC20Permit',
        string $version = '1'
    ): string {
        $addrVc = strtolower(self::strip0x($verifyingContract));
        if (strlen($addrVc) !== 40) {
            throw new \InvalidArgumentException('verifyingContract must be 20 bytes hex');
        }

        $typed = [
            'types' => [
                'EIP712Domain' => [
                    ['name' => 'name', 'type' => 'string'],
                    ['name' => 'version', 'type' => 'string'],
                    ['name' => 'chainId', 'type' => 'uint256'],
                    ['name' => 'verifyingContract', 'type' => 'address'],
                ],
                'Permit' => [
                    ['name' => 'owner', 'type' => 'address'],
                    ['name' => 'spender', 'type' => 'address'],
                    ['name' => 'value', 'type' => 'uint256'],
                    ['name' => 'nonce', 'type' => 'uint256'],
                    ['name' => 'deadline', 'type' => 'uint256'],
                ],
            ],
            'domain' => [
                'name' => $name,
                'version' => $version,
                'chainId' => (int) $chainId,
                'verifyingContract' => '0x' . $addrVc,
            ],
            'primaryType' => 'Permit',
            'message' => [
                'owner' => $owner,
                'spender' => $spender,
                // send big ints as decimal strings to avoid JSON precision loss
                'value' => self::toDecString($value),
                'nonce' => self::toDecString($nonce),
                'deadline' => self::toDecString($deadline),
            ],
        ];

        return json_encode($typed, JSON_UNESCAPED_SLASHES);
    }

    private static function encodeAddressWord(string $addr): string
    {
        $hex = strtolower(self::strip0x($addr));
        if (strlen($hex) !== 40) {
            throw new \InvalidArgumentException('address must be 20 bytes hex');
        }
        $bin = hex2bin($hex);
        if ($bin === false) {
            throw new \InvalidArgumentException('invalid address hex');
        }
        return str_repeat("\x00", 12) . $bin; // left-pad to 32 bytes
    }

    private static function encodeUintWord(string|int $value): string
    {
        $hex = self::toHex($value);
        if (strlen($hex) > 64) {
            throw new \InvalidArgumentException('uint256 overflow');
        }
        $hex = str_pad($hex, 64, '0', STR_PAD_LEFT);
        return self::hex2binStrict($hex);
    }

    private static function hexToWord(string $hexNoPrefix): string
    {
        $hex = self::strip0x($hexNoPrefix);
        if (strlen($hex) !== 64) {
            throw new \InvalidArgumentException('word hex must be 32 bytes');
        }
        return self::hex2binStrict($hex);
    }

    private static function strip0x(string $hex): string
    {
        return str_starts_with($hex, '0x') || str_starts_with($hex, '0X') ? substr($hex, 2) : $hex;
    }

    private static function hex2binStrict(string $hex): string
    {
        $bin = hex2bin($hex);
        if ($bin === false) {
            throw new \InvalidArgumentException('invalid hex');
        }
        return $bin;
    }

    private static function toHex(string|int $value): string
    {
        if (is_string($value) && (str_starts_with($value, '0x') || str_starts_with($value, '0X'))) {
            return ltrim(self::strip0x($value), '0') ?: '0';
        }
        if (is_int($value)) {
            return dechex($value);
        }
        // decimal string -> hex using GMP, BCMath, or fallback for small ints
        $dec = trim((string) $value);
        if ($dec === '') {
            return '0';
        }
        if (function_exists('gmp_init')) {
            $g = gmp_init($dec, 10);
            return gmp_strval($g, 16);
        }
        if (function_exists('bccomp')) {
            $hex = '';
            $val = $dec;
            while (bccomp($val, '0') > 0) {
                $rem = bcmod($val, '16');
                $hex = dechex((int) $rem) . $hex;
                $val = bcdiv($val, '16', 0);
            }
            return $hex === '' ? '0' : $hex;
        }
        // naive fallback (may overflow on large values)
        return dechex((int) $dec);
    }

    /** Convert hex (0x..) or int or decimal-string to a base-10 string. */
    private static function toDecString(string|int $value): string
    {
        if (is_int($value)) {
            return (string) $value;
        }
        $val = trim($value);
        if ($val === '') {
            return '0';
        }
        if (str_starts_with($val, '0x') || str_starts_with($val, '0X')) {
            $hex = self::strip0x($val);
            if ($hex === '') {
                return '0';
            }
            if (function_exists('gmp_init')) {
                $g = gmp_init($hex, 16);
                return gmp_strval($g, 10);
            }
            if (function_exists('bccomp')) {
                $dec = '0';
                $base = '1';
                for ($i = strlen($hex) - 1; $i >= 0; $i--) {
                    $digit = hexdec($hex[$i]);
                    if ($digit) {
                        $dec = bcadd($dec, bcmul((string) $digit, $base));
                    }
                    $base = bcmul($base, '16');
                }
                return $dec;
            }
            // naive fallback (may overflow)
            return (string) hexdec($hex);
        }
        // already decimal string
        return $val;
    }

    private static function keccak256Hex(string $data): string
    {
        if (class_exists('kornrunner\\Keccak')) {
            /** @var class-string $cls */
            $cls = 'kornrunner\\Keccak';
            return $cls::hash($data, 256);
        }
        throw new \RuntimeException('kornrunner/keccak is required: composer require kornrunner/keccak');
    }
}
