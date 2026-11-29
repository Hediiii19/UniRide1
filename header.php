<?php require_once __DIR__ . '/functions.php'; ?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= isset($page_title) ? e($page_title) . ' | ' : '' ?>UniRide</title>
    <link rel="stylesheet" href="assets/style.css">
    <script src="assets/app.js" defer></script>
</head>
<body>
<header class="topbar">
    <a class="brand" href="index.php"><span class="brand-mark">U</span> UniRide</a>
    <button class="menu-toggle" id="menuToggle" aria-label="Ouvrir le menu">☰</button>
    <nav class="nav" id="mainNav">
        <a href="index.php">Accueil</a>
        <a href="search.php">Trouver un trajet</a>
        <?php if (user()): ?>
            <a href="publish.php">Publier</a>
            <a href="reservations.php">Réservations</a>
            <?php if ((user()['role'] ?? '') === 'administrateur'): ?><a href="admin.php">Administration</a><?php endif; ?>
            <a class="nav-user" href="profile.php"><?= e(user()['prenom']) ?></a>
            <a class="nav-login" href="logout.php">Déconnexion</a>
        <?php else: ?>
            <a href="login.php">Connexion</a>
            <a class="nav-cta" href="register.php">S'inscrire</a>
        <?php endif; ?>
    </nav>
</header>
<main class="container">
<?php if (!empty($_SESSION['flash'])): $f = $_SESSION['flash']; unset($_SESSION['flash']); ?>
    <div class="alert <?= e($f['type']) ?>"><?= e($f['message']) ?></div>
<?php endif; ?>
