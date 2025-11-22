<?php

namespace App\Http\Controllers;

use App\Models\Video;
use Illuminate\Http\Request;

class VideoController extends Controller
{
    public function index()
    {
        // Ambil semua video untuk user
        $videos = Video::orderBy('id', 'DESC')->get();

        return view('user.videos.index', compact('videos'));
    }
}
