<!DOCTYPE html>

<html lang="fr">

<head>

    <meta charset="UTF-8">

    <meta http-equiv="X-UA-Compatible" content="IE=edge">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.2/dist/css/bootstrap.min.css" rel="stylesheet">

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.2/dist/js/bootstrap.bundle.min.js"></script>
  <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/css/bootstrap.min.css">
  <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
  <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/js/bootstrap.min.js"></script>

    <title>Atlantik</title>
    <script id="b1y9qp">
//window.onload = function() {
  //  const couleurs = ["#f8f9fa", "#e3f2fd", "#fce4ec", "#e8f5e9", "#fff3e0","#FF2A00","#4DFF00","#F2FF00","#F200FF","#A600FF","#BA685B","#1427CC","#14CCC0","#CC7014"];
   //const couleurAleatoire = couleurs[Math.floor(Math.random() * couleurs.length)];
  // document.body.style.backgroundColor = couleurAleatoire;
//};
</script>
</head>

<body>
<?php
$session = session();
?>
<div class="p-2 bg-primary text-white text-center">

  <h1>Atlantik</h1>

</div>
<?php if (!empty($session->get('NOM'))) { ?>
<?php // les liens sur la navbar   ?>
<div style="background-color: #000000;" class="p-2 text-white text-center">

<a href="<?php echo site_url('seDeconnecter') ?>"style="color:#4DFF00"><?php echo $session->get('NOM')?></a>&nbsp;&nbsp;

<a href="<?php echo site_url('accueil') ?>"style="color:#FF2A00">Page d'accueil</a>&nbsp;&nbsp;

<a href="<?php echo site_url('create_compte') ?>"style="color:#F2FF00">Creer un compte </a>&nbsp;&nbsp;

<a href="<?php echo site_url('affichage') ?>"style="color:#F200FF">Afficher les liaisons </a>&nbsp;&nbsp;

<a href="<?php echo site_url('voirtraversees/1') ?>"style="color:#A600FF">Voir les traversées </a>&nbsp;&nbsp;

<a href="<?php echo site_url('Modification_compte') ?>"style="color:#14CCC0">Modifier mon compte </a>&nbsp;&nbsp;

<a href="<?php echo site_url('Affichagehistorique') ?>"style="color:#CC7014">Historique des reservations </a>&nbsp;&nbsp;


</div>
<?php }  else { ?>
  <div style="background-color: #000000;" class="p-2 text-white text-center">
<?php  echo $session->get('NOM') ?>

<a href="<?php echo site_url('accueil') ?>"style="color:#FF2A00">Page d'accueil</a>&nbsp;&nbsp;

<a href="<?php echo site_url('seconnecter') ?>"style="color:#4DFF00">Se Connecter</a>&nbsp;&nbsp;

<a href="<?php echo site_url('create_compte') ?>"style="color:#F2FF00">Creer un compte </a>&nbsp;&nbsp;

<a href="<?php echo site_url('affichage') ?>"style="color:#F200FF">Afficher les liaisons </a>&nbsp;&nbsp;

<a href="<?php echo site_url('voirtraversees/1') ?>"style="color:#A600FF">Voir les traversées </a>&nbsp;&nbsp;




</div>
<?php }  ?>
