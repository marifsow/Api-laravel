# API Documentation - Blog Personnel Laravel

## Vue d'ensemble

Cette API REST sécurisée par Sanctum permet de gérer un blog personnel avec système d'amis et commentaires.

## Base URL
```
http://localhost:8000/api
```

## Authentification

L'API utilise Laravel Sanctum pour l'authentification. Les tokens doivent être inclus dans le header :
```
Authorization: Bearer {token}
```

## Endpoints

### Authentification

#### POST /register
Inscription d'un nouvel utilisateur.

**Body:**
```json
{
    "name": "John Doe",
    "username": "johndoe",
    "phone": "+1234567890",
    "email": "john@example.com",
    "password": "password123"
}
```

**Response:**
```json
{
    "success": true,
    "message": "User registered successfully",
    "user": {
        "id": 1,
        "name": "John Doe",
        "username": "johndoe",
        "email": "john@example.com",
        "phone": "+1234567890"
    }
}
```

#### POST /login
Connexion avec OTP (code de développement: 1111).

**Body:**
```json
{
    "email": "john@example.com",
    "otp": "1111"
}
```

**Response:**
```json
{
    "success": true,
    "message": "Login successful",
    "token": "1|abc123...",
    "user": {
        "id": 1,
        "name": "John Doe",
        "username": "johndoe",
        "email": "john@example.com",
        "phone": "+1234567890"
    }
}
```

#### POST /logout
Déconnexion (supprime le token actuel).

**Headers:** `Authorization: Bearer {token}`

**Response:**
```json
{
    "success": true,
    "message": "Logged out successfully"
}
```

### Articles

#### GET /articles
Lister tous les articles visibles pour l'utilisateur connecté.

**Headers:** `Authorization: Bearer {token}`

**Query Parameters:**
- `page` (optional): Numéro de page pour la pagination

**Response:**
```json
{
    "success": true,
    "data": {
        "current_page": 1,
        "data": [
            {
                "id": 1,
                "title": "Mon premier article",
                "content": "Contenu de l'article...",
                "visibility": "public",
                "allow_comments": true,
                "scheduled_at": null,
                "created_at": "2024-01-01T00:00:00.000000Z",
                "user": {
                    "id": 1,
                    "name": "John Doe",
                    "username": "johndoe"
                }
            }
        ],
        "per_page": 10,
        "total": 1
    }
}
```

#### POST /articles
Créer un nouvel article.

**Headers:** `Authorization: Bearer {token}`

**Body:**
```json
{
    "title": "Mon nouvel article",
    "content": "Contenu de l'article...",
    "visibility": "public",
    "allow_comments": true,
    "scheduled_at": "2024-01-15T10:00:00Z"
}
```

**Response:**
```json
{
    "success": true,
    "message": "Article created successfully",
    "data": {
        "id": 2,
        "title": "Mon nouvel article",
        "content": "Contenu de l'article...",
        "visibility": "public",
        "allow_comments": true,
        "scheduled_at": "2024-01-15T10:00:00.000000Z",
        "user": {
            "id": 1,
            "name": "John Doe",
            "username": "johndoe"
        }
    }
}
```

#### GET /articles/{id}
Afficher un article spécifique.

**Headers:** `Authorization: Bearer {token}`

**Response:**
```json
{
    "success": true,
    "data": {
        "id": 1,
        "title": "Mon premier article",
        "content": "Contenu de l'article...",
        "visibility": "public",
        "allow_comments": true,
        "scheduled_at": null,
        "created_at": "2024-01-01T00:00:00.000000Z",
        "user": {
            "id": 1,
            "name": "John Doe",
            "username": "johndoe"
        },
        "comments": [
            {
                "id": 1,
                "content": "Excellent article !",
                "created_at": "2024-01-01T01:00:00.000000Z",
                "user": {
                    "id": 2,
                    "name": "Jane Smith",
                    "username": "janesmith"
                }
            }
        ]
    }
}
```

#### PUT /articles/{id}
Modifier un article.

**Headers:** `Authorization: Bearer {token}`

**Body:**
```json
{
    "title": "Titre modifié",
    "content": "Contenu modifié...",
    "visibility": "private"
}
```

**Response:**
```json
{
    "success": true,
    "message": "Article updated successfully",
    "data": {
        "id": 1,
        "title": "Titre modifié",
        "content": "Contenu modifié...",
        "visibility": "private",
        "allow_comments": true,
        "scheduled_at": null,
        "user": {
            "id": 1,
            "name": "John Doe",
            "username": "johndoe"
        }
    }
}
```

#### DELETE /articles/{id}
Supprimer un article.

**Headers:** `Authorization: Bearer {token}`

**Response:**
```json
{
    "success": true,
    "message": "Article deleted successfully"
}
```

#### GET /articles/my
Lister les articles de l'utilisateur connecté.

**Headers:** `Authorization: Bearer {token}`

**Response:**
```json
{
    "success": true,
    "data": {
        "current_page": 1,
        "data": [
            {
                "id": 1,
                "title": "Mon article privé",
                "content": "Contenu privé...",
                "visibility": "private",
                "allow_comments": true,
                "scheduled_at": null,
                "created_at": "2024-01-01T00:00:00.000000Z",
                "user": {
                    "id": 1,
                    "name": "John Doe",
                    "username": "johndoe"
                }
            }
        ],
        "per_page": 10,
        "total": 1
    }
}
```

### Commentaires

#### POST /comments
Ajouter un commentaire à un article.

**Headers:** `Authorization: Bearer {token}`

**Body:**
```json
{
    "article_id": 1,
    "content": "Excellent article !"
}
```

**Response:**
```json
{
    "success": true,
    "message": "Comment added successfully",
    "data": {
        "id": 1,
        "article_id": 1,
        "user_id": 2,
        "content": "Excellent article !",
        "created_at": "2024-01-01T01:00:00.000000Z",
        "user": {
            "id": 2,
            "name": "Jane Smith",
            "username": "janesmith"
        }
    }
}
```

#### DELETE /comments/{id}
Supprimer un commentaire.

**Headers:** `Authorization: Bearer {token}`

**Response:**
```json
{
    "success": true,
    "message": "Comment deleted successfully"
}
```

#### GET /articles/{articleId}/comments
Lister les commentaires d'un article.

**Headers:** `Authorization: Bearer {token}`

**Response:**
```json
{
    "success": true,
    "data": {
        "current_page": 1,
        "data": [
            {
                "id": 1,
                "content": "Excellent article !",
                "created_at": "2024-01-01T01:00:00.000000Z",
                "user": {
                    "id": 2,
                    "name": "Jane Smith",
                    "username": "janesmith"
                }
            }
        ],
        "per_page": 20,
        "total": 1
    }
}
```

#### GET /comments/my
Lister les commentaires de l'utilisateur connecté.

**Headers:** `Authorization: Bearer {token}`

**Response:**
```json
{
    "success": true,
    "data": {
        "current_page": 1,
        "data": [
            {
                "id": 1,
                "content": "Excellent article !",
                "created_at": "2024-01-01T01:00:00.000000Z",
                "article": {
                    "id": 1,
                    "title": "Mon premier article"
                },
                "user": {
                    "id": 2,
                    "name": "Jane Smith",
                    "username": "janesmith"
                }
            }
        ],
        "per_page": 20,
        "total": 1
    }
}
```

### Amis

#### POST /friends
Envoyer une invitation d'amitié.

**Headers:** `Authorization: Bearer {token}`

**Body:**
```json
{
    "friend_id": 2
}
```

**Response:**
```json
{
    "success": true,
    "message": "Friend request sent successfully",
    "data": {
        "id": 1,
        "user_id": 1,
        "friend_id": 2,
        "status": "pending",
        "created_at": "2024-01-01T00:00:00.000000Z",
        "friend": {
            "id": 2,
            "name": "Jane Smith",
            "username": "janesmith",
            "email": "jane@example.com"
        }
    }
}
```

#### GET /friends
Lister les amis de l'utilisateur connecté.

**Headers:** `Authorization: Bearer {token}`

**Response:**
```json
{
    "success": true,
    "data": {
        "current_page": 1,
        "data": [
            {
                "id": 1,
                "user_id": 1,
                "friend_id": 2,
                "status": "accepted",
                "created_at": "2024-01-01T00:00:00.000000Z",
                "friend": {
                    "id": 2,
                    "name": "Jane Smith",
                    "username": "janesmith",
                    "email": "jane@example.com"
                }
            }
        ],
        "per_page": 20,
        "total": 1
    }
}
```

#### DELETE /friends/{id}
Supprimer ou bloquer un ami.

**Headers:** `Authorization: Bearer {token}`

**Response:**
```json
{
    "success": true,
    "message": "Friend relationship removed successfully"
}
```

#### POST /friends/{id}/accept
Accepter une invitation d'amitié.

**Headers:** `Authorization: Bearer {token}`

**Response:**
```json
{
    "success": true,
    "message": "Friend request accepted successfully",
    "data": {
        "id": 1,
        "user_id": 1,
        "friend_id": 2,
        "status": "accepted",
        "user": {
            "id": 1,
            "name": "John Doe",
            "username": "johndoe",
            "email": "john@example.com"
        }
    }
}
```

#### POST /friends/{id}/reject
Refuser une invitation d'amitié.

**Headers:** `Authorization: Bearer {token}`

**Response:**
```json
{
    "success": true,
    "message": "Friend request rejected successfully"
}
```

#### POST /friends/{id}/block
Bloquer un ami.

**Headers:** `Authorization: Bearer {token}`

**Response:**
```json
{
    "success": true,
    "message": "User blocked successfully"
}
```

#### GET /friends/pending
Lister les invitations d'amitié en attente.

**Headers:** `Authorization: Bearer {token}`

**Response:**
```json
{
    "success": true,
    "data": {
        "current_page": 1,
        "data": [
            {
                "id": 1,
                "user_id": 1,
                "friend_id": 2,
                "status": "pending",
                "created_at": "2024-01-01T00:00:00.000000Z",
                "user": {
                    "id": 1,
                    "name": "John Doe",
                    "username": "johndoe",
                    "email": "john@example.com"
                }
            }
        ],
        "per_page": 20,
        "total": 1
    }
}
```

#### GET /friends/search
Rechercher des utilisateurs pour ajouter en ami.

**Headers:** `Authorization: Bearer {token}`

**Query Parameters:**
- `query` (required): Terme de recherche

**Response:**
```json
{
    "success": true,
    "data": [
        {
            "id": 2,
            "name": "Jane Smith",
            "username": "janesmith",
            "email": "jane@example.com"
        }
    ]
}
```

## Codes d'erreur

- `400` - Bad Request (données invalides)
- `401` - Unauthorized (authentification requise)
- `403` - Forbidden (accès refusé)
- `404` - Not Found (ressource introuvable)
- `422` - Unprocessable Entity (validation échouée)

## Exemples d'utilisation avec cURL

### Inscription
```bash
curl -X POST http://localhost:8000/api/register \
  -H "Content-Type: application/json" \
  -d '{
    "name": "John Doe",
    "username": "johndoe",
    "email": "john@example.com",
    "password": "password123"
  }'
```

### Connexion
```bash
curl -X POST http://localhost:8000/api/login \
  -H "Content-Type: application/json" \
  -d '{
    "email": "john@example.com",
    "otp": "1111"
  }'
```

### Créer un article
```bash
curl -X POST http://localhost:8000/api/articles \
  -H "Content-Type: application/json" \
  -H "Authorization: Bearer 1|abc123..." \
  -d '{
    "title": "Mon article",
    "content": "Contenu de l'article...",
    "visibility": "public"
  }'
```

### Lister les articles
```bash
curl -X GET http://localhost:8000/api/articles \
  -H "Authorization: Bearer 1|abc123..."
```

## Installation et configuration

1. Cloner le projet
2. Installer les dépendances : `composer install`
3. Copier le fichier `.env.example` vers `.env`
4. Configurer la base de données dans `.env`
5. Générer la clé d'application : `php artisan key:generate`
6. Exécuter les migrations : `php artisan migrate`
7. Exécuter les seeders : `php artisan db:seed`
8. Démarrer le serveur : `php artisan serve`

## Base de données

Le projet utilise SQLite par défaut pour le développement. Pour la production, configurez PostgreSQL ou MySQL dans le fichier `.env`.

## Sécurité

- Authentification via Laravel Sanctum
- Validation des données avec Form Requests
- Middleware de vérification des amitiés pour les articles privés
- Protection CSRF pour les routes web
- Rate limiting sur les routes API
