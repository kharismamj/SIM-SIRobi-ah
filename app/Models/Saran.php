<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Saran extends Model
{
    protected $table = 'saran';

    protected $fillable = [
        'user_id',
        'nama',
        'email',
        'judul',
        'isi',
        'status',
        'balasan'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
