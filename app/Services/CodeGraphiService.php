<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;

class CodeGraphiService
{
    protected $baseUrl = "https://api.codegraphi.in/api";

    public function checkPackage($email)
    {
        $url = $this->baseUrl . "/package/chk";

        $response = Http::withHeaders([
            'Accept' => 'application/json',
            'Content-Type' => 'application/json',
        ])->post($url, [
            'email' => $email,
        ]);

        return $response->json();
    }
}
