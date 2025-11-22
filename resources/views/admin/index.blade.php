<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manajemen Video</title>

    <style>
        body { font-family: Arial, sans-serif; background: #f4f4f4; margin: 0; }
        .header { background: #2d89ef; color: #fff; padding: 20px; text-align: center; }
        .container { padding: 25px; }
        .btn {
            padding: 6px 12px;
            border-radius: 6px;
            text-decoration: none;
            color: #fff;
            font-weight: bold;
        }
        .btn-add { background: #28a745; }
        .btn-edit { background: #ffc107; color: black; }
        .btn-delete { background: #dc3545; }
        table { width: 100%; border-collapse: collapse; margin-top: 15px; }
        th, td { padding: 12px; border-bottom: 1px solid #ddd; background: white; }
        th { background: #2d89ef; color: white; }
    </style>
</head>
<body>

<div class="header">
    <h1>Manajemen Video</h1>
</div>

<div class="container">

    <a href="{{ route('videos.create') }}" class="btn btn-add">+ Tambah Video</a>

    <table>
        <tr>
            <th>Judul</th>
            <th>File</th>
            <th>Diupload Oleh</th>
            <th>Aksi</th>
        </tr>

        @foreach($videos as $v)
        <tr>
            <td>{{ $v->title }}</td>
            <td>{{ $v->file_path }}</td>
            <td>{{ $v->user->name }}</td>
            <td>
                <a class="btn btn-edit" href="{{ route('videos.edit', $v->id) }}">Edit</a>

                <form action="{{ route('videos.destroy', $v->id) }}" method="POST" style="display:inline;">
                    @csrf
                    @method('DELETE')
                    <button class="btn btn-delete" onclick="return confirm('Hapus video ini?')">Hapus</button>
                </form>
            </td>
        </tr>
        @endforeach

    </table>
</div>

</body>
</html>
