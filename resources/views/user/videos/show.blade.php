@extends('layouts.app')

@section('content')
<div class="container">

    <h2>{{ $video->title }}</h2>
    <p>{{ $video->description }}</p>

    <a href="{{ route('video.watch', $video->id) }}" class="btn btn-primary">
        Tonton Video
    </a>

</div>
@endsection
