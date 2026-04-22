<?php

namespace App\Helpers;

class Jwt
{
    /**
     * Encode payload into JWT
     */
    public static function encode(array $payload, string $key, string $alg = 'HS256'): string
    {
        $header = ['typ' => 'JWT', 'alg' => $alg];

        $segments = [];
        $segments[] = self::urlsafeB64Encode(json_encode($header));
        $segments[] = self::urlsafeB64Encode(json_encode($payload));

        $signingInput = implode('.', $segments);
        $signature    = self::sign($signingInput, $key, $alg);

        $segments[] = self::urlsafeB64Encode($signature);

        return implode('.', $segments);
    }

    /**
     * Decode JWT token
     */
    public static function decode(string $jwt, string $key, array $allowed_algs = ['HS256'])
    {
        $segments = explode('.', $jwt);
        if (count($segments) !== 3) {
            throw new \UnexpectedValueException('Wrong number of segments');
        }

        [$headb64, $payloadb64, $cryptob64] = $segments;

        $header  = json_decode(self::urlsafeB64Decode($headb64), true);
        $payload = json_decode(self::urlsafeB64Decode($payloadb64), true);
        $sig     = self::urlsafeB64Decode($cryptob64);

        if (empty($header['alg']) || !in_array($header['alg'], $allowed_algs)) {
            throw new \UnexpectedValueException('Algorithm not allowed');
        }

        $signingInput = $headb64 . '.' . $payloadb64;
        if (!self::verify($signingInput, $sig, $key, $header['alg'])) {
            throw new \UnexpectedValueException('Signature verification failed');
        }

        // Expiry check
        if (isset($payload['exp']) && time() >= $payload['exp']) {
            throw new \UnexpectedValueException('Token has expired');
        }

        return $payload;
    }

    /**
     * Helpers
     */
    private static function sign($msg, $key, $alg)
    {
        switch ($alg) {
            case 'HS256':
                return hash_hmac('sha256', $msg, $key, true);
            case 'HS384':
                return hash_hmac('sha384', $msg, $key, true);
            case 'HS512':
                return hash_hmac('sha512', $msg, $key, true);
            default:
                throw new \DomainException('Algorithm not supported');
        }
    }

    private static function verify($msg, $signature, $key, $alg): bool
    {
        $hash = self::sign($msg, $key, $alg);
        return hash_equals($hash, $signature);
    }

    private static function urlsafeB64Encode($data): string
    {
        return rtrim(strtr(base64_encode($data), '+/', '-_'), '=');
    }

    private static function urlsafeB64Decode($data): string
    {
        $remainder = strlen($data) % 4;
        if ($remainder) {
            $data .= str_repeat('=', 4 - $remainder);
        }
        return base64_decode(strtr($data, '-_', '+/'));
    }
}
