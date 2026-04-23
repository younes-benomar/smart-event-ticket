<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Ticket extends Model
{
    use HasFactory;

    protected $fillable = ['user_id', 'event_id', 'ticket_number', 'status', 'price_paid'];

    // L'billet dyal mn? (User)
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // L'billet dyal ina événement?
    public function event()
    {
        return $this->belongsTo(Event::class);
    }
}