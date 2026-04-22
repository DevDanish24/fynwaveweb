<?php

namespace App\Http\Controllers;
use App\Helpers\MailHelper;
use App\Mail\CustomMail;
use Illuminate\Http\Request;
use App\Models\CustomerModel;
use Illuminate\Support\Facades\Auth;
use Exception;
use Carbon\Carbon;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
class CustomerController extends Controller
{
    public function showForm()
    {
        return view('user.auth.index');
    }
    public function addnewForm()
    {
        return view('user.onboard.add-new');
    }
    public function changePassForm()
    {
        return view('user.auth.changePassword');
    }
public function veryfyRetailer(Request $request)
{
    $phone = $request->mobile;

    // Check if the phone number already exists in the 'customer' table
    $customerExists = DB::table('customer')->where('phone', $phone)->exists();

    if ($customerExists) {
        // If the phone number exists, return to the same page with an error message
        return back()->with('error', 'This phone number is already registered.');
    }

   // $mobile=
   // return $mobile;
    //Generate a 6-digit OTP
        $otp = rand(100000, 999999);
        session(['otp' => $otp]);

        // Send OTP via SMS (replace with your SMS API logic)
        $apikey = "Q5aq9iNxvaSeiOWS";
        $senderid = "ABHEPY";
        $mobile = $request->mobile;
        $message = urlencode("Dear Customer your login otp for Abheepay will be $otp TEAM-ABHEEPAY");
        
        $url = "https://manage.txly.in/vb/apikey.php?apikey=$apikey&senderid=$senderid&number=$mobile&message=$message";

        // Send the request to the SMS gateway
        $response = file_get_contents($url);

        if ($response) {
           // return redirect()->route('generate.otp')->with('success', 'OTP sent successfully! Please verify.');
           return view('user.otp-sms.getOtpForm', ['otp' => $otp, 'mobile' => $request->mobile]);
        }

    }
   // return view('admin.client-sign',compact($request));
   //return view('admin.client-sign', ['requestData' => $request->all()]);

  public function store(Request $request)
{
    $isAppRequest = $request->input('source') === 'app';

    // ✅ Validation
    $request->validate([
        'name'        => 'required|string|max:255',
        'shop_name'  => 'required|string|max:255',
        'mobile'     => 'required|string|max:10|unique:users,phone',
        'email'      => 'required|email|unique:users,email',
        'pincode'    => 'required|numeric',
        'city'       => 'required',
        'state'      => 'required',
        'enquiry_for'=> 'required',
        'role'       => 'required|string|in:Admin,User,Retailer,Distributor',
    ]);

    try {

        // 🔧 Default values
        $username = $this->generateUsername();
        $pin      = 0;
        $balance  = 0;
        $role     = 'Retailer';

        // 💾 Create user
        $customer = CustomerModel::create([
            'name'      => $request->name,
            'username'  => $username,
            'email'     => $request->email,
            'phone'     => $request->mobile,
            'pin'       => $pin,
            'owner'     => $request->shop_name,
            'balance'   => $balance,
            'role'      => $role,
            'city'      => $request->city,
            'state'     => $request->state,
            'pincode'   => $request->pincode,
            'kycRemark' => $request->enquiry_for,
            'password'  => bcrypt('user@123'),
        ]);

        // 📧 Email data
        $templateData = [
            'user_id'  => $username,
            'phone'    => $request->mobile,
            'name'     => $request->name,
            'password' => 'user@123',
            'role'     => 'Retailer',
        ];

        MailHelper::sendEmail(
            'add_member_by_admin',
            $templateData,
            $request->email
        );

        // 📱 APP RESPONSE
        if ($isAppRequest) {
            return response()->json([
                'status'   => true,
                'message'  => 'User registered successfully',
                'data'     => [
                    'username'  => $username,
                    'rt_number'=> $username,
                ],
            ], 201);
        }

        // 🌐 WEB RESPONSE
        return view('user.otp-sms.welcomeUser', [
            'username'  => $request->name,
            'rt_number' => $username,
        ]);

    } catch (Exception $e) {

        // 📱 APP ERROR
        if ($isAppRequest) {
            return response()->json([
                'status'  => false,
                'message' => 'Something went wrong',
                'error'   => $e->getMessage(),
            ], 500);
        }

        // 🌐 WEB ERROR
        return view('user.otp-sms.errorUser', [
            'messages' => $e->getMessage(),
        ]);
    }
}

public function storeKyc(Request $request)
{
    $isAppRequest = $request->input('source') === 'app';

    $username = $isAppRequest
        ? $request->input('username')
        : session('username');

    $role = $isAppRequest
        ? $request->input('role')
        : session('role');

    $customer = DB::table('customer')->where('username', $username)->first();

    if (!$customer) {
        if ($isAppRequest) {
            return response()->json([
                'status' => false,
                'message' => 'Customer not found',
            ], 404);
        }

        return back()->withErrors(['user' => 'Customer not found.'])->withInput();
    }

    /* ---------------- Wallet Check ---------------- */

    $wallet = $customer->wallet_amount
        ?? $customer->wallet
        ?? $customer->balance
        ?? 0;

    if (!is_numeric($wallet) || floatval($wallet) <= 0) {

        if ($isAppRequest) {
            return response()->json([
                'status' => false,
                'message' => 'Insufficient wallet balance. Please add funds before starting KYC.',
            ], 400);
        }

        return view('user.otp-sms.errorUser', [
            'messages' => 'Insufficient wallet balance. Please add funds before starting KYC.',
        ]);
    }

    /* ---------------- Validation ---------------- */

    try {

        $request->validate([
            'address'       => 'required|string|max:255',
            'city'          => 'required|string|max:255',
            'state'         => 'required|string|max:255',
            'pincode'       => 'required|string|max:6',
            'account_no'    => 'required|string|max:20',
            'ifsc'          => 'required|string|max:11',
            'bank_name'     => 'required|string|max:255',
            'aadhar'        => 'required|string|max:12',
            'pan'           => 'required|string|max:10',
            'email'         => 'required|email',
            'aadhar_front'  => 'required|file|mimes:jpg,jpeg,png,pdf|max:2048',
            'aadhar_back'   => 'required|file|mimes:jpg,jpeg,png,pdf|max:2048',
            'pan_image'     => 'required|file|mimes:jpg,jpeg,png,pdf|max:2048',
            'bank_image'    => 'required|file|mimes:jpg,jpeg,png,pdf|max:2048',
        ]);

    } catch (ValidationException $e) {

        if ($isAppRequest) {
            return response()->json([
                'status' => false,
                'message' => 'Validation failed',
                'errors' => $e->errors(),
            ], 422);
        }

        throw $e;
    }

    /* ---------------- Retailer Uniqueness ---------------- */

    if ($role === 'Retailer') {

        $aadharExists = DB::table('customer')
            ->where('aadhar_no', $request->aadhar)
            ->exists();

        $panExists = DB::table('customer')
            ->where('pan_no', $request->pan)
            ->exists();

        if ($aadharExists || $panExists) {

            $msg = [];

            if ($aadharExists) {
                $msg[] = 'This Aadhar number is already registered.';
            }

            if ($panExists) {
                $msg[] = 'This PAN number is already registered.';
            }

            if ($isAppRequest) {
                return response()->json([
                    'status' => false,
                    'message' => implode(' ', $msg),
                ], 409);
            }

            return view('user.otp-sms.errorUser', ['messages' => $msg]);
        }
    }

    /* ---------------- Upload Files (S3) ---------------- */

    $aadharFrontPath = $request->file('aadhar_front')->store('uploads/aadhar', 's3');
    $aadharBackPath  = $request->file('aadhar_back')->store('uploads/aadhar', 's3');
    $panImagePath    = $request->file('pan_image')->store('uploads/pan', 's3');
    $bankImagePath   = $request->file('bank_image')->store('uploads/bank', 's3');

    $aadharFrontUrl = Storage::disk('s3')->url($aadharFrontPath);
    $aadharBackUrl  = Storage::disk('s3')->url($aadharBackPath);
    $panImageUrl    = Storage::disk('s3')->url($panImagePath);
    $bankImageUrl   = Storage::disk('s3')->url($bankImagePath);

    /* ---------------- Selfie (Optional) ---------------- */

    $selfiePath = null;

    if ($request->filled('selfie_data')) {

        $image = base64_decode($request->selfie_data);
        $imageName = 'selfie_' . time() . '.jpg';

        Storage::disk('public')->put('uploads/selfies/' . $imageName, $image);

        $selfiePath = 'uploads/selfies/' . $imageName;
    }

    try {

        DB::beginTransaction();

        /* ---------------- DB Update ---------------- */

        DB::table('customer')
            ->where('username', $username)
            ->update([
                'address_aadhar' => $request->address,
                'city'           => $request->city,
                'state'          => $request->state,
                'pincode'        => $request->pincode,
                'aadhar_no'      => $request->aadhar,
                'pan_no'         => $request->pan,
                'account_no'     => $request->account_no,
                'ifsc_code'      => $request->ifsc,
                'bank_name'      => $request->bank_name,
                'aadhar_front'   => $aadharFrontUrl,
                'aadhar_back'    => $aadharBackUrl,
                'pan_image'      => $panImageUrl,
                'bank_document'  => $bankImageUrl,
                'selfie_data'    => $selfiePath,
                'status'         => 'active',
                'fkyc'           => 2,
                // 'kyc_started_at' => now(),
            ]);

        DB::commit();

        /* ---------------- Success Response ---------------- */

        if ($isAppRequest) {

            return response()->json([
                'status' => true,
                'message' => 'KYC submitted successfully',
            ]);
        }

        return redirect()->back()->with('success', 'KYC submitted successfully');

    } catch (\Throwable $e) {

        DB::rollBack();

        Log::error('KYC failed', [
            'error' => $e->getMessage()
        ]);

        Storage::disk('s3')->delete([
            $aadharFrontPath,
            $aadharBackPath,
            $panImagePath,
            $bankImagePath,
        ]);

        if ($isAppRequest) {
            return response()->json([
                'status' => false,
                'message' => 'Unable to submit KYC. Please try again.',
            ], 500);
        }

        return view('user.otp-sms.errorUser', [
            'messages' => ['Unable to submit KYC at the moment. Please try again.'],
        ]);
    }
}
// public function storeKyc(Request $request)
//     {
//         $username = session('username');
//         $user = DB::table('customer')->where('username', $username)->first();
//         // Fetch current customer
      
//         $customer = DB::table('customer')->where('username', $username)->first();
//         //return $customer;die();
//         if (!$customer) {
//             return back()->withErrors(['user' => 'Customer not found.'])->withInput();
//         }

//         // Read wallet column; adjust to your real column name
//         $wallet = $customer->wallet_amount ?? $customer->wallet ?? $customer->balance ?? 0;

//         // Guard: wallet must be > 0
//         if (!is_numeric($wallet) || floatval($wallet) <= 0) {
//             // Show friendly message and stop
//             return view('user.otp-sms.errorUser', ['messages' => 'Insufficient wallet balance. Please add funds before starting KYC.']);
//             // return back()->withErrors([
//             //     'wallet' => 'Insufficient wallet balance. Please add funds before starting KYC.'
//             // ])->withInput();
//         }

//         // Validate
//         $request->validate([
//             'address'       => 'required|string|max:255',
//             'city'          => 'required|string|max:255',
//             'state'         => 'required|string|max:255',
//             'pincode'       => 'required|string|max:6',
//             'account_no'    => 'required|string|max:20',
//             'ifsc'          => 'required|string|max:11',
//             'bank_name'     => 'required|string|max:255',

//             'aadhar_front'  => 'required|file|mimes:jpg,jpeg,png,pdf|max:2048',
//             'aadhar_back'   => 'required|file|mimes:jpg,jpeg,png,pdf|max:2048',
//             'pan_image'     => 'required|file|mimes:jpg,jpeg,png,pdf|max:2048',
//             'bank_image'    => 'required|file|mimes:jpg,jpeg,png,pdf|max:2048',
//         ]); // [web:32]

//         // re selfie (optional)
//         $selfi = null;
//         if ($request->selfie_data) {
//             $image = $request->selfie_data;
//             $image = str_replace('data:image/png;base64,', '', $image);
//             $image = str_replace(' ', '+', $image);
//             $imageName = 'selfie_' . time() . '.png';

//             $directory = public_path('uploads/selfies');
//             if (!\File::exists($directory)) {
//                 \File::makeDirectory($directory, 0755, true);
//             }
//             \File::put($directory . '/' . $imageName, base64_decode($image));
//             $selfi = 'uploads/selfies/' . $imageName;
//         } // [web:32]

//         // Uniqueness checks for Retailer
//         if (session('role') == 'Retailer') {
//             $aadharExists = DB::table('customer')->where('aadhar_no', $request->aadhar)->exists();
//             $panExists    = DB::table('customer')->where('pan_no', $request->pan)->exists();
//             // $emailExists  = DB::table('customer')->where('email', $request->email)->exists();

//             if ($aadharExists || $panExists) {
//                 $messages = [];
//                 if ($aadharExists) $messages[] = 'This Aadhar number is already registered.';
//                 if ($panExists) $messages[] = 'This PAN number is already registered.';
//                 // if ($emailExists) $messages[] = 'This Email address is already registered.';
//                 return view('user.otp-sms.errorUser', ['messages' => $messages]);
//             }
//         } // [web:32]

//         try {
//             // Upload files to S3
//             $aadharFrontPath = $request->file('aadhar_front')->store('uploads/aadhar', 's3');
//             $aadharBackPath  = $request->file('aadhar_back')->store('uploads/aadhar', 's3');
//             $panImagePath    = $request->file('pan_image')->store('uploads/pan', 's3');
//             $bankImagePath   = $request->file('bank_image')->store('uploads/bank', 's3');

//             // Public URLs
//             $aadharFrontUrl = Storage::disk('s3')->url($aadharFrontPath);
//             $aadharBackUrl  = Storage::disk('s3')->url($aadharBackPath);
//             $panImageUrl    = Storage::disk('s3')->url($panImagePath);
//             $bankImageUrl   = Storage::disk('s3')->url($bankImagePath);

//             // Persist KYC data in DB
//             CustomerModel::where('username', $username)->update([
//                 'address_aadhar' => $request->address,
//                 'city'           => $request->city,
//                 'state'          => $request->state,
//                 'pincode'        => $request->pincode,
//                 'aadhar_no'      => $request->aadhar ?? '',
//                 'pan_no'         => $request->pan ?? '',
//                 'account_no'     => $request->account_no,
//                 'ifsc_code'      => $request->ifsc,
//                 'bank_name'      => $request->bank_name,
//                 'aadhar_front'   => $aadharFrontUrl,
//                 'aadhar_back'    => $aadharBackUrl,
//                 'pan_image'      => $panImageUrl,
//                 'bank_document'  => $bankImageUrl,
//                 'status'         => 'active',
//                 'selfie_data'    => $selfi,
//                 'fkyc'           => 2,
//             ]);
//             //return $ok;die();
//             // Prepare WeKYC payload
//             $clientTxnId = 'kyc_' . $username . '_' . now()->timestamp;
//             $payload = [
//                 'api_key'       => env('wekyc_api_key'),
//                 'client_txn_id' => $clientTxnId,
//                 'name'          => $user->name ?? ($request->name ?? 'User'),
//                 'udf1'          => $username,
//                 'udf2'          => $user->email ?? '',
//                 'udf3'          => $user->mobile ?? '',
//             ];

//             // Call WeKYC
//             $response = Http::asJson()
//                 ->post('https://api.wekyc.io/api/v1/create_kyc_link', $payload); // [web:32]

//             if (!$response->ok()) {
//                 Log::error('WeKYC create link failed', [
//                     'status' => $response->status(),
//                     'body'   => $response->body(),
//                 ]);
//                 return view('user.otp-sms.errorUser', [
//                     'messages' => ['Unable to initialize KYC at the moment. Please try again.']
//                 ]);
//             }

//             $data = $response->json();

//             // Your sample response shape:
//             // {
//             //   "status": "success",
//             //   "msg": "KYC link generated",
//             //   "user_msg": "KYC link generated",
//             //   "code": 20000,
//             //   "kyc_link": "https://...."
//             // }

//             $isSuccess = isset($data['status'], $data['code'], $data['kyc_link'])
//                       && $data['status'] === 'success'
//                       && (int)$data['code'] === 20000
//                       && !empty($data['kyc_link']);

//             if ($isSuccess) {
//                 $kycLink = $data['kyc_link'];

//                 // Save references for later tracking / webhook reconciliation
//                 DB::table('customer')->where('username', $username)->update([
//                     'wekyc_txn_id' => $clientTxnId,
//                     'wekyc_link'   => $kycLink,
//                     'wekyc_status' => 'created',
//                 ]);

//                 // Redirect user to the KYC link
//                 return redirect()->away($kycLink); // [web:31]
//             }

//             // Fallback if unexpected shape
//             Log::warning('WeKYC unexpected response', ['data' => $data]);

//             //return "ok";die();
//             return view('user.otp-sms.errorUser', [
//                 'messages' => ['KYC link was not generated. Please try again.']
//             ]);
//         } catch (\Exception $e) {
//             Log::error('KYC store error', ['e' => $e->getMessage()]);
//            // return $e;

//             return view('user.otp-sms.errorUser', [
//                 'message' => 'Something went wrong.'
//             ]);
//         }
//     }

//    public function storeKyc(Request $request)
//       {
// // return $request;
// // die();
//         $username=session('username');
//         $user=DB::table('customer')->where('username',$username)->first();
//         // // return $user;
//         // die();
//     //    return $request;
//     //    die();
//           // Validate the incoming request
//           $request->validate([
             
             
             
//               'address' => 'required|string|max:255',
//               'city' => 'required|string|max:255',
//               'state' => 'required|string|max:255',
//               'pincode' => 'required|string|max:6',
//             //   'aadhar' => 'required|string|max:12',
//             //   'pan' => 'required|string|max:10',
//               'account_no' => 'required|string|max:20',
//               'ifsc' => 'required|string|max:11',
//               'bank_name' => 'required|string|max:255',

//               // File validations
//               'aadhar_front' => 'required|file|mimes:jpg,jpeg,png,pdf|max:2048',
//               'aadhar_back' => 'required|file|mimes:jpg,jpeg,png,pdf|max:2048',
//               'pan_image' => 'required|file|mimes:jpg,jpeg,png,pdf|max:2048',
//               'bank_image' => 'required|file|mimes:jpg,jpeg,png,pdf|max:2048',
//           ]);
   
//           if ($request->selfie_data) {
//             $image = $request->selfie_data;
//             $image = str_replace('data:image/png;base64,', '', $image);
//             $image = str_replace(' ', '+', $image);
//             $imageName = 'selfie_' . time() . '.png';
        
//             $directory = public_path('uploads/selfies');
//             if (!\File::exists($directory)) {
//                 \File::makeDirectory($directory, 0755, true); // Ensure directory exists
//             }
        
//             \File::put($directory . '/' . $imageName, base64_decode($image));
//             $selfi = 'uploads/selfies/' . $imageName; // Save path to DB
//         }
        
        
//         // Check if aadhar_no, pan_no, or email already exists in the 'customer' table
//         if(session('role')=='Retailer')
//         {
//              $aadharExists = DB::table('customer')->where('aadhar_no', $request->aadhar)->exists();
//    $panExists = DB::table('customer')->where('pan_no', $request->pan)->exists();
//    $emailExists = DB::table('customer')->where('email', $request->email)->exists();
   
//    if ($aadharExists || $panExists || $emailExists) {
//        $messages = [];
   
//        if ($aadharExists) {
//            $messages[] = 'This Aadhar number is already registered.';
//        }
   
//        if ($panExists) {
//            $messages[] = 'This PAN number is already registered.';
//        }
   
//        if ($emailExists) {
//            $messages[] = 'This Email address is already registered.';
//        }
   
//        // Return the error view with all the messages
//        return view('user.otp-sms.errorUser', [
//            'messages' => $messages
//        ]);
//         }
  
//    }
   
//           try {
//               // Generate a unique username and initialize a pin
//               $pin = 0;
   
//             $aadharFrontPath = $request->file('aadhar_front')->store('uploads/aadhar', 's3');
//             $aadharBackPath = $request->file('aadhar_back')->store('uploads/aadhar', 's3');
//             $panImagePath = $request->file('pan_image')->store('uploads/pan', 's3');
//             $bankImagePath = $request->file('bank_image')->store('uploads/bank', 's3');
    
//             // Make the uploaded files publicly accessible
//             $aadharFrontUrl = Storage::disk('s3')->url($aadharFrontPath);
//             $aadharBackUrl = Storage::disk('s3')->url($aadharBackPath);
//             $panImageUrl = Storage::disk('s3')->url($panImagePath);
//             $bankImageUrl = Storage::disk('s3')->url($bankImagePath);
   
//               // Store the user in the database
//               $ok=CustomerModel::where('username', $username)->update([
//                 'address_aadhar' => $request->address,
//                 'city' => $request->city,
//                 'state' => $request->state,
//                 'pincode' => $request->pincode,
//                 'aadhar_no' => $request->aadhar ?? '',
//                 'pan_no' => $request->pan ?? '',
//                 'account_no' => $request->account_no,
//                 'ifsc_code' => $request->ifsc,
//                 'bank_name' => $request->bank_name,
//                 'aadhar_front' => $aadharFrontUrl,
//                 'aadhar_back' => $aadharBackUrl,
//                 'pan_image' => $panImageUrl,
//                 'bank_document' => $bankImageUrl,
//                 'status'=>'active',
//                 'selfie_data'=>$selfi,
//                 'fkyc'=>2,
//             ]);
            
   
//               //return $ok;
//               //If successful, return the success view


//               return view('user.otp-sms.welcomeKyc', [
//                   'username' => $request->name,
//                   'rt_number' => $username // Simulated RT number
//               ]);
//            // return redirect('user.kyc-form');
//           } catch (Exception $e) {
//               //If an error occurs, return the error view
//               return view('user.otp-sms.errorUser', [
//                   'message' => $e->getMessage()
//               ]);
//            // return $e->getMessage();
//           }
//       }
    


//    public function store(Request $request)
//    {
//     return $request;
//     die();
//        // Validate the incoming request
//        $request->validate([
//            'name' => 'required|string|max:255',
//            'shop_name' => 'required|string|max:255',
//            'mobile' => 'required|string|max:10|unique:users,phone',
//            'email' => 'required|email|unique:users,email',
//            'address' => 'required|string|max:255',
//            'city' => 'required|string|max:255',
//            'state' => 'required|string|max:255',
//            'pincode' => 'required|string|max:6',
//            'aadhar' => 'required|string|max:12',
//            'pan' => 'required|string|max:10',
//            'account_no' => 'required|string|max:20',
//            'ifsc' => 'required|string|max:11',
//            'bank_name' => 'required|string|max:255',
//            'password' => 'required|string|min:8|confirmed',
//            'balance' => 'required|numeric|min:0',
//            'role' => 'required|string|in:Admin,User,Retailer,Distributor',

//            // File validations
//            'aadhar_front' => 'required|file|mimes:jpg,jpeg,png,pdf|max:2048',
//            'aadhar_back' => 'required|file|mimes:jpg,jpeg,png,pdf|max:2048',
//            'pan_image' => 'required|file|mimes:jpg,jpeg,png,pdf|max:2048',
//            'bank_image' => 'required|file|mimes:jpg,jpeg,png,pdf|max:2048',
//        ]);

//      // Check if aadhar_no, pan_no, or email already exists in the 'customer' table
// $aadharExists = DB::table('customer')->where('aadhar_no', $request->aadhar)->exists();
// $panExists = DB::table('customer')->where('pan_no', $request->pan)->exists();
// $emailExists = DB::table('customer')->where('email', $request->email)->exists();

// if ($aadharExists || $panExists || $emailExists) {
//     $messages = [];

//     if ($aadharExists) {
//         $messages[] = 'This Aadhar number is already registered.';
//     }

//     if ($panExists) {
//         $messages[] = 'This PAN number is already registered.';
//     }

//     if ($emailExists) {
//         $messages[] = 'This Email address is already registered.';
//     }

//     // Return the error view with all the messages
//     return view('user.otp-sms.errorUser', [
//         'messages' => $messages
//     ]);
// }

//        try {
//            // Generate a unique username and initialize a pin
//            $username = $this->generateUsername();
//            $pin = 0;

//         //    // Handle file uploads
//         //    $aadharFrontPath = $request->file('aadhar_front')->store('uploads/aadhar', 'public');
//         //    $aadharBackPath = $request->file('aadhar_back')->store('uploads/aadhar', 'public');
//         //    $panImagePath = $request->file('pan_image')->store('uploads/pan', 'public');
//         //    $bankImagePath = $request->file('bank_image')->store('uploads/bank', 'public');
//          // Upload files to AWS S3
//          $aadharFrontPath = $request->file('aadhar_front')->store('uploads/aadhar', 's3');
//          $aadharBackPath = $request->file('aadhar_back')->store('uploads/aadhar', 's3');
//          $panImagePath = $request->file('pan_image')->store('uploads/pan', 's3');
//          $bankImagePath = $request->file('bank_image')->store('uploads/bank', 's3');
 
//          // Make the uploaded files publicly accessible
//          $aadharFrontUrl = Storage::disk('s3')->url($aadharFrontPath);
//          $aadharBackUrl = Storage::disk('s3')->url($aadharBackPath);
//          $panImageUrl = Storage::disk('s3')->url($panImagePath);
//          $bankImageUrl = Storage::disk('s3')->url($bankImagePath);

//            // Store the user in the database
//            CustomerModel::create([
//                'name' => $request->name,
//                'username' => $username,
//                'email' => $request->email,
//                'phone' => $request->mobile,
//                'pin' => $pin,
//                'owner' => $request->shop_name,
//                'balance' => $request->balance,
//                'role' => $request->role,
//                'password' => bcrypt($request->password),
//                'address_aadhar' => $request->address,
//                'city' => $request->city,
//                'state' => $request->state,
//                'pincode' => $request->pincode,
//                'aadhar_no' => $request->aadhar,
//                'pan_no' => $request->pan,
//                'account_no' => $request->account_no,
//                'ifsc_code' => $request->ifsc,
//                'bank_name' => $request->bank_name,
//                'aadhar_front' => $aadharFrontUrl,
//                'aadhar_back' => $aadharBackUrl,
//                'pan_image' => $panImageUrl,
//                'bank_document' => $bankImageUrl,
//            ]);

//            // If successful, return the success view
//            return view('user.otp-sms.welcomeUser', [
//                'username' => $request->name,
//                'rt_number' => $username // Simulated RT number
//            ]);
//        } catch (Exception $e) {
//            // If an error occurs, return the error view
//            return view('user.otp-sms.errorUser', [
//                'message' => $e->getMessage()
//            ]);
//        }
//    }


   public function addUserbyAdmin(Request $request)
   { 
    // return $request;
    // die();

 
    //    $request->validate([
    //        'name' => 'required|string|max:255',
    //        'owner' => 'required|string|max:255',
    //        'phone' => 'required|string|max:15',
    //        'email' => 'required|email',
    //        'address' => 'required|string|max:255',
    //        'city' => 'required|string|max:100',
    //        'state' => 'required|string|max:100',
    //        'pincode' => 'required|numeric',
    //        'aadhar_no' => 'required|numeric|digits:12',
    //        'pan_no' => 'required|string|max:10',
    //        'account_no' => 'required|string|max:20',
    //        'ifsc_code' => 'required|string|max:20',
    //        'bank_name' => 'required|string|max:100',
    //        'password' => 'required|confirmed|min:8',
    //        'role' => 'required|string|max:50',
    //        'balance' => 'required|numeric',
    //        'dis_no'=>'required',
    //        'dis_name'=>'required',
    //        'aadhar_front' => 'nullable|image|mimes:jpeg,png,jpg',
    //        'aadhar_back' => 'nullable|image|mimes:jpeg,png,jpg',
    //        'pan_image' => 'nullable|image|mimes:jpeg,png,jpg',
    //        'bank_document' => 'nullable|image|mimes:jpeg,png,jpg',
    //    ]);
   
       $role = $request->role;
      
       try {
           // Generate a unique username and initialize a pin
           $username = $this->generateUsernameby($role);
           $pin = 0;
           $balance=0;
        //    return $username;
        //    die();
           // Handle file uploads
        //    $aadharFrontPath = $request->file('aadhar_front') ? $request->file('aadhar_front')->store('uploads/aadhar', 's3') : null;
        //    $aadharBackPath = $request->file('aadhar_back') ? $request->file('aadhar_back')->store('uploads/aadhar', 's3') : null;
        //    $panImagePath = $request->file('pan_image') ? $request->file('pan_image')->store('uploads/pan', 's3') : null;
        //    $bankImagePath = $request->file('bank_document') ? $request->file('bank_document')->store('uploads/bank', 's3') : null;
   
        //    // Make the uploaded files publicly accessible
        //    $aadharFrontUrl = $aadharFrontPath ? Storage::disk('s3')->url($aadharFrontPath) : null;
        //    $aadharBackUrl = $aadharBackPath ? Storage::disk('s3')->url($aadharBackPath) : null;
        //    $panImageUrl = $panImagePath ? Storage::disk('s3')->url($panImagePath) : null;
        //    $bankImageUrl = $bankImagePath ? Storage::disk('s3')->url($bankImagePath) : null;
   
           // Store the user in the database
           CustomerModel::create([
               'name' => $request->name,
               'username' => $username,
               'email' => $request->email,
               'phone' => $request->phone,
               'dis_phone'=>$request->dis_no ?? 'Admin',
               'dis_name'=>$request->dis_name ?? 'Admin',
               'pin' => $pin,
               'owner' => $request->owner,
               'balance' => $balance,
               'role' => $request->role,
               'password' => bcrypt($request->password),
            //    'address_aadhar' => $request->address,
            //    'city' => $request->city,
            //    'state' => $request->state,
            //    'pincode' => $request->pincode,
            //    'aadhar_no' => $request->aadhar_no, // Fixed key
            //    'pan_no' => $request->pan_no,       // Fixed key
            //    'account_no' => $request->account_no,
            //    'ifsc_code' => $request->ifsc_code,
            //    'bank_name' => $request->bank_name,
            //    'aadhar_front' => $aadharFrontUrl,
            //    'aadhar_back' => $aadharBackUrl,
            //    'pan_image' => $panImageUrl,
            //    'bank_document' => $bankImageUrl,
           ]);

			$templateData = [
				'user_id' => $username,
				'phone' => $request->phone,
				'name' =>  $request->name,
				'password' => $request->password,
				'role' => $request->role
			];
		
			$emailSent = MailHelper::sendEmail('add_member_by_admin', $templateData, $request->email);
	
   
           return redirect()->back()->with('success', 'Add '.$role.' completed successfully!');
       } catch (Exception $e) {
           return redirect()->back()->with('error', 'Add '.$role.' failed. Please try again.');
       }
   }
   
   

    // public function store(Request $request)  
    // {
    //     // Validate the incoming request
    //     $request->validate([
    //         'name' => 'required|string|max:255',
    //         'shop_name' => 'required|string|max:255',
    //         'mobile' => 'required|string|max:10|unique:users,phone',
    //         'email' => 'required|email|unique:users,email',
    //         'address' => 'required|string|max:255',
    //         'city' => 'required|string|max:255',
    //         'state' => 'required|string|max:255',
    //         'pincode' => 'required|string|max:6',
    //         'aadhar' => 'required|string|max:12',
    //         'pan' => 'required|string|max:10',
    //         'account_no' => 'required|string|max:20',
    //         'ifsc' => 'required|string|max:11',
    //         'bank_name' => 'required|string|max:255',
    //         'password' => 'required|string|min:8|confirmed',
    //         'balance' => 'required|numeric|min:0',
    //         'role' => 'required|string|in:Admin,User,Retailer,Distributor',
    
    //         // File validations
    //         'aadhar_front' => 'required|file|mimes:jpg,jpeg,png,pdf|max:2048',
    //         'aadhar_back' => 'required|file|mimes:jpg,jpeg,png,pdf|max:2048',
    //         'pan_image' => 'required|file|mimes:jpg,jpeg,png,pdf|max:2048',
    //         'bank_image' => 'required|file|mimes:jpg,jpeg,png,pdf|max:2048',
    //     ]);
    
    //     // Generate a unique username
    //     $username = $this->generateUsername();
    // $pin=0;
    //     // Handle file uploads
    //     $aadharFrontPath = $request->file('aadhar_front')->store('uploads/aadhar', 'public');
    //     $aadharBackPath = $request->file('aadhar_back')->store('uploads/aadhar', 'public');
    //     $panImagePath = $request->file('pan_image')->store('uploads/pan', 'public');
    //     $bankImagePath = $request->file('bank_image')->store('uploads/bank', 'public');
    
    //     // Store the user in the database
    //     CustomerModel::create([
    //         'name' => $request->name,
    //         'username' => $username,
    //         'email' => $request->email,
    //         'phone' => $request->mobile, // Using 'mobile' for phone
    //        'pin'=>$pin,
    //         'owner' => $request->shop_name, // Mapping 'shop_name' to 'owner'
    //         'balance' => $request->balance,
    //         'role' => $request->role,
    //         'password' => bcrypt($request->password),
    //         'address_aadhar' => $request->address, 
    //         'city' => $request->city,
    //         'state' => $request->state,
    //         'pincode' => $request->pin,
    //         'aadhar_no' => $request->aadhar,
    //         'pan_no' => $request->pan,
    //         'account_no' => $request->account_no,
    //         'ifsc_code' => $request->ifsc,
    //         'bank_name' => $request->bank_name,
    
    //         // File upload paths
    //         'aadhar_front' => $aadharFrontPath,
    //         'aadhar_back' => $aadharBackPath,
    //         'pan_image' => $panImagePath,
    //         'bank_document' => $bankImagePath,
    //     ]);
    
    //     // Redirect to the customer login route with a success message
    //     return view('');
    // }
    

    
    
    /**
     * Generate a unique username with the format 'PMLT' + 6 random digits
     *
     * @return string
     */
    // protected function generateUsername()
    // {
    //     $prefix = 'PMLT';
    //     $randomNumber = mt_rand(100000, 999999); // Generate a 6-digit random number
    //     return $prefix . $randomNumber;
    // }
    protected function generateUsername()
{
    $prefix = 'RPR';
    do {
        $randomNumber = mt_rand(100000, 999999); // Generate a 6-digit random number
        $username = $prefix . $randomNumber;
    } while (CustomerModel::where('username', $username)->exists()); // Check for uniqueness

    return $username;
} 
protected function generateUsernameby($role)
{
    // if($role==='distibuter')
    // {
    //     $prefix = 'RPD';
    // }
    // elsegenerateUsernameby
    // {
    //     $prefix = 'RPR';
    // }
    $prefix = ($role === 'distibuter') ? 'RPD' : 'RPR';
    
    do {
        $randomNumber = mt_rand(100000, 999999); // Generate a 6-digit random number
        $username = $prefix . $randomNumber;
    } while (CustomerModel::where('username', $username)->exists()); // Check for uniqueness

    return $username;
}  
// public function login(Request $request)
// {
//     // Validate the request
//     $request->validate([
//         'phone' => 'required|numeric',
//         'password' => 'required',
//     ]);

//     // Retrieve the customer by phone number
//     $customer = CustomerModel::where('phone', $request->phone)->first();

//     // Check if customer exists and the "password" matches the hashed password
//     if ($customer && Hash::check($request->password, $customer->password)) {
//         // Log the customer in using the Auth facade and custom guard
//         Auth::guard('customer')->login($customer);

//         // Store necessary customer details in the session
//         session([
//             'customer' => $customer,
//             'last_activity' => now(),
//             'outlet' => (int)$customer->pin,
//             'username' => $customer->username,
//             'user_name' => $customer->name,
//             'mobile' => $customer->phone,
//             'id' => $customer->id,
//         ]);

//         // Generate a 6-digit OTP
//         $otp = rand(100000, 999999);
//         session(['otp' => $otp]);

//         // Send OTP via SMS (replace with your SMS API logic)
//         $apikey = "Q5aq9iNxvaSeiOWS";
//         $senderid = "ABHEPY";
//         $mobile = $customer->phone;
//         $message = urlencode("Dear Customer your login otp for Abheepay will be $otp TEAM-ABHEEPAY");
        
//         $url = "https://manage.txly.in/vb/apikey.php?apikey=$apikey&senderid=$senderid&number=$mobile&message=$message";

//         // Send the request to the SMS gateway
//         $response = file_get_contents($url);

//         if ($response) {
//            // return redirect()->route('generate.otp')->with('success', 'OTP sent successfully! Please verify.');
//            return view('user.otp-sms.getOtpForm', ['otp' => $otp, 'phone' => $customer->phone]);
//         }

//         return redirect()->back()->withErrors(['otp' => 'Failed to send OTP. Please try again.']);
//     }

//     // Return back with error message if credentials are incorrect
//     return redirect()->back()->withErrors(['phone' => 'Invalid login credentials.']);
// }



public function login(Request $request)
{
    // Validate the request
    $request->validate([
        'phone' => 'required|numeric',
        'password' => 'required',
    ]);

    // ✅ App ya Web detect
    $isAppRequest = $request->input('source') === 'app';

    // Retrieve the customer by phone number
    $customer = CustomerModel::where('phone', $request->phone)->first();

    // Check credentials
    if ($customer && Hash::check($request->password, $customer->password)) {

        // ❌ Inactive user
        if ($customer->status !== "active") {
            if ($isAppRequest) {
                return response()->json([
                    'status'  => false,
                    'message' => 'Retailer is not active. Please connect with Distributor.',
                ], 403);
            }

            return redirect()->back()->withErrors([
                'phone' => 'Retailer is not active. Please connect with Distributor.',
            ]);
        }

        // ✅ Login
        Auth::guard('customer')->login($customer);

        // ✅ Sessions (Web ke liye – same as before)
        session(['customer' => $customer, 'last_activity' => now()]);
        session(['outlet' => (int)$customer->pin]);
        session(['username'=> $customer->username]);
        session(['user_name'=> $customer->name]);
        session(['mobile'=> $customer->phone]);
        session(['id'=> $customer->id]);
        session(['role'=> $customer->role]);
        session(['balance'=> $customer->balance]);
        session(['dis_phone'=> $customer->dis_phone]);
        session(['adhar_no'=> $customer->aadhar_no]);
        session(['pan_no'=> $customer->pan_no]);
        session(['email'=> $customer->email]);
        session(['mpin'=> $customer->mpin]);
        session(['txnpin'=> $customer->txnpin]);
        session(['lockBalance'=> $customer->LockBalance]);
        session(['packageId'=> $customer->packageId]);
        session(['pincode'=> $customer->pincode]);
        session(['state'=> $customer->state]);
        session(['address'=> $customer->city]);
        session(['shop'=> $customer->owner]);
        session(['ifsc'=> $customer->ifsc_code]);
        session(['accountNo'=> $customer->account_no]);
        session(['bankName'=> $customer->bank_name]);

        $deviceId = md5(request()->ip() . request()->header('User-Agent'));
        $today    = Carbon::today();
        $mobile   = $customer->phone;

        // ✅ Device already verified
        $existingLogin = CustomerModel::where('phone', $mobile)
            ->where('device_id', $deviceId)
            ->whereDate('sent_date', $today)
            ->first();

        if ($existingLogin) {

            if ($isAppRequest) {
                return response()->json([
                    'status'  => true,
                    'message' => 'Login successful',
                    'data' => $customer
                ]);
            }

            return redirect()->intended('customer/dashboard');
        }

        // 🔐 OTP Flow (same logic)
       $otp = rand(100000, 999999);

// ✅ WEB → session
session(['otp' => $otp]);

// ✅ APP → DB
CustomerModel::where('phone', $mobile)->update([
    'otp' => $otp,
]);


        Mail::to($customer->email)->send(
            new CustomMail(
                'otp_send',
                ['name' => $customer->name, 'otp' => $otp],
                'Your FynWave OTP Code'
            )
        );

        // 📱 APP RESPONSE
        if ($isAppRequest) {
            return response()->json([
                'status'  => true,
                'message' => 'OTP sent successfully',
                'data'    => [
                    'mobile' => $mobile,
                    'otp'    => $otp,
                ],
            ]);
        }

        // 🌐 WEB RESPONSE
        return view('user.auth.logOtp', [
            'otp'    => $otp,
            'mobile' => $mobile,
        ]);
    }

    // ❌ Invalid credentials
    if ($isAppRequest) {
        return response()->json([
            'status'  => false,
            'message' => 'Invalid login credentials.',
        ], 401);
    }

    return redirect()->back()->withErrors([
        'phone' => 'Invalid login credentials.',
    ]);
}


public function oneVerifyOtp(Request $request)
{
    $isAppRequest = $request->input('source') === 'app';

    $deviceId = md5(request()->ip() . request()->header('User-Agent'));
    $today    = Carbon::today();
    $mobile   = $request->mobile;

    $request->validate([
        'otp'    => 'required|numeric',
        'mobile' => 'required|numeric',
    ]);

    // Get customer
    $customer = CustomerModel::where('phone', $mobile)->first();

    if (!$customer) {
        if ($isAppRequest) {
            return response()->json([
                'status'  => false,
                'message' => 'User not found',
            ], 404);
        }

        return redirect()->back()->withErrors(['otp' => 'User not found']);
    }

    // 🔑 OTP source decide
    $storedOtp = $isAppRequest
        ? $customer->otp           // APP → DB
        : session('otp');          // WEB → SESSION

    // ❌ OTP mismatch
    if ($request->otp != $storedOtp) {

        if ($isAppRequest) {
            return response()->json([
                'status'  => false,
                'message' => 'Invalid OTP',
            ], 401);
        }

        return view('admin.auth.invalidOtp');
    }

    // ✅ Update customer
    CustomerModel::where('phone', $mobile)->update([
        'device_id' => $deviceId,
        'verified'  => true,
        'sent_date' => $today,
    ]);

    // Clear session OTP (only for web)
    if (!$isAppRequest) {
        session()->forget('otp');
    }

    // 📱 APP RESPONSE
    if ($isAppRequest) {
        return response()->json([
            'status'  => true,
            'message' => 'OTP verified successfully',
            'data' => $customer
        ]);
    }

    // 🌐 WEB RESPONSE
    return redirect()->intended('customer/dashboard');
}


public function logout(Request $request)
{
    Auth::guard('customer')->logout();
    session()->forget(['customer', 'last_activity']);
    return redirect()->route('customer.login')->with('status', 'You have been logged out.');
}



public function verifyPin(Request $request)
{
    $request->validate([
        'pin' => 'required|string',
    ]);

    $customer = Auth::guard('customer')->user();

    // Verify the entered PIN matches the customer's stored PIN
    if ($customer->pin === $request->pin) {
        return redirect()->intended('customer/dashboard');  // Redirect to dashboard
    }

    // If PIN is incorrect
    return redirect()->back()->withErrors(['pin' => 'Invalid PIN entered.']);
}

public function showUser(Request $request)
{
    $role = $request->input('role');
    $status = 'active';

    // Query the customers based on role and status if provided
    $customers = CustomerModel::when($role, function ($query, $role) {
            return $query->where('role', $role);
        })
        ->when($status, function ($query, $status) {
            return $query->where('status', $status);
        })
        ->orderBy('id', 'desc')
        ->get();
    $packages = DB::table('packages')->get();
        $disList = CustomerModel::where('role', 'distibuter')->get();
        $sdList=CustomerModel::where('role', 'sd')->get();
        $rmList=CustomerModel::where('role', 'rm')->get();
    // Count individual totals
    $totalRetailers = CustomerModel::where('role', 'Retailer')->count();
    $totalDistributors = CustomerModel::where('role', 'distibuter')->count();
    $totalSd = CustomerModel::where('role', 'sd')->count();
    $totalRm = CustomerModel::where('role', 'rm')->count();
    $totalActive = CustomerModel::where('status', 'Active')->count();
    $totalDeactive = CustomerModel::where('status', 'Deactive')->count();
    $total = CustomerModel::count();
//return $packages;die();
    return view('admin.user-details.user-list', compact(
        'customers', 
        'disList',
        'sdList',
        'rmList',
        'packages',
        'totalRetailers', 
        'totalDistributors', 
        'totalSd', 
        'totalRm', 
        'totalActive', 
        'totalDeactive',
        'total'
    ));
}

public function showUserNew(Request $request)
{
    $customers=DB::table('customer')
    ->where('status','deactive')
       ->orderBy('id', 'desc')
    ->get();
    //return $customers;die();
      return view('admin.user-details.newUser', compact('customers'));
}
public function showUserLock(Request $request)
{
    $role = $request->input('role');
    $status = $request->input('status');

    // Query the customers based on role and status if provided
    $customers = CustomerModel::when($role, function ($query, $role) {
            return $query->where('role', $role);
        })
        ->when($status, function ($query, $status) {
            return $query->where('status', $status);
        })
        ->orderBy('id', 'desc')
        ->get();

        $disList = CustomerModel::where('role', 'distibuter')->get();
    // Count individual totals
    $totalRetailers = CustomerModel::where('role', 'Retailer')->count();
    $totalDistributors = CustomerModel::where('role', 'distibuter')->count();
    $totalActive = CustomerModel::where('status', 'Active')->count();
    $totalDeactive = CustomerModel::where('status', 'Deactive')->count();
    $total = CustomerModel::count();

    return view('admin.user-details.lockReleseAmt', compact(
        'customers', 
        'disList',
        'totalRetailers', 
        'totalDistributors', 
        'totalActive', 
        'totalDeactive',
        'total'
    ));
}


public function updateServicesD(Request $request, $id)
{
    //dd($request,$id);
    $customer = CustomerModel::findOrFail($id);

    // Update the service columns based on form input
    $customer->aeps = $request->has('aeps') ? 1 : 0;
    $customer->dmt = $request->has('dmt') ? 1 : 0;
    $customer->dmt2 = $request->has('dmt2') ? 1 : 0;
    $customer->payout = $request->has('payout') ? 1 : 0;
    $customer->cc_bill_payment = $request->has('cc_bill_payment') ? 1 : 0;
    $customer->pan = $request->has('pan') ? 1 : 0;
    $customer->cc_links = $request->has('cc_links') ? 1 : 0;
    $customer->mprecharge = $request->has('mprecharge') ? 1 : 0;

    $customer->bbps = $request->has('bbps') ? 1 : 0;
    $customer->cms = $request->has('cms') ? 1 : 0;
    $customer->aeps_stm = $request->has('aeps_stm') ? 1 : 0;
    


    $customer->save();
//return $request;
    return redirect()->back()->with('success', 'Services updated successfully.');
}

public function updateServices(Request $request, $id)
{
    //dd($request,$id);
    $customer = CustomerModel::findOrFail($id);

    // Update the service columns based on form input
    $customer->aeps = $request->has('aeps') ? 1 : 0;
    $customer->dmt = $request->has('dmt') ? 1 : 0;
    $customer->dmt2 = $request->has('dmt2') ? 1 : 0;
    $customer->payout = $request->has('payout') ? 1 : 0;
    $customer->cc_bill_payment = $request->has('cc_bill_payment') ? 1 : 0;
    $customer->pan = $request->has('pan') ? 1 : 0;
    $customer->cc_links = $request->has('cc_links') ? 1 : 0;
    $customer->mprecharge = $request->has('mprecharge') ? 1 : 0;

    $customer->bbps = $request->has('bbps') ? 1 : 0;
    $customer->cms = $request->has('cms') ? 1 : 0;
    $customer->aeps_stm = $request->has('aeps_stm') ? 1 : 0;
    


    $customer->save();
//return $request;
    return redirect()->back()->with('success', 'Services updated successfully.');
}

public function edit($id)
{
    // Retrieve the user by ID
    $user = CustomerModel::findOrFail($id);

    // Pass the user data to the edit view
    return view('admin.user-details.user-edit', compact('user'));
}

public function update(Request $request, $id)
{
    // Retrieve the user by ID
    $user = CustomerModel::findOrFail($id);

    // Debug log for existing username
    logger()->info('Existing Username:', ['username' => $user->username]);

    // Check if the role is distributor and adjust username prefix
    if ($request->role == "distibuter" && str_starts_with($user->username, 'RPR')) {
        $user->username = preg_replace('/^RPR/', 'RPD', $user->username);
    }

    // Handle file uploads only if files are provided
    $aadharFrontUrl = $user->aadhar_front;
    $aadharBackUrl = $user->aadhar_back;
    $panImageUrl = $user->pan_image;
    $bankImageUrl = $user->bank_document;

    if ($request->hasFile('aadhar_front')) {
        $aadharFrontPath = $request->file('aadhar_front')->store('uploads/aadhar', 's3');
        $aadharFrontUrl = Storage::disk('s3')->url($aadharFrontPath);
    }

    if ($request->hasFile('aadhar_back')) {
        $aadharBackPath = $request->file('aadhar_back')->store('uploads/aadhar', 's3');
        $aadharBackUrl = Storage::disk('s3')->url($aadharBackPath);
    }

    if ($request->hasFile('pan_image')) {
        $panImagePath = $request->file('pan_image')->store('uploads/pan', 's3');
        $panImageUrl = Storage::disk('s3')->url($panImagePath);
    }

    if ($request->hasFile('bank_document')) {
        $bankImagePath = $request->file('bank_document')->store('uploads/bank', 's3');
        $bankImageUrl = Storage::disk('s3')->url($bankImagePath);
    }

    // Update the user's data
    $user->update([
        'name' => $request->name,
        'owner' => $request->owner,
        'phone' => $request->phone,
        'email' => $request->email,
        'address_aadhar' => $request->address,
        'city' => $request->city,
        'state' => $request->state,
        'pincode' => $request->pincode,
        'aadhar_no' => $request->aadhar_no,
        'pan_no' => $request->pan_no,
        'account_no' => $request->account_no,
        'ifsc_code' => $request->ifsc_code,
        'bank_name' => $request->bank_name,
        'pin' => $request->pin,
        'balance' => $request->balance,
        'role' => $request->role,
        'aadhar_front' => $aadharFrontUrl,
        'aadhar_back' => $aadharBackUrl,
        'pan_image' => $panImageUrl,
        'bank_document' => $bankImageUrl,
    ]);

    // Redirect with success message
    return redirect()->route('admin/user-list')->with('success', $request->role.' updated successfully.');
}

public function listData()
{
    $dis_no = session('mobile');
    $id=session('username');
     $packages = DB::table('packages')->where('creater_id',$id)->get();
    // return $packages;
    // die();
    $customers = CustomerModel::where('dis_phone', $dis_no)->orderBy('id', 'desc')->get();

    // Pass the data to the view
    return view('user.onboard.all-list', compact('customers','packages'));
}
public function updatePackage(Request $request, $id)
{
    $request->validate([
        'packageId' => 'required|exists:packages,id',
    ]);

    $customer = CustomerModel::findOrFail($id);
    $customer->packageId = $request->packageId;
    $customer->save();

    return redirect()->back()->with('success', 'Package updated successfully.');
}
public function updatePackageAd(Request $request, $id)
{
    $request->validate([
        'packageId' => 'required|exists:packages,id',
    ]);

    $customer = CustomerModel::findOrFail($id);
    $customer->packageId = $request->packageId;
    $customer->save();

    return redirect()->back()->with('success', 'Package updated successfully.');
}


public function active($id)
    {
        // Find the customer by ID
        $customer = CustomerModel::findOrFail($id);

        // Toggle the status
        $customer->status = ($customer->status === 'active') ? 'deactive' : 'active';
        $customer->save();


        // Redirect or respond accordingly
        return redirect()->back()->with('success', 'Customer status updated successfully.');
    }

    public function activeDelete($id)
    {
        // Find the customer by ID
        $customer = CustomerModel::findOrFail($id);

        // Toggle the status
      // Delete the customer
    $customer->delete();

    // Redirect or respond accordingly
    return redirect()->back()->with('success', 'Customer deleted successfully.');
    }

    public function approveFund(Request $request)
    {
        $adminBalance=session('adminBalance');
         // Extract the required data from the request
    $mobile = $request->phone;
    $idCode = $request->id_code;
    $amount = $request->amount;
    $id=$request->id;
    //Get Data 
    if ($adminBalance < $amount) {
        return view('admin.wallet.send', ['status' => 'blance']);
    }
    $getData = DB::table('customer')
        ->where('phone', $mobile)
        ->where('username', $idCode)
        ->first();
        $opB= $getData->balance;
        $clB=$opB+$amount;
            //dd($opB,$clB);
        //die();
    // Update the customer's balance
    $balanceUpdated = DB::table('customer')
        ->where('phone', $mobile)
        ->where('username', $idCode)
        ->increment('balance', $amount);

        DB::table('business')
        ->where('business_id', session('business_id'))
        ->decrement('balance', $amount);    

$balanceAd = DB::table('business')
->where('business_id', session('business_id'))
->value('balance');
// Store the retrieved balance in the session
session(['adminBalance'=> $balanceAd]);
    // Update the status to 1 in the associated table (e.g., `add_moneys`)
    $statusUpdated = DB::table('add_moneys')
        ->where('phone', $mobile)
        ->where('id', $id)
        ->update([
            'status' => 1,
            'openingBalance'=>$opB,
            'closingBalance'=>$clB
        ]);

    // Check if both updates were successful
    if ($balanceUpdated && $statusUpdated) {
        // Return success message
        return redirect()->back()->with('success', 'Successfully Approved!');
    } else {
        // Return error message if either update failed
        return redirect()->back()->with('error', 'Approval Failed. Please try again.');
    }


    }
    public function rejectFund(Request $request)
    {
        // return $request;
        // die();
         // Extract the required data from the request
  
    $id=$request->id;
    $remark=$request->remark;


    // Update the status to 1 in the associated table (e.g., `add_moneys`)
    $record = DB::table('add_moneys')->where('id', $id)->first();

if ($record) {
    $currentUtr = $record->utr;

    // Check if UTR already contains '_Rejected'
    if (strpos($currentUtr, '_Rejected') !== false) {
        preg_match_all('/_Rejected(\d*)$/', $currentUtr, $matches);

        // Get the last number and increment it
        $lastNumber = isset($matches[1][0]) && is_numeric($matches[1][0]) ? (int)$matches[1][0] : 0;
        $newUtr = preg_replace('/_Rejected\d*$/', '_Rejected' . ($lastNumber + 1), $currentUtr);
    } else {
        $newUtr = $currentUtr . '_Rejected1';
    }

    $statusUpdated = DB::table('add_moneys')
        ->where('id', $id)
        ->update([
            'status' => -1,
            'remark' => $remark,
            'utr' => $newUtr
        ]);
}



    // Check if both updates were successful
    if ( $statusUpdated) {
        // Return success message
        return redirect()->back()->with('success', 'Successfully Rejected!');
    } else {
        // Return error message if either update failed
        return redirect()->back()->with('error', 'Rejection Failed. Please try again.');
    }

    }


    public function disCommission()
{
    $dis_no = session('mobile');

    // return $dis_no;
    // die();
    $customers = DB::table('dis_commission')->where('dis_no', $dis_no)->orderBy('id', 'desc')->get();
// return $customers;
//     die();
    //Pass the data to the view
    return view('user.onboard.disCommission', compact('customers'));
}

public function adminMapp(Request $request)
{
    //  return $request;
    //     die();
    // Retrieve inputs from request
    $retailerId = $request->id;
    
    $disPhone = $request->distributor;
    $disNameget = CustomerModel::where('phone', $disPhone)->first();
    // return $disNameget->name;
    // die();
    $disName=$disNameget->name ?? 'Admin';
    // Find the customer by username (retailerId)
    $customer = CustomerModel::where('username', $retailerId)->first();

    // Check if customer exists
    if ($customer) {
        // Update the distributor's name and phone number
        $customer->dis_name = $disName;
        $customer->dis_phone = $disPhone;

        $ok=$customer->save();
        // return $ok;
        // die();
        // Save the changes
        if ($customer->save()) {
            // Return the updated customer details in the response
            return redirect()->back()->with('success', 'Retailer Mapping updated successfully');
            
        } else {
        
            return redirect()->back()->with('error', 'Failed to update Retailer Mapping.');
        }
    }

    // Return an error if customer with given username not found
    return redirect()->back()->with('error', 'Retailer not found.');

}


public function getProfile()
{
    $phone = session('mobile');
    $getprofile = CustomerModel::where('phone', $phone)->first();

    if ($getprofile) {
        return view('user.include.profile', ['profile' => $getprofile]);
    } else {
        return redirect()->back()->with('error', 'Profile not found.');
    }
}

public function getProfileApp(Request $request)
{
    $phone = $request->input('mobile');
    $getprofile = CustomerModel::where('phone', $phone)->first();
     if (!$getprofile) {
        if ($request->input('source') === 'app') {
            return response()->json([
                'success' => false,
                'message' => 'Profile not found.'
            ], 404);
        } else {
            return redirect()->back()->with('error', 'Profile not found.');
        }
    }
      if ($request->input('source') === 'app') {
        return response()->json([
            'success' => true,
            'data' => $getprofile
        ]);
    } else {
        return view('user.include.profile', ['profile' => $getprofile]);
    }
}
    
// public function showServices()
// {
//     $customer = session('customer');
    
//     // Fetch services that are active and belong to the current customer
//     $activeServices = CustomerModel::where('id', $customer->id)
//                               ->where('active', 1)
//                               ->get();
    
//     return view('user.services', compact('activeServices', 'customer'));
// }

public function getMpin(Request $request)
{
    $mpin = CustomerModel::getMpin();
    return response()->json(['mpin' => $mpin]);
}
public function changeMpin(Request $request)
{
    
    $request->validate([
        'mobile' => 'required',
        'old_mpin' => 'required',
        'new_mpin' => 'required|min:4|max:4',
    ]);

    $user = CustomerModel::where('phone', $request->mobile)->first();

    if (!$user || $user->mpin !== $request->old_mpin) {
        return back()->with('error', 'Old MPIN is incorrect.');
    }

    // Update MPIN
    $user->update(['mpin' => $request->new_mpin]);
    session(['mpin'=> $request->new_mpin]);
    return back()->with('success', 'MPIN updated successfully.');
}

public function getMpinApp(Request $request)
{ 
    // return $request;die();
    // Validate request
    $request->validate([
        'mobile' => 'required',
    ]);

    // Fetch MPIN from DB based on phone
    $mpin = CustomerModel::where('phone', $request->mobile)->value('mpin');

    // If MPIN not found
    if (empty($mpin)) {
        if ($request->input('source') === 'app') {
            return response()->json([
                'status' => false,
                'message' => 'MPIN not found',
            ], 404);
        }
        return back()->with('error', 'MPIN not found.');
    }

    // If request comes from app, return JSON
    if ($request->input('source') === 'app') {
        return response()->json([
            'status' => true,
            'mpin' => $mpin, // will now return actual value
        ]);
    }

    // For web requests
    return back()->with('success', 'MPIN fetched: ' . $mpin);
}


public function changeMpinApp(Request $request)
{
    
    $request->validate([
        'mobile' => 'required',
        'old_mpin' => 'required',
        'new_mpin' => 'required|min:4|max:4',
    ]);

    $user = CustomerModel::where('phone', $request->mobile)->first();

    if (!$user || $user->mpin !== $request->old_mpin) {
        if ($request->input('source') === 'app') {
            return response()->json([
                'status' => false,
                'message' => 'Old MPIN is incorrect.',
            ]);
        }
        return back()->with('error', 'Old MPIN is incorrect.');
    }
    // Update MPIN
    $user->update(['mpin' => $request->new_mpin]);
   if ($request->input('source') === 'app') {
        return response()->json([
            'status' => true,
            'message' => 'MPIN updated successfully.',
            'mpin' => $request->new_mpin,
        ]);
    }

    return back()->with('success', 'MPIN updated successfully.');
}



    public function adminBalanceAddForm()
    {
        return view('admin.loadBalance');
    }
    public function adminBalanceAdd(Request $request)
    {
       

        $balance=$request->balance;
        $update=DB::table('business')->where('id',1)
        ->increment('balance',$balance);

        if($update)
        {
            $balanceAd = DB::table('business')
            ->where('business_id', session('business_id'))
            ->value('balance');
            // Store the retrieved balance in the session
            session(['adminBalance'=> $balanceAd]);
            return back()->with('success', 'Balance Loaded  successfully.');
           
        }
        else
        {
            $balanceAd = DB::table('business')
            ->where('business_id', session('business_id'))
            ->value('balance');
            // Store the retrieved balance in the session
            session(['adminBalance'=> $balanceAd]);
            return back()->with('error', 'Balance Loaded Failled.');
        }
       // return view('admin.loadBalance');
    }

    //manual kyc
    public function verifyKyc($id)
{
    $customer = CustomerModel::findOrFail($id);
    $customer->pin = rand(100000, 999999); // Generate 6-digit number
    $customer->kycRemark = null; // Clear remark if previously rejected
    $customer->save();

    return back()->with('success', 'KYC Verified');
}

   //retailer FULL kYc
   public function completeFullKyc($id)
   {
    $customer = CustomerModel::findOrFail($id);
    $customer->fkyc = 1;
    $customer->pin=0;
    $customer->save();

    return back()->with('success', 'Full KYC Done');
   }

    //apply reKYC
   public function reKYC($id)
   {
    $customer = CustomerModel::findOrFail($id);
    $customer->fkyc = 0;
    $customer->save();

    return back()->with('success', 'Re-KYC is required');
   }

   
//Reject retailer KYC
      public function rejectRetailerKyc(Request $request)
   {
     $request->validate([
        'customer_id' => 'required|exists:customer,id',
        'kycRemark' => 'required|string|max:255',
    ]);

    $customer = CustomerModel::findOrFail($request->customer_id);

    // Only update the fields you intend to
    $customer->update([
        'fkyc' => -1,
        'kycRemark' => $request->kycRemark,
    ]);

    return back()->with('error', 'KYC Rejected with reason.');
    
    
   }

public function rejectKyc(Request $request)
{
    $request->validate([
        'customer_id' => 'required|exists:customer,id',
        'kycRemark' => 'required|string|max:255',
    ]);

    $customer = CustomerModel::findOrFail($request->customer_id);

    // Only update the fields you intend to
    $customer->update([
        'pin' =>0,
        'kycRemark' => $request->kycRemark,
    ]);

    return back()->with('error', 'KYC Rejected with reason.');
}


 public function getAllWallets(Request $request)
{
    // return $request; die();
    $source = $request->input('source');
    $username = $request->input('username');
//  dd($request);
    $wallets = DB::table('customer')
        ->where('username', $username)
        ->select('balance', 'aepsWallet')
        ->first();

       
//  dd($wallets);
    if ($source === 'app') {
        return response()->json([
            'status' => true,
            'message' => 'Wallets fetched successfully',
            'data' => [
                'username'   => $username,
                'mainWallet' => $wallets->balance ?? 0,
                'aepsWallet' => $wallets->aepsWallet ?? 0
            ]
        ]);
    } else {
        return response()->json($wallets);
    }
}

}
