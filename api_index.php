<?php
// Renvoie en JSON l'utilisateur connecté et les 3 prochains trajets (utilisé par index.html)
require_once 'config.php';
require_once 'includes/functions.php';
header('Content-Type: application/json; charset=utf-8');

$trips = $pdo->query("SELECT t.ville_depart, t.ville_arrivee, t.date_trajet, t.heure_depart, t.prix, u.prenom, u.nom
    FROM trajet t JOIN utilisateur u ON u.id_utilisateur = t.id_utilisateur
    WHERE t.statut='ouvert' AND t.date_trajet >= CURDATE() AND t.places_disponibles > 0
    ORDER BY t.date_trajet, t.heure_depart LIMIT 3")->fetchAll();

$u = user();
echo json_encode([
    'user'  => $u ? ['prenom' => $u['prenom'], 'role' => $u['role']] : null,
    'trips' => $trips,
], JSON_UNESCAPED_UNICODE);
