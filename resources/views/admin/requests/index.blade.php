@extends('layouts.admin')

@section('content')
<div class="container mt-4">

    <h2 class="mb-4">Daftar Permintaan Akses Video</h2>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    <div class="card">
        <div class="card-body">
            <table class="table table-bordered table-striped">
                <thead>
                    <tr>
                        <th>User</th>
                        <th>Video</th>
                        <th>Status</th>
                        <th>Diajukan Pada</th>
                        <th>Diberi Akses</th>
                        <th>Expired Pada</th>
                        <th>Sisa Waktu</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @foreach($requests as $req)
                        <tr>
                            <td>{{ $req->user->name }}</td>
                            <td>{{ $req->video->title }}</td>

                            <td>
                                <span class="badge 
                                    @if($req->status == 'pending') bg-warning
                                    @elseif($req->status == 'approved') bg-success
                                    @else bg-danger @endif">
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

                            <td>
                                @if($req->status === 'approved')
                                    <span class="countdown"
                                          data-expire="{{ $req->expires_at }}">
                                    </span>
                                @else
                                    -
                                @endif
                            </td>

                            <td>
                                @if($req->status == 'pending')

                                    {{-- APPROVE --}}
                                    <form action="{{ route('admin.requests.approve', $req->id) }}"
                                          method="POST" style="display:inline;">
                                        @csrf
                                        <button class="btn btn-success btn-sm">Approve</button>
                                    </form>

                                    {{-- REJECT --}}
                                    <form action="{{ route('admin.requests.reject', $req->id) }}"
                                          method="POST" style="display:inline;">
                                        @csrf
                                        <button class="btn btn-danger btn-sm">Reject</button>
                                    </form>

                                @else
                                    <span class="text-muted">Tidak ada aksi</span>
                                @endif
                            </td>

                        </tr>
                    @endforeach
                </tbody>

            </table>
        </div>
    </div>

</div>

{{-- SCRIPT HITUNG MUNDUR --}}
<script>
    function updateCountdown() {
        document.querySelectorAll('.countdown').forEach(span => {
            let expireTime = new Date(span.dataset.expire).getTime();
            let now = new Date().getTime();
            let distance = expireTime - now;

            if (distance <= 0) {
                span.innerHTML = "<span class='text-danger fw-bold'>Expired</span>";
                return;
            }

            let hours = Math.floor(distance / (1000 * 60 * 60));
            let minutes = Math.floor((distance % (1000 * 60 * 60)) / (1000 * 60));
            let seconds = Math.floor((distance % (1000 * 60)) / 1000);

            span.innerHTML = `${hours}j : ${minutes}m : ${seconds}d`;
        });
    }

    setInterval(updateCountdown, 1000);
</script>

@endsection
