<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\CustomerModel;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use App\Models\User;
use Illuminate\Support\Facades\DB;



class PasswordResetController extends Controller
{
    // Show the form to request a password reset
    public function showRequestForm()
    {
        return view('user.auth.forgot-password');
    }

   public function sendResetLink(Request $request)
{
    $isAppRequest = $request->input('source') === 'app';

    // 1️⃣ Validator
    $validator = Validator::make($request->all(), [
        'mobile' => 'required|string',
        'email'  => 'required|email|exists:customer,email',
    ]);

    if ($validator->fails()) {

        if ($isAppRequest) {
            return response()->json([
                'status'  => false,
                'message' => 'Validation error',
                'errors'  => $validator->errors(),
            ], 422);
        }

        return back()
            ->withErrors($validator)
            ->withInput();
    }

    // 2️⃣ Find customer by mobile + email
    $customer = CustomerModel::where('phone', $request->mobile)
        ->where('email', $request->email)
        ->first();

    if (!$customer) {

        if ($isAppRequest) {
            return response()->json([
                'status'  => false,
                'message' => 'Invalid mobile or email',
            ], 404);
        }

        return back()->withErrors([
            'email' => 'Invalid mobile or email.',
        ]);
    }

    // 3️⃣ Generate reset token
    $token = Str::random(60);
    $customer->reset_token = $token;
    $customer->save();

    // 4️⃣ Response
    if ($isAppRequest) {
        return response()->json([
            'status' => true,
            'message' => 'Reset link generated successfully',
            'data' => [
                'reset_token' => $token,
                'mobile'      => $request->mobile,
            ],
        ], 200);
    }

    // Web response
    $mobile = $request->mobile;
    return view('user.auth.reset-password', compact('mobile'));
}

    public function forgetPasswors(Request $request)
    {
           // return $request;
    // die();

    
    $request->validate([
        'otp' => 'required|numeric',
        
    ]);
    $mobile=$request->mobile;

    // Check if OTP matches the session OTP
    if ($request->otp == session('otp')) {
        session()->forget('otp'); // Clear OTP from session
       // return redirect()->intended('customer/dashboard');
       //return view('admin.client-sign',compact('mobile'));
       return redirect()->route('password.reset', ['mobile' => $mobile]);
    }

    return view('user.otp-sms.invalid');
} 

    

    // Show the reset password form
    public function showResetForm(Request $request)
    {
        $mobile = $request->query('mobile');
        return $mobile;
        die();
        return view('user.auth.reset-password',compact('mobile'));
    }

    // Handle the password reset
    public function resetPassword(Request $request)
{
    $isAppRequest = $request->input('source') === 'app';

    // 1️⃣ Validator
    $validator = Validator::make($request->all(), [
        'mobile'   => 'required|string',
        'password' => 'required|string|min:8|confirmed',
    ]);

    if ($validator->fails()) {

        if ($isAppRequest) {
            return response()->json([
                'status'  => false,
                'message' => 'Validation error',
                'errors'  => $validator->errors(),
            ], 422);
        }

        return back()
            ->withErrors($validator)
            ->withInput();
    }

    // 2️⃣ Find customer (mobile based)
    $customer = CustomerModel::where('phone', $request->mobile)->first();

    if (!$customer) {

        if ($isAppRequest) {
            return response()->json([
                'status'  => false,
                'message' => 'Invalid or expired reset request',
            ], 404);
        }

        return redirect()
            ->route('password.request')
            ->withErrors(['token' => 'Invalid or expired token.']);
    }

    // 3️⃣ Update password
    $customer->password = Hash::make($request->password);
    $customer->reset_token = null;
    $customer->save();

    // 4️⃣ Response
    if ($isAppRequest) {
        return response()->json([
            'status'  => true,
            'message' => 'Password updated successfully',
        ], 200);
    }

    return redirect()
        ->route('customer.login')
        ->with('success', 'Password updated successfully.');
}

    public function sendResetLink1(Request $request)
    {
        // return $request;
        // die();
        $request->validate([
            'mobile' => 'required',
            'email' => 'required|email|exists:users,email',
        ]);

       
        // Find the user by username and email
      

            $customer = User::where('phone', $request->mobile)->
            where('email',$request->email)->first();
           $mobile= $customer->phone;
            if($customer)
            {
                return view('admin.auth.resetPass',compact('mobile'));
            }
            else
            {
                return redirect()->back()->withErrors(['mobile' => 'No account found with this mobile number.']);

            }
         
    }

    public function forgetPasswors1(Request $request)
    {
    //        return $request;
    // die();

    
    $request->validate([
        'otp' => 'required|numeric',
        
    ]);
    $mobile=$request->mobile;

    // Check if OTP matches the session OTP
    if ($request->otp == session('otp')) {
        session()->forget('otp'); // Clear OTP from session
       // return redirect()->intended('customer/dashboard');
       //return view('admin.client-sign',compact('mobile'));
       return redirect()->route('password.reset1', ['mobile' => $mobile]);
    }

    return view('user.otp-sms.invalid');
}

public function showResetForm1(Request $request)
{
    $mobile = $request->query('mobile');
    return view('admin.auth.resetPass',compact('mobile'));
}

public function resetPassword1(Request $request)
{
    // Validate the incoming request
    $request->validate([
        'mobile' => 'required|string', // Ensure the mobile field is present
        'password' => 'required|string|min:8|confirmed',
    ]);

    // Find the user with the matching phone number
    $customer = User::where('phone', $request->mobile)->first();

    if ($customer) {
        // Ensure the password is only hashed once
        $customer->password = Hash::make($request->password);
        $customer->save();

        // Redirect with success message
        return redirect()->route('admin.login')->with('success', 'Password updated successfully. Please log in with your new password.');
    }

    // If the customer does not exist, redirect back with an error message
    return redirect()->back()->withErrors(['mobile' => 'No account found with this mobile number.']);
}

  public function resetPasswordProfile(Request $request)
{
    $isAppRequest = $request->input('source') === 'app';

    // 1) Validation
    $validator = Validator::make($request->all(), [
        'mobile'   => ['required','string'],
        'email'    => ['required','string','email'],
        'password' => ['required','string','min:8','confirmed'],
    ]);

    if ($validator->fails()) {
        if ($isAppRequest) {
            return response()->json([
                'status'  => false,
                'message' => 'Validation failed',
                'errors'  => $validator->errors(),
            ], 422);
        }

        return back()->withErrors($validator)->withInput();
    }

    $validated = $validator->validated();

    // 2) Auth user ya mobile+email se fetch
    $customer = auth('customer')->user();

    if (!$customer) {
        $customer = CustomerModel::where('phone', $validated['mobile'])
            ->where('email', $validated['email'])
            ->first();
    }

    if (!$customer) {
        if ($isAppRequest) {
            return response()->json([
                'status'  => false,
                'message' => 'Given mobile/email does not match any account.',
            ], 404);
        }

        return back()
            ->withErrors(['mobile' => 'Given mobile/email does not match any account.'])
            ->withInput();
    }

    // 3) Same password reuse check
    if (!empty($customer->password) && Hash::check($validated['password'], $customer->password)) {
        if ($isAppRequest) {
            return response()->json([
                'status'  => false,
                'message' => 'New password must be different from the current password.',
            ], 400);
        }

        return back()->withErrors([
            'password' => 'New password must be different from the current password.',
        ]);
    }

    // 4) Update password
    $customer->password = Hash::make($validated['password']);
    $customer->save();

    if (session()->has('customer')) {
        session()->put('customer', $customer->fresh());
    }

    // 5) Final response
    if ($isAppRequest) {
        return response()->json([
            'status'  => true,
            'message' => 'Password updated successfully.',
        ], 200);
    }

    return back()->with(
        'success',
        'Password updated successfully. Please log in with your new password.'
    );
}
}