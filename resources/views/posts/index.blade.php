@extends('layouts.app')

@section('title', 'Posts - API GET')

@section('content')
    <h1>Posts de l'API (Part 2 — GET)</h1>
    <p style="color:#888; margin-bottom:1.5rem;">
        Aquests posts es recuperen en temps real des de
        <code>jsonplaceholder.typicode.com/posts</code>
        utilitzant <code>Http::get()</code> de Laravel.
    </p>

    @foreach($posts as $post)
        <div class="card">
            <h3>#{{ $post['id'] }} — {{ $post['title'] }}</h3>
            <p>{{ $post['body'] }}</p>
            <div class="meta">User ID: {{ $post['userId'] }}</div>
            <div class="actions">
                <a href="{{ route('posts.show', $post['id']) }}" class="btn btn-info btn-sm">
                    Veure detall
                </a>
            </div>
        </div>
    @endforeach
@endsection
