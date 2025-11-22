<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\AccessRequest;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class AccessRequestController extends Controller
{
    /**
     * USER — Kirim Permintaan Akses Video
     */
    public function requestAccess($video_id)
    {
        // Ambil request terakhir user untuk video ini
        $existing = AccessRequest::where('user_id', Auth::id())
            ->where('video_id', $video_id)
            ->orderBy('id', 'desc')
            ->first();

        if ($existing) {

            // ❌ Masih pending → tidak boleh request lagi
            if ($existing->status === 'pending') {
                return back()->with('error', 'Permintaan Anda masih diproses. Tunggu persetujuan admin.');
            }

            // ❌ Sudah approved dan belum expired → tidak boleh minta lagi
            if (
                $existing->status === 'approved' &&
                $existing->expires_at &&
                Carbon::now()->lessThan(Carbon::parse($existing->expires_at))
            ) {
                return back()->with('error', 'Akses Anda masih aktif. Tidak perlu meminta lagi.');
            }

            // ✔ Jika expired atau ditolak → perbolehkan request baru
        }

        // Buat permintaan baru
        AccessRequest::create([
            'user_id'     => Auth::id(),
            'video_id'    => $video_id,
            'status'      => 'pending',
            'expires_at'  => null, // Admin yang akan mengisi saat approve
        ]);

        return back()->with('success', 'Permintaan akses telah dikirim. Silakan tunggu persetujuan admin.');
    }

    /**
     * USER — Lihat daftar permintaan akses saya
     */
    public function userRequests()
    {
        $requests = AccessRequest::where('user_id', Auth::id())
            ->orderBy('created_at', 'desc')
            ->get();

        return view('user.requests.index', compact('requests'));
    }
}
