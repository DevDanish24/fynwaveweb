<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LoanApplication extends Model
{
    use HasFactory;

    protected $table = 'loan_applications';
   protected $fillable = [
    'retailer_id',
    'retailer_name',
    'loan_type',
    'full_name',
    'email',
    'pan_no',
    'amount',
    'mobile',
];


}
