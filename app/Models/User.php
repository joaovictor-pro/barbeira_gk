<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'phone',
        'password',
        'role',
        'bio',
        'photo',
        'is_active',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    public function appointments()
    {
        return $this->hasMany(Appointment::class, 'barber_id');
    }

    public function schedules()
    {
        return $this->hasMany(Schedule::class, 'barber_id');
    }

    public function transactions()
    {
        return $this->hasMany(Transaction::class, 'barber_id');
    }

    public function isAdmin()
    {
        return $this->role === 'admin';
    }

    public function isBarber()
    {
        return $this->role === 'barber';
    }

    public function getDailyEarnings($date = null)
    {
        $date = $date ?? now()->toDateString();
        return $this->transactions()
            ->whereDate('transaction_date', $date)
            ->where('type', 'income')
            ->sum('amount');
    }

    public function getWeeklyEarnings()
    {
        return $this->transactions()
            ->whereBetween('transaction_date', [now()->startOfWeek(), now()->endOfWeek()])
            ->where('type', 'income')
            ->sum('amount');
    }

    public function getMonthlyEarnings()
    {
        return $this->transactions()
            ->whereYear('transaction_date', now()->year)
            ->whereMonth('transaction_date', now()->month)
            ->where('type', 'income')
            ->sum('amount');
    }
}