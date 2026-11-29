<?php
require_once 'config.php'; require_once 'includes/functions.php'; require_login();
$uid=user()['id']; $message='';
if($_SERVER['REQUEST_METHOD']==='POST'){
    $nom=trim($_POST['nom']??''); $prenom=trim($_POST['prenom']??''); $tel=trim($_POST['telephone']??'');
    if($nom && $prenom){$q=$pdo->prepare("UPDATE utilisateur SET nom=?,prenom=?,telephone=? WHERE id_utilisateur=?");$q->execute([$nom,$prenom,$tel,$uid]);$_SESSION['user']['nom']=$nom;$_SESSION['user']['prenom']=$prenom;flash('Profil mis à jour.');redirect('profile.php');}
    $message='Nom et prénom obligatoires.';
}
$q=$pdo->prepare("SELECT * FROM utilisateur WHERE id_utilisateur=?");$q->execute([$uid]);$u=$q->fetch();
$v=$pdo->prepare("SELECT * FROM vehicule WHERE id_utilisateur=? ORDER BY id_vehicule DESC");$v->execute([$uid]);$vehicles=$v->fetchAll();
$page_title='Mon profil';require 'includes/header.php';
?>
<section class="page-heading"><span class="eyebrow">ESPACE PERSONNEL</span><h1>Mon profil</h1><p>Gère tes informations et tes véhicules.</p></section>
<div class="two-column"><section class="form-card"><h2>Mes informations</h2><?php if($message): ?><div class="alert error"><?=e($message)?></div><?php endif; ?><form method="post" class="form-grid"><label>Nom<input name="nom" required value="<?=e($u['nom'])?>"></label><label>Prénom<input name="prenom" required value="<?=e($u['prenom'])?>"></label><label class="full">E-mail<input value="<?=e($u['email'])?>" disabled></label><label class="full">Téléphone<input name="telephone" value="<?=e($u['telephone'])?>"></label><button class="btn btn-primary full">Enregistrer</button></form></section>
<section class="form-card"><h2>Mes véhicules</h2><?php foreach($vehicles as $car): ?><div class="vehicle-row"><strong><?=e($car['marque'].' '.$car['modele'])?></strong><span><?=e($car['couleur'])?> · <?=e($car['nb_places'])?> places</span></div><?php endforeach; ?><?php if(!$vehicles): ?><p class="muted">Aucun véhicule enregistré.</p><?php endif; ?><h3>Ajouter un véhicule</h3><form method="post" action="vehicle_add.php" class="form-grid"><label>Marque<input name="marque" required></label><label>Modèle<input name="modele" required></label><label>Couleur<input name="couleur"></label><label>Nombre de places<input type="number" name="nb_places" min="1" max="9" required></label><button class="btn btn-primary full">Ajouter</button></form></section></div>
<?php require 'includes/footer.php'; ?>
