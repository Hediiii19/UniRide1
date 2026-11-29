<?php
require_once 'config.php'; require_once 'includes/functions.php';
if (user()) redirect('profile.php');
$error='';
if ($_SERVER['REQUEST_METHOD']==='POST') {
    $q=$pdo->prepare("SELECT * FROM utilisateur WHERE email=?"); $q->execute([strtolower(trim($_POST['email']??''))]); $u=$q->fetch();
    if (!$u || !password_verify($_POST['password']??'', $u['mot_de_passe'])) $error='E-mail ou mot de passe incorrect.';
    elseif ($u['statut']==='suspendu') $error='Ton compte est suspendu. Contacte l’administration.';
    elseif ($u['statut']!=='actif' && $u['role']!=='administrateur') $error='Ton compte est en attente de validation.';
    else { $_SESSION['user']=['id'=>$u['id_utilisateur'],'nom'=>$u['nom'],'prenom'=>$u['prenom'],'email'=>$u['email'],'role'=>$u['role']]; redirect('profile.php'); }
}
$page_title='Connexion'; require 'includes/header.php';
?>
<section class="auth-layout"><div class="auth-aside"><span class="eyebrow">HEUREUX DE TE REVOIR</span><h1>Ton prochain trajet commence ici.</h1><p>Connecte-toi pour gérer tes trajets et tes réservations.</p></div><div class="form-card"><h2>Connexion</h2><p class="muted">Accède à ton espace UniRide.</p><?php if($error): ?><div class="alert error"><?= e($error) ?></div><?php endif; ?>
<form method="post" class="form-grid"><label class="full">Adresse e-mail<input type="email" name="email" required></label><label class="full">Mot de passe<input type="password" name="password" required></label><button class="btn btn-primary full">Se connecter</button></form><p class="form-foot">Pas encore de compte ? <a href="register.php">Inscris-toi</a></p></div></section>
<?php require 'includes/footer.php'; ?>
