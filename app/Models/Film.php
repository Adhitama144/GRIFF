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

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'session_id',
        'title',
        'description',
        'team_name',   // Kolom baru
        'members',     // Kolom baru
        'poster_url',
        'trailer_url',
        'id_file_cdn', // Ditambahkan agar sesuai dengan migrasi awal
    ];

    /**
     * The attributes that should be cast.
     *
     * Opsional: Aktifkan ini jika Anda ingin menyimpan 'members'
     * sebagai Array/JSON, bukan sekadar teks biasa.
     */
    protected $casts = [
        // 'members' => 'array', 
    ];

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($model) {
            if (empty($model->{$model->getKeyName()})) {
                $model->{$model->getKeyName()} = (string) Str::uuid();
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
