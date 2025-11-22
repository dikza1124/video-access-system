<?php 

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Video;
use App\Models\AccessRequest;
use Illuminate\Support\Facades\Auth;

class UserDashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        // Total video tersedia
        $jumlahVideo = Video::count();

        // Total permintaan akses yang masih pending
        $permintaan = AccessRequest::where('user_id', $user->id)
            ->where('status', 'pending')
            ->count();

        // Akses aktif (approved & belum expired)
        $aksesAktif = AccessRequest::where('user_id', $user->id)
            ->active()   // <-- pakai scope dari model
            ->count();

        // Daftar video yang bisa ditonton user (akses aktif)
        $videoBisaDitonton = Video::whereIn('id', function ($q) use ($user) {
                $q->select('video_id')
                    ->from('access_requests')
                    ->where('user_id', $user->id)
                    ->where('status', 'approved')
                    ->where('expires_at', '>', now());
            })
            ->get();

        // Riwayat permintaan akses user
        $riwayat = AccessRequest::where('user_id', $user->id)
            ->with('video')
            ->orderBy('created_at', 'desc')
            ->limit(10)
            ->get();

        return view('user.dashboard', compact(
            'jumlahVideo',
            'permintaan',
            'aksesAktif',
            'riwayat',
            'videoBisaDitonton'
        ));
    }
}
