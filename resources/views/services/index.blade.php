@extends('layouts.app')

@section('title', 'Services')

@section('content')
    <h1 class="text-2xl font-bold mb-4">Layanan Kami</h1>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
        @forelse($layanan as $l)
            <div class="bg-white p-4 rounded shadow">
                <h3 class="font-semibold">{{ $l->nama }}</h3>
                <p class="text-sm text-gray-600">{{ Str::limit($l->deskripsi, 150) }}</p>
                <p class="mt-2 font-bold">Biaya: {{ $l->biaya }}</p>
                <a href="{{ route('services.show', $l->id) }}" class="text-indigo-600">Lihat detail</a>
            </div>
        @empty
            <div>Tidak ada layanan.</div>
        @endforelse
    </div>
@endsection
