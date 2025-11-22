@extends('layouts.app')

@section('content')
<div class="p-6">

    {{-- Header --}}
    <div class="bg-white p-6 rounded-xl shadow mb-6 border-left-primary">
        <h1 class="text-3xl font-bold text-gray-800">Daftar Video</h1>
        <p class="text-gray-600 mt-1">Semua video yang tersedia.</p>
    </div>

    {{-- List Video --}}
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        @forelse ($videos as $video)
            <div class="bg-white p-4 shadow rounded-xl">
                <h2 class="text-xl font-semibold">{{ $video->title }}</h2>
                <p class="text-gray-600">{{ $video->description }}</p>

                <div class="mt-4">
                    <a href="{{ route('video.request', $video->id) }}"
                       class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">
                        Minta Akses
                    </a>
                </div>
            </div>
        @empty
            <p class="text-gray-600">Belum ada video.</p>
        @endforelse
    </div>

</div>
@endsection
