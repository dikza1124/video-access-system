@extends('layouts.app')

@section('content')

<div class="p-6">

    {{-- Logout Button --}}
    <div class="d-flex justify-content-end mb-3">
        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button class="btn btn-danger">
                <i class="fa-solid fa-right-from-bracket me-1"></i> Logout
            </button>
        </form>
    </div>

    {{-- Header --}}
    <div class="bg-white p-6 rounded-xl shadow mb-6 border-left-primary">
        <h1 class="text-3xl font-bold text-gray-800">Dashboard User</h1>
        <p class="text-gray-600 mt-1">Kelola seluruh akses video Anda melalui dashboard ini.</p>
    </div>

    {{-- Menu Cards --}}
    <div class="row">

        {{-- Menu: Daftar Video --}}
        <div class="col-md-4 mb-4">
            <div class="card shadow-sm border-0">
                <div class="card-body d-flex align-items-center">
                    <i class="fa-solid fa-video fa-3x text-primary me-3"></i>
                    <div>
                        <h4 class="fw-bold">Daftar Video</h4>
                        <p class="text-muted mb-2">Lihat video yang tersedia</p>

                        {{-- ROUTE YANG BENAR --}}
                        <a href="{{ route('user.videos') }}" class="btn btn-primary w-100">
                            Lihat Video
                        </a>

                    </div>
                </div>
            </div>
        </div>

        {{-- Menu: Request Saya --}}
        <div class="col-md-4 mb-4">
            <div class="card shadow-sm border-0">
                <div class="card-body d-flex align-items-center">
                    <i class="fa-solid fa-key fa-3x text-success me-3"></i>
                    <div>
                        <h4 class="fw-bold">Request Akses</h4>
                        <p class="text-muted mb-2">Lihat permintaan akses Anda</p>

                        <a href="{{ route('user.requests') }}" class="btn btn-success w-100">
                            Lihat Request
                        </a>

                    </div>
                </div>
            </div>
        </div>

        {{-- Menu: Akses Aktif --}}
        @if(isset($aksesAktif) && $aksesAktif > 0)
        <div class="col-md-4 mb-4">
            <div class="card shadow-sm border-0">
                <div class="card-body d-flex align-items-center">
                    <i class="fa-solid fa-clock fa-3x text-purple me-3"></i>
                    <div>
                        <h4 class="fw-bold">Akses Aktif</h4>
                        <p class="text-muted mb-2">Akses video sedang aktif</p>
                        <a href="{{ route('user.active') }}" class="btn btn-purple text-white w-100">
                            Cek Akses
                        </a>
                    </div>
                </div>
            </div>
        </div>
        @endif

    </div>

    {{-- Riwayat Akses --}}
    @if(isset($riwayat) && $riwayat->count() > 0)
    <div class="mt-4 card shadow-sm border-0">
        <div class="card-body">
            <h4 class="fw-bold mb-3">Riwayat Akses</h4>

            <table class="table table-bordered">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Video</th>
                        <th>Status</th>
                        <th>Tanggal</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($riwayat as $row)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $row->video->title ?? '-' }}</td>

                        <td>
                            @if ($row->status == 'approved')
                                <span class="badge bg-success">Disetujui</span>
                            @elseif ($row->status == 'pending')
                                <span class="badge bg-warning">Menunggu</span>
                            @else
                                <span class="badge bg-danger">Ditolak</span>
                            @endif
                        </td>

                        <td>{{ $row->created_at->format('d M Y') }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>

        </div>
    </div>
    @endif

</div>

@endsection
