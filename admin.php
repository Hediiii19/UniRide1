<?php
require_once 'config.php';require_once 'includes/functions.php';require_admin();
if($_SERVER['REQUEST_METHOD']==='POST'){
 $id=(int)($_POST['id']??0);$status=$_POST['statut']??'';
 if(in_array($status,['actif','suspendu'])){$q=$pdo->prepare("UPDATE utilisateur SET statut=? WHERE id_utilisateur=? AND role='etudiant'");$q->execute([$status,$id]);flash('Statut du compte mis à jour.');}
 redirect('admin.php');
}
$users=$pdo->query("SELECT id_utilisateur,nom,prenom,email,statut FROM utilisateur WHERE role='etudiant' ORDER BY id_utilisateur DESC")->fetchAll();
$stats=['users'=>(int)$pdo->query("SELECT COUNT(*) FROM utilisateur")->fetchColumn(),'trips'=>(int)$pdo->query("SELECT COUNT(*) FROM trajet")->fetchColumn(),'bookings'=>(int)$pdo->query("SELECT COUNT(*) FROM reservation")->fetchColumn()];
$page_title='Administration';require 'includes/header.php';
?>
<section class="page-heading"><span class="eyebrow">GESTION DE LA PLATEFORME</span><h1>Administration</h1><p>Valide les comptes étudiants et suis l'activité UniRide.</p></section>
<div class="stats-grid"><div class="stat-card"><span>Utilisateurs</span><strong><?=$stats['users']?></strong></div><div class="stat-card"><span>Trajets publiés</span><strong><?=$stats['trips']?></strong></div><div class="stat-card"><span>Réservations</span><strong><?=$stats['bookings']?></strong></div></div>
<section class="section"><div class="section-heading"><h2>Gestion des comptes</h2></div><div class="table-wrap"><table><thead><tr><th>Étudiant</th><th>E-mail</th><th>Statut</th><th>Action</th></tr></thead><tbody><?php foreach($users as $u): ?><tr><td><?=e($u['prenom'].' '.$u['nom'])?></td><td><?=e($u['email'])?></td><td><span class="status"><?=e(str_replace('_',' ',$u['statut']))?></span></td><td><form method="post" class="inline-form"><input type="hidden" name="id" value="<?=e($u['id_utilisateur'])?>"><?php if($u['statut']==='actif'): ?><button class="btn btn-small btn-light" name="statut" value="suspendu">Suspendre</button><?php else: ?><button class="btn btn-small btn-primary" name="statut" value="actif">Valider / Activer</button><?php endif; ?></form></td></tr><?php endforeach; ?></tbody></table></div></section>
<?php require 'includes/footer.php'; ?>
