<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use App\Models\Guru;
use App\Models\Saran;


class User extends Authenticatable
{
    use HasApiTokens, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'google_id',
        'avatar',
        'role',
        'guru_id',
        'email_verified_at',
        'is_approved',
    ];
    
    protected $casts = [
        'email_verified_at' => 'datetime',
        'is_approved' => 'boolean',
    ];

    protected $hidden = ['password', 'remember_token'];

    public function guru()
    {
        return $this->belongsTo(Guru::class);
    }

    public function saran()
    {
        return $this->hasMany(Saran::class);
    }

    public function pengumuman()
    {
        return $this->hasMany(Pengumuman::class);
    }

    public function isAdmin()
    {
        return $this->role === 'Administrator';
    }

    /**
     * Check if user can edit/create data
     * User can edit/create if they are admin or have guru_id
     */
    public function canEdit()
    {
        return $this->isAdmin() || $this->guru_id !== null;
    }
}
