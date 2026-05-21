<div style="display:flex; justify-content:center; align-items:center;">
    <div style="text-align:center;">
        <h2><?php echo esc($TitreDeLaPage); ?></h2>
    </div>
</div>
<?php
// attribue du tableau
$attributsTableau = ["table_open" => "<table class='table table-striped table-bordered text-center'>"];
$table = new \CodeIgniter\View\Table($attributsTableau);
// categorie tableau 
$table->setHeading(['Catégorie', 'Type', 'Période', 'Tarif']);
//si il y a la presence d'un tarif 
if (!empty($LesTarifs)) {foreach ($LesTarifs as $tarif) {
        $table->addRow( esc($tarif['LL']),esc($tarif['lnl']),esc($tarif['periode']),esc($tarif['TARIF']) . " €" );}
    echo $table->generate();
    //si aucune donnée
} else {echo "<p style='text-align:center;'>Aucun tarif disponible pour cette liaison.</p>";}?>
<div style="text-align:center; margin-top:20px;">
    <a href="<?= site_url('affichage') ?>" class="btn btn-primary">
         Retour aux liaisons
    </a>
</div>