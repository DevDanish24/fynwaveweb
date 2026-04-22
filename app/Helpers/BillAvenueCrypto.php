<?php

namespace App\Helpers;

use Illuminate\Support\Facades\Log;

class BillAvenueCrypto
{
    /**
     * Encrypt plain text using AES-128-CBC and return hex string.
     */
    public static function encryptRequest($plainText)
    {
        $workingKey = env('BILLAVENUE_WORKING_KEY');

        if (!$workingKey) {
            throw new \Exception('Missing BILLAVENUE_WORKING_KEY in .env');
        }

        $key = self::hextobin(md5($workingKey));
        $iv = self::getStaticIV();
        $encrypted = openssl_encrypt($plainText, 'AES-128-CBC', $key, OPENSSL_RAW_DATA, $iv);

        return bin2hex($encrypted);
    }

    /**
     * Decrypt hex-encoded string using AES-128-CBC.
     */
    public static function decryptResponse($hexData)
    {
        $workingKey = env('BILLAVENUE_WORKING_KEY');

        if (!$workingKey) {
            throw new \Exception('Missing BILLAVENUE_WORKING_KEY in .env');
        }

        // Log input for debugging
        Log::debug("Decrypting hex data", ['input' => $hexData]);

        if (!ctype_xdigit($hexData)) {
            throw new \Exception("Decryption error: Input is not valid hex - [$hexData]");
        }

        $key = self::hextobin(md5($workingKey));
        $iv = self::getStaticIV();
        $encryptedData = self::hextobin($hexData);

        $decrypted = openssl_decrypt($encryptedData, 'AES-128-CBC', $key, OPENSSL_RAW_DATA, $iv);

        if ($decrypted === false) {
            throw new \Exception("Decryption failed using openssl_decrypt()");
        }

        return $decrypted;
    }

    /**
     * Convert hex string to binary.
     */
    private static function hextobin($hexString)
    {
        $hexString = preg_replace('/[^0-9a-fA-F]/', '', $hexString);
        return pack("H*", $hexString);
    }

    /**
     * Get the static IV as used by BillAvenue
     */
    private static function getStaticIV()
    {
        return pack("C*",
            0x00, 0x01, 0x02, 0x03,
            0x04, 0x05, 0x06, 0x07,
            0x08, 0x09, 0x0a, 0x0b,
            0x0c, 0x0d, 0x0e, 0x0f
        );
    }
}
