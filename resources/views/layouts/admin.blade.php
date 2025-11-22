<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel</title>

    {{-- BOOTSTRAP --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    {{-- Tailwind via Vite --}}
    @vite('resources/css/app.css')
</head>

<body class="bg-gray-100 min-h-screen">

    {{-- Navbar --}}
    <nav class="bg-white shadow p-4 mb-4">
        <div class="container mx-auto d-flex justify-content-between align-items-center">

            <h1 class="text-2xl font-bold text-gray-800 m-0">
                Admin Panel
            </h1>

            {{-- Logout --}}
            <form action="{{ route('logout') }}" method="POST" class="m-0">
                @csrf
                <button class="btn btn-danger btn-sm">Logout</button>
            </form>
        </div>
    </nav>

    {{-- Sidebar --}}
    <div class="container mx-auto">
        <div class="row">

            {{-- Menu Kiri --}}
            <div class="col-md-3 mb-4">
                <div class="list-group shadow">

                    <a href="{{ route('admin.dashboard') }}"
                       class="list-group-item list-group-item-action {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                        📊 Dashboard
                    </a>

                    <a href="{{ route('admin.videos.index') }}"
                       class="list-group-item list-group-item-action {{ request()->routeIs('admin.videos.*') ? 'active' : '' }}">
                        🎬 Kelola Video
                    </a>

                    <a href="{{ route('admin.requests.index') }}"
                       class="list-group-item list-group-item-action {{ request()->routeIs('admin.requests.*') ? 'active' : '' }}">
                        📥 Permintaan Akses
                    </a>

                    {{-- MENU USER DIHAPUS KARENA ROUTE TIDAK ADA --}}
                </div>
            </div>

            {{-- Isi Konten --}}
            <div class="col-md-9">
                @yield('content')
            </div>

        </div>
    </div>

    {{-- JS --}}
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
