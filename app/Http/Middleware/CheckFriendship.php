<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use App\Models\Friend;
use App\Models\Article;
use Illuminate\Support\Facades\Auth;

class CheckFriendship
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure(\Illuminate\Http\Request): (\Illuminate\Http\Response|\Illuminate\Http\RedirectResponse)  $next
     * @return \Illuminate\Http\Response|\Illuminate\Http\RedirectResponse
     */
    public function handle(Request $request, Closure $next)
    {
        $user = Auth::user();
        
        if (!$user) {
            return response()->json([
                'success' => false,
                'message' => 'Authentication required'
            ], 401);
        }

        // Récupérer l'ID de l'article depuis la route
        $articleId = $request->route('id') ?? $request->route('article');
        
        if (!$articleId) {
            return $next($request);
        }

        $article = Article::find($articleId);
        
        if (!$article) {
            return response()->json([
                'success' => false,
                'message' => 'Article not found'
            ], 404);
        }

        // Si l'article est public, autoriser l'accès
        if ($article->visibility === 'public') {
            return $next($request);
        }

        // Si l'utilisateur est l'auteur de l'article, autoriser l'accès
        if ($article->user_id === $user->id) {
            return $next($request);
        }

        // Si l'article est privé, vérifier si l'utilisateur est ami avec l'auteur
        $areFriends = Friend::areFriends($user->id, $article->user_id);
        
        if (!$areFriends) {
            return response()->json([
                'success' => false,
                'message' => 'Access denied. This article is private and you are not friends with the author.'
            ], 403);
        }

        return $next($request);
    }
}
