<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Blood extends Model
{
    protected $fillable = [
        'donor_name',
        'blood_type',
        'quantity',
        'status',
        'donation_date',
    ];

    protected $casts = [
        'quantity' => 'integer',
        'donation_date' => 'date',
    ];
}
