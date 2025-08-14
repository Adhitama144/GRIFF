<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Vote extends Model
{
    use HasFactory;

    protected $fillable = ['ticket_id', 'film_id'];

    public function ticket()
    {
        return $this->belongsTo(Ticket::class);
    }

    public function film()
    {
        return $this->belongsTo(Film::class);
    }
}
