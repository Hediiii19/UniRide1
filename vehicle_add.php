<?php
require_once 'config.php'; require_once 'includes/functions.php'; require_login();
if($_SERVER['REQUEST_METHOD']==='POST'){
 $places=(int)($_POST['nb_places']??0);
 if(trim($_POST['marque']??'') && trim($_POST['modele']??'') && $places>0 && $places<=9){
  $q=$pdo->prepare("INSERT INTO vehicule(marque,modele,couleur,nb_places,id_utilisateur) VALUES(?,?,?,?,?)");
  $q->execute([trim($_POST['marque']),trim($_POST['modele']),trim($_POST['couleur']??''),$places,user()['id']]);
  flash('Véhicule ajouté.');
 }else flash('Informations du véhicule invalides.','error');
}
redirect('profile.php');
