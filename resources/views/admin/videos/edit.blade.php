<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Video</title>

    <style>
        body { font-family: Arial, sans-serif; background: #f4f4f4; margin: 0; }
        .header { background: #ff9800; color: #fff; padding: 20px; text-align: center; }
        .container { padding: 25px; }
        .card {
            background: #fff; padding: 20px; border-radius: 10px;
            width: 450px; margin: auto;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }
        input, textarea {
            width: 100%; padding: 10px; margin-top: 10px;
            border-radius: 5px; border: 1px solid #ccc;
        }
        .btn {
            display: inline-block;
            padding: 10px 15px;
            text-decoration: none;
            border-radius: 6px;
            margin-top: 15px;
        }
        .btn-update { background: #28a745; color: white; }
        .btn-back { background: #6c757d; color: white; }
    </style>
</head>

<body>

<div class="header">
    <h1>Edit Video</h1>
</div>

<div class="container">

    <div class="card">

        <form action="{{ route('admin.videos.update', $video->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <label>Judul Video</label>
            <input type="text" name="title" value="{{ $video->title }}" required>

            <label>Deskripsi</label>
            <textarea name="description">{{ $video->description }}</textarea>

            <label>File Video (isi jika ingin mengganti)</label>
            <input type="file" name="video" accept="video/*">

            <button class="btn btn-update" type="submit">Update</button>

            <a href="{{ route('admin.videos.index') }}" class="btn btn-back">Kembali</a>
        </form>

    </div>

</div>

</body>
</html>
