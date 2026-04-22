<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class aepsPayoutController extends Controller
{
    public function index()
    {
        // Logic to handle AEPS settlement view
        return view('user.aepsPayout.index');
    }

   

    

public function submit(Request $request)
{

    return view('user.serverError'); // For debugging, remove this line in production
    die();
//     dd(session()->all());
// die();
    $userID= session('username');
    // Get form inputs
    $mobileNo = session('mobile');
    $amount = $request->input('txnAmount');
    $txnType = 'IMPS'; // Assuming IMPS for AEPS Payout
    $accountNo = session('accountNo');
    $ifscCode = session('ifsc');
    $bankName =session('bankName');
    $accountType = $request->input('accountType');
    $accountHolderName = session('user_name');
    $emailId = env('Business_Email');

    // Generate unique order ID
    $orderId = 'ORDTXN' . time();

    // Get API Key from .env
    $CGAPI = env('cgapi');
    // dd($CGAPI,$mobileNo,$amount,$accountNo,$ifscCode,$bankName,$accountHolderName,$txnType,$accountType,$emailId,$orderId,$userID);
    // die();
    // Get AEPS Wallet balance
    $walletBalance = DB::table('customer')
        ->where('username', session('username'))
        ->value('aepsWallet');

    $availableBalance = $walletBalance - 50; // Keep ₹50 buffer

    if ($availableBalance < $amount) {
        //return "ok";die();
        return back()->with('error', 'Insufficient balance for settlement.');
    }

    // Prepare API payload
    $payload = [
        "CGAPI" => $CGAPI,
        "mobileNo" => $mobileNo,
        "txnAmount" => $amount,
        "accountNo" => $accountNo,
        "ifscCode" => $ifscCode,
        "bankName" => $bankName,
        "accountHolderName" => $accountHolderName,
        "txnType" => $txnType,
        "accountType" => $accountType,
        "emailId" => $emailId,
        "orderRefNo" => $orderId
    ];

	$url = env('API_URL') . '/v5/payout/send/aeps';
    //return $url;

    try {
        // Send API Request
        $response = Http::timeout(120)
             ->post($url, $payload);

        $result = $response->json();
       // return $response;die();
        if ($response->successful() && isset($result['transaction']['txnStatus'])) {
            $txnStatus = $result['transaction']['txnStatus'];
            $txnDesc = $result['transaction']['statusDesc'] ?? 'N/A';
            $orderRef = $result['transaction']['orderRefNo'];
            $payoutId = $result['transaction']['payoutId'];
            $paymentDate = $result['data']['payment_date'] ?? null;
            $closingBalance = $result['data']['closing_balance'] ?? null;

            // Log settlement in DB
            DB::table('aeps_settlements')->insert([
                'username' => session('username'),
                'amount' => $amount,
                'order_id' => $orderRef,
                'payout_id' => $payoutId,
                'status' => $txnStatus,
                'txn_status_desc' => $txnDesc,
                'payment_date' => $paymentDate,
                'closing_balance' => $closingBalance,
                'response' => json_encode($result),
                'created_at' => now()
            ]);
            // Calculate commission
            $role = session('role');
            $packageId = session('packageId');
            $commissionData = $this->calculateCommission($amount, $role, $packageId);
            $charge = $commissionData['charge'];
            $commission = $commissionData['commission'];
            $tds = $commissionData['tds'];  
            // Log commission in DB
            
            // Deduct wallet only on SUCCESS
            if ($txnStatus === 'SUCCESS') {
                $totalDeduction = $amount + $charge + $tds;
                DB::table('aeps_settlements')->where('order_id', $orderRef)->update([
                    'charge' => $charge,
                    'commission' => $commission,
                    'tds' => $tds
                ]); 
                DB::table('customer')
                    ->where('username', session('username'))
                    ->decrement('aepsWallet', $totalDeduction);

                    DB::table('aeps_settlements')->where('order_id', $orderRef)->update([
                        'charge' => $charge,
                        'commission' => $commission,
                        'tds' => $tds
                    ]);

                return back()->with('success', 'Settlement successful. Ref ID: ' . $orderRef);
            } else {
                return "Kucch to GadBad hai Daya";
                return back()->with('error', "Settlement {$txnStatus}: {$txnDesc}");
            }
        } else {
            return "Error aa rha hai"; // For debugging
            //return back()->with('error', 'Invalid or unexpected API response.');
        }

    } catch (\Exception $e) {
        return "API Error: " . $e->getMessage();
    }
}

private function calculateCommission($amount, $role, $packageId)
{
    $commissionRows = DB::table('commission_plan')
        ->where('packages', $role)
        ->where('service', 'AEPSPAYOUT')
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
