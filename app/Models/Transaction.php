<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Transaction extends Model
{
    use HasFactory;

    protected $fillable = [
        'barber_id',
        'appointment_id',
        'amount',
        'type',
        'description',
        'transaction_date',
    ];

    public function barber()
    {
        return $this->belongsTo(User::class, 'barber_id');
    }

    public function appointment()
    {
        return $this->belongsTo(Appointment::class);
    }
}