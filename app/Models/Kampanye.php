<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Kampanye extends Model
{
    protected $fillable = [
        'judul',
        'deskripsi',
        'target_dana',
        'foto',
        'tanggal_selesai'
    ];

    protected $casts = [
        'tanggal_selesai' => 'date',
    ];

    public function donasi()
    {
        return $this->hasMany(Donasi::class);
    }

    public function getTotalDanaAttribute()
    {
        return $this->donasi()->where('status', 'diterima')->sum('nominal');
    }

    // Persentase progres
    public function getPersentaseDanaAttribute()
    {
        if (!$this->target_dana) {
            return 0;
        }

        return round(min(100, ($this->total_dana / $this->target_dana) * 100), 2);
    }
}