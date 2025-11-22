<?php 

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Video extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'description',
        'file_path',
        'created_by'
    ];

    // Relasi ke user admin yang upload
    public function user()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    // Relasi ke tabel request akses
    public function accessRequests()
    {
        return $this->hasMany(AccessRequest::class, 'video_id');
    }

    // Relasi ke log akses video
    public function accessLogs()
    {
        return $this->hasMany(VideoAccessLog::class, 'video_id');
    }
}
