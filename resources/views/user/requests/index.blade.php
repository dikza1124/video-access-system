@extends('layouts.app')

@section('content')
<div class="container">

    <h2 class="mb-4">Permintaan Akses Saya</h2>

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
            @forelse ($requests as $req)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $req->video->title ?? '-' }}</td>

                    <td>
                        @if ($req->status == 'approved')
                            <span class="badge bg-success">Disetujui</span>
                        @elseif ($req->status == 'pending')
                            <span class="badge bg-warning">Menunggu</span>
                        @else
                            <span class="badge bg-danger">Ditolak</span>
                        @endif
                    </td>

                    <td>{{ $req->created_at->format('d M Y') }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="4" class="text-center">Belum ada permintaan akses.</td>
                </tr>
            @endforelse
        </tbody>

    </table>

</div>
@endsection
