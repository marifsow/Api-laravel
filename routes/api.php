<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ArticleController;
use App\Http\Controllers\CommentController;
use App\Http\Controllers\FriendController;

// Routes d'authentification (publiques)
Route::post('register', [AuthController::class, 'register']);
Route::post('login', [AuthController::class, 'login']);

// Routes protégées par Sanctum
Route::middleware('auth:sanctum')->group(function () {
    // Authentification
    Route::post('logout', [AuthController::class, 'logout']);

    // Articles
    Route::get('articles', [ArticleController::class, 'index']);
    Route::post('articles', [ArticleController::class, 'store']);
    Route::get('articles/my', [ArticleController::class, 'myArticles']);
    Route::get('articles/{id}', [ArticleController::class, 'show']);
    Route::put('articles/{id}', [ArticleController::class, 'update']);
    Route::delete('articles/{id}', [ArticleController::class, 'destroy']);

    // Commentaires
    Route::post('comments', [CommentController::class, 'store']);
    Route::delete('comments/{id}', [CommentController::class, 'destroy']);
    Route::get('articles/{articleId}/comments', [CommentController::class, 'articleComments']);
    Route::get('comments/my', [CommentController::class, 'myComments']);

    // Amis
    Route::post('friends', [FriendController::class, 'store']);
    Route::get('friends', [FriendController::class, 'index']);
    Route::delete('friends/{id}', [FriendController::class, 'destroy']);
    Route::post('friends/{id}/accept', [FriendController::class, 'accept']);
    Route::post('friends/{id}/reject', [FriendController::class, 'reject']);
    Route::post('friends/{id}/block', [FriendController::class, 'block']);
    Route::get('friends/pending', [FriendController::class, 'pendingRequests']);
    Route::get('friends/search', [FriendController::class, 'searchUsers']);
});

// Route de test
Route::get('test', function () {
    return response()->json(['message' => 'API is working']);
});

// Route de test global pour vérifier les routes principales
Route::get('test-all', function () {
    return response()->json([
        'register' => 'POST /api/register',
        'login' => 'POST /api/login',
        'logout' => 'POST /api/logout (auth:sanctum)',
        'articles' => [
            'GET /api/articles',
            'POST /api/articles',
            'GET /api/articles/my',
            'GET /api/articles/{id}',
            'PUT /api/articles/{id}',
            'DELETE /api/articles/{id}',
        ],
        'comments' => [
            'POST /api/comments',
            'DELETE /api/comments/{id}',
            'GET /api/articles/{articleId}/comments',
            'GET /api/comments/my',
        ],
        'friends' => [
            'POST /api/friends',
            'GET /api/friends',
            'DELETE /api/friends/{id}',
            'POST /api/friends/{id}/accept',
            'POST /api/friends/{id}/reject',
            'POST /api/friends/{id}/block',
            'GET /api/friends/pending',
            'GET /api/friends/search',
        ],
        'status' => 'Toutes les routes principales sont définies.'
    ]);
});
