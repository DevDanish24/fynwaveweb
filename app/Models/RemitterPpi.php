<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RemitterPpi extends Model
{
    protected $table = 'remitter_ppi';

    protected $fillable = [
        'mobile', 'fname', 'lname', 'status', 'pw_limit', 
        'wallet_balance', 'is_kyc', 'kyc_type', 'kyc_remarks',
        'penny_charges', 'merchant_code'
    ];

    // Relations
    public function wallet()
    {
        return $this->hasOne(Wallet::class, 'mobile', 'mobile');
    }

    public function transactions()
    {
        return $this->hasMany(PpiTransaction::class, 'mobile', 'mobile');
    }
}
