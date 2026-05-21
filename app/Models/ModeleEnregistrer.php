<?php

namespace App\Models;

use CodeIgniter\Model;

 

class ModeleEnregistrer extends model

{

    protected $table = 'enregistrer'; // nom de la table mappée

    /* ci-dessus on indique la table a 'mapper' */

   

    protected $returnType = 'object'; // résultats retournés sous forme d'objet(s)



    protected $allowedFields = ['NORESERVATION','LETTRECATEGORIE','NOTYPE','QUANTITERESERVEE','QUANTITEEMBARQUEE'];

    /* champs pour lesquels insertion, et mises à jour sont autorisées

    Nota Bene : on n'autorise pas les champs en AUTOINCREMENT */

 

    // voir contrôleur Client pour utilisation des méthodes héritées de Model
//afficher toutes les details pour une reservation
 public function GetAllDetailsPourUneReservation($noreservation)
 {
    return $this->select('type.LIBELLE, type.NOTYPE, enregistrer.QUANTITERESERVEE')
    ->join('type','type.NOTYPE = enregistrer.NOTYPE  AND type.LETTRECATEGORIE = enregistrer.LETTRECATEGORIE')
    ->where('enregistrer.NORESERVATION',  $noreservation)
    ->findAll();
    
 }

 // Avec le Query Builder de CodeIgniter 4

public function GetQuantiterreservee($lettrecategorie){

 return $this->$db->table('enregistrer')
      ->selectSum('QUANTITERESERVEE')
      ->where('LETTRECATEGORIE', $lettrecategorie)
      ->get()
       ->getRow();

}

} // Fin Classe