<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

/**
 * PART 2 — Consum API amb Laravel (Http::)
 * 
 * Controlador que interactua amb JSONPlaceholder
 * utilitzant el client HTTP de Laravel.
 */
class PostApiController extends Controller
{
    private string $apiUrl = 'https://jsonplaceholder.typicode.com/posts';

    /**
     * GET - Llistar posts (vista Blade)
     */
    public function index()
    {
        $response = Http::get($this->apiUrl, ['_limit' => 10]);
        $posts = $response->json();

        return view('posts.index', compact('posts'));
    }

    /**
     * GET per ID - Mostrar un post concret
     */
    public function show(int $id)
    {
        $response = Http::get("{$this->apiUrl}/{$id}");
        $post = $response->json();

        return view('posts.show', compact('post'));
    }

    /**
     * POST - Crear un post (provat amb Postman)
     */
    public function store(Request $request)
    {
        $response = Http::post($this->apiUrl, [
            'title'  => $request->input('title', 'Post creat des de Laravel'),
            'body'   => $request->input('body', 'Contingut de prova'),
            'userId' => $request->input('userId', 1),
        ]);

        return response()->json([
            'method'      => 'POST',
            'description' => 'Post creat correctament',
            'status'      => $response->status(),
            'data'        => $response->json(),
        ], $response->status());
    }

    /**
     * PUT - Modificar un post
     */
    public function update(Request $request, int $id)
    {
        $response = Http::put("{$this->apiUrl}/{$id}", [
            'id'     => $id,
            'title'  => $request->input('title', 'Títol modificat amb Laravel'),
            'body'   => $request->input('body', 'Contingut modificat'),
            'userId' => $request->input('userId', 1),
        ]);

        return response()->json([
            'method'      => 'PUT',
            'description' => "Post $id modificat",
            'status'      => $response->status(),
            'data'        => $response->json(),
        ]);
    }

    /**
     * DELETE - Eliminar un post
     */
    public function destroy(int $id)
    {
        $response = Http::delete("{$this->apiUrl}/{$id}");

        return response()->json([
            'method'      => 'DELETE',
            'description' => "Post $id eliminat",
            'status'      => $response->status(),
            'data'        => $response->json(),
        ]);
    }
}
