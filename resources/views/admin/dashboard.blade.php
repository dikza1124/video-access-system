<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f1f1f1;
            margin: 0;
            padding: 0;
        }

        .header {
            background: #2d89ef;
            color: white;
            padding: 25px;
            text-align: center;
            position: relative;
        }

        .logout-btn {
            position: absolute;
            right: 25px;
            top: 25px;
            background: #dc3545;
            border: none;
            padding: 10px 20px;
            color: white;
            border-radius: 6px;
            font-weight: bold;
            cursor: pointer;
        }

        .container {
            padding: 25px;
        }

        .card {
            background: white;
            padding: 20px;
            border-radius: 10px;
            margin-bottom: 20px;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        }

        .grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 20px;
            margin-bottom: 25px;
        }

        .stat-box {
            background: #fff;
            padding: 25px;
            border-radius: 10px;
            text-align: center;
            font-size: 18px;
            font-weight: bold;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        }

        .stat-number {
            font-size: 32px;
            margin-top: 10px;
            color: #2d89ef;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
        }

        table th {
            padding: 12px;
            background: #2d89ef;
            color: white;
            border-bottom: 2px solid #ddd;
            text-align: left;
        }

        table td {
            padding: 12px;
            background: white;
            border-bottom: 1px solid #ddd;
        }

        .btn {
            padding: 6px 12px;
            border-radius: 6px;
            text-decoration: none;
            color: white;
            font-size: 14px;
        }

        .approve { background: #28a745; }
        .deny { background: #dc3545; }
        .edit-btn { background: #f0ad4e; }
        .delete-btn { background: #d9534f; }
        .add-btn {
            background: #2d89ef;
            padding: 8px 14px;
            border-radius: 8px;
            color: white;
            text-decoration: none;
            font-weight: bold;
        }
    </style>

</head>

<body>

    <div class="header">

        {{-- Logout --}}
        <form action="{{ route('logout') }}" method="POST" style="position:absolute; right:25px; top:20px;">
            @csrf
            <button class="logout-btn">Logout</button>
        </form>

        <h1>Dashboard Admin</h1>
        <p>Selamat datang admin, kelola seluruh sistem dari panel ini</p>
    </div>

    <div class="container">

        {{-- Statistik --}}
        <div class="grid">
            <div class="stat-box">
                Total Video
                <div class="stat-number">{{ $totalVideos }}</div>
            </div>

            <div class="stat-box">
                Pending Requests
                <div class="stat-number">{{ $pending }}</div>
            </div>

            <div class="stat-box">
                Approved
                <div class="stat-number">{{ $approved }}</div>
            </div>

            <div class="stat-box">
                Denied
                <div class="stat-number">{{ $denied }}</div>
            </div>
        </div>

        {{-- Daftar Request --}}
        <div class="card">
            <h2>Daftar Permintaan Akses User</h2>

            @if ($requests->count() === 0)
                <p style="color: #777;">Belum ada permintaan akses.</p>
            @else
                <table>
                    <tr>
                        <th>User</th>
                        <th>Video</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>

                    @foreach ($requests as $r)
                        <tr>
                            <td>{{ $r->user->name }}</td>
                            <td>{{ $r->video->title }}</td>
                            <td>{{ ucfirst($r->status) }}</td>

                            <td>
                                @if ($r->status === 'pending')

                                    <form action="{{ route('admin.requests.approve', $r->id) }}" method="POST" style="display:inline-block;">
                                        @csrf
                                        <button class="btn approve">Approve</button>
                                    </form>

                                    <form action="{{ route('admin.requests.reject', $r->id) }}" method="POST" style="display:inline-block;">
                                        @csrf
                                        <button class="btn deny">Deny</button>
                                    </form>

                                @else
                                    -
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </table>
            @endif
        </div>

        {{-- Daftar Video --}}
        <div class="card">
            <h2>Daftar Video</h2>

            <a href="{{ route('admin.videos.create') }}" class="add-btn">+ Tambah Video</a>

            @if ($videos->count() === 0)
                <p style="color: #777; margin-top:10px;">Belum ada video yang diupload.</p>
            @else
                <table>
                    <tr>
                        <th>Judul</th>
                        <th>Deskripsi</th>
                        <th>Pembuat</th>
                        <th>Aksi</th>
                    </tr>

                    @foreach ($videos as $v)
                        <tr>
                            <td>{{ $v->title }}</td>
                            <td>{{ $v->description ?? '-' }}</td>
                            <td>{{ $v->user->name ?? 'Admin' }}</td>

                            <td>
                                <a href="{{ route('admin.videos.edit', $v->id) }}" class="btn edit-btn">Edit</a>

                                <form action="{{ route('admin.videos.destroy', $v->id) }}"
                                      method="POST"
                                      style="display:inline-block;"
                                      onsubmit="return confirm('Hapus video ini?');">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn delete-btn">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </table>
            @endif
        </div>

    </div>

</body>

</html>
