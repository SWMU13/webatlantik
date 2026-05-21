<div class="row">
<div class="col-3 text-center "style="background-color: #000000;">
  <h3 style="color:#FF2A00">Secteurs </h3>
  <?php //  btn secteur  ?>
<?php foreach ($lesSecteurs as $unSecteur) :
echo '<h3>'.anchor('voirtraversees/'.$unSecteur->NOSECTEUR, $unSecteur->NOM,'class="btn btn-dark"').'</h3>';
endforeach ?>
</div>
<div class="col-9" >   
<h2><?php echo $TitreDeLaPage ?></h2>
<h3>Sélectionner la liaison, et la date souhaitée</h3>
<?php //formulaire liaison et date  ?>
<form method="post">
<?= csrf_field() ?>
<label class="form-label">Liaison</label>
<select name="liaison">
<?php foreach ($lesNomport as $unPort): ?>
<option value="<?= $unPort->NOLIAISON ?>">
<?= ($unPort->PORT_DEPART ?? 'N/A') . ' - ' . ($unPort->PORT_ARRIVEE ?? 'N/A') ?>
</option>
<?php endforeach; ?>
</select>

<input type="date" name="datedeb">
<input type="submit" value="Afficher les traversées">

</form>
<?php if (!empty($date)) {?>
<h2>Traversées pour le <?php echo $date ?>. Sélectionner la traversée souhaitée</h2>
<?php }?>
<?php //modele tableau
$attributsTableau = ["table_open" => "<table class='table table-striped table-bordered'>"];
$table = new \CodeIgniter\View\Table($attributsTableau);

// si $lestraverses est null
if (!empty($LesTraverses)) {
  $heading = ['N° traversée', 'Heure', 'Bateau','APassager','BVéh.inf.2m','CVéh.sup.2m'];
$table->setHeading($heading);
    foreach ($LesTraverses as $ligne) {
        $table->addRow($ligne);
    }

    echo $table->generate();
} else {
    echo "<p>Aucune traversée disponible pour ces critères.</p>";
}






?>
</div>
</div>
