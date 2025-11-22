<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\AccessRequest;

class AdminAccessRequestController extends Controller
{
    // Menampilkan semua permintaan akses
    public function index()
    {
        $requests = AccessRequest::with('user', 'video')
            ->orderBy('id', 'desc')
            ->get();

        return view('admin.requests.index', compact('requests'));
    }

    // Approve permintaan akses (berlaku 2 jam)
    public function approve($id)
    {
        $req = AccessRequest::findOrFail($id);

        // Update dengan mass assignment
        $req->update([
            'status'             => 'approved',
            'access_granted_at'  => now(),
            'expires_at'         => now()->addHours(2),
        ]);

        return redirect()->back()->with('success', 'Permintaan akses disetujui. User dapat menonton selama 2 jam.');
    }

    // Reject permintaan
    public function reject($id)
    {
        $req = AccessRequest::findOrFail($id);

        $req->update([
            'status' => 'denied'
        ]);

        return redirect()->back()->with('success', 'Permintaan akses ditolak.');
    }
}
