@extends('layouts.app')

@section('title', $post->judul)

@section('content')
    <h1 class="text-2xl font-bold">{{ $post->judul }}</h1>
    <p class="text-sm text-gray-600">Kategori: {{ optional($post->post_category)->nama ?? '-' }}</p>
    <div class="mt-4 bg-white p-4 rounded shadow">
        {!! $post->content !!}
    </div>
@endsection
