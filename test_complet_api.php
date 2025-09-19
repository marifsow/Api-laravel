<?php

// Script de test complet pour l'API Blog Personnel
error_reporting(E_ALL);
ini_set('display_errors', 1);

$baseUrl = 'http://localhost:8000/api';
$token = null;
$userId = null;

echo "=== TEST COMPLET DE L'API BLOG PERSONNEL ===\n\n";

// Fonction pour faire des requêtes HTTP
function makeRequest($url, $method = 'GET', $data = null, $headers = []) {
    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, $url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_TIMEOUT, 30);
    
    if ($method === 'POST') {
        curl_setopt($ch, CURLOPT_POST, true);
        if ($data) {
            curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
        }
    } elseif ($method === 'PUT') {
        curl_setopt($ch, CURLOPT_CUSTOMREQUEST, 'PUT');
        if ($data) {
            curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
        }
    } elseif ($method === 'DELETE') {
        curl_setopt($ch, CURLOPT_CUSTOMREQUEST, 'DELETE');
    }
    
    $defaultHeaders = ['Content-Type: application/json'];
    curl_setopt($ch, CURLOPT_HTTPHEADER, array_merge($defaultHeaders, $headers));
    
    $response = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    $error = curl_error($ch);
    curl_close($ch);
    
    if ($error) {
        return ['error' => $error, 'http_code' => 0];
    }
    
    return [
        'http_code' => $httpCode,
        'response' => $response,
        'data' => json_decode($response, true)
    ];
}

// Test 1: Vérification de la connectivité
echo "1. Vérification de la connectivité...\n";
$result = makeRequest($baseUrl . '/articles');
echo "Code HTTP: " . $result['http_code'] . "\n";
if ($result['http_code'] === 401) {
    echo "✓ API accessible (401 attendu pour route protégée)\n";
} else {
    echo "✗ Problème de connectivité\n";
    echo "Réponse: " . $result['response'] . "\n";
}
echo "\n";

// Test 2: Inscription d'un utilisateur
echo "2. Test d'inscription...\n";
$registerData = [
    'name' => 'Test User',
    'username' => 'testuser',
    'email' => 'test@example.com',
    'password' => 'password123',
    'phone' => '+1234567890'
];

$result = makeRequest($baseUrl . '/register', 'POST', $registerData);
echo "Code HTTP: " . $result['http_code'] . "\n";
echo "Réponse: " . $result['response'] . "\n";

if ($result['http_code'] === 200 && isset($result['data']['success'])) {
    echo "✓ Inscription réussie\n";
    $userId = $result['data']['user']['id'] ?? null;
} else {
    echo "✗ Échec de l'inscription\n";
}
echo "\n";

// Test 3: Connexion avec OTP
echo "3. Test de connexion...\n";
$loginData = [
    'email' => 'test@example.com',
    'otp' => '1111'
];

$result = makeRequest($baseUrl . '/login', 'POST', $loginData);
echo "Code HTTP: " . $result['http_code'] . "\n";
echo "Réponse: " . $result['response'] . "\n";

if ($result['http_code'] === 200 && isset($result['data']['token'])) {
    echo "✓ Connexion réussie\n";
    $token = $result['data']['token'];
    $userId = $result['data']['user']['id'] ?? $userId;
} else {
    echo "✗ Échec de la connexion\n";
}
echo "\n";

if (!$token) {
    echo "❌ Impossible de continuer les tests sans token d'authentification\n";
    exit;
}

$authHeaders = ['Authorization: Bearer ' . $token];

// Test 4: Création d'un article
echo "4. Test de création d'article...\n";
$articleData = [
    'title' => 'Mon premier article de test',
    'content' => 'Contenu de test pour vérifier l\'API. Cet article contient du contenu de test.',
    'visibility' => 'public',
    'allow_comments' => true
];

$result = makeRequest($baseUrl . '/articles', 'POST', $articleData, $authHeaders);
echo "Code HTTP: " . $result['http_code'] . "\n";
echo "Réponse: " . $result['response'] . "\n";

$articleId = null;
if ($result['http_code'] === 200 && isset($result['data']['success'])) {
    echo "✓ Article créé avec succès\n";
    $articleId = $result['data']['data']['id'] ?? null;
} else {
    echo "✗ Échec de la création d'article\n";
}
echo "\n";

// Test 5: Lister les articles
echo "5. Test de liste des articles...\n";
$result = makeRequest($baseUrl . '/articles', 'GET', null, $authHeaders);
echo "Code HTTP: " . $result['http_code'] . "\n";
echo "Réponse: " . $result['response'] . "\n";

if ($result['http_code'] === 200 && isset($result['data']['success'])) {
    echo "✓ Liste des articles récupérée\n";
    $articlesCount = count($result['data']['data']['data'] ?? []);
    echo "Nombre d'articles: " . $articlesCount . "\n";
} else {
    echo "✗ Échec de la récupération des articles\n";
}
echo "\n";

// Test 6: Récupérer un article spécifique
if ($articleId) {
    echo "6. Test de récupération d'article spécifique...\n";
    $result = makeRequest($baseUrl . '/articles/' . $articleId, 'GET', null, $authHeaders);
    echo "Code HTTP: " . $result['http_code'] . "\n";
    echo "Réponse: " . $result['response'] . "\n";
    
    if ($result['http_code'] === 200 && isset($result['data']['success'])) {
        echo "✓ Article spécifique récupéré\n";
    } else {
        echo "✗ Échec de la récupération de l'article spécifique\n";
    }
    echo "\n";
}

// Test 7: Mes articles
echo "7. Test de mes articles...\n";
$result = makeRequest($baseUrl . '/articles/my', 'GET', null, $authHeaders);
echo "Code HTTP: " . $result['http_code'] . "\n";
echo "Réponse: " . $result['response'] . "\n";

if ($result['http_code'] === 200 && isset($result['data']['success'])) {
    echo "✓ Mes articles récupérés\n";
} else {
    echo "✗ Échec de la récupération de mes articles\n";
}
echo "\n";

// Test 8: Création d'un commentaire
if ($articleId) {
    echo "8. Test de création de commentaire...\n";
    $commentData = [
        'article_id' => $articleId,
        'content' => 'Excellent article ! Très informatif.'
    ];
    
    $result = makeRequest($baseUrl . '/comments', 'POST', $commentData, $authHeaders);
    echo "Code HTTP: " . $result['http_code'] . "\n";
    echo "Réponse: " . $result['response'] . "\n";
    
    $commentId = null;
    if ($result['http_code'] === 200 && isset($result['data']['success'])) {
        echo "✓ Commentaire créé avec succès\n";
        $commentId = $result['data']['data']['id'] ?? null;
    } else {
        echo "✗ Échec de la création du commentaire\n";
    }
    echo "\n";
    
    // Test 9: Lister les commentaires d'un article
    echo "9. Test de liste des commentaires...\n";
    $result = makeRequest($baseUrl . '/articles/' . $articleId . '/comments', 'GET', null, $authHeaders);
    echo "Code HTTP: " . $result['http_code'] . "\n";
    echo "Réponse: " . $result['response'] . "\n";
    
    if ($result['http_code'] === 200 && isset($result['data']['success'])) {
        echo "✓ Commentaires de l'article récupérés\n";
    } else {
        echo "✗ Échec de la récupération des commentaires\n";
    }
    echo "\n";
}

// Test 10: Recherche d'utilisateurs pour amis
echo "10. Test de recherche d'utilisateurs...\n";
$result = makeRequest($baseUrl . '/friends/search?query=test', 'GET', null, $authHeaders);
echo "Code HTTP: " . $result['http_code'] . "\n";
echo "Réponse: " . $result['response'] . "\n";

if ($result['http_code'] === 200 && isset($result['data']['success'])) {
    echo "✓ Recherche d'utilisateurs fonctionne\n";
} else {
    echo "✗ Échec de la recherche d'utilisateurs\n";
}
echo "\n";

// Test 11: Lister les amis
echo "11. Test de liste des amis...\n";
$result = makeRequest($baseUrl . '/friends', 'GET', null, $authHeaders);
echo "Code HTTP: " . $result['http_code'] . "\n";
echo "Réponse: " . $result['response'] . "\n";

if ($result['http_code'] === 200 && isset($result['data']['success'])) {
    echo "✓ Liste des amis récupérée\n";
} else {
    echo "✗ Échec de la récupération des amis\n";
}
echo "\n";

// Test 12: Déconnexion
echo "12. Test de déconnexion...\n";
$result = makeRequest($baseUrl . '/logout', 'POST', null, $authHeaders);
echo "Code HTTP: " . $result['http_code'] . "\n";
echo "Réponse: " . $result['response'] . "\n";

if ($result['http_code'] === 200 && isset($result['data']['success'])) {
    echo "✓ Déconnexion réussie\n";
} else {
    echo "✗ Échec de la déconnexion\n";
}
echo "\n";

echo "=== FIN DES TESTS ===\n";
echo "Résumé:\n";
echo "- Token d'authentification: " . ($token ? "✓ Obtenu" : "✗ Échec") . "\n";
echo "- Article créé: " . ($articleId ? "✓ ID: $articleId" : "✗ Échec") . "\n";
echo "- Tests d'API: Terminés\n";
