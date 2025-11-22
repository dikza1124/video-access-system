@extends('layouts.app')

@section('content')
<div class="container">

    <div class="card shadow-sm border-0 mb-4">
        <div class="card-body">
            <h3 class="fw-bold mb-1">Daftar Video</h3>
            <p class="text-muted">Semua video yang tersedia untuk Anda</p>
        </div>
    </div>

    {{-- Jika tidak ada video --}}
    @if ($videos->count() == 0)
        <div class="alert alert-info">
            Belum ada video yang diupload.
        </div>
    @endif

    <div class="row">
        @foreach ($videos as $v)
        <div class="col-md-4 mb-4">
            <div class="card shadow-sm border-0 h-100">
                <div class="card-body">

                    <h5 class="fw-bold">{{ $v->title }}</h5>
                    <p class="text-muted mb-2">Uploader: <strong>{{ $v->creator->name }}</strong></p>

                    <hr>

                    {{-- CEK STATUS AKSES --}}
                    @php
                        $req = \App\Models\AccessRequest::where('user_id', Auth::id())
                            ->where('video_id', $v->id)
                            ->latest()
                            ->first();
                    @endphp

                    {{-- STATUS DITAMPILKAN --}}
                    @if ($req)

                        @if ($req->status == 'pending')
                            <span class="badge bg-warning text-dark mb-2">Menunggu Persetujuan</span>
                        @elseif ($req->status == 'approved')
                            <span class="badge bg-success mb-2">Akses Disetujui</span>
                        @else
                            <span class="badge bg-danger mb-2">Ditolak</span>
                        @endif

                    @endif

                    {{-- TOMBOL AKSI --}}
                    <div class="mt-3">

                        {{-- Jika sudah approved → tampilkan tombol Tonton --}}
                        @if ($req && $req->status == 'approved')
                            <a href="{{ route('video.watch', $v->id) }}" 
                               class="btn btn-primary w-100">
                                Tonton Video
                            </a>

                        {{-- Jika belum pernah request → tombol Request --}}
                        @elseif (!$req)
                            <form action="{{ route('video.request', $v->id) }}" method="POST">
                                @csrf
                                <button class="btn btn-warning w-100">
                                    Minta Akses
                                </button>
                            </form>

                        {{-- Jika pending → tombol disabled --}}
                        @elseif ($req->status == 'pending')
                            <button class="btn btn-secondary w-100" disabled>
                                Menunggu Persetujuan
                            </button>

                        {{-- Jika ditolak → bisa ajukan lagi --}}
                        @elseif ($req->status == 'rejected')
                            <form action="{{ route('video.request', $v->id) }}" method="POST">
                                @csrf
                                <button class="btn btn-danger w-100">
                                    Ajukan Lagi
                                </button>
                            </form>
                        @endif
                    </div>

                </div>
            </div>
        </div>
        @endforeach
    </div>

</div>
@endsection
