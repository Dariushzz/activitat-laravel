<?php

namespace App\Http\Controllers;

use App\Models\Favorit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

/**
 * PART 3 — Aplicació Híbrida (RA9)
 * 
 * Integra l'API externa (JSONPlaceholder) amb una BD pròpia
 * per gestionar posts favorits.
 */
class FavoritController extends Controller
{
    private string $apiUrl = 'https://jsonplaceholder.typicode.com/posts';

    /**
     * Mostrar posts de l'API marcant quins són favorits
     */
    public function index(Request $request)
    {
        // Obtenir posts de l'API
        $response = Http::get($this->apiUrl, ['_limit' => 20]);
        $posts = $response->json();

        // Obtenir IDs dels favorits locals
        $favoritIds = Favorit::pluck('post_id')->toArray();

        // Filtre opcional
        $filtre = $request->query('filtre', 'tots'); // tots | favorits | no_favorits

        if ($filtre === 'favorits') {
            $posts = array_filter($posts, fn($p) => in_array($p['id'], $favoritIds));
        } elseif ($filtre === 'no_favorits') {
            $posts = array_filter($posts, fn($p) => !in_array($p['id'], $favoritIds));
        }

        return view('favorits.index', [
            'posts'      => array_values($posts),
            'favoritIds' => $favoritIds,
            'filtre'     => $filtre,
        ]);
    }

    /**
     * Guardar un post com a favorit (evitant duplicats)
     */
    public function store(Request $request)
    {
        $postId = $request->input('post_id');

        // Comprovar duplicat
        $existent = Favorit::where('post_id', $postId)->first();
        if ($existent) {
            return redirect()->route('favorits.index')
                ->with('warning', "El post #$postId ja és als favorits.");
        }

        // Obtenir dades del post des de l'API
        $response = Http::get("{$this->apiUrl}/{$postId}");
        $postData = $response->json();

        Favorit::create([
            'post_id'    => $postData['id'],
            'post_title' => $postData['title'],
            'post_body'  => $postData['body'],
            'user_id'    => $postData['userId'],
        ]);

        return redirect()->route('favorits.index')
            ->with('success', "Post #$postId afegit als favorits!");
    }

    /**
     * Eliminar un favorit (opcional — nota alta)
     */
    public function destroy(int $postId)
    {
        Favorit::where('post_id', $postId)->delete();

        return redirect()->route('favorits.index')
            ->with('success', "Post #$postId eliminat dels favorits.");
    }

    /**
     * Mostrar només els favorits guardats a la BD
     */
    public function favoritsOnly()
    {
        $favorits = Favorit::all();

        return view('favorits.llista', compact('favorits'));
    }
}
