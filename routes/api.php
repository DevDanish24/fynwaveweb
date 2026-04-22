<?php

use App\Http\Controllers\dmtinstantpayController;
use App\Http\Controllers\infoController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\KycController;
use App\Http\Controllers\paysprint\PPIController;
use App\Http\Controllers\UpiPayoutController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\PasswordResetController;
use App\Http\Controllers\addMoneyController;
use App\Http\Controllers\SupportTicketController;
use App\Http\Controllers\CommissionController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group. Enjoy building your API!
|
*/

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});



Route::get('/admin/kyc-list', [KycController::class, 'getAllData'])->name('admin.kyc-list');
Route::get('/transcation/list', [infoController::class, 'indexAdminAPI']);
Route::get('/pending/transcation/list', [dmtinstantpayController::class, 'pendingTransaction_api']);
Route::post('/receive-pending/data',[dmtinstantpayController::class,'pendingResponse']);
Route::post('/ppi-rem-callback', [PPIController::class, 'store']);



Route::post('/refund-transaction', [PPIController::class, 'refundTransaction'])
     ->name('refund.transaction');
Route::post('/refund-verify-otp', [PPIController::class, 'refundVerifyOtp'])
     ->name('refund.verify.otp');

Route::post('/upi/payout/callback', [UpiPayoutController::class, 'payoutCallback']);

Route::match(['get', 'post'], '/customer/loginF', [CustomerController::class, 'login']);
Route::post('login/user/otp', [CustomerController::class, 'oneVerifyOtp']);
Route::post('/admin/user', [CustomerController::class, 'store']);
Route::post('/admin/user/kyc', [CustomerController::class, 'storeKyc']);
Route::post('login/user/otp', [CustomerController::class, 'oneVerifyOtp']);
Route::post('/get-wallets', [CustomerController::class, 'getAllWallets']);


Route::post('/commission-get', [CommissionController::class, 'getAllCommissionApp']);
Route::post('/ladger/statement',[infoController::class,'index']);

Route::post('get/profile', [CustomerController::class, 'getProfileApp']);
Route::post('get-mpin', [CustomerController::class, 'getMpinApp']);
Route::post('change-mpin', [CustomerController::class, 'changeMpin']);
Route::post('reset-password/profile', [PasswordResetController::class, 'resetPasswordProfile']);
Route::post('support/ticket', [SupportTicketController::class, 'store']);
Route::post('forgot-password', [PasswordResetController::class, 'sendResetLink']);
Route::post('reset-password', [PasswordResetController::class, 'resetPassword']);
Route::post('/add/slop',[addMoneyController::class,'storeSlip'])->name('add.slip');


Route::post('/verify-upi', [UpiPayoutController::class, 'verifyUpiApp']);
Route::post('ppi/upi/send', [UpiPayoutController::class, 'sendPayout']);


