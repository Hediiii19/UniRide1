<?php
// === InfinityFree : remplace par les valeurs de ton panneau (MySQL Databases) ===
$host     = 'sql110.infinityfree.com';
$dbname   = 'if0_XXXXXXXX_uniride';   // nom complet de la base, avec le préfixe
$username = 'if0_XXXXXXXX';
$password = 'TON_NOUVEAU_MOT_DE_PASSE';

try {
    $pdo = new PDO(
        "mysql:host=$host;dbname=$dbname;charset=utf8mb4",
        $username,
        $password,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false
        ]
    );
} catch (PDOException $e) {
    http_response_code(500);
    die("Connexion à la base de données indisponible.");
}
