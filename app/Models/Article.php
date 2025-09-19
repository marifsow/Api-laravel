<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Article extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'title',
        'content',
        'visibility',
        'allow_comments',
        'scheduled_at',
    ];

    protected $casts = [
        'allow_comments' => 'boolean',
        'scheduled_at' => 'datetime',
    ];

    /**
     * Relation avec l'utilisateur qui a créé l'article
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Relation avec les commentaires de l'article
     */
    public function comments()
    {
        return $this->hasMany(Comment::class);
    }

    /**
     * Scope pour les articles publics
     */
    public function scopePublic($query)
    {
        return $query->where('visibility', 'public');
    }

    /**
     * Scope pour les articles privés
     */
    public function scopePrivate($query)
    {
        return $query->where('visibility', 'private');
    }

    /**
     * Scope pour les articles publiés (non programmés ou programmés dans le passé)
     */
    public function scopePublished($query)
    {
        return $query->where(function ($q) {
            $q->whereNull('scheduled_at')
              ->orWhere('scheduled_at', '<=', now());
        });
    }

    /**
     * Vérifier si l'article est visible pour un utilisateur donné
     */
    public function isVisibleFor(User $user = null)
    {
        // Si l'article est public, il est visible pour tous
        if ($this->visibility === 'public') {
            return true;
        }

        // Si l'article est privé, seul l'auteur peut le voir
        if ($this->visibility === 'private') {
            return $user && $this->user_id === $user->id;
        }

        return false;
    }

    /**
     * Vérifier si les commentaires sont autorisés
     */
    public function commentsAllowed()
    {
        return $this->allow_comments;
    }
}
