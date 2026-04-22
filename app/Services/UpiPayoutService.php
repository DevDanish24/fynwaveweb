<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;

class UpiPayoutService
{
    protected $baseUrl = 'https://api.codegraphi.info/api/'; //https://api.codegraphi.info/api/cg/v2/upipayout
    protected $apiKey = 'cg_xpyt_c397a2d93e2a3dc6966881dcca45db468b354abc02b08e444f459b5d479babce'; // Replace with your actual API key//

    protected function headers()
    {
        return [
            'Accept' => 'application/json',
        ];
    }

    // Initiate UPI Transfer
    public function initiateTransfer($amount, $upiId, $name, $txnId)
    {
       // return $amount.$upiId.$name.$txnId;die();
        //
        $response = Http::withHeaders($this->headers())
            ->post($this->baseUrl . 'cg/v2/upipayout', [
                'apikey' => $this->apiKey,
                'txnAmount' => $amount,
                'upiId' => $upiId,
                'name' => $name,
                'RefNo' => $txnId,
            ]);

        return $response->json();
    }

    // Check UPI Transaction Status
    public function checkStatus($orderId)
    {
        $response = Http::withHeaders($this->headers())
            ->post($this->baseUrl . 'checkUpiStatus', [
                'order_id' => $orderId,
            ]);

        return $response->json();
    }
}
