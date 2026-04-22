<?php

use App\Helpers\jwt;

if (!function_exists('generate_jwt_token')) {
    /**
     * Generate JWT Token
     */
    function generate_jwt_token(array $claims=['ENCRYPTION_IV'=>'088f18e5edff3197','ENCRYPTION_KEY'=>'3675249eb1128ff1'], int $ttl = 3600): string
    {
      //dd('generate_jwt_token'); die();
        $secret = env('JWT_SECRET', 'UFMwMDIwNTExNzVkYzQ5NDQyMjgzMTBiZTY3YmUyOTZmNWY1YTc0Yg==');
        $issuedAt = time();
        $expireAt = $issuedAt + $ttl;

       $payload = [
            "timestamp" => $issuedAt,
            'iat' => $issuedAt,         // Issued at
            'partnerId' =>"PS002051",  // Expiration
            'reqid' => $issuedAt,
        ];


        return Jwt::encode($payload, $secret, 'HS256');
    }
}

if (!function_exists('decode_jwt_token')) {
    /**
     * Decode JWT Token
     */
    function decode_jwt_token(string $token)
    {
        $secret = env('JWT_SECRET', 'mySuperSecretKey');
        return Jwt::decode($token, $secret, ['HS256']);
    }
}
