<?php

namespace App\Http\Controllers;

use App\Models\CustomerModel;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function showLoginForm()
    {
        return view('admin/auth.auth-log');
    }
    public function forgetPage()
    {
        return view('admin/auth/forgetPass');
    }
   
public function login(Request $request)
{
   // return $request;die();
    $request->validate([
        'email' => 'required|email', 
        'password' => 'required',
    ]);
   // return $request;die();
    $user = User::where('email', $request->email)->first();

     if ($user && trim($request->password) === $user->password) {
        Auth::login($user);
        //return  "Hello";die();
        $mobile = $user->phone;
        $details = DB::table('business')->where('phone', $mobile)->first();

        session(['adminBalance' => $details->balance ?? 0]);
        session(['business_id' => $details->business_id ?? null]);

         return redirect()->intended('/admin/dashboard');

    }

    return redirect()->back()->withErrors(['message' => 'Invalid credentials.']);
}

public function loginEmployee(Request $request)
{

  // return $request;die();
    $request->validate([
        'email' => 'required|email', 
        'password' => 'required',
    ]);
   // return $request;die();
    $user = User::where('email', $request->email)->first();

     if ($user && trim($request->password) === $user->password) {
        Auth::login($user);
        //return  "Hello";die();
        $mobile = $user->phone;
        $details = DB::table('business')->where('phone', $mobile)->first();

        session(['adminBalance' => $details->balance ?? 0]);
        session(['business_id' => $details->business_id ?? null]);

         return redirect()->intended('/admin/dashboard');

    }

    return redirect()->back()->withErrors(['message' => 'Invalid credentials.']);
}

//     public function login(Request $request)
// {
    
//     // Validate the incoming request
//     $request->validate([
//         'email' => 'required|email', 
//         'password' => 'required',
//     ]);
// $user = User::where('email', $request->email)->first();

// dd([
//     'entered_password' => $request->password,
//     'db_hashed_password' => $user?->password,
//     'check_result' => $user ? Hash::check($request->password, $user->password) : null
// ]);

//     // Fetch the user from the database
//     $user = \App\Models\User::where('email', $request->email)->first();
// // dd(Hash::check($request->password, $user->password));
// dd(User::where('email', $request->email)->first()->password);

// die();
//     // Check if the user exists and verify the password using Hash::check
//     if ($user && Hash::check($request->password, $user->password)) {
//         // Authenticate the user
        
//         Auth::login($user);

//         // Retrieve user mobile number
//         $mobile = $user->phone;

//         $details=DB::table('business')->where('phone',$mobile)->first();
       
//         session(['adminBalance' =>$details->balance]);
//         session(['business_id'=> $details->business_id]);
        
//         // OTP Logic (Commented for now)
//         /*
//         $otp = rand(100000, 999999);
//         session(['otp' => $otp]);

//         // Send OTP via SMS (replace with your SMS API logic)
//         $apikey = "Q5aq9iNxvaSeiOWS";
//         $senderid = "ABHEPY";
//         $message = urlencode("Dear Customer, your login OTP for Abheepay is $otp. TEAM-ABHEEPAY");
        
//         $url = "https://manage.txly.in/vb/apikey.php?apikey=$apikey&senderid=$senderid&number=$mobile&message=$message";

//         // Send the request to the SMS gateway
//         $response = file_get_contents($url);

//         if ($response) {
//             return view('admin.auth.logOtp', ['otp' => $otp, 'mobile' => $mobile]);
//         }
//         */

//         // Redirect based on user role
//         if ($user->role === 'admin') {
//             return redirect()->intended('/admin/dashboard');
//         } else {
//             return redirect()->intended('/user/dashboard');
//         }
//     }

//     // If authentication fails
//     return redirect()->back()->withErrors(['message' => 'Invalid credentials.']);
// }


public function adminVerifyOtp(Request $request)
{
   // return $request;
    $request->validate([
        'otp' => 'required|numeric',
        
    ]);
    //$mobile=$request->mobile;

    // Check if OTP matches the session OTP
    if ($request->otp == session('otp')) {
        session()->forget('otp'); // Clear OTP from session
       // return redirect()->intended('customer/dashboard');
      // return view('admin.client-sign',compact('mobile'));
      return redirect()->intended('/admin/dashboard');
    }

    return view('admin.auth.invalidOtp');

}
    


    // public function login(Request $request)
    // {
    //     // Validate the input fields
    //     $request->validate([
    //         'email' => 'required|email',
    //         'password' => 'required',
    //     ]);
    
    //     // Fetch user directly from the database table
    //     $user = DB::table('users')->where('email', $request->email)->first();
    
    //     // Check if the user exists and verify the password
    //     if ($user && Hash::check($request->password, $user->password)) {
    //         // // Redirect based on the user's role
    //         // return $user->role === 'admin'
    //         //     ? redirect()->intended('/admin/dashboard')
    //         //     : redirect()->intended('/user/dashboard');
    //             //return "Ok";
    //             if($user->role==='admin')
    //             {
    //                 //return "1";
    //                 return redirect()->intended('/admin/dashboard');

    //             }
    //             else{
    //                 return "2";

    //             }
    //     }
    
    //     // If login fails, redirect back with an error message
    //     return redirect()->back()->withErrors(['message' => 'Invalid credentials.']);
    // }
    

    public function logout()
    {
        Auth::logout();
        return redirect()->route('login');
    }

    public function index()
    {
        $totalCustomers = DB::table('customer')->where('role','Retailer')->count();
        $totalD = DB::table('customer')->where('role','distibuter')->count();
        $totalM = DB::table('customer')->count();
       // return $totalCustomers;die();
        //return view('total-customers', compact('totalCustomers'));
        return view('admin/home-page',compact('totalCustomers','totalD','totalM'));
    }

    public function loginAsCustomer($id)
    {
        // Retrieve the customer by ID
        $customer = CustomerModel::find($id);

        // Check if the customer exists
        if ($customer) {
            // Log out the admin if logged in
           // Auth::guard('admin')->logout();

            // Log the admin in as the customer
            Auth::guard('customer')->login($customer);
           // session(['customer' => $customer]);
            session(['customer' => $customer, 'last_activity' => now()]);
        // session(['outlet'=>$customer->pin]);
        session(['customer' => $customer, 'last_activity' => now()]);
        // session(['outlet'=>$customer->pin]);
        session(['outlet' => (int)$customer->pin]);
        session(['username'=> $customer->username]);
        session(['user_name'=> $customer->name]);
        session(['mobile'=> $customer->phone]);
        session(['id'=> $customer->id]);
        session(['role'=> $customer->role]);
        session(['balance'=> $customer->balance]);
        session(['dis_phone'=> $customer->dis_phone]);
        session(['adhar_no'=> $customer->aadhar_no]);
        session(['email'=> $customer->email]);
        session(['mpin'=> $customer->mpin]);
        session(['txnpin'=> $customer->txnpin]);
        session(['lockBalance'=> $customer->LockBalance]);
   session(['packageId'=> $customer->packageId]);
        //Bank Details
        session(['ifsc'=> $customer->ifsc_code]);
        session(['accountNo'=> $customer->account_no]);
        session(['bankName'=> $customer->bank_name]);


            // Redirect to the customer dashboard
            return redirect()->route('customer/dashboard')->with('success', 'Logged in as ' . $customer->name);
        }

        return redirect()->back()->withErrors(['message' => 'Customer not found.']);
    }
public function indexEmp(Request $request)
    {
       $query = User::where('role', 'emp');

    if ($request->has('search') && $request->search != '') {
        $query->where(function($q) use ($request) {
            $q->where('name', 'LIKE', '%'.$request->search.'%')
              ->orWhere('email', 'LIKE', '%'.$request->search.'%');
        });
    }

    $employees = $query->paginate(10);

    return view('admin.employees.index', compact('employees'));

    }
    public function create()
    {
        return view('admin.employees.create');
    }
     public function store(Request $request)
    {
            $request->validate([
                'name' => 'required|string|max:255',
                'email' => 'required|email|unique:users,email', // adjust table name if needed
                'phone' => 'required|string',
                'password' => 'required|string|min:6|confirmed', // <-- important
            ]);

       
        $latestId = User::where('role', 'emp')->max('id') ?? 0;
        $username = 'EMP' . ($latestId + 1);
        $subPass=$request->input('password');
        // User::create([
        //     'name' => $request->name,
        //     'username' => $username,
        //     'role' => 'emp',
        //     'email' => $request->email,
        //     'phone' => $request->phone,
        //     'password' => Hash::make(trim($request->password)),

        // ]);
        User::create([
    'name' => $request->name,
    'username' => $username,
    'role' => 'emp',
    'email' => $request->email,
    'phone' => $request->phone,
    'designation' => $request->designation, // 👈 Add designation
    'password' => trim($request->password), // 👈 No Hashing
    'subPass' => $subPass, // 👈 No Hashing
]);

        return redirect()->route('employees.index')->with('success', 'Employee Created');
    }

     public function edit($id)
{
    $employee = User::findOrFail($id); // assuming User is your employee model
    return view('admin.employees.edit', compact('employee'));
}


   public function update(Request $request,$id)
{
      $employee = User::findOrFail($id); // manually retrieve employee
    //   return $employee; // for debugging, remove in production
    //   die();
    $request->validate([
        'name' => 'required',
        'email' => 'required|email',
        'phone' => 'required',
        'designation' => 'required',
    ]);

    try {
        $data = [
            'name' => $request->name,
            'email' => $request->email,
            'phone' => $request->phone,
            'designation' => $request->designation,
        ];

        // If password is filled, hash and include it
        if ($request->filled('password')) {
            $data['password'] = trim($request->password);
        }

        $employee->update($data);

        return redirect()
            ->route('employees.index')
            ->with('success', 'Employee updated successfully.');
    } catch (\Exception $e) {
        Log::error('Employee update failed', [
            'error' => $e->getMessage(),
            'user_id' => $employee->id,
        ]);

        return redirect()
            ->back()
            ->withInput()
            ->with('error', 'Something went wrong while updating the employee.');
    }
}

    public function destroy(User $employee)
{
    $employee->forceDelete(); // permanently deletes even if soft deletes are enabled

    return redirect()->route('employees.index')->with('success', 'Employee deleted successfully.');
}
}



//     public function login(Request $request)
//     {
//         $request->validate([
//             'email' => 'required',
//             'password' => 'required',
//         ]);

// //dd($request);
//         if (Auth::attempt($request->only('email', 'password'))) {
//             $user = Auth::user();

//             if ($user->role == 'admin') {
//                 // Generate OTP
//                 $otp = rand(100000, 999999);
//                 Session::put('otp', $otp);

//                 // Send OTP to registered email
//                 Mail::raw("Your OTP is: $otp", function ($message) use ($user) {
//                     $message->to($user->email)
//                             ->subject('Admin OTP Verification');
//                 });

//                 return redirect()->route('otp.form');
//             }

//             return redirect()->route('dashboard');
//         }

//         return back()->withErrors(['email' => 'Invalid login credentials.']);
//     }
// }
