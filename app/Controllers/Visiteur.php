<?php

namespace App\Controllers;
// permet d'utiliser les modeles suivants en montrant leurs chemin 
use App\Models\ModeleClient;
use App\Models\ModeleLiaison;
use App\Models\ModeleTarifs;
use App\Models\ModeleSecteur;
use App\Models\ModeleTraversees;
use App\Models\ModeleEnregistrer;
use App\Models\ModeleReservation;

helper(['url', 'assets', 'form']); 
//le nom du controller 
class Visiteur extends BaseController

{

    public function accueil()
    {
        //renvoie de la page 
        return view('Templates/Header').view('Visiteur/vue_accueil').view('Templates/Footer');
    }

    public function seconnecter()
    {
        helper(['form']);
        //initialisation de la session 
        $session = session();
        //titre de la page 
        $data['TitreDeLaPage'] = 'Se connecter';


        if (!$this->request->is('post')) {

            return view('Templates/Header', $data) 

            . view('Visiteur/vue_SeConnecter')

            . view('Templates/Footer');

        }

        

 

       
//regle condition
        $reglesValidation = [ 

            'txtIdentifiant' => 'required',

            'txtMotDePasse' => 'required',

        ];
// si regle pas valider
        if (!$this->validate($reglesValidation)) {

       

            $data['TitreDeLaPage'] = "Saisie incorrecte";

            return view('Templates/Header', $data)

            . view('Visiteur/vue_SeConnecter') 

            . view('Templates/Footer');

        }

        
// recuperation des valeurs du formulaire 
        $Identifiant = $this->request->getPost('txtIdentifiant');

        $MdP = $this->request->getPost('txtMotDePasse');

 

       

        $modClient = new ModeleClient(); 
// regarde si les valeurs correspondes
        $condition = ['MEL'=>$Identifiant,'MOTDEPASSE'=>$MdP];

        $utilisateurRetourne = $modClient->where($condition)->first();

       
 
//si les valeurs correspondes 
        if ($utilisateurRetourne != null) {

            
            //valeur mise dans la session 
            $session->set('NOM', $utilisateurRetourne->NOM);
            $session->set('PRENOM', $utilisateurRetourne->PRENOM);
            $session->set('ADRESSE', $utilisateurRetourne->ADRESSE);
            $session->set('VILLE', $utilisateurRetourne->VILLE);
            $session->set('CODEPOSTAL', $utilisateurRetourne->CODEPOSTAL);
            $session->set('NOCLIENT', $utilisateurRetourne->NOCLIENT);


            $data['NOM'] = $utilisateurRetourne->NOM;
            $data['PRENOM'] = $utilisateurRetourne->PRENOM;
            echo view('Templates/Header', $data);

            echo view('Visiteur/vue_connexion_succes',$data);

        } else {

            //si les valeurs ne correspondes pas 

            $data['TitreDeLaPage'] = "Identifiant ou/et Mot de passe inconnu(s)";

            return view('Templates/Header', $data)

            . view('Visiteur/vue_seconnecter')

            . view('Templates/Footer');

        }
    }

    public function create_compte()
    {
        helper(['form']);
        $data['TitreDeLaPage'] = 'Creation de compte';

        // Si la requete est en post 
    if (!$this->request->is('post')) {
        return view('Templates/Header', $data)
            . view('Visiteur/vue_creation_de_compte')
            . view('Templates/Footer');
    }
    //Condition
    $regles = [
        'txtnom'        =>'required',
        'txtprenom'     =>'required',
        'txtadresse'    =>'required',
        'txtcodepostal' =>'required',
        'txtville'      =>'required',
        'txtfixe'       =>'required|',
        'txtmobile'     =>'required',
        'txtmel'        => 'required|valid_email',
        'txtmdp'        => 'required|min_length[4]',
    ];
    //Si les regles ne sont pas respectée
    if (!$this->validate($regles)) {
        return view('Templates/Header', $data)
            . view('Visiteur/vue_creation_de_compte')
            . view('Templates/Footer');
    }

    //recuperation des valeurs 
    $donnees = [
        'NOM' => $this->request->getPost('txtnom'),
        'PRENOM' => $this->request->getPost('txtprenom'),
        'ADRESSE' => $this->request->getPost('txtadresse'),
        'CODEPOSTAL' => $this->request->getPost('txtcodepostal'),
        'VILLE' => $this->request->getPost('txtville'),
        'TELEPHONEFIXE' => $this->request->getPost('txtfixe'),
        'MOTDEPASSE' => $this->request->getPost('txtmdp'),
        'TELEPHONEMOBILE' => $this->request->getPost('txtmobile'),
        'MEL' => $this->request->getPost('txtmel'),
       
    ];//modele
    $modele = new ModeleClient();
    //insertion des donnees 
    $modele->insert($donnees);
        // renvoie de la page 
        return view('Templates/Header').view('Visiteur/vue_creation_succes',$data).view('Templates/Footer');
    }   
    public function afficherliaison()
{
    helper('url');
    //modele 
    $modeleLiaison = new \App\Models\ModeleLiaison();

    $data['TitreDeLaPage'] = "Afficher les liaisons";
    //recuperation de valeurs
    $leslignes = $modeleLiaison->getAllLiaisons();
    // creer un tableau
    $lesliaisons = [];
    // insertion des donnes dans le tableau 
    foreach ($leslignes as $ligne) {
        $lesliaisons[] = [
            $ligne['nomSecteur'],
            '<a href="' . esc(site_url('visiteur/vue_affichage_tarifs/' . $ligne['NOLIAISON'])) . '">' . esc($ligne['NOLIAISON']) . '</a>',
            $ligne['DISTANCE'],
            $ligne['PORT_DEPART'],
            $ligne['PORT_ARRIVEE'],
        ];
    }
    // transposition des valeurs  
    $data['LesLiaisons'] = $lesliaisons;
    //renvoie de la page 
    return view('Templates/Header')
         . view('Visiteur/vue_affichage_des_liaisons', $data)
         . view('Templates/Footer');
}


public function afficherTarifs($noliaison)
{
    //model
    $model = new \App\Models\ModeleTarifs();
    //recuperation des valeurs
    $lesTarifs = $model->Getdetailsliaisons($noliaison);
    //transpose les valeurs
    $data = [
        'TitreDeLaPage' => "Tarifs de la liaison",
        'LesTarifs' => $lesTarifs
    ];
    //renvoie de la page 
    return view('Templates/Header')
        . view('Visiteur/vue_affichage_tarifs', $data)
        . view('Templates/Footer');
}



public function voirhorairetraversées($NOSECTEUR)
{
    //condition
    $reglesValidation = [
        'liaison' => 'required',
        'datedeb' => 'required',
    ];
    //les modeles
    $modSecteur = new ModeleSecteur();
    $modLiaison = new ModeleLiaison();
    $modeleTraversees = new ModeleTraversees();
    // recuperation des secteurs et des liaisons
    $data['TitreDeLaPage'] = "Voir les traversées";
    $data['lesSecteurs'] = $modSecteur->findAll();
    $data['lesNomport'] = $modLiaison->Getnomport($NOSECTEUR);

    // si formulaire invalide
    if (!$this->validate($reglesValidation)) {
        $data['LesTraverses'] = [];
        return view('Templates/Header')
            . view('Visiteur/vue_horaires_de_traversées', $data)
            . view('Templates/Footer');
    }

    // récupération des valeurs
    $liaison = $this->request->getPost('liaison');
    $datedeb = $this->request->getPost('datedeb');
    $data['date']=$datedeb;
    //utilisation de la fonction  getLesTraverseesBateaux
    $leslignes = $modeleTraversees->getLesTraverseesBateaux($liaison, $datedeb);


    $categories = $modeleTraversees->getLesCategories();
    $data['categories'] = $categories;

    $lestraverses = [];
// colonne notraverse , heure , nom
    foreach ($leslignes as $ligne) {

        $row = [
            '<a href="' . esc(site_url('visiteur/reservationtraversees/' . $ligne['notraversee'])) . '">' . esc($ligne['notraversee']) . '</a>',
            $ligne['heure'],
            $ligne['nom']
        ];
// quantitée restante dans bateau
        foreach ($categories as $cat) {
            //pour chaque lettre capaciteMax - quantiteReservee
            $lettre = $cat->lettrecategorie ?? substr($cat->LL, 0, 1);
            // cherche capacite max 
            $capacite = $modeleTraversees->getCapaciteMaximale($ligne['notraversee'], $lettre);
            // cherche les places occupées 
            $reserve = $modeleTraversees->getQuantiteEnregistree($ligne['notraversee'], $lettre);

            //initialisation des attributs pour chercher la capaciter max et les places occupes 
            $capaciteMax = $capacite->capacitemax ?? 0;
            $quantiteReservee = $reserve->quantitereservee ?? 0;
            //calcule pour la capaciter disponible 
            $row[] = $capaciteMax - $quantiteReservee;
        }
        //met les capaciters disponibles de chaque lettre dans $lestraverses 
        $lestraverses[] = $row;
    }

    $data['LesTraverses'] = $lestraverses;
    //renvoie de la page 
    return view('Templates/Header')
        . view('Visiteur/vue_horaires_de_traversées', $data)
        . view('Templates/Footer');
}





public function reservationtraverses($notraversee)
{
//titre de la page 
$data['TitreDeLaPage'] = "Reserver une traversées";
//notraverse -> en data 
$data['notraversee'] = $notraversee;

// new modele traverses pour la recuperation du N°liaison
$modeleTraversees = new ModeleTraversees();
$noliaisonObj = $modeleTraversees->getNoLiaison($notraversee);
$noliaison = $noliaisonObj->noliaison;

//new modele liaison pour recuperer le n°secteur
$modLiaison = new ModeleLiaison();
$nosecteurObj = $modLiaison->getNoSecteur($noliaison);
$nosecteur = $nosecteurObj->nosecteur;

// new modele liaison pour recupere le nom des ports de la liaison 
$modLiaison2 = new ModeleLiaison();
$data['portliaison'] = $modLiaison2->GetnomportsansNoliasion($nosecteur);

// new modele traverse pour recuperer les tarifs et les categories 
$modeleTraversees2 = new ModeleTraversees();
$data['lesTarifs'] = $modeleTraversees2->getTarifsByTraversee($noliaison, $notraversee);
$tarifs = $this->request->getPost('tarifs');
//initialisation du montant total
$montantTotal = 0;
// Si tarifs  = null compte le montant totale 
if (!empty($tarifs)) {
    foreach ($tarifs as $unTarif) {
        $montantTotal += $unTarif['tarif'] * $unTarif['quantite']; 
        
    }

    
       

    
}   //recupere le noclient
if ( $montantTotal > 0)
{
    $idClient = session()->get('NOCLIENT');

    $donnees = [
        'NOTRAVERSEE'    => $notraversee, 
        'NOCLIENT'       => $idClient,
        'DATEHEURE'      => date('Y-m-d H:i:s'), 
        'MONTANTTOTAL'   => $montantTotal ,
        'PAYE'           => 0,
    ]; 

    //creer un modele pour l'insert 
    $modeleReservation = new ModeleReservation();
    $modeleReservation->insert($donnees);

    
        //recuperation des données du tableau 
        $tarifs = $this->request->getPost('tarifs');
        //initialisation de deux modele 
        $modeleEnregistrer = new ModeleEnregistrer();
        $modeleReservation1 = new ModeleReservation();


        //  numéro réservation
        $noreservation = $modeleReservation->insertID();
        $data['$noreservation'] = $noreservation;
        //boucle tarif 
        foreach ($tarifs as $unTarif)
        {   //si $unTarif['quantite']>0
            if ($unTarif['quantite'] > 0)
            {   //les donnees sont attribuer 
                $donnees = [
                    'NORESERVATION'    => $noreservation,
                    'LETTRECATEGORIE'  => $unTarif['lettrecategorie'],
                    'NOTYPE'           => $unTarif['notype'],
                    'QUANTITERESERVEE' => $unTarif['quantite'],
                    'QUANTITEEMBARQUEE'=> 0
                ];
                //les données sont insert 
                $modeleEnregistrer->insert($donnees);
            }
        } //si tarif != null returne vue_reussie
        if (!empty($tarifs)) {
            $modeleReservation2 = new ModeleReservation();
            $data['reservation']=$modeleReservation2->where('noreservation',$noreservation)->first();
        
            $modeleEnregistrer2 = new ModeleEnregistrer();
            $data['enregistrer']=$modeleEnregistrer2->GetAllDetailsPourUneReservation($noreservation);


        return view('Templates/Header')
        . view('Client/vue_reservation_reussie', $data)
        . view('Templates/Footer');}
}
    

    return view('Templates/Header')
        . view('Visiteur/vue_reserver_une_traverses', $data)
        . view('Templates/Footer');
}

public function seDeconnecter()

{
    //destruction de session
    session()->destroy();
    //redirection se conneter 
    return redirect()->to('seconnecter');

} // Fin seDeconnecter

}
