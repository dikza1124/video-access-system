<?php 

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Video;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class VideoController extends Controller
{
    public function index()
    {
        $videos = Video::latest()->get();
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
            'video_file'  => 'required|file|mimes:mp4,mkv,mov,avi|max:2048000',
        ]);

        // Upload video (gunakan "video_file")
        $path = $request->file('video_file')->store('videos', 'public');

        Video::create([
            'title'       => $request->title,
            'description' => $request->description,
            'file_path'   => $path,
            'created_by'  => Auth::id(),  // FIX WAJIB
        ]);

        return redirect()->route('admin.videos.index')
                         ->with('success', 'Video berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $video = Video::findOrFail($id);
        return view('admin.videos.edit', compact('video'));
    }

    public function update(Request $request, $id)
    {
        $video = Video::findOrFail($id);

        $request->validate([
            'title'       => 'required|string|max:255',
            'description' => 'nullable|string',
            'video_file'  => 'nullable|file|mimes:mp4,mkv,mov,avi|max:2048000',
        ]);

        // Jika user upload file baru
        if ($request->hasFile('video_file')) {

            if ($video->file_path && Storage::disk('public')->exists($video->file_path)) {
                Storage::disk('public')->delete($video->file_path);
            }

            $path = $request->file('video_file')->store('videos', 'public');
            $video->file_path = $path;
        }

        $video->title       = $request->title;
        $video->description = $request->description;
        $video->save();

        return redirect()->route('admin.videos.index')
                         ->with('success', 'Video berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $video = Video::findOrFail($id);

        if ($video->file_path && Storage::disk('public')->exists($video->file_path)) {
            Storage::disk('public')->delete($video->file_path);
        }

        $video->delete();

        return redirect()->route('admin.videos.index')
                         ->with('success', 'Video berhasil dihapus.');
    }
}
