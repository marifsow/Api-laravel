<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Friend extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'friend_id',
        'status',
    ];

    /**
     * Statuts possibles pour une relation d'amitié
     */
    const STATUS_PENDING = 'pending';
    const STATUS_ACCEPTED = 'accepted';
    const STATUS_BLOCKED = 'blocked';

    /**
     * Relation avec l'utilisateur principal
     */
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    /**
     * Relation avec l'ami
     */
    public function friend()
    {
        return $this->belongsTo(User::class, 'friend_id');
    }

    /**
     * Scope pour les relations acceptées
     */
    public function scopeAccepted($query)
    {
        return $query->where('status', self::STATUS_ACCEPTED);
    }

    /**
     * Scope pour les relations en attente
     */
    public function scopePending($query)
    {
        return $query->where('status', self::STATUS_PENDING);
    }

    /**
     * Scope pour les relations bloquées
     */
    public function scopeBlocked($query)
    {
        return $query->where('status', self::STATUS_BLOCKED);
    }

    /**
     * Vérifier si deux utilisateurs sont amis
     */
    public static function areFriends($userId1, $userId2)
    {
        return self::where(function ($query) use ($userId1, $userId2) {
            $query->where('user_id', $userId1)
                  ->where('friend_id', $userId2)
                  ->where('status', self::STATUS_ACCEPTED);
        })->orWhere(function ($query) use ($userId1, $userId2) {
            $query->where('user_id', $userId2)
                  ->where('friend_id', $userId1)
                  ->where('status', self::STATUS_ACCEPTED);
        })->exists();
    }

    /**
     * Vérifier si une invitation est en attente
     */
    public static function hasPendingInvitation($fromUserId, $toUserId)
    {
        return self::where('user_id', $fromUserId)
                   ->where('friend_id', $toUserId)
                   ->where('status', self::STATUS_PENDING)
                   ->exists();
    }

    /**
     * Vérifier si un utilisateur est bloqué
     */
    public static function isBlocked($userId1, $userId2)
    {
        return self::where(function ($query) use ($userId1, $userId2) {
            $query->where('user_id', $userId1)
                  ->where('friend_id', $userId2)
                  ->where('status', self::STATUS_BLOCKED);
        })->orWhere(function ($query) use ($userId1, $userId2) {
            $query->where('user_id', $userId2)
                  ->where('friend_id', $userId1)
                  ->where('status', self::STATUS_BLOCKED);
        })->exists();
    }
}
