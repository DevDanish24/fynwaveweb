<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class upipayout extends Model
{
    use HasFactory;
      protected $table = 'upipayout'; // make sure table name correct

    protected $fillable = [
        'txnid',
        'amount',
        'upiId',
        'name',
        'utr',
        'status',
        'responsedata'
    ];

    protected $casts = [
        'responsedata' => 'array',
    ];
}
