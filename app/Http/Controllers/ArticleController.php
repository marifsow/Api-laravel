<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Article;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use App\Http\Requests\ArticleRequest;

class ArticleController extends Controller
{
    /**
     * Lister tous les articles visibles pour l'utilisateur connecté
     */
    public function index(Request $request)
    {
        $user = Auth::user();
        
        // Récupérer les articles publics et publiés
        $articles = Article::with(['user:id,name,username'])
            ->public()
            ->published()
            ->orderBy('created_at', 'desc');

        // Si l'utilisateur est connecté, inclure ses articles privés
        if ($user) {
            $articles = Article::with(['user:id,name,username'])
                ->where(function ($query) use ($user) {
                    $query->public()->published()
                          ->orWhere('user_id', $user->id);
                })
                ->orderBy('created_at', 'desc');
        }

        $articles = $articles->paginate(10);

        return response()->json([
            'success' => true,
            'data' => $articles
        ]);
    }

    /**
     * Créer un nouvel article
     */
    public function store(ArticleRequest $request)
    {

        $user = Auth::user();

        $article = Article::create([
            'user_id' => $user->id,
            'title' => $request->title,
            'content' => $request->content,
            'visibility' => $request->visibility,
            'allow_comments' => $request->allow_comments ?? true,
            'scheduled_at' => $request->scheduled_at,
        ]);

        $article->load('user:id,name,username');

        return response()->json([
            'success' => true,
            'message' => 'Article created successfully',
            'data' => $article
        ], 201);
    }

    /**
     * Afficher un article spécifique
     */
    public function show($id)
    {
        $user = Auth::user();
        
        $article = Article::with(['user:id,name,username', 'comments.user:id,name,username'])
            ->findOrFail($id);

        // Vérifier si l'utilisateur peut voir l'article
        if (!$article->isVisibleFor($user)) {
            return response()->json([
                'success' => false,
                'message' => 'Article not found or not accessible'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data' => $article
        ]);
    }

    /**
     * Modifier un article
     */
    public function update(ArticleRequest $request, $id)
    {
        $user = Auth::user();
        
        $article = Article::findOrFail($id);

        // Vérifier que l'utilisateur est l'auteur de l'article
        if ($article->user_id !== $user->id) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized to edit this article'
            ], 403);
        }

        $article->update($request->only([
            'title', 'content', 'visibility', 'allow_comments', 'scheduled_at'
        ]));

        $article->load('user:id,name,username');

        return response()->json([
            'success' => true,
            'message' => 'Article updated successfully',
            'data' => $article
        ]);
    }

    /**
     * Supprimer un article
     */
    public function destroy($id)
    {
        $user = Auth::user();
        
        $article = Article::findOrFail($id);

        // Vérifier que l'utilisateur est l'auteur de l'article
        if ($article->user_id !== $user->id) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized to delete this article'
            ], 403);
        }

        $article->delete();

        return response()->json([
            'success' => true,
            'message' => 'Article deleted successfully'
        ]);
    }

    /**
     * Lister les articles de l'utilisateur connecté
     */
    public function myArticles()
    {
        $user = Auth::user();
        
        $articles = Article::with(['user:id,name,username'])
            ->where('user_id', $user->id)
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return response()->json([
            'success' => true,
            'data' => $articles
        ]);
    }
}
