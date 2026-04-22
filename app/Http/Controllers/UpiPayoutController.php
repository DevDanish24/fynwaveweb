<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\UpiPayoutService;
use Illuminate\Support\Facades\DB;
use Symfony\Component\HttpFoundation\StreamedResponse;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Log;
use App\Helpers\ApiHelper;


class UpiPayoutController extends Controller
{
    protected $upiService;

    public function __construct(UpiPayoutService $upiService)
    {
        $this->upiService = $upiService;
    } 

    public function index(Request $request)
    {
         $isAppRequest = $request->input('source') === 'app';

    $username = $isAppRequest
        ? $request->input('username')
        : session('username');
        
    // $QRP=DB::table('customer')->where('username',$username)->value('QRP');
    // if($QRP==0)
    // {
    //     $message = 'UPI Transaction is disabled for your account.';
    //     $service = 'QRP';
    //     if ($isAppRequest) {
    //         return response()->json([
    //             'status' => false,
    //             'message' => $message,
    //         ]);
    //     }

    // return view('user.inactiveUser-services', compact('service', 'message'));
    // }
    //      $serviceCode='QR';
    //     $domain = trim(url('/'), '/') . '/';
    //     $service=DB::table('manage_services')->where('domain',$domain)->where('serviceCode',$serviceCode)->first();
    //     $serviceStatus=$service->status ?? 'inactive';
    //    // return $serviceStatus;die();

    //     if($serviceStatus=='inactive')
    //     {
    //         return view('user.inactive-services',compact('service'));
    //     }
        $transaction = DB::table('upipayout')->where('userId', session('username'))->orderby('created_at', 'desc')->get();
        
        return view('user.upiDmt.upi-payout', compact('transaction'));
    }

//     public function verifyUpi(Request $request)
// {
//     try {
//         $service = new \App\Services\InstantPayService();

//         // Call reusable service
//         $response = $service->verifyBankAccount($request->upiId);

//         // Return pure JSON response for AJAX
//         return response()->json($response->json());

//     } catch (\Exception $e) {
//         return response()->json([
//             'status' => 'ERROR',
//             'message' => $e->getMessage()
//         ], 500);
//     }
// }

    
public function verifyUpi(Request $request)
{
    $service = new \App\Services\InstantPayService();

    Log::info("📌 verifyUpi() called", [
        "raw_request" => $request->all()
    ]);

    try {

        $upi = $request->upiId;
        Log::info("📌 Extracted UPI ID", ["upiId" => $upi]);

        Log::info("📌 Calling InstantPayService->verifyUpi()");
        $response = $service->verifyUpi($upi);

        Log::info("📌 API Raw Response", ["api_response" => $response]);

        return response()->json($response);

    } catch (\Exception $e) {

        Log::error("❌ verifyUpi() Error", [
            "error" => $e->getMessage(),
            "line"  => $e->getLine(),
            "file"  => $e->getFile(),
        ]);

        return response()->json([
            "statuscode" => "ERR",
            "message" => $e->getMessage()
        ]);
    }
}

public function verifyUpiApp(Request $request)
{
    $service = new \App\Services\InstantPayService();

    $source = $request->source ?? 'web'; // app | web

    // Log::info("📌 verifyUpi() called", [
    //     "raw_request" => $request->all(),
    //     "source" => $source
    // ]);

    try {

        $upi = $request->upiId;
        // Log::info("📌 Extracted UPI ID", ["upiId" => $upi]);

        $response = $service->verifyUpi($upi);

        // Log::info("📌 API Raw Response", ["api_response" => $response]);

        // ✅ APP ke liye JSON
        if ($source === 'app') {
            return response()->json($response);
        }

        // ✅ WEB ke liye normal response
        return view('upi.verify-result', [
            'data' => $response
        ]);

    } catch (\Exception $e) {

        // Log::error("❌ verifyUpi() Error", [
        //     "error" => $e->getMessage(),
        //     "line"  => $e->getLine(),
        //     "file"  => $e->getFile(),
        // ]);

        if ($source === 'app') {
            return response()->json([
                "statuscode" => "ERR",
                "message" => $e->getMessage()
            ]);
        }

        return back()->with('error', $e->getMessage());
    }
}




public function showReceipt($id)
{
    $transaction = DB::table('upipayout')
       
        ->where('id', $id)
        ->first();

    return view('user.upiDmt.receipt', compact('transaction'));
}
//     public function sendPayout(Request $request)
//     {
//         $isAppRequest = strtolower($request->input('source')) === 'app';
//         //return $request;die();
//         $role= $isAppRequest ? $request->input('role') : session('role');
//         // $userId=session('username');
//         //return $userId;die(); 
//         $request->validate([
//             'amount' => 'required|numeric',
//             'upiId' => 'required|string',
//             'name' => 'required|string',

//         ]);
//     $txnId = 'UPI' . time() . rand(1000, 9999);
//     $userId = $isAppRequest ? $request->input('username') : session('username');
//     $customer = DB::table('customer')->where('username', $userId)->first();

//     if (!$customer) {
//         return view('user.upiDmt.error', ['error' => 'Customer not found.']);
//     }

//     // $isQRP = $customer->QRP;
//     // $domain = $customer->domain;
//     // $adminBalance = DB::table('resellers')->where('domain', $domain)->value('wallet');

//     // if ($adminBalance < $request->amount) {
//     //     return view('user.upiDmt.error', ['error' => 'Please connect with admin.']);
//     // }



//     // if ($isQRP != 1) {
//     //     return view('user.upiDmt.error', ['error' => 'QRP service is not activated for this user.']);
//     // }

//     $isPackage = $customer->packageId;
//     if (!$isPackage) {
//         return view('user.upiDmt.error', ['error' => 'Package is not activated for this user.']);
//     }

//     $balance = $customer->balance;
//     if ($balance < $request->amount) {
//         return view('user.upiDmt.error', ['error' => 'Insufficient balance.']);
//     }

//     // Commission logic
//     $commissionRows = DB::table('commission_plan')
      
//         ->where('service', 'QRP')
//         ->where('packegesId', $isPackage)
//         ->get();
// //return $commissionRows;die();
//     $charges = 0;
//     $commission = 0;
//     $tds = 0;
//     $payamount = $request->amount;

//     foreach ($commissionRows as $row) {
//         if ($payamount >= $row->from_amount && $payamount <= $row->to_amount) {
//             $charges = $row->charge_in === 'Percentage'
//                 ? ($payamount * $row->charge / 100)
//                 : $row->charge;
//             $commission = $row->commission_in === 'Percentage'
//                 ? ($payamount * $row->commission / 100)
//                 : $row->commission;
//             $tds = $row->tds_in === 'Percentage'
//                 ? ($charges * $row->tds / 100)
//                 : $row->tds;
//             break;
//         }
//     }

//     $totalDeduct = $payamount + $charges + $tds;
//     //return $totalDeduct;die();

//      if ($balance < $totalDeduct) {
//         return view('user.upiDmt.error', [
//     'error' => 'Transaction failed due to insufficient balance. Please ensure your wallet has enough amount including service charges.'
// ]);

//     }



    

//    // return $totalDeduct;die();
        
//            // dd($totalDeduct, $balance, $charges, $commission, $tds);die();
//  // ✅ Deduct Balance
//         // DB::table('customer')
//         //     ->where('username', session('username'))
//         //     ->decrement('balance', $totalDeduct);
//              // ✅ Insert payout request
//         DB::table('upipayout')->insert([
//             'userId'   => $userId,
//             'domain'=> rtrim(url('/'), '/') . '/',
//             'amount'       => $payamount,
//             'charges'      => $charges,
//             'tds'          => $tds,
//             'commission'   => $commission,
//             'status'       => 'pending',
//             'upiId'      => $request->upiId,
            
//             'name'     => $request->name,
//             'openingBalance'   => $balance,
//             'closingBalance'   => ($balance - $totalDeduct),
//             'txnid'       => $txnId,
//             'requestdata'     => '',

//             'created_at'   => now(),
//             'updated_at'   => now(),
//         ]);
//         //return $customer;die();
//        // return $request->all();die();

//        DB::table('customer')->where('username', $userId)->decrement('balance', $totalDeduct);
//         $response = $this->upiService->initiateTransfer(
//             $request->amount,
//             $request->upiId,
//             $request->name,
//             $txnId
//         );

//        // return $response;die();
// //         $response = '{
// //     "success": true,
// //     "status": "success",
// //     "message": "Payment successful",
// //     "txnId": "601340492310",
// //     "amount": 10,
// //     "orderId": "CTLUPIMKCIKHFA5ECD57EC",
// //     "code": 200,
// //     "timestamp": "2026-01-13T11:34:02.466Z"
// // }';;

// //         $response = json_decode($response, true);
//         //$response= response()->json($response);


//         $status = $response['status'] ?? 'failed';
//         $message = $response['message'] ?? 'Transaction failed';
//         $orderId = $response['orderId'] ?? null;
//     // if($response['status']==false)
//     //     {
//     //                 return view('user.upiDmt.error', ['error' => $message ]);

//     //     }
//         //return $status;die();
//         // Update payout status in database
//         if($response['status']==false)
//         {
//             DB::table('customer')->where('username', $userId)->increment('balance', $totalDeduct);
//              DB::table('upipayout')
//             ->where('txnid', $txnId)
//             ->update([
//                 'status' => 'failed',
//                 'responsedata' => json_encode($response),
//                 'updated_at' => now(),
//                 'orderId' => $orderId,
//                 'utr' => $response['txnId'] ?? null,
//                 'closingBalance' => $balance,
//                 // 'closingBalance' => $balance - $totalDeduct,
//             ]);
//                return view('user.upiDmt.error', ['error' => $message ]);
//         }
       
       
//         DB::table('upipayout')
//             ->where('txnid', $txnId)
//             ->update([
//                 'status' => $status,
//                 'responsedata' => json_encode($response),
//                 'updated_at' => now(),
//                 'orderId' => $orderId,
//                 'utr' => $response['txnId'] ?? null,
//                 // 'closingBalance' => $balance - $totalDeduct,
//             ]);

//         if ($status === 'true') {
//             //  DB::table('customer')
//             //     ->where('username', session('username'))
//             //     ->decrement('balance', $totalDeduct);
//             //DB::table('resellers')->where('domain', $domain)->decrement('wallet', $payamount);

//             // Update customer balance and commissions
//             $this->updateCustomerBalance($customer->phone, 'QRP',$role,$orderId, $userId);
//         } else {
//             // Refund amount in case of failure
//             // DB::table('customer')
//             //     ->where('username', session('username'))
//             //     ->increment('balance', $totalDeduct);
//         }

//         return back()->with([
//             'status' => $status,
//             'message' => "Please Connect with Admin",
//             'orderId' => $orderId,
// ]);

//     }





public function sendPayout(Request $request)
{
    $isAppRequest = strtolower($request->input('source')) === 'app';
    $role = $isAppRequest ? $request->input('role') : session('role');

    $request->validate([
        'amount' => 'required|numeric',
        'upiId' => 'required|string',
        'name' => 'required|string',
    ]);

    $txnId = 'UPI' . time() . rand(1000, 9999);

    $userId = $isAppRequest ? $request->input('username') : session('username');

    $customer = DB::table('customer')->where('username', $userId)->first();

    if (!$customer) {

        if ($isAppRequest) {
            return response()->json([
                'success' => false,
                'message' => 'Customer not found'
            ]);
        }

        return view('user.upiDmt.error', ['error' => 'Customer not found.']);
    }

    $isPackage = $customer->packageId;

    if (!$isPackage) {

        if ($isAppRequest) {
            return response()->json([
                'success' => false,
                'message' => 'Package not activated'
            ]);
        }

        return view('user.upiDmt.error', ['error' => 'Package is not activated for this user.']);
    }

    $balance = $customer->balance;

    if ($balance < $request->amount) {

        if ($isAppRequest) {
            return response()->json([
                'success' => false,
                'message' => 'Insufficient balance'
            ]);
        }

        return view('user.upiDmt.error', ['error' => 'Insufficient balance.']);
    }

    // Commission Calculation
    $commissionRows = DB::table('commission_plan')
        ->where('service', 'QRP')
        ->where('packegesId', $isPackage)
        ->get();

    $charges = 0;
    $commission = 0;
    $tds = 0;

    $payamount = $request->amount;

    foreach ($commissionRows as $row) {

        if ($payamount >= $row->from_amount && $payamount <= $row->to_amount) {

            $charges = $row->charge_in === 'Percentage'
                ? ($payamount * $row->charge / 100)
                : $row->charge;

            $commission = $row->commission_in === 'Percentage'
                ? ($payamount * $row->commission / 100)
                : $row->commission;

            $tds = $row->tds_in === 'Percentage'
                ? ($charges * $row->tds / 100)
                : $row->tds;

            break;
        }
    }

    $totalDeduct = $payamount + $charges + $tds;

    if ($balance < $totalDeduct) {

        $msg = 'Transaction failed due to insufficient balance including service charges.';

        if ($isAppRequest) {
            return response()->json([
                'success' => false,
                'message' => $msg
            ]);
        }

        return view('user.upiDmt.error', ['error' => $msg]);
    }

    // Insert payout record
    DB::table('upipayout')->insert([
        'userId' => $userId,
        'domain' => rtrim(url('/'), '/') . '/',
        'amount' => $payamount,
        'charges' => $charges,
        'tds' => $tds,
        'commission' => $commission,
        'status' => 'pending',
        'upiId' => $request->upiId,
        'name' => $request->name,
        'openingBalance' => $balance,
        'closingBalance' => ($balance - $totalDeduct),
        'txnid' => $txnId,
        'requestdata' => '',
        'created_at' => now(),
        'updated_at' => now(),
    ]);

    // Deduct balance
    DB::table('customer')
        ->where('username', $userId)
        ->decrement('balance', $totalDeduct);

    // Call API
    $response = $this->upiService->initiateTransfer(
        $request->amount,
        $request->upiId,
        $request->name,
        $txnId
    );

    $status = $response['status'] ?? false;
    $message = $response['message'] ?? 'Transaction failed';
    $orderId = $response['orderId'] ?? null;

    // If API Failed
    if ($status == false) {

        DB::table('customer')
            ->where('username', $userId)
            ->increment('balance', $totalDeduct);

        DB::table('upipayout')
            ->where('txnid', $txnId)
            ->update([
                'status' => 'failed',
                'responsedata' => json_encode($response),
                'updated_at' => now(),
                'orderId' => $orderId,
                'utr' => $response['txnId'] ?? null,
                'closingBalance' => $balance
            ]);

        if ($isAppRequest) {
            return response()->json([
                'success' => false,
                'message' => $message
            ]);
        }

        return view('user.upiDmt.error', ['error' => $message]);
    }

    // Update payout
    DB::table('upipayout')
        ->where('txnid', $txnId)
        ->update([
            'status' => 'success',
            'responsedata' => json_encode($response),
            'updated_at' => now(),
            'orderId' => $orderId,
            'utr' => $response['txnId'] ?? null,
        ]);

    // Commission distribution
    $this->updateCustomerBalance($customer->phone, 'QRP', $role, $orderId, $userId);

    if ($isAppRequest) {

        return response()->json([
            'success' => true,
            'status' => 'success',
            'message' => $message,
            'txnId' => $txnId,
            'orderId' => $orderId,
            'amount' => $payamount
        ]);
    }

    return back()->with([
        'status' => 'success',
        'message' => $message,
        'orderId' => $orderId
    ]);
}
//     private function responseBySource($source, $success, $message, $data = [])
// {
//     if ($source === 'app') {
//         return response()->json([
//             'success' => $success,
//             'status'  => $success ? 'success' : 'failed',
//             'message' => $message,
//             'data'    => $data,
//         ]);
//     }

//     // 🌐 WEB RESPONSE
//     if ($success) {
//         return redirect()->back()->with('success', $message);
//     } else {
//         return redirect()->back()->with('error', $message);
//         //return view('user.upiDmt.error', ['error' => $message]);
//     }
// }


// public function sendPayoutApp(Request $request)
// {
//     $source = $request->source ?? 'app';
//     $role = $request->input('role');
//     $username = $request->input('username');

//     $request->validate([
//         'amount' => 'required|numeric',
//         'upiId'  => 'required|string',
//         'name'   => 'required|string',
//     ]);

//     $txnId = 'UPI' . time() . rand(1000, 9999);
//     $userId = $username;

//     $customer = DB::table('customer')->where('username', $userId)->first();

//     if (!$customer) {
//         return $this->responseBySource($source,false,'Customer not found');
//     }

//     $isPackage = $customer->packageId;

//     if (!$isPackage) {
//         return $this->responseBySource($source,false,'Package not activated');
//     }

//     if ($customer->balance < $request->amount) {
//         return $this->responseBySource($source,false,'Insufficient balance');
//     }

//     // ✅ Commission
//     $commissionRows = DB::table('commission_plan')
//         ->where('service','QRP')
//         ->where('packegesId',$isPackage)
//         ->get();

//     $charges = 0;
//     $commission = 0;
//     $tds = 0;
//     $payamount = $request->amount;

//     foreach ($commissionRows as $row) {

//         if ($payamount >= $row->from_amount && $payamount <= $row->to_amount) {

//             $charges = $row->charge_in === 'Percentage'
//                 ? ($payamount * $row->charge / 100)
//                 : $row->charge;

//             $commission = $row->commission_in === 'Percentage'
//                 ? ($payamount * $row->commission / 100)
//                 : $row->commission;

//             $tds = $row->tds_in === 'Percentage'
//                 ? ($charges * $row->tds / 100)
//                 : $row->tds;

//             break;
//         }
//     }

//     $totalDeduct = $payamount + $charges + $tds;

//     if ($customer->balance < $totalDeduct) {
//         return $this->responseBySource($source,false,'Insufficient balance including charges');
//     }

//     // ✅ Insert payout request
//     DB::table('upipayout')->insert([
//         'userId' => $userId,
//         'domain' => rtrim(url('/'), '/') . '/',
//         'amount' => $payamount,
//         'charges' => $charges,
//         'tds' => $tds,
//         'commission' => $commission,
//         'status' => 'pending',
//         'upiId' => $request->upiId,
//         'name' => $request->name,
//         'openingBalance' => $customer->balance,
//         'closingBalance' => ($customer->balance - $totalDeduct),
//         'txnid' => $txnId,
//         'created_at' => now(),
//         'updated_at' => now(),
//     ]);

//     // ✅ Deduct balance
//     DB::table('customer')
//         ->where('username',$userId)
//         ->decrement('balance',$totalDeduct);

//     // ✅ Call payout API
//     $response = $this->upiService->initiateTransfer(
//         $payamount,
//         $request->upiId,
//         $request->name,
//         $txnId
//     );

//     $status = $response['status'] ?? 'failed';
//     $message = $response['message'] ?? 'Transaction failed';
//     $orderId = $response['orderId'] ?? null;

//     // ❌ FAILURE
//     if ($status !== 'success') {

//         DB::table('customer')
//             ->where('username',$userId)
//             ->increment('balance',$totalDeduct);

//         DB::table('upipayout')
//             ->where('txnid',$txnId)
//             ->update([
//                 'status' => 'failed',
//                 'responsedata' => json_encode($response),
//                 'orderId' => $orderId,
//                 'utr' => $response['txnId'] ?? null,
//                 'closingBalance' => $customer->balance,
//                 'updated_at' => now(),
//             ]);

//         return $this->responseBySource(
//             $source,
//             false,
//             $message,
//             [
//                 'txnid'=>$txnId,
//                 'orderId'=>$orderId
//             ]
//         );
//     }

//     // ✅ SUCCESS
//     DB::table('upipayout')
//         ->where('txnid',$txnId)
//         ->update([
//             'status' => 'success',
//             'responsedata' => json_encode($response),
//             'orderId' => $orderId,
//             'utr' => $response['txnId'] ?? null,
//             'updated_at' => now(),
//         ]);

//     $this->updateCustomerBalance($customer->phone,'QRP',$role,$orderId,$userId);

//     return $this->responseBySource(
//         $source,
//         true,
//         $message,
//         [
//             'txnid'=>$txnId,
//             'orderId'=>$orderId,
//             'status'=>'success'
//         ]
//     );
// }


    public function checkPayoutStatus(Request $request)
    {
        $request->validate([
            'order_id' => 'required|string',
        ]);

        $response = $this->upiService->checkStatus($request->order_id);

        return response()->json($response);
    }

public function testDemo()
    {
        // return "Hello";
        // die();
        // $email=env('Business_Email');
        // return $email;die();
        $mobile = session('mibile');
        $role = session('role');
        $externalRef = 'APAePS-' . strtoupper(uniqid(date('YmdHis')));
        $customerOutletId = intval(session('outlet'));
        //$externalRef = 'APAePS-' . strtoupper(uniqid(date('YmdHis')));
        // $externalRef = 'APAePS-' . date('Ymd') . '' . str_pad(mt_rand(1, 999), 3, '0', STR_PAD_LEFT);
        $externalRef = 'APAePS' . date('Y') . '' . round(microtime(true) * 1000);

       return  $this->updateCustomerBalance(session('mobile'), 'QPR',session('role'), $externalRef,$userId);
    }

 private function updateCustomerBalance($mobile, $mode,$role,$externalRef,$userId)
  {

    //return session('username');die();
   $domain = trim(url('/'), '/') . '/';

    $transaction = DB::table('upipayout')
        ->where('userId', $userId)
        ->latest('created_at')
        ->first();

//return $transaction;die();
    if (!$transaction) return;

    $response_data = json_decode($transaction->responsedata, true);
    if (!isset($response_data['amount']) || !in_array($response_data['status'], ['success',])) return;

    $txnAmount = $response_data['amount'];
    $realAmount = $response_data['amount'];
    // Retailer info
    $retailer = DB::table('customer')->where('phone', $mobile)->first();
    $username=$retailer->username;
    //return $retailer;die();
    if (!$retailer) return;

    // Distributor & Super Distributor info
    $distributor = DB::table('customer')->where('phone', $retailer->dis_phone)->first();
    $superDistributor = $distributor ? DB::table('customer')->where('phone', $distributor->dis_phone)->first() : null;

    // Retailer Commission
    $retailerData = $this->calculateCommission($txnAmount, 'retailer', $mode, $retailer->packageId);
      // return $retailerData;die();
    $retailerCommission = $retailerData['commission'];
    $charge = $retailerData['charge'];
    //return $charge;die();
    $tds = $retailerData['tds'];

    // Distributor Commission
    $distributorCommission = 0;
    $distributorData = ['commission' => 0];
    if ($distributor) {
        $distributorData = $this->calculateCommission($txnAmount, 'distibuter', $mode, $distributor->packageId);
        //return $distributorData;die();
        $distributorCommission = $distributorData['commission'];
    }

    // Super Distributor Commission
    $superCommission = 0;
    $superData = ['commission' => 0];
    if ($superDistributor) {
        $superData = $this->calculateCommission($txnAmount, 'sd', $mode, $superDistributor->packageId);
       // return $superData;die();
        $superCommission = $superData['commission'];
    }

    // Commission Differences
    //dd($charge,$distributorCommission,$charge - $distributorCommission,$distributorCommission - $superCommission,$superCommission);
    $distributorEarning = max(0, $charge - $distributorCommission);
    if($superCommission==null)
    {
        $superEarning=0;
    }
    else
    {
          $superEarning = max(0, $distributorCommission - $superCommission);

    }
   
//dd($charge,$distributorEarning,$superEarning,$distributorCommission,$superCommission);
    // 1. Retailer Balance Update
    $retailerOpening = $retailer->balance;
    $retailerClosing = $retailerOpening - $txnAmount - $charge;
    $retailerFinalBalance = $retailerClosing + ($retailerCommission - $tds);

    // DB::table('customer')->where('phone', $mobile)->update(['balance' => $retailerFinalBalance]);

    // DB::table('upipayout')->where('id', $transaction->id)->update([
    //     'openingBalance' => $retailerOpening,
    //     'closingBalance' => ($retailerClosing - $tds),
    //     'commission' => $retailerCommission,
    //     'charges' => $charge,
    //     'tds' => $tds,
    // ]);

    DB::table('getcommission')->insert([
        'retailermobile' => $mobile,
        'service' => 'PayNow',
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
    // 2. Distributor Balance Update
   if (
    $distributor &&
    $distributorEarning > 0 &&
    in_array($distributor->role, ['distibuter', 'sd'])
) {
    $disOpening = $distributor->balance;
    $disClosing = $disOpening + $distributorEarning;

    DB::table('customer')
        ->where('phone', $distributor->phone)
        ->update([
            'balance' => $disClosing
        ]);

    DB::table('dis_commission')->insert([
        'dis_no'           => $distributor->phone,
        'domain'           => $domain ?? '',
        'services'         => 'PayNow',
        'retailer_no'      => $mobile,
        'commission'       => $distributorEarning,
        'opening_balance'  => $disOpening,
        'closing_balance'  => $disClosing,
        'created_at'       => now(),
        'updated_at'       => now(),
    ]);
}

    if (
    $superDistributor &&
    $superEarning > 0 &&
    $superDistributor->role === 'sd'
) {
    $superOpening = $superDistributor->balance;
    $superClosing = $superOpening + $superEarning;

    DB::table('customer')
        ->where('phone', $superDistributor->phone)
        ->update([
            'balance' => $superClosing
        ]);

    DB::table('dis_commission')->insert([
        'dis_no'           => $superDistributor->phone,
        'domain'           => $domain ?? '',
        'services'         => 'PayNow',
        'retailer_no'      => $mobile,
        'commission'       => $superEarning,
        'opening_balance'  => $superOpening,
        'closing_balance'  => $superClosing,
        'created_at'       => now(),
        'updated_at'       => now(),
    ]);
}

     $balance = DB::table('customer')
     ->where('phone', $mobile)
     ->value('balance');
     // Store the retrieved balance in the session
     session(['balance'=> $balance]);

//$apiBalance = ApiHelper::decreaseBalance($username, $realAmount, 'QRP');

//return $apiBalance;die();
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
     ->where('service', 'QRP')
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
                    if($role !='retailer')
                    {
                         $commission = $row->charge_in === 'Percentage'
                        ? ($amount * $row->charge / 100)
                        : $row->charge;
                    }
                    else{
                         $commission = $row->commission_in === 'Percentage'
                        ? ($amount * $row->commission / 100)
                        : $row->commission;
                    }
                   
            
                    // Calculate TDS
                    $tds = $row->tds_in === 'Percentage'
                        ? ($charge * $row->tds / 100)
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


public function export(Request $request)
{
    $type = $request->query('type', 'csv'); // csv|xlsx|pdf
    $rows = DB::table('upipayout')->where('userId', session('username'))->orderByDesc('created_at')->get();

    if ($type === 'csv') {
        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="upi_transactions.csv"',
        ];
        $columns = ['#','Txn ID','Order ID','Amount','UPI ID','Name','Status','Created At'];
        $i = 0;

        $callback = function () use ($rows, $columns, &$i) {
            $FH = fopen('php://output', 'w');
            fputcsv($FH, $columns);
            foreach ($rows as $r) {
                fputcsv($FH, [
                    ++$i,
                    $r->txnid,
                    $r->orderId,
                    $r->amount,
                    $r->upiId,
                    $r->name,
                    $r->status,
                    $r->created_at,
                ]);
            }
            fclose($FH);
        };

        return new StreamedResponse($callback, 200, $headers);
    }

    if ($type === 'xlsx') {
        // Simple XLSX via CSV fallback; for real XLSX use maatwebsite/excel
        $headers = [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
            'Content-Disposition' => 'attachment; filename="upi_transactions.xlsx"',
        ];
        $columns = ['#','Txn ID','Order ID','Amount','UPI ID','Name','Status','Created At'];
        $i = 0;

        $callback = function () use ($rows, $columns, &$i) {
            $FH = fopen('php://output', 'w');
            // Many spreadsheet apps open CSV even with .xlsx; to keep simple:
            fputcsv($FH, $columns);
            foreach ($rows as $r) {
                fputcsv($FH, [
                    ++$i, $r->txnid, $r->orderId, $r->amount, $r->upiId, $r->name, $r->status, $r->created_at,
                ]);
            }
            fclose($FH);
        };
        return new StreamedResponse($callback, 200, $headers);
    }

    if ($type === 'pdf') {
        $pdf = Pdf::loadView('user.upiDmt.exports.transactions-pdf', ['rows' => $rows]);
        return $pdf->download('upi_transactions.pdf');
    }

    abort(400, 'Invalid export type');
}

public function receipt($id)
{
    $row = DB::table('upipayout')
        ->where('userId', session('username'))
        ->where('id', $id)
        ->first();

    abort_if(!$row, 404);

    // PDF Receipt view
    $pdf = Pdf::loadView('user.upiDmt.receipt', ['t' => $row]);
    return $pdf->stream('receipt_'.$row->txnid.'.pdf');
}

public function adminLedger()
{
    $transactions = DB::table('upipayout')
        ->where('domain', rtrim(url('/'), '/') . '/')
        ->orderBy('created_at', 'desc')
        ->get();

       

    return view('admin.reports.upiPayout', compact('transactions'));
}

public function resellerLedger()
{
    $transactions = DB::table('upipayout')
        ->orderBy('created_at', 'desc')
        ->get();

    return view('reseller.reports.upiPayout', compact('transactions'));
}


//callbackj
public function payoutCallback(Request $request)
{
    //return $request->all();
    Log::info('🔔 UPI CALLBACK HIT', [
        'payload' => $request->all()
    ]);

    try {

        $txnId   = $request->input('reference_id');      // your internal txnId
        $orderId = $request->input('payment_id');    // provider orderId
        $status  = strtolower($request->input('status'));
        $utr     = $request->input('rrn');
        $amount  = $request->input('amount');

        $transaction = DB::table('upipayout')
            ->where('txnid', $txnId)
            ->first();

        if (!$transaction) {
            Log::error("❌ Callback: Transaction not found", ['txnid' => $txnId]);
            return response()->json(['message' => 'Transaction not found'], 404);
        }

        // ✅ Idempotency check (duplicate callback protection)
        if (in_array($transaction->status, ['success', 'failed'])) {
            return response()->json(['message' => 'Already processed']);
        }

        // ✅ Update transaction
        DB::table('upipayout')
            ->where('txnid', $txnId)
            ->update([
                'status'       => $status,
                'orderId'      => $orderId,
                'utr'          => $utr,
                'responsedata' => json_encode($request->all()),
                'updated_at'   => now(),
            ]);

        // ✅ If Failed → Refund
        if ($status === 'failed') {

            $refundAmount = $transaction->amount + $transaction->charges + $transaction->tds;

            DB::table('customer')
                ->where('username', $transaction->userId)
                ->increment('balance', $refundAmount);

            Log::info("💰 Refund Processed", [
                'user' => $transaction->userId,
                'amount' => $refundAmount
            ]);
        }

        // ✅ If Success → Commission Settlement
        if ($status === 'success') {

            $customer = DB::table('customer')
                ->where('username', $transaction->userId)
                ->first();

            if ($customer) {
                $this->updateCustomerBalance(
                    $customer->phone,
                    'QRP',
                    $customer->role,
                    $orderId,
                    $transaction->userId
                );
            }
        }

        return response()->json(['message' => 'Callback processed']);

    } catch (\Exception $e) {

        Log::error('❌ CALLBACK ERROR', [
            'error' => $e->getMessage()
        ]);

        return response()->json(['message' => 'Server Error'], 500);
    }
}

}
