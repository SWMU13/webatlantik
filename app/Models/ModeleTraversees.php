<?php

namespace App\Models;

use CodeIgniter\Model;

 

class ModeleTraversees extends model

{

    protected $table = 'traversee'; // nom de la table mappée

    /* ci-dessus on indique la table a 'mapper' */

    protected $primaryKey = 'notraversee'; // clé primaire

    protected $useAutoIncrement = true;

    protected $returnType = 'object'; // résultats retournés sous forme d'objet(s)

 

    protected $allowedFields = ['NOTRAVERSEE','NOLIAISON','NOBATEAU','DATEHEUREDEPART','DATEHEUREARRIVEE','CLOTUREEMBARQUEMENT'];

    /* champs pour lesquels insertion, et mises à jour sont autorisées

    Nota Bene : on n'autorise pas les champs en AUTOINCREMENT */

 

    // voir contrôleur Client pour utilisation des méthodes héritées de Model

 

//Quantité enregistrée
public function getQuantiteEnregistree($notraversee, $lettrecategorie)
{
    return $this->db->table('reservation')
        ->selectSum('quantitereservee')
        ->join('enregistrer', 'reservation.noreservation = enregistrer.noreservation')
        ->where('reservation.notraversee', $notraversee)
        ->where('enregistrer.lettrecategorie', $lettrecategorie)
        ->get()
        ->getRow();
}

//Capacité maximale
public function getCapaciteMaximale($notraversee, $lettrecategorie)
{
    return $this->db->table('traversee')
        ->select('capacitemax')
        ->join('bateau', 'bateau.nobateau = traversee.nobateau')
        ->join('contenir', 'contenir.nobateau = bateau.nobateau')
        ->where('traversee.notraversee', $notraversee)
        ->where('contenir.lettrecategorie', $lettrecategorie)
        ->get()
        ->getRow();
}

//Liste des catégories
public function getLesCategories()
{
        return $this->db->table('categorie')
    ->select("CONCAT(lettrecategorie, libelle) as LL")
    ->get()
    ->getResult();
}

//Traversées


public function getLesTraverseesBateaux($noliaison, $date)
{
    return $this->db->table('traversee')
        ->select("notraversee, DATE_FORMAT(dateheuredepart,'%H:%i') AS heure, bateau.nom")
        ->join('bateau', 'bateau.nobateau = traversee.nobateau')
        ->where('traversee.noliaison', $noliaison)
        ->where('DATE(traversee.dateheuredepart)', $date)
        ->get()
        ->getResultArray();
}

//recupere le n°de liaison 
public function getNoLiaison($notraversee)
{
    return $this->db->table('traversee')
        ->select("noliaison")
        ->where('notraversee', $notraversee)
        ->get()
        ->getRow();


}
//recupere le tarif 
public function getTarifsByTraversee($noliaison, $notraversee)
{
    return $this->db->table('traversee t')
        ->select('ty.libelle, ta.tarif, ty.lettrecategorie,ty.notype')
        ->distinct()
        ->join('tarifer ta', 'ta.NOLIAISON = t.NOLIAISON')
        ->join('periode p', 'ta.noperiode = p.noperiode')
        ->join('type ty', 'ty.notype = ta.notype')
        ->where('t.NOLIAISON', $noliaison)
        ->where('t.NOTRAVERSEE', $notraversee)
        ->where('t.DATEHEUREDEPART >', 'p.datedebut', false)
        ->where('t.DATEHEUREDEPART <', 'p.datefin', false)
        ->get()
        ->getResultArray();
}

} // Fin Classe

