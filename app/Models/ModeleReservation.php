<?php

namespace App\Models;

use CodeIgniter\Model;

 

class ModeleReservation extends model

{

    protected $table = 'reservation'; // nom de la table mappée


    protected $primaryKey = 'NORESERVATION'; // clé primaire

    protected $useAutoIncrement = true;

    /* ci-dessus on indique la table a 'mapper' */

   

    protected $returnType = 'object'; // résultats retournés sous forme d'objet(s)



    protected $allowedFields = ['NORESERVATION','NOTRAVERSEE','NOCLIENT','DATEHEURE','MONTANTTOTAL','PAYE','MODEREGLEMNT'];

    /* champs pour lesquels insertion, et mises à jour sont autorisées

    Nota Bene : on n'autorise pas les champs en AUTOINCREMENT */

 

    // voir contrôleur Client pour utilisation des méthodes héritées de Model

    //retourn les reservations d'un client
    public function GetAllReservationPourUnClient($noclient)
{
    return $this
        ->select('reservation.NORESERVATION, reservation.DATEHEURE, reservation.paye, reservation.MONTANTTOTAL, traversee.DATEHEUREDEPART AS DATEHEUREDEPART,  pd.NOM AS PORT_DEPART,  pa.NOM AS PORT_ARRIVEE')
        ->join('traversee', 'traversee.NOTRAVERSEE = reservation.NOTRAVERSEE')
        ->join('liaison', 'liaison.NOLIAISON = traversee.NOLIAISON')
        ->join('port pd', 'liaison.NOPORT_DEPART = pd.NOPORT', 'left')
        ->join('port pa', 'liaison.NOPORT_ARRIVEE = pa.NOPORT', 'left')
        ->where('reservation.NOCLIENT', $noclient);
       
}




} // Fin Classe