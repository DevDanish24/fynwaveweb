<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Validator;

class Bbps2Controller extends Controller
{
    protected $baseUrl = "https://staging.eko.in:25004/ekoapi/v2/billpayments";
    protected $developerKey = "becbbce45f79c6f5109f848acd540567";
    protected $authKey = "d2fe1d99-6298-4af2-8cc5-d97dcf46df30"; // for hash & secret-key
    protected $userCode = "20810200";

    protected function getAuthHeaders($extraHeaders = [])
    {
        $timestamp = round(microtime(true) * 1000);
        $encodedKey = base64_encode($this->authKey);
        $secretKey = base64_encode(hash_hmac('sha256', $timestamp, $encodedKey, true));

        return array_merge([
            'developer_key' => $this->developerKey,
            'secret-key' => $secretKey,
            'secret-key-timestamp' => $timestamp,
            'Content-Type' => 'application/json',
        ], $extraHeaders);
    }

    public function getCategories()
    {
        $url = $this->baseUrl . "/operators_category";
        $response = Http::withHeaders($this->getAuthHeaders())->get($url);
        return response()->json($response->json());
    }

    public function getLocations()
    {
        $url = $this->baseUrl . "/operators_location";
        $response = Http::withHeaders($this->getAuthHeaders())->get($url);
        return response()->json($response->json());
    }

    public function getOperators(Request $request)
    {
        $url = $this->baseUrl . "/operators";
        if ($request->has('category') || $request->has('location')) {
            $query = http_build_query($request->only(['category', 'location']));
            $url .= "?$query";
        }
        $response = Http::withHeaders($this->getAuthHeaders())->get($url);
        return response()->json($response->json());
    }

    public function fetchBill(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'initiator_id' => 'required|string',
            'user_code' => 'required|string',
            'client_ref_id' => 'required|string|min:6|max:20',
            'utility_acc_no' => 'required|string',
            'confirmation_mobile_no' => 'required|digits:10',
            'sender_name' => 'required|string|max:255',
            'operator_id' => 'required|string',
            'source_ip' => 'required|ip',
            'latlong' => ['required', 'regex:/^-?\d{1,3}\.\d+,-?\d{1,3}\.\d+$/'],
            'hc_channel' => 'sometimes|in:0,1'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => false,
                'message' => 'Validation failed',
                'errors' => $validator->errors()
            ], 422);
        }

        $payload = $validator->validated();
        $url = $this->baseUrl . "/fetchbill?initiator_id=" . $payload['initiator_id'];

        $response = Http::withHeaders($this->getAuthHeaders())
            ->post($url, $payload);

        return response()->json($response->json());
    }

    public function payBill(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'initiator_id' => 'required|string',
            'user_code' => 'required|string',
            'client_ref_id' => 'required|string|min:6|max:20',
            'utility_acc_no' => 'required|string',
            'confirmation_mobile_no' => 'required|digits:10',
            'sender_name' => 'required|string|max:255',
            'operator_id' => 'required|string',
            'source_ip' => 'required|ip',
            'latlong' => ['required', 'regex:/^-?\d{1,3}\.\d+,-?\d{1,3}\.\d+$/'],
            'amount' => 'required|numeric|min:1',
            'billfetchresponse' => 'sometimes|required|string',
            'dob7' => 'sometimes|date_format:d/m/Y',
            'hc_channel' => 'sometimes|in:0,1',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => false,
                'message' => 'Validation failed',
                'errors' => $validator->errors()
            ], 422);
        }

        $payload = $validator->validated();

        // 🔐 Generate request_hash
        $timestamp = round(microtime(true) * 1000);
        $encodedKey = base64_encode($this->authKey);
        $data = $timestamp . $payload['utility_acc_no'] . $payload['amount'] . $this->userCode;
        $requestHash = base64_encode(hash_hmac('sha256', $data, $encodedKey, true));

        $url = $this->baseUrl . "/paybill?initiator_id=" . $payload['initiator_id'];

        $headers = $this->getAuthHeaders([
            'request_hash' => $requestHash,
            'secret-key-timestamp' => $timestamp
        ]);

        $response = Http::withHeaders($headers)->post($url, $payload);

        return response()->json($response->json());
    }
}
