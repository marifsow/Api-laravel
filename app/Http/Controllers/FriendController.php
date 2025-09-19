<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Friend;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use App\Http\Requests\FriendRequest;

class FriendController extends Controller
{
    /**
     * Envoyer une invitation d'amitié
     */
    public function store(FriendRequest $request)
    {
        $user = Auth::user();
        $friendId = $request->friend_id;

        // Vérifier si une relation existe déjà
        $existingFriend = Friend::where(function ($query) use ($user, $friendId) {
            $query->where('user_id', $user->id)
                  ->where('friend_id', $friendId);
        })->orWhere(function ($query) use ($user, $friendId) {
            $query->where('user_id', $friendId)
                  ->where('friend_id', $user->id);
        })->first();

        if ($existingFriend) {
            return response()->json([
                'success' => false,
                'message' => 'Friend relationship already exists'
            ], 400);
        }

        $friend = Friend::create([
            'user_id' => $user->id,
            'friend_id' => $friendId,
            'status' => Friend::STATUS_PENDING,
        ]);

        $friend->load('friend:id,name,username,email');

        return response()->json([
            'success' => true,
            'message' => 'Friend request sent successfully',
            'data' => $friend
        ], 201);
    }

    /**
     * Lister les amis de l'utilisateur connecté
     */
    public function index()
    {
        $user = Auth::user();
        
        $friends = Friend::with('friend:id,name,username,email')
            ->where('user_id', $user->id)
            ->orWhere('friend_id', $user->id)
            ->orderBy('created_at', 'desc')
            ->paginate(20);

        return response()->json([
            'success' => true,
            'data' => $friends
        ]);
    }

    /**
     * Accepter une invitation d'amitié
     */
    public function accept($id)
    {
        $user = Auth::user();
        
        $friend = Friend::where('friend_id', $user->id)
            ->where('id', $id)
            ->where('status', Friend::STATUS_PENDING)
            ->firstOrFail();

        $friend->update(['status' => Friend::STATUS_ACCEPTED]);

        $friend->load('user:id,name,username,email');

        return response()->json([
            'success' => true,
            'message' => 'Friend request accepted successfully',
            'data' => $friend
        ]);
    }

    /**
     * Refuser une invitation d'amitié
     */
    public function reject($id)
    {
        $user = Auth::user();
        
        $friend = Friend::where('friend_id', $user->id)
            ->where('id', $id)
            ->where('status', Friend::STATUS_PENDING)
            ->firstOrFail();

        $friend->delete();

        return response()->json([
            'success' => true,
            'message' => 'Friend request rejected successfully'
        ]);
    }

    /**
     * Bloquer un ami
     */
    public function block($id)
    {
        $user = Auth::user();
        
        $friend = Friend::where(function ($query) use ($user, $id) {
            $query->where('user_id', $user->id)
                  ->where('friend_id', $id);
        })->orWhere(function ($query) use ($user, $id) {
            $query->where('user_id', $id)
                  ->where('friend_id', $user->id);
        })->first();

        if (!$friend) {
            return response()->json([
                'success' => false,
                'message' => 'Friend relationship not found'
            ], 404);
        }

        $friend->update(['status' => Friend::STATUS_BLOCKED]);

        return response()->json([
            'success' => true,
            'message' => 'User blocked successfully'
        ]);
    }

    /**
     * Supprimer ou bloquer un ami
     */
    public function destroy($id)
    {
        $user = Auth::user();
        
        $friend = Friend::where(function ($query) use ($user, $id) {
            $query->where('user_id', $user->id)
                  ->where('friend_id', $id);
        })->orWhere(function ($query) use ($user, $id) {
            $query->where('user_id', $id)
                  ->where('friend_id', $user->id);
        })->firstOrFail();

        $friend->delete();

        return response()->json([
            'success' => true,
            'message' => 'Friend relationship removed successfully'
        ]);
    }

    /**
     * Lister les invitations d'amitié en attente
     */
    public function pendingRequests()
    {
        $user = Auth::user();
        
        $pendingRequests = Friend::with('user:id,name,username,email')
            ->where('friend_id', $user->id)
            ->where('status', Friend::STATUS_PENDING)
            ->orderBy('created_at', 'desc')
            ->paginate(20);

        return response()->json([
            'success' => true,
            'data' => $pendingRequests
        ]);
    }

    /**
     * Rechercher des utilisateurs pour ajouter en ami
     */
    public function searchUsers(Request $request)
    {
        $request->validate([
            'query' => 'required|string|min:2',
        ]);

        $user = Auth::user();
        $query = $request->query;

        $users = User::where('id', '!=', $user->id)
            ->where(function ($q) use ($query) {
                $q->where('name', 'like', "%{$query}%")
                  ->orWhere('username', 'like', "%{$query}%")
                  ->orWhere('email', 'like', "%{$query}%");
            })
            ->select('id', 'name', 'username', 'email')
            ->limit(10)
            ->get();

        return response()->json([
            'success' => true,
            'data' => $users
        ]);
    }
}
