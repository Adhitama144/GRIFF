<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Session extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'start_time', 'end_time', 'location', 'qty'];

    public function films()
    {
        return $this->hasMany(Film::class);
    }

    public function tickets()
    {
        return $this->hasMany(Ticket::class);
    }
}
