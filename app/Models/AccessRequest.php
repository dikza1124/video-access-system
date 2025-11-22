<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AccessRequest extends Model
{
    use HasFactory;

    protected $table = 'access_requests';

    protected $fillable = [
        'user_id',
        'video_id',
        'status',              // pending, approved, denied
        'expires_at',          // batas waktu akses video
        'access_granted_at',   // waktu mulai diberikan akses
    ];

    /**
     * Cast datetime agar otomatis menjadi Carbon instance
     */
    protected $casts = [
        'expires_at'        => 'datetime',
        'access_granted_at' => 'datetime',
    ];

    /**
     * Relasi ke user yang mengajukan request
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Relasi ke video yang diminta
     */
    public function video()
    {
        return $this->belongsTo(Video::class);
    }

    /**
     * Mengecek apakah user masih memiliki akses aktif
     */
    public function isActive()
    {
        return $this->status === 'approved'
            && $this->expires_at
            && $this->expires_at->isFuture();
    }

    /**
     * Scope untuk mengambil akses aktif
     */
    public function scopeActive($query)
    {
        return $query
            ->where('status', 'approved')
            ->where('expires_at', '>', now());
    }
}
