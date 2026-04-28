<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PostApiController;
use App\Http\Controllers\FavoritController;

/*
|--------------------------------------------------------------------------
| PART 2 — Rutes per al consum de l'API
|--------------------------------------------------------------------------
*/

// GET - Llistar posts (vista Blade)
Route::get('/posts', [PostApiController::class, 'index'])->name('posts.index');

// GET - Mostrar un post concret
Route::get('/posts/{id}', [PostApiController::class, 'show'])->name('posts.show');

// POST - Crear post (Postman)
Route::post('/api/posts', [PostApiController::class, 'store'])->name('api.posts.store');

// PUT - Modificar post (Postman)
Route::put('/api/posts/{id}', [PostApiController::class, 'update'])->name('api.posts.update');

// DELETE - Eliminar post (Postman)
Route::delete('/api/posts/{id}', [PostApiController::class, 'destroy'])->name('api.posts.destroy');

/*
|--------------------------------------------------------------------------
| PART 3 — Rutes per a l'aplicació híbrida (favorits)
|--------------------------------------------------------------------------
*/

// Mostrar posts API + marcar favorits
Route::get('/favorits', [FavoritController::class, 'index'])->name('favorits.index');

// Guardar favorit
Route::post('/favorits', [FavoritController::class, 'store'])->name('favorits.store');

// Eliminar favorit
Route::delete('/favorits/{postId}', [FavoritController::class, 'destroy'])->name('favorits.destroy');

// Veure només favorits (BD)
Route::get('/favorits/llista', [FavoritController::class, 'favoritsOnly'])->name('favorits.llista');

// Pàgina principal
Route::get('/', function () {
    return redirect()->route('favorits.index');
});
