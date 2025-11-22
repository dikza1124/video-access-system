@extends('layouts.app')

@section('content')
<div class="p-6">

    <div class="bg-white p-6 rounded-xl shadow mb-6 border-left-primary">
        <h1 class="text-3xl font-bold text-gray-800">Daftar Request Akses</h1>
        <p class="text-gray-600 mt-1">Semua permintaan akses video dari user.</p>
    </div>

    <div class="bg-white p-6 rounded-xl shadow border">
        <table class="w-full table-auto">
            <thead>
                <tr class="bg-gray-100 text-left">
                    <th class="p-2">User</th>
                    <th class="p-2">Video</th>
                    <th class="p-2">Status</th>
                    <th class="p-2">Tanggal</th>
                    <th class="p-2">Aksi</th>
                </tr>
            </thead>

            <tbody>
                @forelse($requests as $req)
                <tr>
                    <td class="p-2">{{ $req->user->name }}</td>
                    <td class="p-2">{{ $req->video->title }}</td>
                    <td class="p-2">{{ ucfirst($req->status) }}</td>
                    <td class="p-2">{{ $req->created_at }}</td>
                    <td class="p-2">
                        @if($req->status == 'pending')
                            <a href="{{ route('admin.request.approve', $req->id) }}"
                                class="text-green-600 font-bold">Approve</a> |

                            <a href="{{ route('admin.request.deny', $req->id) }}"
                                class="text-red-600 font-bold">Deny</a>
                        @else
                            <span class="text-gray-600 italic">Selesai</span>
                        @endif
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="p-4 text-center text-gray-500">Belum ada request.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

</div>
@endsection
