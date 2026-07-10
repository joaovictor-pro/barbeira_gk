<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Customer extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'email',
        'phone',
        'phone_whatsapp',
        'notes',
    ];

    public function appointments()
    {
        return $this->hasMany(Appointment::class);
    }
}