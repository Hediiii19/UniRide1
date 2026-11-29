<?php
require_once 'config.php'; require_once 'includes/functions.php'; require_login();
$q=$pdo->prepare("SELECT * FROM vehicule WHERE id_utilisateur=?");$q->execute([user()['id']]);$vehicles=$q->fetchAll();$errors=[];
if($_SERVER['REQUEST_METHOD']==='POST'){
 $dep=trim($_POST['ville_depart']??'');$arr=trim($_POST['ville_arrivee']??'');$date=$_POST['date_trajet']??'';$heure=$_POST['heure_depart']??'';$places=(int)($_POST['places']??0);$prix=(float)($_POST['prix']??0);$car=(int)($_POST['id_vehicule']??0);
 if(!$dep||!$arr||!$date||!$heure||$places<1||$prix<0||!$car)$errors[]='Vérifie tous les champs.';
 if($date<date('Y-m-d'))$errors[]='La date du trajet ne peut pas être passée.';
 $check=$pdo->prepare("SELECT nb_places FROM vehicule WHERE id_vehicule=? AND id_utilisateur=?");$check->execute([$car,user()['id']]);$cap=$check->fetchColumn();
 if(!$cap)$errors[]='Choisis un véhicule de ton profil.';elseif($places>$cap-1)$errors[]='Le nombre de places proposées dépasse la capacité disponible (conducteur inclus).';
 if(!$errors){$q=$pdo->prepare("INSERT INTO trajet(ville_depart,ville_arrivee,date_trajet,heure_depart,places_disponibles,prix,statut,id_utilisateur,id_vehicule) VALUES(?,?,?,?,?,?,'ouvert',?,?)");$q->execute([$dep,$arr,$date,$heure,$places,$prix,user()['id'],$car]);flash('Ton trajet a été publié.');redirect('search.php');}
}
$page_title='Publier un trajet';require 'includes/header.php';
?>
<section class="page-heading"><span class="eyebrow">CONDUCTEUR</span><h1>Publier un trajet</h1><p>Propose tes places libres à la communauté étudiante.</p></section>
<div class="form-card narrow"><h2>Informations du trajet</h2><?php foreach($errors as $err): ?><div class="alert error"><?=e($err)?></div><?php endforeach; ?><?php if(!$vehicles): ?><div class="alert error">Tu dois d'abord ajouter un véhicule dans <a href="profile.php">ton profil</a>.</div><?php else: ?>
<form method="post" class="form-grid"><label>Ville de départ<input name="ville_depart" required></label><label>Ville d'arrivée<input name="ville_arrivee" required></label><label>Date<input type="date" name="date_trajet" min="<?=date('Y-m-d')?>" required></label><label>Heure<input type="time" name="heure_depart" required></label><label>Places passagers<input type="number" name="places" min="1" required></label><label>Prix par place (DT)<input type="number" name="prix" min="0" step="0.01" required></label><label class="full">Véhicule<select name="id_vehicule" required><option value="">Choisir un véhicule</option><?php foreach($vehicles as $c): ?><option value="<?=e($c['id_vehicule'])?>"><?=e($c['marque'].' '.$c['modele'].' ('.$c['nb_places'].' places)')?></option><?php endforeach; ?></select></label><button class="btn btn-primary full">Publier le trajet</button></form><?php endif; ?></div>
<?php require 'includes/footer.php'; ?>
