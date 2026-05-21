<?php

namespace App\Models;

use CodeIgniter\Model;

 

class ModeleTarifs extends Model

{

    protected $table = 'tarifer';

 
 
    protected $returnType = 'object'; 

    protected $allowedFields = ['LETTRECATEGORIE','NOTYPE','TARIF','NOPERIODE','NOLIAISON'];

 

// Retourne les details d'une liaison
public function Getdetailsliaisons($noliaison)
{
    return $this->join( 'type','type.notype = tarifer.notype AND type.lettrecategorie = tarifer.lettrecategorie','inner' )
        ->join('periode', 'periode.NOPERIODE = tarifer.NOPeriode', 'inner')
        ->join('categorie', 'categorie.lettrecategorie = type.lettrecategorie', 'inner')
        ->select("
            CONCAT(categorie.LETTRECATEGORIE, categorie.libelle) as LL,
            CONCAT(type.LETTRECATEGORIE, type.NOTYPE, '-', type.LIBELLE) as lnl,
            CONCAT(datedebut, ' à ', datefin) as periode,
            TARIF
        ")
        ->where('tarifer.NOLIAISON', $noliaison) 
        ->where('datefin >=', date('Y-m-d'))
        ->orderBy('periode.NOPeriode','ASC')
        ->orderBy('lnl', 'ASC')
        ->get()
        ->getResultArray();
}
    
}

 