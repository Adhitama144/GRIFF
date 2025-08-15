<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Film extends Model
{
    use HasFactory;

    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'session_id',
        'title',
        'description',
        'poster_url',
    ];

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($model) {
            if (empty($model->{$model->getKeyName()})) {
                $model->{$model->getKeyName()} = (string) Str::uuid();
            }

            if (!$model->reference_id) {
                $lastId = static::max('reference_id') ?? 0;
                $model->reference_id = $lastId + 1;
            }
        });
    }

    public function session()
    {
        return $this->belongsTo(Session::class);
    }

    public function votes()
    {
        return $this->hasMany(Vote::class);
    }
}
