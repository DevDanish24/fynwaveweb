<?php

namespace App\Helpers;

use Illuminate\Support\Facades\Http;

class DmtHelper
{
    protected $apiUrl;
    protected $username;
    protected $password;
    protected $key;

    public function __construct()
    {
        $this->apiUrl = "https://stgapi.billavenue.com/billpay/dmt/dmtServiceReq/xml"         // your API URL
        $this->username = config('services.dmtv2.username');  // your API username
        $this->password = config('services.dmtv2.password');  // your API password
        $this->key = config('services.dmtv2.key');            // your API key
    }

    public function sendApiRequest($xml)
    {
        $response = Http::withHeaders([
            'Content-Type' => 'application/xml',
        ])->withBasicAuth($this->username, $this->password)
          ->post($this->apiUrl, $xml);

        if ($response->successful()) {
            return simplexml_load_string($response->body());
        }

        return [
            'status' => false,
            'message' => 'API Error',
            'error' => $response->body()
        ];
    }
}
