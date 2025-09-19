<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'username',
        'phone',
        'email',
        'password',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    /**
     * Relation avec les articles de l'utilisateur
     */
    public function articles()
    {
        return $this->hasMany(Article::class);
    }

    /**
     * Relation avec les commentaires de l'utilisateur
     */
    public function comments()
    {
        return $this->hasMany(Comment::class);
    }

    /**
     * Relation avec les amis (en tant qu'utilisateur principal)
     */
    public function friends()
    {
        return $this->hasMany(Friend::class, 'user_id');
    }

    /**
     * Relation avec les amis (en tant qu'ami)
     */
    public function friendOf()
    {
        return $this->hasMany(Friend::class, 'friend_id');
    }

    /**
     * Obtenir tous les amis acceptés
     */
    public function acceptedFriends()
    {
        return $this->friends()->where('status', 'accepted');
    }

    /**
     * Obtenir les invitations d'amis en attente
     */
    public function pendingFriends()
    {
        return $this->friends()->where('status', 'pending');
    }
}
