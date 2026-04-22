<?php
namespace App\Services;

use Illuminate\Support\Str;
use Illuminate\Support\Facades\Http;
use App\Helpers\BillAvenueCrypto;

class BillAvenueDmtService
{
    // public static function sendRequest(string $xml)
    // {
    //     $encrypted = BillAvenueCrypto::encryptRequest($xml);

    //     $response = Http::asForm()->post(env('BILLAVENUE_URL'), [
    //         'accessCode'   => env('BILLAVENUE_ACCESS_CODE'),
    //         'requestId'    => Str::uuid()->toString(),
    //         'encRequest'   => $encrypted,
    //         'ver'          => '1.1',
    //         'instituteId'  => env('BILLAVENUE_INSTITUTE_ID'),
    //     ]);

    //     retur;
    //     // $decrypted = BillAvenueCrypto::decryptResponse($response->body());
    //      // return simplexml_load_string($decrypted);
    // }

//     public static function sendRequest(string $xml)
// {
//     $encrypted = BillAvenueCrypto::encryptRequest($xml);

//     $payload = [
//         'accessCode'   => env('BILLAVENUE_ACCESS_CODE'),
//        'requestId' => substr(str_replace('-', '', Str::uuid()->toString()), 0, 35),

//         'encRequest'   => $encrypted,
//         'ver'          => '1.1',
//         'instituteId'  => env('BILLAVENUE_INSTITUTE_ID'),
//     ];

//     $url = env('BILLAVENUE_URL');

//     // Send HTTP request
//     $response = Http::asForm()->post($url, $payload);
// return $payload; // Return the raw response for debugging
// die();
//     // Decrypt response body
//    // $decrypted = BillAvenueCrypto::decryptResponse($response->body());

//     // Return all debugging info
//     return response()->json([
//         'request_url' => $url,
//         'headers' => [
//             'Content-Type' => 'application/x-www-form-urlencoded',
//         ],
//         'request_payload' => $payload,
//         'xml_plain' => $xml,
//         'encrypted_request' => $encrypted,
//         'response_raw' => $response->body(),
//         'response_decrypted' => $decrypted,
//     ]);
// }


    public static function sendRequest(string $xml)
{
    // return $xml; // For debugging, return the raw XML
    // die();
    $encrypted = BillAvenueCrypto::encryptRequest($xml);

    // Generate 35-character requestId without hyphens
    $requestId = strtoupper(Str::random(35));


    // Build full URL with query parameters
    $url = env('BILLAVENUE_URL') . '?' . http_build_query([
        'accessCode'  => env('BILLAVENUE_ACCESS_CODE'),
        'requestId'   => $requestId,
        'ver'         => '1.1',
        'instituteId' => env('BILLAVENUE_INSTITUTE_ID'),
    ]);

    // Send the encRequest as raw body (not form params)
    $response = \Http::withHeaders([
        'Content-Type' => 'text/plain',
    ])->withBody($encrypted, 'text/plain')->post($url);

    // Optional: decrypt and return response
  //  $decrypted = BillAvenueCrypto::decryptResponse($response->body());
return response()->json([
    'rawData'   => $xml,
    'url'       => $url,
    'encrypted' => $encrypted,
    'response'  => $response->body(),
]);

//dd($ur,$encrypted,$xml);
}
}

