@extends('layouts.app')

@section('title', 'Blog')

@section('content')
    <h1 class="text-2xl font-bold mb-4">Blog</h1>

    <div class="space-y-4">
        @forelse($posts as $post)
            <div class="bg-white p-4 rounded shadow">
                <h3 class="font-semibold"><a href="{{ route('posts.show', $post->id) }}">{{ $post->judul }}</a></h3>
                <p class="text-sm text-gray-600">{{ optional($post->post_category)->nama ?? '-' }}</p>
                <p class="mt-2">{{ Str::limit(strip_tags($post->content), 200) }}</p>
            </div>
        @empty
            <div>Tidak ada postingan.</div>
        @endforelse

        <div class="mt-4">{{ $posts->links() }}</div>
    </div>
@endsection
