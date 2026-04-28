@extends('layouts.app')

@section('title', 'Post #' . $post['id'])

@section('content')
    <h1>Post #{{ $post['id'] }}</h1>

    <div class="card">
        <h3>{{ $post['title'] }}</h3>
        <p>{{ $post['body'] }}</p>
        <div class="meta">
            <strong>Post ID:</strong> {{ $post['id'] }} |
            <strong>User ID:</strong> {{ $post['userId'] }}
        </div>
        <div class="actions">
            <a href="{{ route('posts.index') }}" class="btn btn-info btn-sm">← Tornar</a>
        </div>
    </div>
@endsection
