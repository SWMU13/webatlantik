<?php

namespace App\Models;

use CodeIgniter\Model;

 

class ModeleLiaison extends Model

{

  protected $table = 'liaison'; 
  protected$primaryKey = 'NOLIAISON';

  protected $useAutoIncrement = true;

  protected $returnType = 'object'; 
 

  protected$allowedFields =['DISTANCE','NOPORT_DEPART', 'NOPORT_ARRIVEE', 'NOSECTEUR'];
  

  // Retourne l'ensemble des liaisons
  public function getAllLiaisons()

  {
    return $this->join('PORT pd', 'liaison.NOPORT_DEPART = pd.NOPORT', 'inner')
    ->join('PORT pa', 'liaison.NOPORT_ARRIVEE = pa.NOPORT', 'inner')
    ->join('secteur', 'secteur.NOSECTEUR = liaison.NOSECTEUR', 'inner')
    ->select('secteur.NOM as nomSecteur,liaison.NOLIAISON,liaison.DISTANCE,pd.NOM as PORT_DEPART, pa.NOM as PORT_ARRIVEE')
    ->orderBy('secteur.NOSECTEUR')
    ->get()
    ->getResultArray();
      
  }
  // Nom liaison(port-port) avec le numero de liaison 
  public function Getnomport($NOSECTEUR)
  {
      return $this->db->table('liaison l')
          ->select('l.NOLIAISON,pd.NOM AS PORT_DEPART,pa.NOM AS PORT_ARRIVEE')
          ->join('port pd', 'l.NOPORT_DEPART = pd.NOPORT', 'left')
          ->join('port pa', 'l.NOPORT_ARRIVEE = pa.NOPORT', 'left')
          ->where('l.nosecteur',$NOSECTEUR)
          ->get()
          ->getResult();
  }
// // Nom liaison(port-port) sans le numero de liaison
  public function GetnomportsansNoliasion($NOSECTEUR)
  {
      return $this->db->table('liaison l')
          ->select('pd.NOM AS PORT_DEPART, pa.NOM AS PORT_ARRIVEE')
          ->join('port pd', 'l.NOPORT_DEPART = pd.NOPORT', 'left')
          ->join('port pa', 'l.NOPORT_ARRIVEE = pa.NOPORT', 'left')
          ->where('l.nosecteur',$NOSECTEUR)
          ->get()
          ->getRow();

  }


// recuperation du numero d'un secteur d'une liaison 
  public function getNoSecteur($noliaison)
  {
    return $this->db->table('liaison')
    ->select('nosecteur')
    ->where('noliaison',$noliaison)
    ->get()
    ->getRow();




  }



  
}