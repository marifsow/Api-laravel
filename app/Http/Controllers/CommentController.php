<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Comment;
use App\Models\Article;
use Illuminate\Support\Facades\Auth;
use App\Http\Requests\CommentRequest;

class CommentController extends Controller
{
    /**
     * Ajouter un commentaire à un article
     */
    public function store(CommentRequest $request)
    {

        $user = Auth::user();
        $article = Article::findOrFail($request->article_id);

        // Vérifier si l'article est visible pour l'utilisateur
        if (!$article->isVisibleFor($user)) {
            return response()->json([
                'success' => false,
                'message' => 'Article not found or not accessible'
            ], 404);
        }

        // Vérifier si les commentaires sont autorisés
        if (!$article->commentsAllowed()) {
            return response()->json([
                'success' => false,
                'message' => 'Comments are not allowed on this article'
            ], 403);
        }

        $comment = Comment::create([
            'article_id' => $request->article_id,
            'user_id' => $user->id,
            'content' => $request->content,
        ]);

        $comment->load('user:id,name,username');

        return response()->json([
            'success' => true,
            'message' => 'Comment added successfully',
            'data' => $comment
        ], 201);
    }

    /**
     * Supprimer un commentaire
     */
    public function destroy($id)
    {
        $user = Auth::user();
        
        $comment = Comment::with('article')->findOrFail($id);

        // Vérifier que l'utilisateur est l'auteur du commentaire ou l'auteur de l'article
        if ($comment->user_id !== $user->id && $comment->article->user_id !== $user->id) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized to delete this comment'
            ], 403);
        }

        $comment->delete();

        return response()->json([
            'success' => true,
            'message' => 'Comment deleted successfully'
        ]);
    }

    /**
     * Lister les commentaires d'un article
     */
    public function articleComments($articleId)
    {
        $user = Auth::user();
        $article = Article::findOrFail($articleId);

        // Vérifier si l'article est visible pour l'utilisateur
        if (!$article->isVisibleFor($user)) {
            return response()->json([
                'success' => false,
                'message' => 'Article not found or not accessible'
            ], 404);
        }

        $comments = Comment::with('user:id,name,username')
            ->where('article_id', $articleId)
            ->orderBy('created_at', 'asc')
            ->paginate(20);

        return response()->json([
            'success' => true,
            'data' => $comments
        ]);
    }

    /**
     * Lister les commentaires de l'utilisateur connecté
     */
    public function myComments()
    {
        $user = Auth::user();
        
        $comments = Comment::with(['article:id,title', 'user:id,name,username'])
            ->where('user_id', $user->id)
            ->orderBy('created_at', 'desc')
            ->paginate(20);

        return response()->json([
            'success' => true,
            'data' => $comments
        ]);
    }
}
