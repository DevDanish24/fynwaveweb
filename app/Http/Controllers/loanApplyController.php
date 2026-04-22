<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\LoanApplication;
use Illuminate\Support\Facades\Log;
use Carbon\Carbon;


class loanApplyController extends Controller
{
   public function loanDetails()
   {
       return view('user.loan.index');
   }

   
  public function store(Request $request)
{
    //return $request;die();
    try {
        $validated = $request->validate([
            'loan_type' => 'required|string',
            'full_name' => 'required|string|max:255',
            'email'     => 'required|email',
            'pan'    => 'required|alpha_num|size:10',
            'amount'    => 'required|numeric',
            'mobile'    => 'required|digits:10',
        ]);

        $retailerId = session('username');
        $retailerName = session('user_name');

        if (!$retailerId || !$retailerName) {
            return back()->with('error', 'Retailer session missing. Please login again.')->withInput();
        }

        LoanApplication::create([
            'retailer_id'   => $retailerId,
            'retailer_name' => $retailerName,
            'loan_type'     => $validated['loan_type'],
            'full_name'     => $validated['full_name'],
            'email'         => $validated['email'],
            'pan_no'        => $validated['pan'],
            'amount'        => $validated['amount'],
            'mobile'        => $validated['mobile'],
        ]);

        return back()->with('success', 'Loan Application Submitted Successfully!');
    
    } catch (\Illuminate\Validation\ValidationException $e) {
        return back()->withErrors($e->validator)->withInput();
    
    } catch (\Exception $e) {
        \Log::error('Loan Application Error: ' . $e->getMessage());
        return back()->with('error', 'Something went wrong. Please try again later.')->withInput();
    }

    
}



public function history(Request $request)
{
    $retailerId=session('username');
    $query = LoanApplication::query();

    if ($request->start_date) {
        $query->where('created_at', '>=', Carbon::parse($request->start_date));
    }

    if ($request->end_date) {
        $query->where('created_at', '<=', Carbon::parse($request->end_date));
    }

    $applications = $query->orderBy('created_at', 'desc')->where('retailer_id',$retailerId)->get();

    return view('user.loan.report', compact('applications'));
}

public function historyAdmin(Request $request)
{
    $query = LoanApplication::query();

    if ($request->start_date) {
        $query->where('created_at', '>=', Carbon::parse($request->start_date));
    }

    if ($request->end_date) {
        $query->where('created_at', '<=', Carbon::parse($request->end_date));
    }

    $applications = $query->orderBy('created_at', 'desc')->get();

    return view('admin.reports.loanReport', compact('applications'));
}
    
}
