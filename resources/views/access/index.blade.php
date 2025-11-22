@extends('layouts.app')

@section('content')
<div class="container">

    <h2>{{ $video->title }}</h2>

    <video width="700" controls>
        <source src="/{{ $video->file_path }}" type="video/mp4">
    </video>

</div>
@endsection
