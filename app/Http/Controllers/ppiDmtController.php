<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;
use App\Models\VeriidyAccount;
use App\Helpers\ApiHelper;
class ppiDmtController extends Controller
{
    public function login()
    {
        return view('user.ppi.loginProfile');
    }
    public function loginSubmit(Request $request)
    {
    
        $request->validate([
            'mobileNumber' => 'required|numeric',

        ]);
         $customerOutletId = intval(session('outlet'));
         $cgapi= env('CGAPI');
         $mobileNumber = $request->input('mobileNumber');
           $response = Http::withHeaders([
        
        'Content-Type' => 'application/json',
    ])->post(env('liveUrl1').'cg/ppi/remitter-profile', [
        'mobileNumber' => $mobileNumber,
        'outlet' => $customerOutletId,
        'CGAPI' => $cgapi,
        "referenceKey" => "",
        'otp'=> '',
    ]);
        $responseData = $response->json();
        
        Log::info('PPI Remitter Profile Response: ', $responseData);
        
        if ($response->successful() && isset($responseData['statuscode']) && $responseData['statuscode'] === 'OTP') {
            // Store the remitter profile data in session
            $message = 'OTP sent successfully to ' . $mobileNumber;
            $referenceKey = $responseData['data']['referenceKey'] ?? '';
            session(['remitterProfile' => $responseData['data']]);
            return view('user.ppi.loginVerify',compact('message', 'mobileNumber', 'referenceKey'));
        } else {
            $message = $responseData['message'] ?? 'Failed to fetch remitter profile.';
            Log::error('PPI Remitter Profile Error: ' . $message);

            return view('user.ppi.errorPage', [
                'errorMessage' => $message,
            ]);
            //return redirect()->back()->withErrors(['error' => 'Failed to fetch remitter profile.']);
        }

        
    }

    public function loginVerify(Request $request)
    {
       
        $request->validate([
            'otp' => 'required|array',
            'referenceKey' => 'required|string',
            'mobileNumber' => 'required|string',
        ]);

        $otp = implode('', $request->input('otp'));
        $referenceKey = $request->input('referenceKey');
        $remitterProfile = session('remitterProfile');
        if (!$remitterProfile) {
            return redirect()->back()->withErrors(['error' => 'Remitter profile not found.']);
        }
        if (!$remitterProfile) {
            return redirect()->back()->withErrors(['error' => 'Remitter profile not found.']);
        }

        $response = Http::withHeaders([
            'Content-Type' => 'application/json',
        ])->post(env('liveUrl1').'cg/ppi/remitter-profile', [
            'mobileNumber' => $request->input('mobileNumber'),
            'outlet' => intval(session('outlet')),
            'CGAPI' => env('cgapi'),
            'otp' => $otp,
            'referenceKey' => $referenceKey,
        ]);

        $responseData = $response->json();
       // return $responseData;die();
        $message = $responseData['message'] ?? 'Verification failed';
        $statusCode = $responseData['statuscode'] ?? 'ERROR';
        $referenceKey = $responseData['data']['referenceKey'] ?? '';
        Log::info('PPI Remitter Profile Verification Response: ', $responseData);

        if ($statusCode === 'RNF') {
            // Store the verified remitter profile in session
            session(['verifiedRemitterProfile' => $responseData['data']]);
            return view('user.ppi.remitterRegister', [
                'message' => $message,
                'mobileNumber' => $request->input('mobileNumber'),
                'referenceKey' => $referenceKey,
                'validity' => $responseData['data']['validity'] ?? '',
            ]);
            //return $statusCode."one";
           // return redirect()->route('rem.ppi.dashboard')->with('success', 'Remitter profile verified successfully.');
        }
         elseif ($statusCode === 'TXN') {
            // Store the verified remitter profile in session
            session(['verifiedRemitterProfile' => $responseData['data']]);
           //return $responseData;die();

           return view('user.ppi.profileRem', [
               'responseData' => $responseData,
           ]);
           // return redirect()->route('rem.ppi.dashboard')->with('success', 'Remitter profile verified successfully.');
        }
        else {
            //return $statusCode."three".$message;
            return view('user.ppi.errorPage', [
                'errorMessage' => $message,
            ]);
        }
    }

    public function remitterRegister(Request $request)
    {
        //return $request->all();die();
        $request->validate([
            'mobileNumber' => 'required|string',
            'aadhaarNumber' => 'required|string',
            'referenceKey' => 'required|string',
            'pan' => 'required|string|max:10', // Optional field
        ]);

            $CGAPI = env('cgapi');
            $customerOutletId = intval(session('outlet'));
            $mobileNumber = $request->input('mobileNumber');
            $aadhaarNumber = $request->input('aadhaarNumber');
            $referenceKey = $request->input('referenceKey');
            $pan = $request->input('pan'); // Optional field
        //dd($mobileNumber, $aadhaarNumber, $referenceKey, $customerOutletId, $CGAPI,$pan);die();
                // Check if the remitter profile is already verified

        // API Request
            $response = Http::withHeaders([
            
                'Content-Type' => 'application/json',
            ])->post(env('liveUrl1').'cg/ppi/remitter-register', [
                'outlet'=>$customerOutletId,
                'mobileNumber' => $mobileNumber,
                'aadhaarNumber' => $aadhaarNumber,
                'referenceKey' => $referenceKey,
                'CGAPI' => $CGAPI,
                'pan' => $request->input('pan', ''), // Optional field
            ]);

            //return $response;die();

            $responseData = $response->json();
            $statusCode = $responseData['response']['statuscode'] ?? 'ERROR';
            $referenceKey = $responseData['data']['referenceKey'] ?? '';
            $message = $responseData['message'] ?? 'Registration failed';
            $validity = $responseData['data']['validity'] ?? '';
//return $responseData;die();
            Log::info('PPI Remitter Registration Response: ', $responseData);
            if ($statusCode === 'OTP') {
                // Store the remitter profile in session
                session(['remitterProfile' => $responseData['data']]);
                return view('user.ppi.remitterRegisterVerify', [
                    'message' => $message,
                    'mobileNumber' => $mobileNumber,
                    'referenceKey' => $referenceKey,
                    'validity' => $validity,
                ]);
              //  return redirect()->route('rem.ppi.dashboard')->with('success', 'Remitter registered successfully.');
            } else {
                 $message = $responseData['message'] ?? 'Verification failed';
            return view('user.ppi.errorPage', [
                'errorMessage' => $message,
            ]);
            // return redirect()->back()->withErrors(['error' => 'Failed to register remitter profile.']);
            }

    }

    public function remitterRegisterVerify(Request $request)
    {
       // return $request->all();die();
        $request->validate([
            'otp' => 'required|array',
            'mobileNumber' => 'required|string',
            'referenceKey' => 'required|string',
            'latitude' => 'required|numeric',
            'longitude' => 'required|numeric',
        ]);
 
        $otp = implode('', $request->input('otp'));
        $mobileNumber = $request->input('mobileNumber');
        $referenceKey = $request->input('referenceKey');
       
//dd($otp, $mobileNumber, $referenceKey, $request->input('latitude'), $request->input('longitude'));die();
        // API Request
        $response = Http::withHeaders([
            'Content-Type' => 'application/json',
        ])->post(env('liveUrl1').'cg/ppi/remitter-register-verify', [
            'outlet' => intval(session('outlet')),
            'latitude' => $request->input('latitude'),
            'longitude' => $request->input('longitude'),
            'mobileNumber' => $mobileNumber,
            'outlet' => intval(session('outlet')),
            'CGAPI' => env('cgapi'),
            'otp' => $otp,
            'referenceKey' => $referenceKey,
              "externalRef" => Str::uuid()->toString(),
        ]);

        return $response;die();
        $responseData = $response->json();

        return $response;die();
        Log::info('PPI Remitter Registration Verification Response: ', $responseData);

        if ($response->successful() && isset($responseData['statuscode']) && $responseData['statuscode'] === 'RNF') {
            // Store the verified remitter profile in session
            session(['verifiedRemitterProfile' => $responseData['data']]);
            return redirect()->route('rem.ppi.dashboard')->with('success', 'Remitter registered successfully.');
        } else {

            $message = $responseData['message'] ?? 'Verification failed';
            return $message;
            return view('user.ppi.errorPage', [
                'errorMessage' => $message,
            ]);
            // Log::error('PPI Remitter Registration Verification Error: ' . $message);
            // return redirect()->back()->withErrors(['error' => $message]);
           // return redirect()->back()->withErrors(['error' => 'Failed to verify remitter registration.']);
        }
    }
 public function getBanksdmt()
    {
        // Make the API call
        $customerOutletId = intval(session('outlet'));
        $response = Http::withHeaders([
            'Content-Type' => 'application/json',
        ])->post(env('liveUrl1').'cg/ppi/bank-list', [
        //
            'outLet' =>$customerOutletId,
            'CGAPI' => env('cgapi'),
        ]);
        // return $response; // Debugging line, remove in production
        // die();
        // Check if the response is successful
        if ($response->successful()) {
            $responseData = $response->json();
            return $responseData;
        } else {
            // Return an error message if the API call fails
            return response()->json(['error' => 'Failed to retrieve bank data.'], 500);
        }
    }

    public function beneficiaryRegister(Request $request)
    {
         $mobileNumber = $request->query('mobileNumber');
         $referenceKey = $request->query('referenceKey');
        $responseData = $this->getBanksdmt();

//return $referenceKey;die();
        return view('user.ppi.addBeneficiary', compact('mobileNumber', 'responseData', 'referenceKey'));
    }
    public function beneficiaryRegisterSubmit(Request $request)
    {
        //return $request->all();die();
        $request->validate([
            'mobile' => 'required|string',
            'benename' => 'required|string',
            'bankId' => 'required|string',
            'accno' => 'required|string',
            'ifsc' => 'required|string',
            'referenceKey' => 'required|string',
        ]);

        $response = Http::withHeaders([
            'Content-Type' => 'application/json',
        ])->post(env('liveUrl1').'cg/ppi/beneficiary-register', [
            'outlet' => intval(session('outlet')),
            'CGAPI' => env('cgapi'),
            'remitterMobileNumber' => $request->input('mobile'),
            'name' => $request->input('benename'),
            'bankId' => $request->input('bankId'),
            'accountNumber' => $request->input('accno'),
            'ifsc' => $request->input('ifsc'),
            'referenceKey' => $request->input('referenceKey'),
        ]);

        $responseData = $response->json();
        //return $response;die();
        Log::info('PPI Beneficiary Registration Response: ', $responseData);
        return view('user.ppi.beneficiaryResponse', [
            'response' => $responseData,
            'remitterMobileNumber' => $request->input('mobile'),
        ]);
       
    }

    public function beneficiaryDelete(Request $request)
    {
        //return $request->all();die();
        $request->validate([
            'beneficiaryId' => 'required|string',
            'remMobile' => 'required|string',
            'referenceKey' => 'required|string',
        ]);

        $response = Http::withHeaders([
            'Content-Type' => 'application/json',
        ])->post(env('liveUrl1').'cg/ppi/beneficiary-delete', [
            'outlet' => intval(session('outlet')),
            'CGAPI' => env('cgapi'),
            'beneficiaryId' => $request->input('beneficiaryId'),
            'remitterMobileNumber' => $request->input('remMobile'),
            'referenceKey' => $request->input('referenceKey'),
        ]);

        return $response; // Debugging line, remove in production
        die();
        $responseData = $response->json();
        Log::info('PPI Beneficiary Deletion Response: ', $responseData);

        
    }

    public function showSendMoneyForm(Request $request)
    {
        //return $request->all();die();
        $request->validate([
            'mobile' => 'required|numeric',
            'account' => 'required|string',
            'ifsc' => 'required|string',
            'beneName' => 'required|string',
            'beneficiaryId' => 'required|string',
            'referenceKey' => 'required|string',
        ]);
    //return $request->all();die();
         $mobile = $request->input('mobile');
            $account = $request->input('account');
            $ifsc = $request->input('ifsc');
            $beneficiaryId = $request->input('beneficiaryId');
            $beneName = $request->input('beneName');
            $referenceKey = $request->input('referenceKey');
            return view('user.ppi.send-money-form', compact('mobile', 'account', 'ifsc', 'beneName','referenceKey', 'beneficiaryId'));
    }

    public function generateTransactionOtp(Request $request)
    {
       // return $request->all();die();
        $request->validate([
            'amount' => 'required|numeric',
            'beneficiaryId' => 'required|string',
            'mobile' => 'required|string',
            'referenceKey' => 'required|string',
            'beneficiaryId' => 'required|string',
        ]);


        $response = Http::withHeaders([
            'Content-Type' => 'application/json',
        ])->post(env('liveUrl1').'cg/ppi/generate-txn-otp', [
            'outlet' => intval(session('outlet')),
            'CGAPI' => env('cgapi'),
            'amount' => $request->input('amount'),
            'beneficiaryId' => $request->input('beneficiaryId'),
            'remitterMobileNumber' => $request->input('mobile'),
            'referenceKey' => $request->input('referenceKey'),
        ]);

        $responseData = $response->json();
       // Log::info('PPI Transaction OTP Generation Response: ', $responseData);

        return $responseData;die();
        $statusCode= $responseData['statuscode'] ?? 'ERROR';
        if ($statusCode === 'TXN' || $statusCode === 'OTP') {
            // Store the transaction OTP in session
            session(['transactionOtp' => $responseData['data']]);
            return view('user.ppi.transactionOtp', [
                'responseData' => $responseData,
                'mobile' => $request->input('mobile'),
                'referenceKey' => $request->input('referenceKey'),
                'beneficiaryId' => $request->input('beneficiaryId'),
                'account' => $request->input('account'),
                'ifsc' => $request->input('ifsc'),
                'beneName' => $request->input('beneName'),
                'amount' => $request->input('amount'),
              
            ]);
        } else {
            // $message = $responseData['message'] ?? 'Failed to generate transaction OTP.';
            // Log::error('PPI Transaction OTP Generation Error: ' . $message);
            // return view('user.ppi.errorPage', [
            //     'errorMessage' => $message,
            // ]);

             return view('user.ppi.transactionOtp', [
                'responseData' => $responseData,
                'mobile' => $request->input('mobile'),
                'referenceKey' => $request->input('referenceKey'),
                'beneficiaryId' => $request->input('beneficiaryId'),
                'account' => $request->input('account'),
                'ifsc' => $request->input('ifsc'),
                'beneName' => $request->input('beneName'),
                'amount' => $request->input('amount'),
              
            ]);
        }
    }

    public function transaction(Request $request)
    {
        return $request->all();die();

         

        $request->validate([
            'otp' => 'required',
            'mobileNumber' => 'required|string',
            'referenceKey' => 'required|string',
            'beneficiaryId' => 'required|string',
            'account' => 'required|string',
            'ifsc' => 'required|string',
            'beneName' => 'required|string',
            'amount' => 'required|numeric',
            'latitude' => 'required|numeric',
            'longitude' => 'required|numeric',
            'transferMode' => 'required|string',
        ]);
         $role = session('role');
        $amountTr=$request->input('amount');
        $externalRef = Str::uuid()->toString();
        $otp = implode('', $request->input('otp'));
        $getAmount=DB::table('customer')
            ->where('username', session('username'))
            ->value('balance');
            $opb=$getAmount;
            $getAmount-=50; 

    if ($balance >= $amountTr && $getAmount > $amountTr) {
            // Proceed with the transaction
        } else {
            return view('user.ppi.errorPage', [
                'errorMessage' => 'Insufficient balance for this transaction.',
            ]);
        }
        $response = Http::withHeaders([
            'Content-Type' => 'application/json',
        ])->post(env('liveUrl1').'cg/ppi/transaction', [
            'outlet' => intval(session('outlet')),
            'CGAPI' => env('cgapi'),
            'otp' => $otp,
            'remitterMobileNumber' => $request->input('mobile'),
            'referenceKey' => $request->input('referenceKey'),
            'beneficiaryId' => $request->input('beneficiaryId'),
            'accountNumber' => $request->input('account'),
            'ifscCode' => $request->input('ifsc'),
            'beneName' => $request->input('beneName'),
            'amount' => $request->input('amount'),
            'externalRef' => $externalRef,
            'latitude' => $request->input('latitude'),
            'longitude' => $request->input('longitude'),
            'transferMode' => $request->input('transferMode'),
        ]);

        $responseData = $response->json();
        return $responseData;die();
        Log::info('PPI Transaction Response: ', $responseData);
        DB::table('transactions_ppi_instant_pay')->insert([
                'remitter_mobile_number' => $pry_mobile,
                'second_no'=>$mobile,
              //  'reference_key' => $request->input('transferMode'),
              'reference_key' => $externalRef,
                'customer_outlet_id' => $customerOutletId,  // Store customerOutletId
                'response_data' => json_encode($data),
                'opening_balance' =>$opb,
                'closing_balance' =>$opb,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
            $mode=$request->input('transferMode');
            if ($response['statuscode'] === "TXN" || $response['statuscode'] === "TUP") {
                $this->updateCustomerBalance(session('mobile'), $mode, $role, $externalRef);
            }

        if ($response->successful() && isset($response['statuscode']) && $response['statuscode'] === 'TXN' || $response['statuscode'] === 'TUP') {
            // Store the transaction data in session
            session(['transactionData' => $responseData['data']]);
            return view('user.ppi.receiept', [
                'response' => $responseData,
                'mobile' => $request->input('mobile'),
                'referenceKey' => $request->input('referenceKey'),
                'beneficiaryId' => $request->input('beneficiaryId'),
                'account' => $request->input('account'),
                'ifsc' => $request->input('ifsc'),
                'beneName' => $request->input('beneName'),
                'amount' => $request->input('amount'),
            ]);
        } else {
            // Handle error response
            $message = $responseData['message'] ?? 'Transaction failed';
            Log::error('PPI Transaction Error: ' . $message);
            return view('user.ppi.errorPage', [
                'errorMessage' => $message,
            ]);
        } 
       
    }

    private function updateCustomerBalance($mobile, $mode,$role,$externalRef)
{
   

    $transaction = DB::table('transactions_ppi_instant_pay')
        ->where('remitter_mobile_number', $mobile)
        ->latest('created_at')
        ->first();

    if (!$transaction) return;

    $response_data = json_decode($transaction->response_data, true);
    if (!isset($response_data['data']['txnValue']) || !in_array($response_data['statuscode'], ['TXN', 'TUP'])) return;

    $txnAmount = $response_data['data']['txnValue'];
    $realAmount = $response_data['data']['txnValue'];
    // Retailer info
    $retailer = DB::table('customer')->where('phone', $mobile)->first();
    if (!$retailer) return;

    // Distributor & Super Distributor info
    $distributor = DB::table('customer')->where('phone', $retailer->dis_phone)->first();
    $superDistributor = $distributor ? DB::table('customer')->where('phone', $distributor->dis_phone)->first() : null;

    // Retailer Commission
    $retailerData = $this->calculateCommission($txnAmount, 'retailer', $mode, $retailer->packageId);
    $retailerCommission = $retailerData['commission'];
    $charge = $retailerData['charge'];
    $tds = $retailerData['tds'];

    // Distributor Commission
    $distributorCommission = 0;
    $distributorData = ['commission' => 0];
    if ($distributor) {
        $distributorData = $this->calculateCommission($txnAmount, 'distibuter', $mode, $distributor->packageId);
        $distributorCommission = $distributorData['commission'];
    }

    // Super Distributor Commission
    $superCommission = 0;
    $superData = ['commission' => 0];
    if ($superDistributor) {
        $superData = $this->calculateCommission($txnAmount, 'sd', $mode, $superDistributor->packageId);
        $superCommission = $superData['commission'];
    }

    // Commission Differences
    $distributorEarning = max(0, $retailerCommission - $distributorCommission);
    $superEarning = max(0, $distributorCommission - $superCommission);

    // 1. Retailer Balance Update
    $retailerOpening = $retailer->balance;
    $retailerClosing = $retailerOpening - $txnAmount - $charge;
    $retailerFinalBalance = $retailerClosing + ($retailerCommission - $tds);

    DB::table('customer')->where('phone', $mobile)->update(['balance' => $retailerFinalBalance]);

    DB::table('transactions_dmt_instant_pay')->where('id', $transaction->id)->update([
        'opening_balance' => $retailerOpening,
        'closing_balance' => $retailerClosing,
        'commission' => $retailerCommission,
        'charges' => $charge,
        'tds' => $tds,
    ]);

    DB::table('getcommission')->insert([
        'retailermobile' => $mobile,
        'service' => 'Money Transfer',
        'sub_services' => $mode,
        'externalRef' =>$externalRef,
        'amount'=>$txnAmount,
        'commission' => $retailerCommission,
        'tds' => $tds,
        'opening_bal' => $retailerClosing,
        'closing_bal' => $retailerClosing + ($retailerCommission - $tds),
        'created_at' => now(),
        'updated_at' => now(),
    ]);

    // 2. Distributor Balance Update
    if ($distributor && $distributorEarning > 0) {
        $disOpening = $distributor->balance;
        $disClosing = $disOpening + $distributorEarning;

        DB::table('customer')->where('phone', $distributor->phone)->update(['balance' => $disClosing]);

        DB::table('dis_commission')->insert([
            'dis_no' => $distributor->phone,
            'services' => 'DMT1',
            'retailer_no' => $mobile,
            'commission' => $distributorEarning,
            'opening_balance' => $disOpening,
            'closing_balance' => $disClosing,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }

    // 3. Super Distributor Balance Update
    if ($superDistributor && $superEarning > 0) {
        $superOpening = $superDistributor->balance;
        $superClosing = $superOpening + $superEarning;

        DB::table('customer')->where('phone', $superDistributor->phone)->update(['balance' => $superClosing]);

        DB::table('dis_commission')->insert([
            'dis_no' => $superDistributor->phone,
            'services' => 'DMT1',
            'retailer_no' => $mobile,
            'commission' => $superEarning,
            'opening_balance' => $superOpening,
            'closing_balance' => $superClosing,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }

     $balance = DB::table('customer')
     ->where('phone', $mobile)
     ->value('balance');
     // Store the retrieved balance in the session
     session(['balance'=> $balance]);

    
//     dd([
//     'Retailer Commission' => $retailerCommission,
//     'Retailer TDS' => $tds,
//     'Retailer Charge' => $charge,
//     'Distributor Earning' => $distributorEarning,
//     'Super Distributor Earning' => $superEarning,
//     'Retailer Final Balance' => $retailerClosing + ($retailerCommission - $tds),
// ]);


}
private function calculateCommission($amount, $role, $mode, $packageId)
{
    $commissionRows = DB::table('commission_plan')
        ->where('packages', $role)
        ->where('service', 'PPI')
        ->where('sub_service', $mode)
        ->where('packegesId', $packageId)
        ->get();

    $charge = 0;
    $commission = 0;
    $tds = 0;

    foreach ($commissionRows as $row) {
                if ($amount >= $row->from_amount && $amount <= $row->to_amount) {
                    
                    // Calculate charge
                    $charge = $row->charge_in === 'Percentage'
                        ? ($amount * $row->charge / 100)
                        : $row->charge;
            
                    // Calculate commission
                    $commission = $row->commission_in === 'Percentage'
                        ? ($amount * $row->commission / 100)
                        : $row->commission;
            
                    // Calculate TDS
                    $tds = $row->tds_in === 'Percentage'
                        ? ($commission * $row->tds / 100)
                        : $row->tds;
            
                    break; // Stop after finding the first match
                }
            }

    return [
        'charge' => $charge,
        'commission' => $commission,
        'tds' => $tds,
    ];
}

}
