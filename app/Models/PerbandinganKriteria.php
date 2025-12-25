<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PerbandinganKriteria extends Model
{
    protected $table = 'perbandingan_kriteria';
    protected $fillable = ['user_id', 'kriteria1_id', 'kriteria2_id', 'nilai'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function kriteria1()
    {
        return $this->belongsTo(Kriteria::class, 'kriteria1_id');
    }

    public function kriteria2()
    {
        return $this->belongsTo(Kriteria::class, 'kriteria2_id');
    }
}