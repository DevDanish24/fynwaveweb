<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PpiRemCallback extends Model
{
    use HasFactory;
     protected $table = 'ppi_rem_callback';

    protected $fillable = [
        'event',
        'rt_code',
        'status',
        'amount',
        'op_amount',
        'cl_amount',
        'request_body',
    ];

    protected $casts = [
        'request_body' => 'array', // auto-cast json to array
    ];
}