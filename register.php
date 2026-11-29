<?php
require_once 'config.php'; require_once 'includes/functions.php';
if (user()) redirect('profile.php');
$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nom = trim($_POST['nom'] ?? ''); $prenom = trim($_POST['prenom'] ?? '');
    $email = strtolower(trim($_POST['email'] ?? '')); $tel = trim($_POST['telephone'] ?? '');
    $pass = $_POST['password'] ?? ''; $confirm = $_POST['confirm'] ?? '';
    if (!$nom || !$prenom || !$email || !$pass) $errors[] = 'Tous les champs obligatoires doivent être remplis.';
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'Adresse e-mail invalide.';
    if (strlen($pass) < 8) $errors[] = 'Le mot de passe doit contenir au moins 8 caractères.';
    if ($pass !== $confirm) $errors[] = 'Les mots de passe ne correspondent pas.';
    if (!$errors) {
        $q = $pdo->prepare("SELECT id_utilisateur FROM utilisateur WHERE email=?"); $q->execute([$email]);
        if ($q->fetch()) $errors[] = 'Cette adresse e-mail est déjà utilisée.';
        else {
            $q = $pdo->prepare("INSERT INTO utilisateur(nom,prenom,email,mot_de_passe,telephone,role,statut) VALUES(?,?,?,?,?,'etudiant','en_attente')");
            $q->execute([$nom,$prenom,$email,password_hash($pass,PASSWORD_DEFAULT),$tel]);
            flash('Compte créé. Il sera accessible après validation par l’administrateur.');
            redirect('login.php');
        }
    }
}
$page_title='Inscription'; require 'includes/header.php';
?>
<section class="auth-layout"><div class="auth-aside"><span class="eyebrow">BIENVENUE À BORD</span><h1>Rejoins la communauté UniRide.</h1><p>Des trajets partagés, des rencontres et une façon plus simple de rejoindre ton établissement.</p></div><div class="form-card"><h2>Créer un compte</h2><p class="muted">Inscris-toi avec ton adresse e-mail universitaire.</p>
<?php foreach($errors as $err): ?><div class="alert error"><?= e($err) ?></div><?php endforeach; ?>
<form method="post" class="form-grid">
<label>Nom<input name="nom" required value="<?= e($_POST['nom']??'') ?>"></label><label>Prénom<input name="prenom" required value="<?= e($_POST['prenom']??'') ?>"></label>
<label class="full">E-mail universitaire<input type="email" name="email" required value="<?= e($_POST['email']??'') ?>"></label>
<label class="full">Téléphone<input name="telephone" value="<?= e($_POST['telephone']??'') ?>"></label>
<label>Mot de passe<input type="password" name="password" minlength="8" required></label><label>Confirmer<input type="password" name="confirm" required></label>
<button class="btn btn-primary full" type="submit">Créer mon compte</button></form><p class="form-foot">Déjà inscrit ? <a href="login.php">Connecte-toi</a></p></div></section>
<?php require 'includes/footer.php'; ?>
