<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Video;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class AdminVideoController extends Controller
{
    public function index()
    {
        $videos = Video::orderBy('id','desc')->get();
        return view('admin.videos.index', compact('videos'));
    }

    public function create()
    {
        return view('admin.videos.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'title'       => 'required|string|max:255',
            'description' => 'nullable|string',
            'video'       => 'required|file|mimes:mp4,mkv,mov,avi|max:2048000',
        ]);

        // Upload file
        $path = $request->file('video')->store('videos', 'public');

        // Simpan ke database + created_by wajib
        Video::create([
            'title'       => $request->title,
            'description' => $request->description,
            'file_path'   => $path,
            'created_by'  => Auth::id(),
        ]);

        return redirect()->route('admin.videos.index')
                         ->with('success','Video berhasil ditambah.');
    }

    public function edit($id)
    {
        $video = Video::findOrFail($id);
        return view('admin.videos.edit', compact('video'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'title'       => 'required|string|max:255',
            'description' => 'nullable|string',
            'video'       => 'nullable|file|mimes:mp4,mkv,mov,avi|max:2048000',
        ]);

        $video = Video::findOrFail($id);

        // Jika ada file baru
        if ($request->hasFile('video')) {

            if ($video->file_path && Storage::disk('public')->exists($video->file_path)) {
                Storage::disk('public')->delete($video->file_path);
            }

            $path = $request->file('video')->store('videos', 'public');
            $video->file_path = $path;
        }

        $video->title       = $request->title;
        $video->description = $request->description;
        $video->save();

        return redirect()->route('admin.videos.index')
                         ->with('success','Video berhasil diupdate.');
    }

    public function destroy($id)
    {
        $video = Video::findOrFail($id);

        if ($video->file_path && Storage::disk('public')->exists($video->file_path)) {
            Storage::disk('public')->delete($video->file_path);
        }

        $video->delete();

        return redirect()->route('admin.videos.index')
                         ->with('success','Video berhasil dihapus.');
    }
}
