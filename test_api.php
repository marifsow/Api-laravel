<?php

// Script de test simple pour l'API Blog Personnel

$baseUrl = 'http://localhost:8000/api';

echo "=== Test de l'API Blog Personnel ===\n\n";

// Test 1: Inscription
echo "1. Test d'inscription...\n";
$registerData = [
    'name' => 'Test User',
    'username' => 'testuser',
    'email' => 'test@example.com',
    'password' => 'password123',
    'phone' => '+1234567890'
];

$ch = curl_init();
curl_setopt($ch, CURLOPT_URL, $baseUrl . '/register');
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($registerData));
curl_setopt($ch, CURLOPT_HTTPHEADER, ['Content-Type: application/json']);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);

$response = curl_exec($ch);
$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
curl_close($ch);

echo "Code HTTP: $httpCode\n";
echo "Réponse: " . $response . "\n\n";

// Test 2: Connexion
echo "2. Test de connexion...\n";
$loginData = [
    'email' => 'test@example.com',
    'otp' => '1111'
];

$ch = curl_init();
curl_setopt($ch, CURLOPT_URL, $baseUrl . '/login');
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($loginData));
curl_setopt($ch, CURLOPT_HTTPHEADER, ['Content-Type: application/json']);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);

$response = curl_exec($ch);
$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
curl_close($ch);

echo "Code HTTP: $httpCode\n";
$loginResponse = json_decode($response, true);
echo "Réponse: " . $response . "\n\n";

// Test 3: Créer un article (si connexion réussie)
if ($httpCode === 200 && isset($loginResponse['token'])) {
    echo "3. Test de création d'article...\n";
    $token = $loginResponse['token'];

    $articleData = [
        'title' => 'Mon premier article de test',
        'content' => 'Contenu de test pour vérifier l\'API.',
        'visibility' => 'public',
        'allow_comments' => true
    ];

    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, $baseUrl . '/articles');
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($articleData));
    curl_setopt($ch, CURLOPT_HTTPHEADER, [
        'Content-Type: application/json',
        'Authorization: Bearer ' . $token
    ]);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);

    $response = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);

    echo "Code HTTP: $httpCode\n";
    echo "Réponse: " . $response . "\n\n";

    // Test 4: Lister les articles
    echo "4. Test de liste des articles...\n";
    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, $baseUrl . '/articles');
    curl_setopt($ch, CURLOPT_HTTPGET, true);
    curl_setopt($ch, CURLOPT_HTTPHEADER, [
        'Authorization: Bearer ' . $token
    ]);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);

    $response = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);

    echo "Code HTTP: $httpCode\n";
    echo "Réponse: " . $response . "\n\n";
} else {
    echo "3. Impossible de tester la création d'article (connexion échouée)\n\n";
}

echo "=== Fin des tests ===\n";

