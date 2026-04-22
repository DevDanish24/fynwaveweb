<?php

namespace App\Http\Controllers\paysprint;
use Illuminate\Support\Facades\Log;

use App\Http\Controllers\Controller;
use App\Models\PpiTransaction;
use App\Models\PpiRemCallback;
use App\Models\RemitterPpi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class PPIController extends Controller
{
   public function index()
   {
    $token = generate_jwt_token();
    $decoded = decode_jwt_token($token);
// return $token;die();
       return response()->json(['message' => 'PPI Controller is working!', 'token' => $token, 'decoded' => $decoded]);
   }

   public function showAgentRegistrationForm()
   {
       return view('user.paysprintPPI.agentRegForm');
   }

  public function agentRegistration(Request $request)
    {
       //return $request;die();
        // Validate request data
        $validated = $request->validate([
            'merchant_code' => 'required|string|max:50',
            'name' => 'required|string|max:255',
            'mobile' => 'required|string|max:15',
            'email' => 'required|string|email|max:255',
            'pan_number' => 'required|string|max:20',
            'firmname' => 'required|string|max:255',
            'address' => 'required|string|max:500',
            'pincode' => 'required|string|max:10',
            'state' => 'required|string|max:100',
        ]);
  //return $validated;die();
       try {
    $response = Http::withHeaders([
        'Content-Type'   => 'application/json',
        'Token'          => generate_jwt_token(),
        'accept'         => 'application/json',
        'Authorisedkey'  => 'YzE3ZDVmZjA3ZDNjZTlmZjIxNTU0ZGQ4YmEzZTcxMzY=',
    ])->post('https://sit.paysprint.in/service-api/api/v1/service/wallet-money/agent/add', $validated);

  //return $response;die();
    // raw response text
    $rawResponse = $response->body();

    if (preg_match('/\{.*\}$/s', $rawResponse, $match)) {
        $cleanJson = $match[0];
        $apiResponse = json_decode($cleanJson, true);
    } else {
        $apiResponse = ['status' => false, 'message' => 'Invalid API response'];
    }


    $responseCode = $apiResponse['response_code'];
    $responseMessage = $apiResponse['message'];


    if($responseCode==1)
    {
        // Handle successful registration
        DB::table('ppilist')->insert([
            'merchant_code' => $validated['merchant_code'],
            'name' => $validated['name'],
            'mobile' => $validated['mobile'],
            'email' => $validated['email'],
            'pan_number' => $validated['pan_number'],
            'firmname' => $validated['firmname'],
            'address' => $validated['address'],
            'pincode' => $validated['pincode'],
            'state' => $validated['state'],
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        return back()->with('success', $responseMessage);
    }
    
   if ($responseCode == 3) {
    return redirect()->route('ppi.history');
}

    return back()->with('error', $responseMessage);
    // dd($responseCode, $responseMessage);
    // return response()->json([
    //     'message'      => 'Agent registered response',
    //     'api_response' => $apiResponse,
    // ]);

} catch (\Exception $e) {
    return response()->json([
        'message' => 'Something went wrong!',
        'error'   => $e->getMessage(),
    ], 500);
        }
    }


    public function showAgentStartForm()
    {
        return view('user.paysprintPPI.start');
    }


public function agentStart(Request $request)
{
    try {
        // ✅ Session se username
        $username =session('username');

        // ✅ Auto-generate unique refid (uuid ya timestamp + random)
        $refid = 'REF' . time() . Str::random(6);

        // ✅ API URL
        $url = "https://sit.paysprint.in/service-api/api/v1/service/wallet-money/generateurl/index";

        // ✅ Request Body
        $payload = [
            "merchant_code" => $username, // yaha apna merchant code dalna
            "refid"         => $refid,
            "redirect_url"  => route('customer/dashboard'), // callback route banana padega
        ];
        //dd($payload, $url);
        // ✅ API Call using Laravel HTTP Client
        $response = Http::withHeaders([
          'Content-Type'   => 'application/json',
            'Token'          => generate_jwt_token(),
        'accept'         => 'application/json',
        'Authorisedkey'  => 'YzE3ZDVmZjA3ZDNjZTlmZjIxNTU0ZGQ4YmEzZTcxMzY=',
        ])->post($url, $payload);

        // ✅ Response check

      // return $response;die();
       $statusCode= $response['response_code'];
         $responseMessage= $response['message'];
        // dd( $statusCode, $responseMessage);
        if ($response->successful()) {
            $data = $response->json();

            if (isset($data['data']['url']) && isset($data['data']['encdata'])) {
                // Encdata ke saath form auto-submit karke redirect karna hoga
                 DB::table('ppi_agent_txns')->insert([
            'agent_id'   => $username,
            'refid'      => $refid,
            'response'   => json_encode($data), // <-- FIXED
            'created_at' => now(),
            'updated_at' => now(),
        ]);

            if($statusCode==6)
            {
                return back()->with('error', $responseMessage);
            }
                return response()->view('user.paysprintPPI.agentRedirect', [
                    'url' => $data['data']['url'],
                    'encdata' => $data['data']['encdata']
                ]);
            }

            return back()->with('error', 'Invalid API response!');
        } else {
            return back()->with('error', 'API Request Failed: ' . $response->body());
        }

    } catch (\Exception $e) {
        return $e;die();
        return back()->with('error', 'Something went wrong: ' . $e->getMessage());
    }
}
// public function store(Request $request)
//     {
//         $body = $request->all();
// //return $body;die();
//         // Extract main keys
//         $event = $body['event'] ?? null;
//         $param = $body['param'] ?? [];
//         $rt_code = $param['data']['merchant_code'] ?? null;
//         $status = $param['status'] ?? null;
//         $message = $param['message'] ?? null;

//         // Always log full payload
//         Log::channel('ppi_callback')->info('PPI REM Callback Received', [
//             'event'   => $event,
//             'rt_code' => $rt_code,
//             'status'  => $status,
//             'message' => $message,
//             'body'    => $body
//         ]);

//         // Save into DB
//         PpiRemCallback::create([
//             'event'        => $event,
//             'rt_code'      => $rt_code,
//             'status'       => $status,
//             'message'      => $message,
//             'response_body' => json_encode($body), // store full JSON
//             'param'        => json_encode($param), // optional
//             'mobile'       => $param['data']['mobile'] ?? null,
//             'amount'       => $param['data']['amount'] ?? null,
//             'txn_status'   => $param['data']['txn_status'] ?? null,
//             'refid'        => $param['data']['refid'] ?? null,
//         ]);

//         return response()->json(['success' => true]);
//     }


public function store(Request $request)
    {
        $body = $request->all();
    //return $body;die();
        $event = $body['event'] ?? null;
        $param = $body['param'] ?? [];
        $respose_code = $param['response_code'] ?? null;
    
        $status = $param['status'] ?? null;
        $message = $param['message'] ?? null;
        $data = $param['data'] ?? [];

        // Common fields
        $mobile = $data['mobile'] ?? $data['remitter_data']['mobile'] ?? null;
        $rt_code=$data['merchant_code'] ?? $data['remitter_data']['merchant_code'] ?? null;
        $amount = $data['amount'] ?? $data['wallet_data']['amount'] ?? null;
        $txn_status = $data['txn_status'] ?? $data['transaction_data']['txn_status'] ?? null;
        $refid = $data['refid'] ?? $data['transaction_data']['refid'] ?? null;
       // return $rt_code;die();
        // Log everything
        Log::channel('ppi_callback')->info('PPI Callback Received', [
            'event' => $event,
            'rt_code' => $rt_code,
            'status' => $status,
            'message' => $message,
            'body' => $body
        ]);

        // Store raw callback
        $callback = PpiRemCallback::create([
            'event' => $event,
            'rt_code' => $rt_code,
            'status' => $status,
            'message' => $message,
            'request_body' => json_encode($body),
            'param' => json_encode($param),
            'mobile' => $mobile,
            'amount' => $amount,
            'txn_status' => $txn_status,
            'refid' => $refid,
        ]);

        // ----------- Business Logic ------------ //

        switch ($event) {

            case 'DMT-WALLET-MONEY-REMITTER-DETAIL':
                // Update or create remitter
                RemitterPpi::updateOrCreate(
                    ['mobile' => $mobile],
                    [
                        'fname' => $data['fname'] ?? null,
                        'lname' => $data['lname'] ?? null,
                        'status' => $data['status'] ?? null,
                        'wallet_balance' => $data['wallet_balance'] ?? 0,
                        'pw_limit' => $data['pw_limit'] ?? 0,
                        'is_kyc' => $data['is_kyc'] ?? 0,
                        'penny_charges' => $data['penny_charges'] ?? 0,
                        'merchant_code' => $data['merchant_code'] ?? null,
                    ]
                );
                if($respose_code==1)
                {
                    return response()->json(['success' => true]);
                }
                break;

            case 'DMT-WALLET-MONEY-REMITTER-EKYC':
                // Update remitter KYC status
                // if ($txn_status !== null) {
                //     Remitter::where('mobile', $mobile)->update([
                //         'is_kyc' => $data['is_kyc'] ?? 0,
                //         'kyc_type' => $data['kyc_type'] ?? null,
                //         'kyc_remarks' => $data['kyc_remarks'] ?? null,
                //     ]);
                // }
                
                if($respose_code==0)
                {
                     return response()->json([
                         'status' => 200,
                         'refid' =>$refid,
                         'message' =>$message
                         
                         ]);
                }
                elseif($respose_code==1)
                {
                     return response()->json([
                         'status' => 200,
                         'refid' =>$refid,
                         'message' =>$message
                         
                         ]);   
                }
                
                break;

            case 'DMT-WALLET-MONEY-WALLET-LOAD':
                // Update wallet balance
                if ($txn_status == 1) { // success
                    Wallet::updateOrCreate(
                        ['mobile' => $mobile],
                        [
                            'balance' => $data['closing'] ?? $amount,
                            'merchant_code' => $data['merchant_code'] ?? null,
                        ]
                    );
                }
                if($respose_code==1)
                {
                   return response()->json([
                         'status' => 200,
                         
                         'message' =>$message
                         
                         ]);     
                }
                elseif($respose_code==0)
                {
                    return response()->json([
                         'status' => 200,
                         'refid' =>$refid,
                         'message' =>$message
                         
                         ]);  
                }
                 elseif($respose_code==2)
                {
                    return response()->json([
                         'status' => 400,
                         'refid' =>$refid,
                         'message' =>$message
                         
                         ]);  
                }
                 elseif($respose_code==9)
                {
                    return response()->json([
                         'status' => 400,
                         'refid' =>$refid,
                         'message' =>$message
                         
                         ]);  
                }
                break;

            case 'DMT-WALLET-MONEY-V2':
            case 'DMT-WALLET-MONEY-LOAD-AND-TRANSFER':
                // Handle fund transfer
                PpiTransaction::updateOrCreate(
                    ['refid' => $refid],
                    [
                        'mobile' => $mobile,
                        'amount' => $amount ?? $data['transaction_data']['amount'] ?? null,
                        'txn_status' => $txn_status,
                        'bank_name' => $data['bene_data']['bankname'] ?? null,
                        'account' => $data['bene_data']['accno'] ?? null,
                        'benename' => $data['bene_data']['name'] ?? null,
                        'ifsccode' => $data['bene_data']['ifsccode'] ?? null,
                        'remarks' => $data['transaction_data']['remarks'] ?? $message,
                        'merchant_code' => $data['transaction_data']['merchant_code'] ?? $data['wallet_data']['merchant_code'] ?? null,
                        'wallet_refid' => $data['transaction_data']['wallet_refid'] ?? null,
                        'utr' => $data['transaction_data']['utr'] ?? null,
                        'transaction_date' => $data['transaction_data']['transaction_date'] ?? now(),
                    ]
                );
                        $merchantCode=$data['transaction_data']['merchant_code'] ?? $data['wallet_data']['merchant_code'] ?? null;
                    if($respose_code==1)
                    {   
                        if($txn_status==1)
                        {
                            DB::table('customer')
                        ->where('username',$merchantCode )
                        ->decrement('balance', $amount ?? $data['transaction_data']['amount'] ?? null);
                            
                        }
                        
                       return response()->json([
                         'status' => 200,
                         'refid' =>$refid,
                         'message' =>$message
                         
                         ]);  
                    }
                    
                    elseif($respose_code==0)
                    {
                         return response()->json([
                         'status' => 200,
                         'refid' =>$refid,
                         'message' =>$message
                         
                         ]);  
                    }
                    elseif($respose_code==2)
                    {
                        return response()->json([
                         'status' => 200,
                         'refid' =>$refid,
                         'message' =>$message
                         
                         ]); 
                    }
                    elseif($respose_code==9)
                    {
                        return response()->json([
                         'status' => 200,
                         'refid' =>$refid,
                         'message' =>$message
                         
                         ]); 
                    }
                // Optionally update wallet balance for fund transfer
                if (!empty($data['txn_status']['closing'])) {
                    Wallet::updateOrCreate(
                        ['mobile' => $mobile],
                        [
                            'balance' => $data['wallet_data']['closing'],
                            'merchant_code' => $data['wallet_data']['merchant_code'] ?? null,
                        ]
                    );
                }
                break;

            case 'DMT-WALLET-MONEY-BENE-VERIFY':
                // Update beneficiary verification
                // You can add Beneficiary model update here if needed
                
                if($respose_code==1)
                    {
                       return response()->json([
                         'status' => 200,
                         'refid' =>$refid,
                         'message' =>$message
                         
                         ]);  
                    }
                    
                    elseif($respose_code==0)
                    {
                         return response()->json([
                         'status' => 200,
                         'refid' =>$refid,
                         'message' =>$message
                         
                         ]);  
                    }
                    elseif($respose_code==2)
                    {
                        return response()->json([
                         'status' => 200,
                         'refid' =>$refid,
                         'message' =>$message
                         
                         ]); 
                    }
                    elseif($respose_code==9)
                    {
                        return response()->json([
                         'status' => 200,
                         'refid' =>$refid,
                         'message' =>$message
                         
                         ]); 
                    }
                
                break;
                

            default:
                Log::channel('ppi_callback')->info('Unhandled PPI event', ['event' => $event]);
        }

        return response()->json(['success' => true]);
    }


    public function ppiHistory(Request $request)
    {
        $query = DB::table('ppi_agent_txns')->where('agent_id',session('username'))->orderBy('created_at', 'desc');
        if ($request->filled('refid')) {
            $query->where('refid', 'like', '%' . $request->refid . '%');
        }
        if ($request->filled('event')) {
            if ($request->event === 'SUCCESS') {
                $query->whereRaw("JSON_EXTRACT(response, '$.status') = true");
            } elseif ($request->event === 'FAILED') {
                $query->whereRaw("JSON_EXTRACT(response, '$.status') = false");
            } else {
                // For PPI_STARTED, show all
            }
        }
        $transactions = $query->get();
        return view('user.paysprintPPI.history', compact('transactions'));
    }

    
 public function showForm()
    {
        return view('user.paysprintPPI.status');
    }

public function checkFundTransferStatus(Request $request)
{
    //return $request;die();
    $referenceId  = $request->input('refid');
    $merchantCode = $request->input('merchant_code');

    $url = 'https://sit.paysprint.in/service-api/api/v1/service/wallet-money/transact/transact/query_status';

    try {
        $response = Http::withHeaders([
            'Token' =>generate_jwt_token(),
            'Authorisedkey' => "YzE3ZDVmZjA3ZDNjZTlmZjIxNTU0ZGQ4YmEzZTcxMzY=",
            'Accept' => 'application/json'
        ])->post($url, [
            'referenceid' => $referenceId,
            'merchant_code' => $merchantCode
        ]);

        $body = $response->json();
   //return $body;die();
        Log::info('Fund Transfer Status Check', [
            'referenceid' => $referenceId,
            'merchant_code' => $merchantCode,
            'http_code' => $response->status(),
            'response' => $body
        ]);

        // Determine result type
        if ($response->status() === 200) {
            if (!empty($body['status']) && $body['status'] === true) {
                $result = ['status' => 'success', 'data' => $body];
            } else {
                $result = ['status' => 'failed', 'data' => $body, 'message' => 'Transaction not found'];
            }
        } else {
            $result = ['status' => 'error', 'data' => $body, 'message' => 'API Error'];
        }

    } catch (\Exception $e) {
        Log::error('Fund Transfer Status API Error', [
            'message' => $e->getMessage(),
            'referenceid' => $referenceId,
            'merchant_code' => $merchantCode
        ]);

        $result = ['status' => 'error', 'message' => 'Exception occurred: '.$e->getMessage()];
    }

    return view('user.paysprintPPI.status', compact('result', 'referenceId', 'merchantCode'));
}


//  public function showForm2()
//     {
//         return view('user.paysprintPPI.wallet-load-status');
//     }
public function WalletForm()
    {
        $refId=DB::table('ppi_agent_txns')->where('agent_id',session('username'))->value('refid');
        //return $refId;
        return view('user.paysprintPPI.walletStatus',compact('refId'));
    }
 // ✅ Wallet Load Status Check
    public function checkWalletLoadStatus(Request $request)
    {

        //return $request;die();
        $request->validate([
            'refid' => 'required|string',
            'merchant_code' => 'required|string',
        ]);


       // return $request;die();
        $url = 'https://sit.paysprint.in/service-api/api/v1/service/wallet-money/transact/transact/wallet_load_txn_status';

        $response = Http::withHeaders([
            'Token' =>generate_jwt_token(),
            'Authorisedkey' => "YzE3ZDVmZjA3ZDNjZTlmZjIxNTU0ZGQ4YmEzZTcxMzY=",
            'Accept' => 'application/json',
        ])->post($url, [
            'refid'         => $request->refid,
            'merchant_code' => $request->merchant_code,
        ]);

       //return $response;die();

        return back()->with([
            'result' => $response->json(),
            'active_tab' => 'wallet-load'
        ]);
    }


    public function showRefundForm()
    {
                $refId=DB::table('ppi_agent_txns')->where('agent_id',session('username'))->value('refid');

        return view('user.paysprintPPI.fundstatusform',compact('refId'));
    }

    public function refundTransaction(Request $request)
{
    $request->validate([
        'merchant_code' => 'required|string',
        'referenceid'   => 'required|string',
    ]);

    $url = 'https://sit.paysprint.in/service-api/api/v1/service/wallet-money/transact/refund/';


    //return $request;die();
    try {
        $response = Http::withHeaders([
            'Token' => generate_jwt_token(),
            'Authorisedkey' => "YzE3ZDVmZjA3ZDNjZTlmZjIxNTU0ZGQ4YmEzZTcxMzY=",
            'Accept'       => 'application/json',
            'Content-Type' => 'application/json',
        ])->post($url, [
            'merchant_code' => $request->merchant_code,
            'referenceid'   => $request->referenceid,
        ]);

        $body = $response->json();

        Log::info('Refund Transaction API', [
            'merchant_code' => $request->merchant_code,
            'referenceid'   => $request->referenceid,
            'http_code'     => $response->status(),
            'response'      => $body
        ]);

        // Send to view instead of returning JSON
        return view('user.paysprintPPI.fundstatusForm', [
            'result'        => $body,
            'referenceId'   => $request->referenceid,
            'merchantCode'  => $request->merchant_code
        ]);

    } catch (\Exception $e) {
        Log::error('Refund Transaction API Error', [
            'message'       => $e->getMessage(),
            'merchant_code' => $request->merchant_code,
            'referenceid'   => $request->referenceid,
        ]);

        return view('user.paysprintPPI.fundstatusForm', [
            'result' => [
                'status' => false,
                'message' => 'Exception occurred: '.$e->getMessage(),
                'data' => []
            ],
            'referenceId'  => $request->referenceid,
            'merchantCode' => $request->merchant_code
        ]);
    }

}


public function refundVerifyOtp(Request $request)
{
    $request->validate([
        'merchant_code' => 'required|string',
        'referenceid'   => 'required|string',
        'otp'           => 'required|string',
        'stateresp'     => 'required|string',
    ]);

    $url = 'https://sit.paysprint.in/service-api/api/v1/service/wallet-money/transact/refund/verify_otp';

    try {
        $response = Http::withHeaders([
                      'Token' =>generate_jwt_token(),
            'Authorisedkey' => "YzE3ZDVmZjA3ZDNjZTlmZjIxNTU0ZGQ4YmEzZTcxMzY=",
            'Accept'       => 'application/json',
            'Content-Type' => 'application/json',
        ])->post($url, [
            'merchant_code' => $request->merchant_code,
            'referenceid'   => $request->referenceid,
            'otp'           => $request->otp,
            'stateresp'     => $request->stateresp,
        ]);

        $statusCode = $response->status();
        $body = $response->json();

        Log::info('Refund Verify OTP API', [
            'merchant_code' => $request->merchant_code,
            'referenceid'   => $request->referenceid,
            'otp'           => $request->otp,
            'stateresp'     => $request->stateresp,
            'http_code'     => $statusCode,
            'response'      => $body,
        ]);

        return response()->json($body, $statusCode);

    } catch (\Exception $e) {
        Log::error('Refund Verify OTP API Error', [
            'message'       => $e->getMessage(),
            'merchant_code' => $request->merchant_code,
            'referenceid'   => $request->referenceid,
        ]);

        return response()->json([
            'error'   => 'Exception occurred',
            'message' => $e->getMessage(),
        ], 500);
    }
}

public function ppiReportAdmin(Request $request)
{
    $query = DB::table('ppi_agent_txns')->orderBy('created_at', 'desc');

    // 🔍 Filter by Agent
    if ($request->filled('agent_id')) {
        $query->where('agent_id', $request->agent_id);
    }

    // 🔍 Filter by RefID
    if ($request->filled('refid')) {
        $query->where('refid', 'like', '%' . $request->refid . '%');
    }

    // 🔍 Filter by Event
    if ($request->filled('event')) {
        if ($request->event === 'SUCCESS') {
            $query->whereRaw("JSON_EXTRACT(response, '$.status') = true");
        } elseif ($request->event === 'FAILED') {
            $query->whereRaw("JSON_EXTRACT(response, '$.status') = false");
        }
    }

    // ✅ Execute query (paginate is recommended for admin dashboards)
     $transactions = $query->paginate(20)->withQueryString();

    return view('admin.reports.ppi', compact('transactions'));
}
public function registeredAgents(Request $request)
{
    // Start query builder
    $query = DB::table('ppilist')->orderBy('created_at', 'desc');

    // 🔍 Search filter
    if ($request->filled('search')) {
        $search = $request->search;
        $query->where(function($q) use ($search) {
            $q->where('name', 'like', "%$search%")
              ->orWhere('email', 'like', "%$search%")
              ->orWhere('mobile', 'like', "%$search%"); // ✅ changed from phone → mobile
        });
    }

    // ✅ Paginate results (better for admin panel)
    $agents = $query->paginate(20)->withQueryString();

    return view('admin.user-details.registerdAgent', compact('agents'));
}




}

