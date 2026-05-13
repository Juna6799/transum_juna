<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TicketPurchases extends Model
{
    protected $fillable = [
        'user_id',
        'ticket_id',
        'status',
        'purchased_at',
    ];

    public function ticket(){
        return $this->belongsTo(Ticket::class);
    }

    public function user(){
        return $this->belongsTo(User::class);
    }
}
