<?php $session = session() ;?>
<h2>Liaison<?php echo $portliaison->PORT_DEPART . ' - ' . $portliaison->PORT_ARRIVEE;?></h2>
<h3>Traversée : <?php echo $notraversee //n°traverse?> le  <?php echo $reservation->DATEHEURE ?> </h3>

<h3>Réservation enregistrée sous le n° <?php echo $reservation->NORESERVATION ?></h3>

<h3><?php echo $session->get('NOM') .' '. $session->get('ADRESSE').' '. $session->get('CODEPOSTAL') .' '. $session->get('VILLE') ;?></h3> 



<?php foreach ($enregistrer as $row):?>
    
   

    
  
<h3> <?php echo $row->LIBELLE ?>:<?php echo $row->QUANTITERESERVEE   ?> </h3>

<hr>

<?php endforeach; ?>


<h3>Montant total à régler : <?php echo  $reservation->MONTANTTOTAL  ?>  </h3>
