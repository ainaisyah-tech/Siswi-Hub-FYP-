<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Appliance extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'type',
        'brand',
        'model',
        'serial_number',
        'power_rating',
        'receipt_image',
        'status',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
