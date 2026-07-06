<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Donasi extends Model
{
    protected $fillable = [
        'user_id',
        'kampanye_id',
        'nominal',
        'bukti_transfer',
        'preferensi',
        'status',
    ];

    protected $casts = [
        'preferensi' => 'array',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function kampanye()
    {
        return $this->belongsTo(Kampanye::class);
    }

    public function isDiterima()
    {
        return $this->status === 'diterima';
    }

    public function isPending()
    {
        return $this->status === 'pending';
    }

    public function isAnonim()
    {
        return $this->preferensi['anonim'] ?? false;
    }

    public function pesanDoa()
    {
        return $this->preferensi['pesan_doa'] ?? '-';
    }
}