@extends('layouts.admin')

@section('content')

<div class="bg-white shadow rounded-lg p-6">

    {{-- Header --}}
    <div class="flex justify-between items-center mb-6">
        <h2 class="text-2xl font-bold text-gray-800">Daftar Video</h2>

        <a href="{{ route('admin.videos.create') }}"
           class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition">
            + Tambah Video
        </a>
    </div>

    {{-- Pesan sukses --}}
    @if (session('success'))
        <div class="mb-4 p-3 rounded bg-green-100 text-green-700 border border-green-300">
            {{ session('success') }}
        </div>
    @endif

    {{-- Jika belum ada video --}}
    @if ($videos->count() === 0)

        <div class="p-4 bg-yellow-100 text-yellow-700 border border-yellow-300 rounded">
            Belum ada video yang diupload.
        </div>

    @else

        <div class="overflow-x-auto">
            <table class="min-w-full bg-white border border-gray-300 rounded-lg">
                <thead class="bg-gray-100 text-gray-700">
                    <tr>
                        <th class="px-4 py-2 border w-12 text-center">#</th>
                        <th class="px-4 py-2 border text-left">Judul</th>
                        <th class="px-4 py-2 border text-left">Deskripsi</th>
                        <th class="px-4 py-2 border text-left">Dibuat Oleh</th>
                        <th class="px-4 py-2 border text-center w-48">Aksi</th>
                    </tr>
                </thead>

                <tbody class="text-gray-800">
                    @foreach ($videos as $video)
                    <tr class="hover:bg-gray-50 transition">
                        <td class="px-4 py-2 border text-center">
                            {{ $loop->iteration }}
                        </td>

                        <td class="px-4 py-2 border">
                            {{ $video->title }}
                        </td>

                        <td class="px-4 py-2 border">
                            {{ $video->description ?? '-' }}
                        </td>

                        <td class="px-4 py-2 border">
                            {{ optional($video->user)->name ?? 'Admin' }}
                        </td>

                        <td class="px-4 py-2 border text-center">

                            {{-- Tombol Edit --}}
                            <a href="{{ route('admin.videos.edit', $video->id) }}"
                               class="px-3 py-1 bg-yellow-500 text-white rounded hover:bg-yellow-600 transition inline-block">
                                Edit
                            </a>

                            {{-- Tombol Hapus --}}
                            <form action="{{ route('admin.videos.destroy', $video->id) }}"
                                  method="POST"
                                  class="inline-block ml-1"
                                  onsubmit="return confirm('Yakin ingin menghapus video ini?');">

                                @csrf
                                @method('DELETE')

                                <button class="px-3 py-1 bg-red-600 text-white rounded hover:bg-red-700 transition">
                                    Hapus
                                </button>
                            </form>

                        </td>
                    </tr>
                    @endforeach
                </tbody>

            </table>
        </div>

    @endif

</div>

@endsection
