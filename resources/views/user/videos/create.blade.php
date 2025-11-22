@extends('layouts.app')

@section('content')
<div class="container">
    <h2>Upload Video Baru</h2>

    <form action="{{ route('videos.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <div class="mb-3">
            <label>Judul Video</label>
            <input type="text" name="title" class="form-control">
        </div>

        <div class="mb-3">
            <label>Deskripsi</label>
            <textarea name="description" class="form-control"></textarea>
        </div>

        <div class="mb-3">
            <label>File Video</label>
            <input type="file" name="file" class="form-control">
        </div>

        <button class="btn btn-success">Upload</button>
    </form>
</div>
@endsection
