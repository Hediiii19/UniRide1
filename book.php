<?php
require_once 'config.php';require_once 'includes/functions.php';require_login();
$id=(int)($_GET['id']??0);$q=$pdo->prepare("SELECT * FROM trajet WHERE id_trajet=? AND statut='ouvert'");$q->execute([$id]);$trip=$q->fetch();
if(!$trip){flash('Trajet introuvable.','error');redirect('search.php');}
if($trip['id_utilisateur']==user()['id']){flash('Tu ne peux pas réserver ton propre trajet.','error');redirect('search.php');}
$error='';
if($_SERVER['REQUEST_METHOD']==='POST'){
 $nb=(int)($_POST['nb_places']??0);
 if($nb<1)$error='Choisis au moins une place.';
 else{
  try{$pdo->beginTransaction();$lock=$pdo->prepare("SELECT places_disponibles FROM trajet WHERE id_trajet=? AND statut='ouvert' FOR UPDATE");$lock->execute([$id]);$available=(int)$lock->fetchColumn();
   if($nb>$available){$pdo->rollBack();$error='Il ne reste pas assez de places.';}
   else{$exists=$pdo->prepare("SELECT id_reservation FROM reservation WHERE id_trajet=? AND id_utilisateur=? AND statut IN ('en_attente','acceptee')");$exists->execute([$id,user()['id']]);
    if($exists->fetch()){$pdo->rollBack();$error='Tu as déjà une réservation active pour ce trajet.';}
    else{$ins=$pdo->prepare("INSERT INTO reservation(nb_places,statut,id_trajet,id_utilisateur) VALUES(?,'en_attente',?,?)");$ins->execute([$nb,$id,user()['id']]);$pdo->commit();flash('Demande envoyée au conducteur.');redirect('reservations.php');}}
  }catch(Throwable $e){if($pdo->inTransaction())$pdo->rollBack();$error='Une erreur est survenue. Réessaie.';}
 }
}
$page_title='Réserver';require 'includes/header.php';
?>
<section class="page-heading"><span class="eyebrow">RÉSERVATION</span><h1>Réserver des places</h1></section><div class="form-card narrow"><h2><?=e($trip['ville_depart'])?> → <?=e($trip['ville_arrivee'])?></h2><p class="muted"><?=date('d/m/Y',strtotime($trip['date_trajet']))?> à <?=e(substr($trip['heure_depart'],0,5))?> · <?=e($trip['prix'])?> DT par place</p><?php if($error): ?><div class="alert error"><?=e($error)?></div><?php endif; ?><form method="post" class="form-grid"><label class="full">Nombre de places (disponibles : <?=e($trip['places_disponibles'])?>)<input type="number" name="nb_places" min="1" max="<?=e($trip['places_disponibles'])?>" required></label><button class="btn btn-primary full">Envoyer la demande</button></form></div>
<?php require 'includes/footer.php'; ?>
