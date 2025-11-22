@extends('layouts.app')

@section('content')
<div class="container">

    <h2 class="mb-4">Riwayat Akses Video</h2>

    <div class="card shadow-sm">
        <div class="card-body">

            @if ($history->count() == 0)
                <p class="text-center text-muted">Belum ada riwayat permintaan akses.</p>
            @else
                <table class="table table-bordered">
                    <thead class="table-dark">
                        <tr>
                            <th>Video</th>
                            <th>Status</th>
                            <th>Diajukan Pada</th>
                            <th>Disetujui / Ditolak</th>
                            <th>Kadaluarsa</th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach ($history as $req)
                            <tr>
                                <td>{{ $req->video->title }}</td>

                                <td>
                                    <span class="badge 
                                        @if($req->status == 'pending') bg-warning 
                                        @elseif($req->status == 'approved') bg-success
                                        @elseif($req->status == 'denied') bg-danger
                                        @else bg-secondary
                                        @endif">
                                        {{ ucfirst($req->status) }}
                                    </span>
                                </td>

                                <td>{{ $req->created_at->format('d M Y H:i') }}</td>

                                <td>
                                    @if($req->access_granted_at)
                                        {{ $req->access_granted_at->format('d M Y H:i') }}
                                    @else
                                        -
                                    @endif
                                </td>

                                <td>
                                    @if($req->expires_at)
                                        {{ $req->expires_at->format('d M Y H:i') }}
                                    @else
                                        -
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
