<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Payment extends Model
{
    protected $fillable = [
        'user_id',
        'ticket_id',
        'ticket_number',
        'payment_method',
        'status',
        'amount',
        'qr_code',
        'paid_at',
    ];

    public function ticket()
    {
        return $this->belongsTo(Ticket::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Generate a unique ticket number
    public static function generateTicketNumber(): string {
        return 'REG' . strtoupper(substr(md5(uniqid()), 0, 6)) . now()->format('dmy') . rand(100, 999);
    }
}
