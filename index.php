<?php
require_once 'config.php';
require_once 'includes/functions.php';
$page_title = 'Accueil';
$latest = $pdo->query("SELECT t.*, u.prenom, u.nom FROM trajet t JOIN utilisateur u ON u.id_utilisateur=t.id_utilisateur WHERE t.statut='ouvert' AND t.date_trajet >= CURDATE() AND t.places_disponibles > 0 ORDER BY t.date_trajet, t.heure_depart LIMIT 3")->fetchAll();
require 'includes/header.php';
?>
<section class="hero">
    <div class="hero-copy">
        <span class="eyebrow">LE COVOITURAGE UNIVERSITAIRE</span>
        <h1>La route vers<br><span>l'université,</span><br>à plusieurs.</h1>
        <p>Trouve un trajet, partage les frais et voyage avec d'autres étudiants en toute simplicité.</p>
        <div class="hero-actions"><a class="btn btn-primary" href="search.php">Trouver un trajet</a><a class="btn btn-light" href="<?= user() ? 'publish.php' : 'register.php' ?>">Proposer un trajet</a></div>
        <div class="hero-note"><span class="online-dot"></span> Une communauté étudiante, des trajets mieux organisés.</div>
    </div>
    <div class="hero-visual">
        <div class="visual-card card-route"><span class="route-icon">↗</span><div><small>TRAJET DU JOUR</small><strong>Monastir → Faculté</strong><small>Places disponibles · Réservation simple</small></div></div>
        <div class="road-art"><div class="road-line"></div><div class="car">🚙</div><span class="pin pin-a">●</span><span class="pin pin-b">●</span></div>
        <div class="floating-stat"><strong>UniRide</strong><span>Partage la route, pas les soucis.</span></div>
    </div>
</section>
<section class="search-panel">
    <div><span class="eyebrow">COMMENCE TON VOYAGE</span><h2>Où veux-tu aller ?</h2></div>
    <form class="search-form" action="search.php" method="get">
        <label>Départ<input name="depart" placeholder="Ville de départ"></label>
        <label>Destination<input name="arrivee" placeholder="Destination"></label>
        <label>Date<input type="date" name="date" min="<?= date('Y-m-d') ?>"></label>
        <button class="btn btn-primary" type="submit">Rechercher</button>
    </form>
</section>
<section class="section">
    <div class="section-heading"><div><span class="eyebrow">DÉCOUVRIR</span><h2>Les prochains trajets</h2></div><a class="text-link" href="search.php">Voir tous les trajets →</a></div>
    <div class="trip-grid">
    <?php if (!$latest): ?><div class="empty-state">Aucun trajet publié pour le moment. Reviens bientôt ou propose le premier trajet !</div>
    <?php else: foreach ($latest as $t): ?>
        <article class="trip-card"><div class="trip-top"><span class="tag">Ouvert</span><strong><?= number_format((float)$t['prix'], 2) ?> DT</strong></div><div class="trip-route"><div><i></i><strong><?= e($t['ville_depart']) ?></strong></div><div><i></i><strong><?= e($t['ville_arrivee']) ?></strong></div></div><div class="trip-meta"><span>📅 <?= e(date('d/m/Y', strtotime($t['date_trajet']))) ?></span><span>🕒 <?= e(substr($t['heure_depart'],0,5)) ?></span></div><div class="trip-bottom"><span>Conducteur : <?= e($t['prenom'].' '.$t['nom']) ?></span><a href="search.php" class="text-link">Détails →</a></div></article>
    <?php endforeach; endif; ?>
    </div>
</section>
<section class="steps section"><div class="section-heading"><div><span class="eyebrow">SIMPLE ET RAPIDE</span><h2>Comment ça marche ?</h2></div></div><div class="step-grid"><article><b>01</b><h3>Inscris-toi</h3><p>Crée ton compte étudiant pour rejoindre la communauté UniRide.</p></article><article><b>02</b><h3>Trouve ou publie</h3><p>Recherche un trajet ou partage les places libres de ta voiture.</p></article><article><b>03</b><h3>Voyage ensemble</h3><p>Envoie une demande, confirme ton trajet et partage la route.</p></article></div></section>
<?php require 'includes/footer.php'; ?>
