<?php

namespace App\Http\Controllers;

use App\Services\UpiPayoutService;
use Illuminate\Http\Request;

class Upi_PayoutController extends Controller
{
      protected $payoutService;

    public function __construct(UpiPayoutService $payoutService)
    {
        $this->payoutService = $payoutService;
    }

    public function index()
    {
        return view('user.upi_payout.form');
    }

    public function store(Request $request)
    {
        $request->validate([
            'txnAmount' => 'required|numeric|min:1',
            'upiId'     => 'required|string',
            'name'      => 'required|string',
        ]);

        $result = $this->payoutService->initiate($request->all());
   //return $result;
        if ($result['status']) {
            return back()->with('success', $result['message']);
        }

        return back()->with('error', $result['message']);
    }
}
