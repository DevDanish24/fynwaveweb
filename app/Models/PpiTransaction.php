<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PpiTransaction extends Model
{
    protected $table = 'ppi_transactions';

    protected $fillable = [
        'refid', 'wallet_refid', 'merchant_code', 'mobile', 'amount', 
        'txn_status', 'bank_name', 'account', 'benename', 'ifsccode', 
        'remarks', 'utr', 'transaction_date'
    ];

    protected $dates = ['transaction_date'];

    public function remitter()
    {
        return $this->belongsTo(RemitterPpi::class, 'mobile', 'mobile');
    }
}
