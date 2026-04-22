<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Validator;
use Carbon\Carbon;
use App\Helpers\ApiHelper;
use Illuminate\Support\Str;

use Illuminate\Support\Facades\Log;

class cgPayoutController extends Controller
{
    
      public function getBanksdmt()
    {
        // Make the API call
        $customerOutletId = intval(session('outlet'));
        $response = Http::withHeaders([
            'Content-Type' => 'application/json',
        ])->post(env('liveUrl').'v1/dmt/BankDetails', [
        //
            'outLet' =>'496699'
        ]);
                // return $response;
                // die();
        if ($response->successful()) {
            $responseData = $response->json();
            return $responseData;
        } else {
            // Return an error message if the API call fails
            return response()->json(['error' => 'Failed to retrieve bank data.'], 500);
        }
    }
    public function verifyUserForm()
    {
        
        
        return view('user.cgpayout.tokenGen');
        //return view('user.cgpayout.serveDown');
    }

    public function profile()
    {
        $userid = session('username');

        $beneFiciary = DB::table('payoutbeneficiary')
            ->where('userId', $userid)
            ->orderBy('id', 'desc') // or 'created_at', if available
            ->get();

        $todayTxn = DB::table('cgpayout')
    ->where('retailerId', $userid)
    ->where('status', 'CREDITED')
    ->whereDate('created_at', Carbon::today())
    ->sum('amount');

$monthTxn = DB::table('cgpayout')
    ->where('retailerId', $userid)
     ->where('status', 'CREDITED')
    ->whereMonth('created_at', Carbon::now()->month)
    ->whereYear('created_at', Carbon::now()->year)
    ->sum('amount');

$totalTxn = DB::table('cgpayout')
    ->where('retailerId', $userid)
     ->where('status', 'CREDITED')
    ->sum('amount');

        
       // return $beneFiciary;

        return view('user.cgpayout.cgpDashboard',compact('beneFiciary','todayTxn','monthTxn','totalTxn'));
    }

   public function addBeneficiaryForm()
    {
         $responseData = $this->getBanksdmt();
        // return $responseData;die();
        return view('user.cgpayout.addBeneficiary',compact('responseData'));
    }
 public function addBeneficiary(Request $request)
{
    
    //return $request;die();
    $verifyON=$request->verifyCheck;
    //return $verifyON;die();
    // Step 0: Validate request
    $validator = Validator::make($request->all(), [
        'benename'    => 'required|string|max:100',
        'beneMobile'  => 'required|digits:10',
        'accno'       => 'required|string|min:6|max:20',
        'bankname'    => 'required|string',
        'ifsc'        => 'required|string|size:11',
    ], [
        'benename.required'     => 'Beneficiary name is required.',
        'beneMobile.required'   => 'Mobile number is required.',
        'beneMobile.digits'     => 'Mobile number must be exactly 10 digits.',
        'accno.required'        => 'Account number is required.',
        'bankname.required'     => 'Bank name is required.',
        'ifsc.required'         => 'IFSC code is required.',
        'ifsc.size'             => 'IFSC code must be exactly 11 characters.',
    ]);

    if ($validator->fails()) {
        return redirect()->back()->withErrors($validator)->withInput();
    }

    try {
        // Step 1: Check wallet balance
        $walletAmt = DB::table('customer')
            ->where('username', session('username'))
            ->value('balance');

        if ($walletAmt === null) {
            return redirect()->back()->with('error', 'User not found or wallet not available.');
        }

        if ($walletAmt <= 10) {
            return redirect()->back()->with('error', 'Insufficient wallet balance to verify beneficiary.');
        }
            
            if($verifyON=='on')
            {
                
                // Step 2: Verify Account via API
        $verifyResponse = Http::withHeaders([
            'Content-Type' => 'application/json',
            'Accept'       => 'application/json',
        ])->post('https://codegraphi.com/B2B/api/v1/account/verify', [
            'outlet'        => '496699',
            'accountNumber' => $request->accno,
            'ifsc'          => $request->ifsc,
            'latitude'      => $request->latitude ?? 28.6139,
            'longitude'     => $request->longitude ?? 77.2090
        ]);
            
            //return $verifyResponse;die();
        // if ($verifyResponse->failed()) {
        //   return redirect()->back()->with('error', 'Location permission has been denied. Please enable it to continue.');

        // }
        
            $message = $verifyData['message'] ?? 'Account verification failed. Please check details1.';
            
        $verifyData = $verifyResponse->json();
          if ($verifyResponse->failed()) {
          return redirect()->back()->with('error', $message);

        }
        // return $verifyData;die();
        // Check response structure
        // Agar API ne success:false diya hai
      
        if (!isset($verifyData['success']) || $verifyData['success'] !== true) {
            $message = $verifyData['message'] ?? 'Account verification failed. Please check details.2';
            return redirect()->back()->with('error', $message);
        }

        $deductResponse = ApiHelper::decreaseBalance(env('Business_Email'), 3, 'Bank Account Verification');
                
            }
        
        // Step 3: Extract verified details
        $verifiedName    = $verifyData['payee_name'] ?? $request->benename;
        $verifiedAccount = $verifyData['account_no'] ?? $request->accno;
        $verifiedIfsc    = $verifyData['ifsc'] ?? $request->ifsc;


        //dd($verifiedAccount,$verifiedName,$verifiedIfsc);die();
        // Step 4: Deduct verification charge from wallet
        $deducted = DB::table('customer')
            ->where('username', session('username'))
            ->decrement('balance', 3);

        if (!$deducted) {
            return redirect()->back()->with('error', 'Wallet deduction failed.');
        }

        // Update session balance
        $balance = DB::table('customer')
            ->where('username', session('username'))
            ->value('balance');
        session(['balance' => $balance]);

        // Step 5: Save beneficiary
        DB::table('payoutbeneficiary')->insert([
            'businessId'     => env('BUSINESS_ID'),
            'businessEmail'  => env('BUSINESS_EMAIL'),
            'beneName'       => $verifiedName,
            'beneAccount'    => $verifiedAccount,
            'beneBankName'   => $request->bankname,
            'beneIFSC'       => $verifiedIfsc,
            'beneMobileNo'   => $request->beneMobile,
            'retailerMobile' => session('mobile'),
            'userId'         => session('username'),
            'created_at'     => now(),
            'updated_at'     => now(),
        ]);

        return redirect()->route('usercg.verifyForm')->with('success', 'Beneficiary verified and registered successfully!');

    } catch (\Exception $e) {
        Log::error('Add Beneficiary Error: ' . $e->getMessage());
        return redirect()->back()->with('error', 'Something went wrong. Please try again later.');
    }
}


      public function deleteBeneficiary(Request $request)
{
    $request->validate([
        'beneficiaryId' => 'required|integer|exists:payoutbeneficiary,id',
    ]);

    $businessId = session('business_id'); // or use auth()->id() if logged-in user is the business

    $beneficiary = DB::table('payoutbeneficiary')
        ->where('id', $request->beneficiaryId)
        ->where('userid', session('username'))
        ->first();

    if (!$beneficiary) {
        return redirect()->back()->with('error', 'Beneficiary not found or unauthorized.');
    }

    DB::table('payoutbeneficiary')->where('id', $request->beneficiaryId)->delete();

    return redirect()->route('usercg.verifyForm')->with('success',  'Beneficiary deleted successfully!');
}
    


// public function sendMoneyForm(Request $request)
// {
//     //return $request;die();
//     $realAmountTx=$request->amount;
//     //return $realAmountTx;die();
//     try {
//         DB::beginTransaction(); // ✅ Transaction start

//         $BusinessEmail = env('Business_Email');
//         $BusinessId    = env('Business_Id');
//         $token         = 123456;

//         $payamount  = $request->amount;
//         $charges    = 0;
//         $tds        = 0;

//         // ✅ Current Balance Check
//         $realAmount = DB::table('customer')->where('username', session('username'))->value('balance');
//         if (!$realAmount || $realAmount < $payamount) {
//             return response()->json([
//                 'status'  => false,
//                 'message' => 'Insufficient Wallet Balance. Please connect Admin',
//             ], 400);
//         }

//         // ✅ Charges & TDS calculation
//         if ($payamount >= 100 && $payamount < 1000) {
//             $charges = 3;
//         } elseif ($payamount >= 1000 && $payamount < 25000) {
//             $charges = 5;
//         } elseif ($payamount >= 25000 && $payamount < 100000) {
//             $charges = 8;
//         } elseif ($payamount >= 100000 && $payamount < 150000) {
//             $charges = 12;
//         } elseif ($payamount >= 150000) {
//             $charges = 22;
//         }
//         $tds         = $charges * 0.02;
//         $totalDeduct = $payamount + $charges + $tds;

//         $openingBal = $realAmount;
//         $closingBal = $realAmount - $totalDeduct;
//         $RefNo      = 'XORD' . strtoupper(Str::random(10));

//         // ✅ Deduct Balance
//         DB::table('customer')
//             ->where('username', session('username'))
//             ->decrement('balance', $totalDeduct);

//         // ✅ Insert payout request
//         DB::table('cgpayout')->insert([
//             'retailerId'   => session('username'),
//             'phone'        => session('mobile'),
//             'amount'       => $payamount,
//             'charges'      => $charges,
//             'tds'          => $tds,
//             'commission'   => 0,
//             'status'       => 'INITIATED',
//             'account'      => $request->account,
//             'ifsc'         => $request->ifsc,
//             'baneName'     => $request->name,
//             'openingBal'   => $openingBal,
//             'closingBal'   => $closingBal,
//             'txn_no'       => $RefNo,
//             'response'     => '',
//             'created_at'   => now(),
//             'updated_at'   => now(),
//         ]);

//         // ✅ API Call
//          $response = Http::withHeaders([
//                 // 'bearerToken' => $token, // truncate in code, store securely in .env ideally
//              ])->post('https://api.paysays.com/api/initiate-transaction', [
                
//                  'txnAmount'       => $request->amount,
//                  'mobileNo' => $request->mobile,
//                  'ifscCode' => strtoupper($request->ifsc),
//                  'accountNo'    => $request->account,
//                  'bankName'     => $request->bankName,
//                  'accountHolderName' =>$request->name,
//                  'RefNo' => $RefNo,
//                  'apikey'=>'123456',
//                  'rtId'=>session('username'),
//                  'web'=>'OWN'
                
//              ]);

//       $responseData=$response->json();
//           // return $responseData;die();
//               $statusCode=$responseData['statuscode'] ?? '';
//              $status=$responseData['status']?? '';
//              $payStatus=$responseData['status']?? '';
//              $rrn=$responseData['utr']?? '';
//              $amount=$responseData['amount']?? '';
//              $message=$responseData['message']?? '';
//              $paymentId=$responseData['payment_id']?? '';
//           //  dd($statusCode,$status,$payStatus,$rrn,$amount,$message,$paymentId);die(); 
//         $latestId = DB::table('cgpayout')
//             ->where('phone', session('mobile'))
//             ->where('retailerId', session('username'))
//             ->orderByDesc('id')
//             ->value('id');

//         // ✅ Update payout if API success
//         if ($status == "Success" && $latestId) {
//             try {
//                 DB::table('cgpayout')
//                     ->where('id', $latestId)
//                     ->update([
//                         'status'      => $status,
//                         'response'    => json_encode($responseData),
//                         'payment_id'  => $paymentId,
//                         'utr' => $rrn,
//                         'updated_at'  => now(),
//                     ]);

//                 DB::commit(); // ✅ Save DB Changes
//                  session(['responseData' => $responseData]);
//       $apiBalance = ApiHelper::decreaseBalance(env('Business_Email'), $realAmountTx, 'PAYOUT');
//               //  session()->flash('responseData', $responseData);
              
//                 return redirect()->route('payout.printPage');
//             } catch (\Exception $e) {
//                  // return $e;die();
//                 //DB::rollBack(); // ❌ Rollback if update failed
//                 //return $e;
//               return redirect()->route('payout.msg')->with('error', 'Database update failed: ' . $e->getMessage());
//             }
//         } else {
//           //  DB::rollBack(); // ❌ Revert if payout failed
//           //return $message;die();
//             return redirect()->route('payout.msg')->with('error', 'Payout Failed. ' . $message);
//         }
//     } catch (\Exception $e) {
       
//       // return $e;die();
//         //DB::rollBack(); // ❌ Revert on any exception
//         return redirect()->route('payout.msg')->with('error', 'Something went wrong. ' . $e->getMessage());
//     }
// }


// public function sendMoneyForm(Request $request)
// {
//     //return $request;die();
//     $role= session('role');
//     $packageId=session('packageId');
//   // dd($role,$packageId);die();
//     if($packageId==null)
//     {
//         return redirect()->route('payout.msg')->with('error', 'Your Current Package Not Support This Service. Please Upgrade Your Package');
//     }

    
//     $realAmountTx=$request->amount;

//     if($realAmountTx < 100 ) {
//         return redirect()->route('payout.msg')->with('error', 'Minimum amount should be ₹100.');
//     }
//     try {
//         DB::beginTransaction(); // ✅ Transaction start     

//         $BusinessEmail = env('Business_Email');
//         $BusinessId    = env('Business_Id');
//         $token         = 123456;

//         $payamount  = $request->amount;
//         $charges    = 0;
//         $tds        = 0;

//         // ✅ Current Balance Check
//         $realAmount = DB::table('customer')->where('username', session('username'))->value('balance');
//         if (!$realAmount || $realAmount < $payamount) {
//             // return response()->json([
//             //     'status'  => false,
//             //     'message' => 'Insufficient Wallet Balance. Please connect Admin',
//             // ], 400);
//             return redirect()->route('payout.msg')->with('error', 'Insufficient Wallet Balance. Please connect Admin');

//         }

//         $balanceAd = ApiHelper::getBalance(env('Business_Email'));

//             $balance = $balanceAd['wallet'];
//         if (!$balance || $balance < $payamount) {
//                     return response()->json([
//                         'status'  => false,
//                         'message' => 'Insufficient Wallet Balance. Please connect Admin',
//                     ], 400);
//                 }


//         // ✅ Charges & TDS calculation
//         // if ($payamount >= 100 && $payamount < 1000) {
//         //     $charges = 3;
//         // } elseif ($payamount >= 1000 && $payamount < 25000) {
//         //     $charges = 5;
//         // } elseif ($payamount >= 25000 && $payamount < 100000) {
//         //     $charges = 8;
//         // } elseif ($payamount >= 100000 && $payamount < 150000) {
//         //     $charges = 12;
//         // } elseif ($payamount >= 150000) {
//         //     $charges = 22;
//         // }
//         // $tds         = $charges * 0.02;

//         $commissionRows = DB::table('commission_plan')
//         ->where('packages', $role)
//         ->where('service', 'QTXN')
//         ->where('packegesId', $packageId)
//         ->get();

//                   // return $commissionRows;die();
//     $charge = 0;
//     $commission = 0;
//     $tds = 0;

//     foreach ($commissionRows as $row) {
//                 if ($payamount >= $row->from_amount && $payamount <= $row->to_amount) {
                    
//                     // Calculate charge
//                     $charges = $row->charge_in === 'Percentage'
//                         ? ($payamount * $row->charge / 100)
//                         : $row->charge;
            
//                     // Calculate commission
//                     $commission = $row->commission_in === 'Percentage'
//                         ? ($payamount * $row->commission / 100)
//                         : $row->commission;
            
//                     // Calculate TDS
//                     $tds = $row->tds_in === 'Percentage'
//                         ? ($charge * $row->tds / 100)
//                         : $row->tds;
            
//                     break; // Stop after finding the first match
//                 }
//             }
//         $totalDeduct = $payamount + $charges + $tds;

//       //  dd($payamount, $charges, $tds, $totalDeduct);die();

//         $openingBal = $realAmount;
//         $closingBal = $realAmount - $totalDeduct;
//         $RefNo      = 'XORD' . strtoupper(Str::random(10));

//         // ✅ Deduct Balance
//         DB::table('customer')
//             ->where('username', session('username'))
//             ->decrement('balance', $totalDeduct);

//         // ✅ Insert payout request
//         DB::table('cgpayout')->insert([
//             'retailerId'   => session('username'),
//             'phone'        => session('mobile'),
//             'amount'       => $payamount,
//             'charges'      => $charges,
//             'tds'          => $tds,
//             'commission'   => 0,
//             'status'       => 'INITIATED',
//             'account'      => $request->account,
//             'ifsc'         => $request->ifsc,
//             'baneName'     => $request->name,
//             'openingBal'   => $openingBal,
//             'closingBal'   => $closingBal,
//             'txn_no'       => $RefNo,
//             'response'     => '',
//             'created_at'   => now(),
//             'updated_at'   => now(),
//         ]);

//         // ✅ API Call
//          $response = Http::withHeaders([
//                 // 'bearerToken' => $token, // truncate in code, store securely in .env ideally
//              ])->post('https://api.paysays.com/api/initiate-transaction', [
                
//                  'txnAmount'       => $request->amount,
//                  'mobileNo' => $request->mobile,
//                  'ifscCode' => strtoupper($request->ifsc),
//                  'accountNo'    => $request->account,
//                  'bankName'     => $request->bankName,
//                  'accountHolderName' =>$request->name,
//                  'RefNo' => $RefNo,
//                  'apikey'=>'123456',
//                  'rtId'=>session('username'),
//                  'web'=>'OWN'
                
//              ]);

//       $responseData=$response->json();
//           // return $responseData;die();
//               $statusCode=$responseData['statuscode'] ?? '';
//              $status=$responseData['status']?? '';
//              $payStatus=$responseData['status']?? '';
//              $rrn=$responseData['utr']?? '';
//              $amount=$responseData['amount']?? '';
//              $message=$responseData['message']?? '';
//              $paymentId=$responseData['payment_id']?? '';
//           //  dd($statusCode,$status,$payStatus,$rrn,$amount,$message,$paymentId);die(); 
//         $latestId = DB::table('cgpayout')
//             ->where('phone', session('mobile'))
//             ->where('retailerId', session('username'))
//             ->orderByDesc('id')
//             ->value('id');

//         // ✅ Update payout if API success
//         if ($status == "Success" && $latestId) {
//             try {
//                 DB::table('cgpayout')
//                     ->where('id', $latestId)
//                     ->update([
//                         'status'      => $status,
//                         'response'    => json_encode($responseData),
//                         'payment_id'  => $paymentId,
//                         'utr' => $rrn,
//                         'updated_at'  => now(),
//                     ]);

//                 DB::commit(); // ✅ Save DB Changes
//                  session(['responseData' => $responseData]);
//       $apiBalance = ApiHelper::decreaseBalance(env('Business_Email'), $realAmountTx, 'PAYOUT');
//               //  session()->flash('responseData', $responseData);
              
//                 return redirect()->route('payout.printPage');
//             } catch (\Exception $e) {
//                  // return $e;die();
//                 //DB::rollBack(); // ❌ Rollback if update failed
//                 //return $e;
//               return redirect()->route('payout.msg')->with('error', 'Database update failed: ' . $e->getMessage());
//             }
//         } else {
//           //  DB::rollBack(); // ❌ Revert if payout failed
//           //return $message;die();
//             return redirect()->route('payout.msg')->with('error', 'Payout Failed. ' . $message);
//         }
//     } catch (\Exception $e) {
       
//       // return $e;die();
//         //DB::rollBack(); // ❌ Revert on any exception
//         return redirect()->route('payout.msg')->with('error', 'Something went wrong. ' . $e->getMessage());
//     }
// }

    public function printReceipt($id)
{
    $payout = DB::table('cgpayout')->where('id', $id)->first();

    if (!$payout) {
        abort(404, 'Transaction not found');
    }

    // decode response if exists
    $responseData = json_decode($payout->response, true)['data'] ?? [];

    // merge database fields + response
    $txn = [
        'status'           => $payout->status,
        'amount'           => $payout->amount,
        'charge'           => $payout->charges,
        'tds'              => $payout->tds,
        'payment_id'       => $payout->payment_id ?? ($responseData['payment_id'] ?? null),
        'utr'              => $payout->utr,
        'refId'            => $payout->txn_no,
        'bank_name'        => $responseData['bank_name'] ?? $payout->bankName ?? null,
        'acc_no'           => $payout->account,
        'ifsc_code'        => $payout->ifsc,
        'beneficiary_name' => $responseData['beneficiary_name'] ?? $payout->baneName,
        'created_at'       => $payout->created_at,
        'opening_balance'  => $payout->openingBal,
        'closing_balance'  => $payout->closingBal,
    ];

    //return $txn;die();
    return view('user.cgpayout.print', compact('txn'));
}

public function sendMoneyForm(Request $request)
{
   //return $request;die();
    $role= session('role');
    $packageId=session('packageId');
   //dd($role,$packageId);die();
    if($packageId==null)
    {
        $message="Your Current Package Not Support This Service. Please Upgrade Your Package";
        return view('user.cgpayout.payoutMsg2', [
            'status' => 'error',
            'message' => $message
        ]);
        //return redirect()->route('payout.msg')->with('error', 'Your Current Package Not Support This Service. Please Upgrade Your Package');
    }

    $realAmountTx=$request->amount;
    
    

    if($realAmountTx < 100 ) {
        //return redirect()->route('payout.msg')->with('error', 'Minimum amount should be ₹100.');
        
         $message="Minimum amount should be ₹100";
        return view('user.cgpayout.payoutMsg2', [
            'status' => 'error',
            'message' => $message
        ]);
    }
    //return $realAmountTx;die();
    try {
        DB::beginTransaction(); // ✅ Transaction start     

        $BusinessEmail = env('Business_Email');
        $BusinessId    = env('Business_Id');
        $token         = 123456;

        $payamount  = $request->amount;
        $charges    = 0;
        $tds        = 0;

        // ✅ Current Balance Check
        $realAmount = DB::table('customer')->where('username', session('username'))->value('balance');
        if (!$realAmount || $realAmount < $payamount) {
            // return response()->json([
            //     'status'  => false,
            //     'message' => 'Insufficient Wallet Balance. Please connect Admin',
            // ], 400);
          // return redirect()->route('payout.msg')->with('error', 'Insufficient Wallet Balance. Please connect Admin');
             $message="Insufficient Wallet Balance. Please connect Admin";
        return view('user.cgpayout.payoutMsg2', [
            'status' => 'error',
            'message' => $message
        ]);

        }
       // die();

        // $balanceAd = ApiHelper::getBalance(env('Business_Email'));

        //     $balance = $balanceAd['wallet'];
        // if (!$balance || $balance < $payamount) {
        //             return response()->json([
        //                 'status'  => false,
        //                 'message' => 'Insufficient Wallet Balance. Please connect Admin',
        //             ], 400);
        //         }


        // ✅ Charges & TDS calculation
        // if ($payamount >= 100 && $payamount < 1000) {
        //     $charges = 3;
        // } elseif ($payamount >= 1000 && $payamount < 25000) {
        //     $charges = 5;
        // } elseif ($payamount >= 25000 && $payamount < 100000) {
        //     $charges = 8;
        // } elseif ($payamount >= 100000 && $payamount < 150000) {
        //     $charges = 12;
        // } elseif ($payamount >= 150000) {
        //     $charges = 22;
        // }
        // $tds         = $charges * 0.02;

        $commissionRows = DB::table('commission_plan')
        ->where('packages', $role)
        ->where('service', 'QTXN')
        ->where('packegesId', $packageId)
        ->get();

                   // return $commissionRows;die();
    $charge = 0;
    $commission = 0;
    $tds = 0;

    foreach ($commissionRows as $row) {
                if ($payamount >= $row->from_amount && $payamount <= $row->to_amount) {
                    
                    // Calculate charge
                    $charges = $row->charge_in === 'Percentage'
                        ? ($payamount * $row->charge / 100)
                        : $row->charge;
            
                    // Calculate commission
                    $commission = $row->commission_in === 'Percentage'
                        ? ($payamount * $row->commission / 100)
                        : $row->commission;
            
                    // Calculate TDS
                    $tds = $row->tds_in === 'Percentage'
                        ? ($charge * $row->tds / 100)
                        : $row->tds;
            
                    break; // Stop after finding the first match
                }
            }
        $totalDeduct = $payamount + $charges + $tds;

      //  dd($payamount, $charges, $tds, $totalDeduct);die();

        $openingBal = $realAmount;
        $closingBal = $realAmount - $totalDeduct;
        $RefNo      = 'XORD' . strtoupper(Str::random(10));

        // ✅ Deduct Balance
        DB::table('customer')
            ->where('username', session('username'))
            ->decrement('balance', $totalDeduct);

        // ✅ Insert payout request
        DB::table('cgpayout')->insert([
            'retailerId'   => session('username'),
            'phone'        => session('mobile'),
            'amount'       => $payamount,
            'charges'      => $charges,
            'tds'          => $tds,
            'commission'   => 0,
            'status'       => 'INITIATED',
            'account'      => $request->account,
            'ifsc'         => $request->ifsc,
            'baneName'     => $request->name,
            'openingBal'   => $openingBal,
            'closingBal'   => $closingBal,
            'txn_no'       => $RefNo,
            'response'     => '',
            'created_at'   => now(),
            'updated_at'   => now(),
        ]);

        // ✅ API Call
         $response = Http::withHeaders([
                // 'bearerToken' => $token, // truncate in code, store securely in .env ideally
             ])->post('https://api.credxpay.com/api/initiate-transaction', [
                
                 'txnAmount'       => $request->amount,
                 'mobileNo' => $request->mobile,
                 'ifscCode' => strtoupper($request->ifsc),
                 'accountNo'    => $request->account,
                 'bankName'     => $request->bankName,
                 'accountHolderName' =>$request->name,
                 'RefNo' => $RefNo,
                 'apikey'=>'prod_sk_6f3b9a2c4d5e7f8a9b0c1d2e3f4a5b6c7d8e9f0a1b2c3d4e5f6a7b8c9d0e1f2',
                 'rtId'=>session('username'),
                 'web'=>'OWN'
                
             ]);
//return $response;die();

            $responseData=$response->json();
          // return $responseData;die();
              $statusCode=$responseData['statuscode'] ?? '';
             $status=$responseData['status']?? '';
             $payStatus=$responseData['status']?? '';
             $rrn=$responseData['utr']?? '';
             $amount=$responseData['amount']?? '';
             $message=$responseData['message']?? '';
             $paymentId=$responseData['payment_id']?? '';
          //  dd($statusCode,$status,$payStatus,$rrn,$amount,$message,$paymentId);die(); 
        $latestId = DB::table('cgpayout')
            ->where('phone', session('mobile'))
            ->where('retailerId', session('username'))
            ->orderByDesc('id')
            ->value('id');

        // ✅ Update payout if API success
        if ($status == "Success" && $latestId) {
            try {
                DB::table('cgpayout')
                    ->where('id', $latestId)
                    ->update([
                        'status'      => $status,
                        'response'    => json_encode($responseData),
                        'payment_id'  => $paymentId,
                        'utr' => $rrn,
                        'updated_at'  => now(),
                    ]);

                DB::commit(); // ✅ Save DB Changes
                 session(['responseData' => $responseData]);
       //$apiBalance = ApiHelper::decreaseBalance(env('Business_Email'), $realAmountTx, 'PAYOUT');
              //  session()->flash('responseData', $responseData);
              
                return redirect()->route('payout.printPage');
            } catch (\Exception $e) {
                 // return $e;die();
                //DB::rollBack(); // ❌ Rollback if update failed
                //return $e;
               //return redirect()->route('payout.msg')->with('error', 'Database update failed: ' . $e->getMessage());
                $message="Database update failed: ' . $e->getMessage()";
        return view('user.cgpayout.payoutMsg2', [
            'status' => 'error',
            'message' => $message
        ]);
            }
        } else {
          //  DB::rollBack(); // ❌ Revert if payout failed
          //return $message;die();
           // return redirect()->route('payout.msg')->with('error', 'Payout Failed. ' . $message);
            $message="'Txn Failed. ' . $message";
        return view('user.cgpayout.payoutMsg2', [
            'status' => 'error',
            'message' => $message
        ]);
        }
    } catch (\Exception $e) {
       
       // return $e;die();
        //DB::rollBack(); // ❌ Revert on any exception
        //return redirect()->route('payout.msg')->with('error', 'Something went wrong. ' . $e->getMessage());
          $message="'Something went wrong. ' . $e->getMessage()";
        return view('user.cgpayout.payoutMsg2', [
            'status' => 'error',
            'message' => $message
        ]);
    }
}
    public function verifyUser(Request $request)
    {

        $retailerPhone = $request->phone;
        $rtId=$request->username;
      
        // ✅ Check if phone exists in 'customer' table
        $isRetailerValid = DB::table('customer')->where('phone', $retailerPhone)->where('username',$rtId)->exists();
        // return $isRetailerValid;
        // die();
        if (!$isRetailerValid) {
            return response()->json([
                'status' => false,
                'message' => 'Retailer not found!'
            ], 404);
        }
    
        // ✅ Optional: Store additional data if needed
        $BusinessEmail = $request->Business_Email;
        $BusinessId = $request->Business_Id;
    
        // ✅ Prepare the API request using cURL
        $url = 'https://api.codegraphi.in/api/cg/token';
       // $url = 'http://127.0.0.1:8081/api/cg/token';
    
        $payload = [
            'username'     => $BusinessEmail,
            'password'     => $BusinessId,
        ];
    
        $curl = curl_init();
    
        curl_setopt_array($curl, [
            CURLOPT_URL            => $url,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_POST           => true,
            CURLOPT_HTTPHEADER     => ['Content-Type: application/json'],
            CURLOPT_POSTFIELDS     => json_encode($payload),
        ]);
    
        $response = curl_exec($curl);
        $error = curl_error($curl);
        curl_close($curl);
        $data = json_decode($response, true);
    // return $data;
    // die();
        
        // ✅ Handle cURL error
        if ($error) {
            return response()->json([
                'status' => false,
                'message' => 'API call failed',
                'error' => $error
            ], 500);
        }
    
        // ✅ Return API success response
        $data = json_decode($response, true);
        $token = $data['token'] ?? null;
        return view('user.cgpayout.payoutpage',compact('token','rtId'));
    }

    public function payout(Request $request)
    {

// return $request;
// die();
        $charges=0;
        $tds=0;
        $newAmount=0;
        $token=$request->token;
        $payamount=$request->amount;
        $realAmount=DB::table('customer')->where('username', session('username'))->value('balance');

        // return $request;
        // die();


        if (!$realAmount || $realAmount < $payamount) {
            return response()->json([
                'status' => false,
                'message' => 'Insufficient Wallet Balance Plese Connect Admin',
            ], 400);
        }

        $openingBal = $realAmount;
        $charges = 0;
        $tds = 0;

        // $verificationResponse = Http::timeout(60)->post('https://api.codegraphi.in/api/account-verification', [
        //     'ifsc'            => $request->ifsc,
        //     'accNo'           => $request->account_no,
        //     'benificiaryName' => $request->receiver_name,
        //     'address'         => 'New Delhi',
        // ]);
        // $verification = $verificationResponse->json();
        // return $verification;
        // die();
        // if (
        //     isset($verification['code']) && $verification['code'] == '200' &&
        //     isset($verification['model']['rrn']) && !empty($verification['model']['rrn']) &&
        //     isset($verification['model']['matchingScore']) && $verification['model']['matchingScore'] > 85
        // ) 
        // {
        //     // Step 3: Deduct Balance
        //     $deductResponse = Http::post('https://api.codegraphi.in/api/customer/decrease-balance', [
        //         'email'   => $request->Business_Email,
        //         'amount'  => 5,
        //         'service' => 'Account Verify',
        //     ]);
        // }
        // else
        // {
        //     return redirect()->route('payout.msg')->with('error', 'Pls Enter Currect Bank Details.');
        // } 

    
        // ✅ Fee calculation
        // if ($payamount >= 100 && $payamount < 1000) {
        //     $charges = 5;
        //     $tds = $charges * 0.02;
        // } elseif ($payamount >= 1000 && $payamount < 25000) {
        //     $charges = 10;
        //     $tds = $charges * 0.10;
        // }
        if ($payamount >= 100 && $payamount < 1000) {
            $charges = 3;
            $tds = $charges * 0.02;
        } elseif ($payamount >= 1000 && $payamount < 25000) {
            $charges = 5;
            $tds = $charges * 0.02;
        }
         elseif ($payamount >=25000 && $payamount < 100000) {
            $charges = 8;
            $tds = $charges * 0.02;
        }
         elseif ($payamount >=100000 && $payamount < 150000) {
            $charges = 12;
            $tds = $charges * 0.02;
        }
        elseif ($payamount >=150000) {
            $charges = 22;
            $tds = $charges * 0.02;
        }
        $deductAmount = $payamount; // Total requested amount
        $totalDeduct = $payamount + $charges + $tds;
        $closingBal = $realAmount - $totalDeduct;

        DB::table('customer')
        ->where('username', session('username'))
        ->decrement('balance', $totalDeduct); // ✅ fixed typo from 'balanec' to 'balance'

        DB::table('cgpayout')->insert([
            
            'retailerId' =>session('username'),
            'phone' =>session('mobile'),
            'amount' => $payamount,
            'charges' => $charges,
            'tds' => $tds,
            'commission'=>0,
            'status' => 'pending',
            'openingBal' => $openingBal,
            'closingBal' => $closingBal,
            'response'=>'',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        

        try{
            $response = Http::withHeaders([
                // 'bearerToken' => $token, // truncate in code, store securely in .env ideally
             ])->post('https://api.codegraphi.in/api/cg/initiate-payout', [
                
                 'amount'       => $request->amount,
                 'receiverName' => $request->receiver_name,
                 'paymentMode'  => $request->payment_mode,
              'ifsc' => strtoupper($request->ifsc),
                 'accountNo'    => $request->account_no,
                 'clientIP'     => $request->ip_address,
                 'Business_Email' =>$request->Business_Email,
                 'Business_Id' =>$request->Business_Id,
                 'token'=>$token,
                 'rtId'=>$request->rtId
                
             ]);
             
            //  return $response->json();
            //  die();
             
             $responseData=$response->json();
              $statusCode=$responseData['statuscode'] ?? '';
             $status=$responseData['status']?? '';
             $rrn=$responseData['rrn']?? '';
             $amount=$responseData['amount']?? '';
             $message=$responseData['message']?? '';
             $latestId = DB::table('cgpayout')
             ->where('phone', session('mobile'))
             ->where('retailerId', session('username'))
             ->orderByDesc('id')
             ->value('id');
             
              if($statusCode=="TXN")
             {
                if ($latestId) {
                    $ok=DB::table('cgpayout')
                        ->where('id', $latestId)
                        ->update([
                            'status' => $status,
                            'response' => $responseData,
                            'updated_at' => now(),
                        ]);
                }
                
             }
            else
            {
                if ($latestId) {
                    $ok=DB::table('cgpayout')
                        ->where('id', $latestId)
                        ->update([
                            'status' => 'Failled',
                            'response' => $responseData,
                            'updated_at' => now(),
                            'closingBal' => $openingBal,
                        ]);
                } 
                DB::table('customer')
                ->where('username', session('username'))
                ->increment('balance', $totalDeduct); // ✅ fixed typo from 'balanec' to 'balance'


            }
//  return $response;
//  die();
        //  if ($latestId) {
        //      $ok=DB::table('cgpayout')
        //          ->where('id', $latestId)
        //          ->update([
        //              'status' => $status,
        //              'response' => $responseData,
        //              'updated_at' => now(),
        //          ]);
        //  }
         
        $wBalance= DB::table('customer')->where('username', session('username'))->value('balance');
        session(['balance' => $wBalance]);
            // return $response->json();
            if($statusCode=="TXN")
            {
                return view('user.cgpayout.printPage',compact('responseData'));
           // return redirect()->route('payout.msg')->with('success', 'Payout Success! RRR No :'.$rrn);
            }
            else{
                  return redirect()->route('payout.msg')->with('error', 'Payout Failled.'.$message);
            }
 
        

    } catch (\Exception $e) {
           $wBalance= DB::table('customer')->where('username', session('username'))->value('balance');
        session(['balance' => $wBalance]);
        return redirect()->route('payout.msg')->with('error', 'Something went wrong.');
        // return response()->json([
        //     'status' => false,
        //     'message' => 'Payout API failed: ' . $e->getMessage()
        // ], 500);
    }

    
    }

    public function payoutMsg()
    {
        return view('user.cgpayout.payoutMsg');
    }
    public function payoutHistory()
    {
        $payOutHistory = DB::table('cgpayout')
        ->where('retailerId', session('username'))
        ->orderBy('id', 'desc') // Replace 'id' with the actual column you want to sort by
        ->get();
    
        return view('user.cgpayout.payoutHistory',compact('payOutHistory'));
    }
    

   public function cgpayoutCallback(Request $request)
{
    try {
        // ✅ Validate required fields
        $request->validate([
            'payment_id'       => 'required|string',
            'amount'           => 'required|numeric',
            'status'           => 'required|string',
            'bank_ref_no'      => 'nullable|string|max:100',
            'account_no'       => 'required|string',
            'ifsc'             => 'required|string',
            'beneficiary_name' => 'required|string',
            'ref_no'           => 'nullable|string',
            'updated_at'       => 'required|date',
        ]);

        // ✅ Find transaction in DB
        $transaction = DB::table('cgpayout')->where('payment_id', $request->payment_id)->first();

        if (!$transaction) {
            return response()->json([
                'status'  => false,
                'message' => 'Transaction not found'
            ], 404);
        }

        // ✅ Update transaction
        DB::table('cgpayout')
            ->where('payment_id', $request->payment_id)
            ->update([
                'status'         => $request->status,
                'utr'            => $request->bank_ref_no, // Save UTR
                'txn_no'         => $request->ref_no,      // Save Txn No
                'updated_at'     => now('Asia/Kolkata'),
            ]);

        // ✅ Log for debugging
        Log::channel('cgpayout')->info('CGPayout Callback Received', $request->all());

        // ✅ Return response
        return response()->json([
            'status'  => true,
            'message' => 'Callback processed successfully',
            'data'    => $request->all()
        ], 200);

    } catch (\Exception $e) {
        Log::error('CGPayout Callback Error: '.$e->getMessage());

        return response()->json([
            'status'  => false,
            'message' => 'Server error',
            'error'   => $e->getMessage()
        ], 500);
    }
}

}
