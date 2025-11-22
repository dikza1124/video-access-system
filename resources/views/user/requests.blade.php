@extends('layouts.app')

@section('content')
<div class="container">

    <h2 class="mb-4">Permintaan Akses Saya</h2>

    <div class="card shadow-sm">
        <div class="card-body">

            @if ($requests->count() == 0)
                <p class="text-center text-muted">Belum ada permintaan akses.</p>
            @else
                <table class="table table-bordered">
                    <thead class="table-dark">
                        <tr>
                            <th>Video</th>
                            <th>Status</th>
                            <th>Diajukan Pada</th>
                            <th>Keterangan</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($requests as $req)
                            <tr>
                                <td>{{ $req->video->title }}</td>

                                <td>
                                    @if ($req->status == 'pending')
                                        <span class="badge bg-warning">Pending</span>
                                    @elseif ($req->status == 'approved')
                                        <span class="badge bg-success">Approved</span>
                                    @else
                                        <span class="badge bg-danger">Rejected</span>
                                    @endif
                                </td>

                                <td>{{ $req->created_at->format('d M Y H:i') }}</td>

                                <td>
                                    @if ($req->status == 'approved')
                                        Akses sampai:  
                                        <strong>{{ $req->expires_at->format('d M Y H:i') }}</strong>
                                    @elseif ($req->status == 'rejected')
                                        Permintaan ditolak oleh admin.
                                    @else
                                        Menunggu admin menyetujui.
                                    @endif
                                </td>

                            </tr>
                        @endforeach
                    </tbody>
                </table>
            @endif

        </div>
    </div>

</div>
@endsection
