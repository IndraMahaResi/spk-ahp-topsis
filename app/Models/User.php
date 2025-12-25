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
        'password',
        'role'
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
    ];

    // Relasi
    public function kriteria()
    {
        return $this->hasMany(Kriteria::class);
    }

    public function alternatif()
    {
        return $this->hasMany(Alternatif::class);
    }

    public function nilai()
    {
        return $this->hasMany(Nilai::class);
    }

    public function hasil()
    {
        return $this->hasMany(Hasil::class);
    }

    public function perbandinganKriteria()
    {
        return $this->hasMany(PerbandinganKriteria::class);
    }
}