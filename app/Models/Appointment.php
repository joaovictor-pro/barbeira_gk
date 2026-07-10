<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Appointment extends Model
{
    use HasFactory;

    protected $fillable = [
        'customer_id',
        'barber_id',
        'service_id',
        'appointment_date',
        'start_time',
        'end_time',
        'status',
        'price',
        'notes',
    ];

    protected $casts = [
        'appointment_date' => 'date',
    ];

    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }

    public function barber()
    {
        return $this->belongsTo(User::class, 'barber_id');
    }

    public function service()
    {
        return $this->belongsTo(Service::class);
    }

    public function transaction()
    {
        return $this->hasOne(Transaction::class);
    }

    public function generateWhatsAppMessage()
    {
        $message = "Olá! Confirmamos seu agendamento:\n\n";
        $message .= "👤 *Cliente:* {$this->customer->name}\n";
        $message .= "💈 *Serviço:* {$this->service->name}\n";
        $message .= "📅 *Data:* " . $this->appointment_date->format('d/m/Y') . "\n";
        $message .= "🕐 *Hora:* {$this->start_time}\n";
        $message .= "💇 *Barbeiro:* {$this->barber->name}\n";
        $message .= "💰 *Valor:* R$ " . number_format($this->price, 2, ',', '.') . "\n\n";
        $message .= "Obrigado por escolher a gente! 🙏";
        
        return $message;
    }

    public function getWhatsAppLink()
    {
        $phone = str_replace(['(', ')', '-', ' '], '', $this->customer->phone_whatsapp);
        $message = urlencode($this->generateWhatsAppMessage());
        return "https://wa.me/{$phone}?text={$message}";
    }
}