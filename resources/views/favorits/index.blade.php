@extends('layouts.app')

@section('title', 'Aplicació Híbrida — Favorits')

@section('content')
    <h1>Posts + Favorits (Part 3 — Hibrida)</h1>
    <p style="color:#888; margin-bottom:1rem;">
        Posts de l'API + sistema de favorits guardat a la BD local (MySQL).
    </p>

    {{-- Filtres --}}
    <div class="filters">
        <a href="{{ route('favorits.index', ['filtre' => 'tots']) }}"
           class="{{ $filtre === 'tots' ? 'active' : '' }}">
            Tots
        </a>
        <a href="{{ route('favorits.index', ['filtre' => 'favorits']) }}"
           class="{{ $filtre === 'favorits' ? 'active' : '' }}">
            Favorits
        </a>
        <a href="{{ route('favorits.index', ['filtre' => 'no_favorits']) }}"
           class="{{ $filtre === 'no_favorits' ? 'active' : '' }}">
            No favorits
        </a>
    </div>
    @forelse($posts as $post)
        <div class="card">
            <div style="display:flex; justify-content:space-between; align-items:start;">
                <div style="flex:1;">
                    <h3>
                        #{{ $post['id'] }} — {{ $post['title'] }}
                        @if(in_array($post['id'], $favoritIds))
                            <span class="tag tag-fav">FAVORIT</span>
                        @endif
                    </h3>
                    <p>{{ $post['body'] }}</p>
                    <div class="meta">User ID: {{ $post['userId'] }}</div>
                </div>
            </div>
            <div class="actions">
                @if(in_array($post['id'], $favoritIds))
                    {{-- Eliminar favorit --}}
                    <form action="{{ route('favorits.destroy', $post['id']) }}" method="POST"
                          onsubmit="return confirm('Eliminar dels favorits?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-del btn-sm">
                            ✕ Treure favorit
                        </button>
                    </form>
                @else
                    {{-- Afegir favorit --}}
                    <form action="{{ route('favorits.store') }}" method="POST">
                        @csrf
                        <input type="hidden" name="post_id" value="{{ $post['id'] }}">
                        <button type="submit" class="btn btn-fav btn-sm">
                            Afegir favorit
                        </button>
                    </form>
                @endif
                <a href="{{ route('posts.show', $post['id']) }}" class="btn btn-info btn-sm">
                    Veure detall
                </a>
            </div>
        </div>
    @empty
        <div class="card">
            <p>No hi ha posts amb aquest filtre.</p>
        </div>
    @endforelse
@endsection
