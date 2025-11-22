<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Video;
use App\Models\AccessRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class UserVideoController extends Controller
{
    /**
     * Tampilkan daftar semua video
     */
    public function index()
    {
        $videos = Video::all();
        return view('user.videos.index', compact('videos'));
    }

    /**
     * Tonton video (hanya jika akses approved & belum expired)
     */
    public function watch($id)
    {
        $video = Video::findOrFail($id);

        // Ambil akses terbaru yang APPROVED
        $akses = AccessRequest::where('user_id', Auth::id())
            ->where('video_id', $id)
            ->where('status', 'approved')
            ->latest()
            ->first();

        // 🔒 Jika belum ada akses
        if (!$akses) {
            return redirect()
                ->route('user.requests')
                ->with('error', 'Anda belum memiliki akses ke video ini. Silakan ajukan permintaan akses.');
        }

        // ⏳ Jika expires_at TIDAK NULL → berarti akses dibatasi waktu
        if (!empty($akses->expires_at)) {

            $expireTime = Carbon::parse($akses->expires_at);

            // Jika waktu sudah lewat
            if (Carbon::now()->greaterThan($expireTime)) {
                return redirect()
                    ->route('user.requests')
                    ->with('error', 'Waktu akses Anda telah berakhir.');
            }
        }

        // ✔ Akses valid → tampilkan video
        return view('user.videos.watch', [
            'video' => $video,
            'akses' => $akses
        ]);
    }
}
