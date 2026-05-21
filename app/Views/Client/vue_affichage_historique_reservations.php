<h2><?php echo $TitreDeLaPage ?></h2>


<?php
// attribue du tableau
$attributsTableau = ["table_open" => "<table class='table table-striped table-bordered text-center'>"];
$table = new \CodeIgniter\View\Table($attributsTableau);
// categorie tableau 
$table->setHeading(['Noreservation', 'Datereservation', 'paye', 'dateheuredepart','MontantTotal','Port_Depart','Port_Arrivee']);
//boucle pour attribuer les valeurs dans reservation 
$reservation = [];
foreach ($lesreservation as $row) {
  //si paye==1 alors paye == oui sinon non 
  if ($row->paye==1){
    $paye='oui' ;
  }else {
    $paye='non';
  }
  //attribution des valeurs 
  $reservation[] = [
      $row->NORESERVATION,
      $row->DATEHEURE,
      $paye,
      $row->DATEHEUREDEPART,
      $row->MONTANTTOTAL,
      $row->PORT_DEPART,
      $row->PORT_ARRIVEE
  ];
}//generation de la table 
echo $table->generate($reservation);
//creation des pages 
  echo $pager->links() ;