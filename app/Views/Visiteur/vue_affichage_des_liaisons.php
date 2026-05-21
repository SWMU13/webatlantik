<div style="display:flex; justify-content:center; align-items:center;">
  <div style="text-align:center;">
<h2><?php echo $TitreDeLaPage ?></h2>
</div>
</div>

<?php // attribue du tableau 
$attributsTableau = ["table_open" => "<table class='table table-striped'>",]; 
$table = new \CodeIgniter\View\Table($attributsTableau);
//categorie du tableau
$table->setHeading(['Secteur', 'Code Liaison', 'Distance', 'Port de départ','Port arrivée']); 
// generation du tableau 
echo $table->generate($LesLiaisons);
?>