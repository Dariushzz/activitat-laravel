@extends('layouts.app')

@section('title', 'Favorits Guardats')

@section('content')
    <h1>Favorits Guardats a la BD</h1>
    <p style="color:#888; margin-bottom:1.5rem;">
        Aquests posts estan guardats localment a la base de dades MySQL</p>

    @forelse($favorits as $fav)
        <div class="card">
            <h3>
                #{{ $fav->post_id }} — {{ $fav->post_title }}
                <span class="tag tag-fav">FAVORIT</span>
            </h3>
            <p>{{ $fav->post_body }}</p>
            <div class="meta">
                User ID: {{ $fav->user_id }} |
                Guardat: {{ $fav->created_at->format('d/m/Y H:i') }}
            </div>
            <div class="actions">
                <form action="{{ route('favorits.destroy', $fav->post_id) }}" method="POST"
                      onsubmit="return confirm('Eliminar dels favorits?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-del btn-sm">
                        ✕ Treure favorit
                    </button>
                </form>
            </div>
        </div>
    @empty
        <div class="card">
            <p>Encara no tens cap favorit guardat. Ves a la
                <a href="{{ route('favorits.index') }}" style="color:#e94560;">pàgina principal</a>
                per afegir-ne.
            </p>
        </div>
    @endforelse
@endsection
