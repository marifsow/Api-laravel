# Blog Personnel API - Laravel 12.x

Une API REST complète pour un blog personnel avec système d'amis, articles, commentaires et authentification OTP.

## 🚀 Fonctionnalités

- **Authentification** : Inscription/Login avec OTP (code de développement: 1111)
- **Articles** : CRUD complet avec visibilité publique/privée et programmation
- **Commentaires** : Système de commentaires avec modération
- **Système d'amis** : Invitations, acceptation, blocage
- **API REST** : Endpoints complets avec validation
- **Sécurité** : Laravel Sanctum, middleware personnalisés
- **Base de données** : Support SQLite (dev) et PostgreSQL (prod)

## 📋 Prérequis

- PHP 8.2+
- Composer
- SQLite (développement) ou PostgreSQL (production)
- Docker (optionnel)

## 🛠️ Installation

### Installation locale

1. **Cloner le projet**
   ```bash
   git clone <repository-url>
   cd blog-api-new
   ```

2. **Installer les dépendances**
   ```bash
   composer install
   ```

3. **Configuration de l'environnement**
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

4. **Configuration de la base de données**
   
   Pour SQLite (développement) :
   ```bash
   touch database/database.sqlite
   ```
   
   Pour PostgreSQL, configurez dans `.env` :
   ```env
   DB_CONNECTION=pgsql
   DB_HOST=127.0.0.1
   DB_PORT=5432
   DB_DATABASE=blog_api
   DB_USERNAME=your_username
   DB_PASSWORD=your_password
   ```

5. **Exécuter les migrations et seeders**
   ```bash
   php artisan migrate
   php artisan db:seed
   ```

6. **Démarrer le serveur**
   ```bash
   php artisan serve
   ```

### Installation avec Docker

1. **Cloner le projet**
   ```bash
   git clone <repository-url>
   cd blog-api-new
   ```

2. **Configurer l'environnement**
   ```bash
   cp .env.example .env
   ```

3. **Modifier la configuration de la base de données dans `.env`**
   ```env
   DB_CONNECTION=pgsql
   DB_HOST=db
   DB_PORT=5432
   DB_DATABASE=blog_api
   DB_USERNAME=blog_user
   DB_PASSWORD=blog_password
   ```

4. **Démarrer les conteneurs**
   ```bash
   docker-compose up -d
   ```

5. **Installer les dépendances et configurer l'application**
   ```bash
   docker-compose exec app composer install
   docker-compose exec app php artisan key:generate
   docker-compose exec app php artisan migrate
   docker-compose exec app php artisan db:seed
   ```

## 📚 Documentation API

Consultez le fichier [API_DOCUMENTATION.md](API_DOCUMENTATION.md) pour la documentation complète de l'API.

### Endpoints principaux

- `POST /api/register` - Inscription
- `POST /api/login` - Connexion (OTP: 1111)
- `POST /api/logout` - Déconnexion
- `GET /api/articles` - Lister les articles
- `POST /api/articles` - Créer un article
- `PUT /api/articles/{id}` - Modifier un article
- `DELETE /api/articles/{id}` - Supprimer un article
- `POST /api/comments` - Ajouter un commentaire
- `DELETE /api/comments/{id}` - Supprimer un commentaire
- `POST /api/friends` - Envoyer invitation d'amitié
- `GET /api/friends` - Lister les amis
- `DELETE /api/friends/{id}` - Supprimer un ami

## 🗄️ Structure de la base de données

### Tables principales

- **users** : Utilisateurs du système
- **articles** : Articles du blog
- **comments** : Commentaires sur les articles
- **friends** : Relations d'amitié entre utilisateurs

### Relations

- Un utilisateur peut avoir plusieurs articles
- Un article peut avoir plusieurs commentaires
- Un utilisateur peut avoir plusieurs amis
- Les articles peuvent être publics ou privés

## 🔧 Configuration

### Variables d'environnement importantes

```env
APP_NAME="Blog Personnel API"
APP_ENV=local
APP_DEBUG=true
APP_URL=http://localhost:8000

DB_CONNECTION=sqlite
DB_DATABASE=database/database.sqlite

SANCTUM_STATEFUL_DOMAINS=localhost:3000,localhost:8000
```

### Middleware personnalisés

- `check.friendship` : Vérifie si l'utilisateur peut voir l'article d'un ami
- `check.age` : Exemple de middleware personnalisé

## 🧪 Tests

```bash
php artisan test
```

## 📦 Déploiement

### Production avec Docker

1. **Configurer l'environnement de production**
   ```bash
   cp .env.example .env
   # Modifier les variables pour la production
   ```

2. **Construire et démarrer les conteneurs**
   ```bash
   docker-compose -f docker-compose.yml up -d --build
   ```

3. **Configurer l'application**
   ```bash
   docker-compose exec app php artisan key:generate
   docker-compose exec app php artisan migrate --force
   docker-compose exec app php artisan config:cache
   docker-compose exec app php artisan route:cache
   ```

### Production sans Docker

1. **Configurer le serveur web (Nginx/Apache)**
2. **Configurer la base de données PostgreSQL**
3. **Exécuter les commandes de déploiement**
   ```bash
   composer install --optimize-autoloader --no-dev
   php artisan key:generate
   php artisan migrate --force
   php artisan config:cache
   php artisan route:cache
   ```

## 🔒 Sécurité

- Authentification via Laravel Sanctum
- Validation des données avec Form Requests
- Protection CSRF pour les routes web
- Rate limiting sur les routes API
- Middleware de vérification des amitiés

## 🤝 Contribution

1. Fork le projet
2. Créer une branche pour votre fonctionnalité
3. Commiter vos changements
4. Pousser vers la branche
5. Ouvrir une Pull Request

## 📄 Licence

Ce projet est sous licence MIT. Voir le fichier `LICENSE` pour plus de détails.

## 🆘 Support

Pour toute question ou problème, veuillez ouvrir une issue sur GitHub.

---

**Développé avec ❤️ en Laravel 12.x**
