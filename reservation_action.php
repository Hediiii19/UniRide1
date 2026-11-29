<?php
require_once 'config.php';require_once 'includes/functions.php';require_login();
$id=(int)($_POST['id']??0);$action=$_POST['action']??'';
$q=$pdo->prepare("SELECT r.*,t.id_utilisateur AS conducteur_id,t.places_disponibles,t.id_trajet FROM reservation r JOIN trajet t ON t.id_trajet=r.id_trajet WHERE r.id_reservation=?");$q->execute([$id]);$r=$q->fetch();
if(!$r){flash('Réservation introuvable.','error');redirect('reservations.php');}
$uid=user()['id'];
try{
 if($action==='acceptee' && $r['conducteur_id']==$uid && $r['statut']==='en_attente'){
  $pdo->beginTransaction();$lock=$pdo->prepare("SELECT places_disponibles FROM trajet WHERE id_trajet=? FOR UPDATE");$lock->execute([$r['id_trajet']]);$places=(int)$lock->fetchColumn();
  if($r['nb_places']>$places){$pdo->rollBack();flash('Places insuffisantes pour accepter cette demande.','error');}
  else{$u=$pdo->prepare("UPDATE reservation SET statut='acceptee' WHERE id_reservation=?");$u->execute([$id]);$u=$pdo->prepare("UPDATE trajet SET places_disponibles=places_disponibles-? WHERE id_trajet=?");$u->execute([$r['nb_places'],$r['id_trajet']]);$pdo->commit();flash('Réservation acceptée.');}
 }elseif($action==='refusee' && $r['conducteur_id']==$uid && $r['statut']==='en_attente'){
  $u=$pdo->prepare("UPDATE reservation SET statut='refusee' WHERE id_reservation=?");$u->execute([$id]);flash('Demande refusée.');
 }elseif($action==='annulee' && $r['id_utilisateur']==$uid && in_array($r['statut'],['en_attente','acceptee'])){
  $pdo->beginTransaction();$u=$pdo->prepare("UPDATE reservation SET statut='annulee' WHERE id_reservation=?");$u->execute([$id]);if($r['statut']==='acceptee'){$u=$pdo->prepare("UPDATE trajet SET places_disponibles=places_disponibles+? WHERE id_trajet=?");$u->execute([$r['nb_places'],$r['id_trajet']]);}$pdo->commit();flash('Réservation annulée.');
 }elseif($action==='terminee' && $r['conducteur_id']==$uid && $r['statut']==='acceptee'){
  $u=$pdo->prepare("UPDATE reservation SET statut='terminee' WHERE id_reservation=?");$u->execute([$id]);flash('Trajet marqué comme terminé.');
 }else flash('Action non autorisée.','error');
}catch(Throwable $e){if($pdo->inTransaction())$pdo->rollBack();flash('Une erreur est survenue.','error');}
redirect('reservations.php');
