@extends('layouts.app')

@section('content')
<div class="container">

    <h2 class="mb-4">Akses Aktif Saya</h2>

    <div class="card shadow-sm">
        <div class="card-body">

            @if ($active->count() == 0)
                <p class="text-center text-muted">Tidak ada akses aktif saat ini.</p>
            @else
                <table class="table table-bordered">
                    <thead class="table-dark">
                        <tr>
                            <th>Video</th>
                            <th>Mulai Akses</th>
                            <th>Berakhir</th>
                            <th>Sisa Waktu</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach ($active as $req)
                            <tr>
                                <td>{{ $req->video->title }}</td>

                                <td>{{ $req->access_granted_at->format('d M Y H:i') }}</td>

                                <td>{{ $req->expires_at->format('d M Y H:i') }}</td>

                                <td>
                                    <span class="text-success fw-bold"
                                          id="timer-{{ $req->id }}">
                                    </span>

                                    {{-- Simpan waktu expire untuk JS --}}
                                    <script>
                                        let endTime{{ $req->id }} = new Date("{{ $req->expires_at }}").getTime();

                                        function updateTimer{{ $req->id }}() {
                                            let now = new Date().getTime();
                                            let distance = endTime{{ $req->id }} - now;

                                            if (distance <= 0) {
                                                document.getElementById("timer-{{ $req->id }}").innerHTML = "Expired";
                                                return;
                                            }

                                            let h = Math.floor((distance % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
                                            let m = Math.floor((distance % (1000 * 60 * 60)) / (1000 * 60));
                                            let s = Math.floor((distance % (1000 * 60)) / 1000);

                                            document.getElementById("timer-{{ $req->id }}").innerHTML =
                                                h + "j " + m + "m " + s + "d";
                                        }

                                        setInterval(updateTimer{{ $req->id }}, 1000);
                                    </script>
                                </td>

                                <td>
                                    <a href="{{ route('user.videos.watch', $req->video->id) }}"
                                       class="btn btn-primary btn-sm">
                                        ▶ Tonton
                                    </a>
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
