@extends('layouts.app')

@section('title', $item->nama)

@section('content')
    <h1 class="text-2xl font-bold mb-2">{{ $item->nama }}</h1>
    <p class="text-sm text-gray-600">Jenis: {{ optional($item->ref_jenis_layanan)->nama ?? '-' }}</p>
    <div class="mt-4 bg-white p-4 rounded shadow">
        {!! nl2br(e($item->deskripsi)) !!}
    </div>
    <p class="mt-4 font-bold">Biaya: {{ $item->biaya }}</p>
@endsection
