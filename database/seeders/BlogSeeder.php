<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Article;
use App\Models\Comment;
use App\Models\Friend;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class BlogSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Créer des utilisateurs de test
        $users = [
            [
                'name' => 'John Doe',
                'username' => 'johndoe',
                'phone' => '+1234567890',
                'email' => 'john@example.com',
                'password' => Hash::make('password123'),
            ],
            [
                'name' => 'Jane Smith',
                'username' => 'janesmith',
                'phone' => '+1234567891',
                'email' => 'jane@example.com',
                'password' => Hash::make('password123'),
            ],
            [
                'name' => 'Bob Wilson',
                'username' => 'bobwilson',
                'phone' => '+1234567892',
                'email' => 'bob@example.com',
                'password' => Hash::make('password123'),
            ],
        ];

        foreach ($users as $userData) {
            User::create($userData);
        }

        // Créer des articles de test
        $articles = [
            [
                'user_id' => 1,
                'title' => 'Mon premier article de blog',
                'content' => 'Ceci est mon premier article de blog personnel. Je suis ravi de partager mes pensées avec vous !',
                'visibility' => 'public',
                'allow_comments' => true,
                'scheduled_at' => null,
            ],
            [
                'user_id' => 1,
                'title' => 'Mes réflexions privées',
                'content' => 'Cet article est privé et ne sera visible que par mes amis.',
                'visibility' => 'private',
                'allow_comments' => false,
                'scheduled_at' => null,
            ],
            [
                'user_id' => 2,
                'title' => 'Les bienfaits de la lecture',
                'content' => 'La lecture est une activité merveilleuse qui enrichit notre esprit et notre vocabulaire. Je recommande de lire au moins 30 minutes par jour.',
                'visibility' => 'public',
                'allow_comments' => true,
                'scheduled_at' => null,
            ],
            [
                'user_id' => 2,
                'title' => 'Article programmé pour demain',
                'content' => 'Cet article sera publié demain grâce à la fonctionnalité de programmation.',
                'visibility' => 'public',
                'allow_comments' => true,
                'scheduled_at' => now()->addDay(),
            ],
            [
                'user_id' => 3,
                'title' => 'Mes voyages autour du monde',
                'content' => 'J\'ai eu la chance de voyager dans de nombreux pays. Chaque voyage m\'a appris quelque chose de nouveau sur les cultures et les gens.',
                'visibility' => 'public',
                'allow_comments' => true,
                'scheduled_at' => null,
            ],
        ];

        foreach ($articles as $articleData) {
            Article::create($articleData);
        }

        // Créer des commentaires de test
        $comments = [
            [
                'article_id' => 1,
                'user_id' => 2,
                'content' => 'Félicitations pour ton premier article ! C\'est un bon début.',
            ],
            [
                'article_id' => 1,
                'user_id' => 3,
                'content' => 'J\'ai hâte de lire tes prochains articles !',
            ],
            [
                'article_id' => 3,
                'user_id' => 1,
                'content' => 'Je suis d\'accord, la lecture est vraiment importante. Merci pour ce rappel !',
            ],
            [
                'article_id' => 3,
                'user_id' => 3,
                'content' => 'Quels livres recommandes-tu en particulier ?',
            ],
            [
                'article_id' => 5,
                'user_id' => 1,
                'content' => 'Tes voyages ont l\'air passionnants ! Quel pays t\'a le plus marqué ?',
            ],
            [
                'article_id' => 5,
                'user_id' => 2,
                'content' => 'J\'aimerais beaucoup voyager aussi. As-tu des conseils pour commencer ?',
            ],
        ];

        foreach ($comments as $commentData) {
            Comment::create($commentData);
        }

        // Créer des relations d'amitié de test
        $friendships = [
            [
                'user_id' => 1,
                'friend_id' => 2,
                'status' => 'accepted',
            ],
            [
                'user_id' => 1,
                'friend_id' => 3,
                'status' => 'pending',
            ],
            [
                'user_id' => 2,
                'friend_id' => 3,
                'status' => 'accepted',
            ],
        ];

        foreach ($friendships as $friendshipData) {
            Friend::create($friendshipData);
        }

        $this->command->info('Blog test data seeded successfully!');
        $this->command->info('Test users created:');
        $this->command->info('- john@example.com (password: password123)');
        $this->command->info('- jane@example.com (password: password123)');
        $this->command->info('- bob@example.com (password: password123)');
        $this->command->info('OTP for all users: 1111');
    }
}
