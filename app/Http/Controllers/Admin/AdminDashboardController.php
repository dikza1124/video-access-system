<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Video;
use App\Models\AccessRequest;

class AdminDashboardController extends Controller
{
    public function index()
    {
        // Total video
        $totalVideos = Video::count();

        // Total permintaan akses berdasarkan status
        $pending = AccessRequest::where('status', 'pending')->count();
        $approved = AccessRequest::where('status', 'approved')->count();
        $denied = AccessRequest::where('status', 'denied')->count();

        // Ambil semua permintaan akses
        $requests = AccessRequest::with(['user', 'video'])
            ->orderBy('created_at', 'desc')
            ->get();

        // Ambil semua video
        $videos = Video::orderBy('created_at', 'desc')->get();

        return view('admin.dashboard', compact(
            'totalVideos',
            'pending',
            'approved',
            'denied',
            'requests',
            'videos'
        ));
    }

    // MENYETUJUI PERMINTAAN AKSES
    public function approve($id)
    {
        $req = AccessRequest::findOrFail($id);
        $req->status = 'approved';
        $req->expires_at = now()->addHours(2); // akses 2 jam
        $req->save();

        return redirect()->back()->with('success', 'Permintaan akses disetujui.');
    }

    // MENOLAK PERMINTAAN AKSES
    public function deny($id)
    {
        $req = AccessRequest::findOrFail($id);
        $req->status = 'denied';
        $req->save();

        return redirect()->back()->with('success', 'Permintaan akses ditolak.');
    }
}
