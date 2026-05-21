<div class="row">
<div class="col-6 text-center" style="background-color:#FFF4A3">
<?php $session = session() ;?>

<?php  //information traverse ?>
&nbsp;&nbsp;<h3><?php echo $TitreDeLaPage //titre de la page  ?></h3> 
&nbsp;&nbsp;<h2>Liaison  <?php echo $portliaison->PORT_DEPART . ' - ' . $portliaison->PORT_ARRIVEE; //nom des ports de la liaison ?></h2>
&nbsp;&nbsp;<h3>Traversée : <?php echo $notraversee //n°traverse?></h3><br>
&nbsp;&nbsp;<h4>Saisir les informations relatives à la réservation</h4><br>

<?php //information client ?>
<h4>  Nom: <?php echo $session->get('PRENOM') ?></h4><br>
&nbsp;&nbsp;<h4> Adresse:<?php echo $session->get('ADRESSE') ?> </h4><br>
&nbsp;&nbsp;<h4> Cp:<?php echo $session->get('CODEPOSTAL')?> Ville:<?php echo $session->get('VILLE') ?> </h4><br>

<?php //V1
//$attributsTableau = ["table_open" => "<table class='table table-striped table-bordered'>"];
//$table = new \CodeIgniter\View\Table($attributsTableau);

  //  $heading = ['categorie','tarif'];
    // $table->setHeading($heading);
      //echo $table->generate($lesTarifs);
?>
</div>
<div class="col-6" style="background-color:#FFC0C7;">
<?php //V2 ?>
<form  method="post">
    <table class="table table-bordered" border="4" cellpadding="10" style="width:45%" >
    <?php //categorie du tableau  ?>
        <tr>
            <th>Libellé</th> 
            <th>N°Type</th> 
            <th>Tarif</th> 
            <th>Quantité</th> 
        </tr>
        <?php foreach ($lesTarifs as $index => $tarif)://boucle pour chaque libelle , tarif et crée une case quantité a remplire  ?>
<tr>
    <td>
        <input type="hidden"
               name="tarifs[<?= $index ?>][lettrecategorie]"
               value="<?= esc($tarif['lettrecategorie']) //la valeur est le libelle ?>">
        <?= esc($tarif['libelle']) //la page montre le libelle?>
    </td>

    <td>
        <input type="hidden"
               name="tarifs[<?= $index ?>][notype]"
               value="<?= esc($tarif['notype']) //la valeur est le libelle ?>">
        <?= esc($tarif['notype']) //la page montre le libelle?>
    </td>

    <td>
        <input type="hidden"
               name="tarifs[<?= $index ?>][tarif]"
               value="<?= esc($tarif['tarif'])// la valeur est le tarif ?>">
        <?= esc($tarif['tarif']) // la page montre le tarif ?> €
    </td>
    <td>
        <input type="number"
               name="tarifs[<?= $index ?>][quantite]"
               value="0"
               min="0">
    </td>
</tr>
<?php endforeach; ?>
    </table>
    <br>
    <button type="submit">Valider panier</button>
</form>
</div>
</div>