<?php

namespace App\Controllers;

//moDELE
use App\Models\ModeleClient;
use App\Models\ModeleLiaison;
use App\Models\ModeleTarifs;
use App\Models\ModeleSecteur;
use App\Models\ModeleTraversees;
use App\Models\ModeleEnregistrer;
use App\Models\ModeleReservation;

helper(['url', 'assets', 'form']);

class Client extends BaseController
{
    public function Modificationducompte()
    {
        $data['TitreDeLaPage'] = "Modification du compte de l'utilisateur";

        $regles = [
            'txtadresse'    => 'required',
            'txtcodepostal' => 'required',
            'txtville'      => 'required',
            'txtfixe'       => 'required',
            'txtmobile'     => 'required',
            'txtmel'        => 'required|valid_email',
            'txtmdp'        => 'required|min_length[4]',
        ];
        $idClient = session()->get('NOCLIENT');
        $modele1 = new ModeleClient();
        $data['utilisateur']=$modele1->where('NOCLIENT',$idClient)->first();


        // Si le formulaire n'est pas envoyé OU invalide
        if (!$this->validate($regles)) {

            return view('Templates/Header')
                . view('Client/vue_modification_compte', $data)
                . view('Templates/Footer');
        }





        // Données à modifier
        $donnees = [
            'ADRESSE'          => $this->request->getPost('txtadresse'),
            'CODEPOSTAL'       => $this->request->getPost('txtcodepostal'),
            'VILLE'            => $this->request->getPost('txtville'),
            'TELEPHONEFIXE'    => $this->request->getPost('txtfixe'),
            'TELEPHONEMOBILE'  => $this->request->getPost('txtmobile'),
            'MEL'              => $this->request->getPost('txtmel'),
            'MOTDEPASSE'       => $this->request->getPost('txtmdp'),
        ];

        $modele = new ModeleClient();

        

        // Mise à jour
        $modele->update($idClient, $donnees);

        return view('Templates/Header')
            . view('Client/vue_modification_compte_reussie', $data)
            . view('Templates/Footer');
    }

    public function affichagereservation()
{
    $data['TitreDeLaPage'] = "Affichage de l'historique des reservations";
    //recuperation du numero de client dans l'utilisateur avec la session 
    $idClient = session()->get('NOCLIENT');
    // initialisation d'un nouveau modele reservation 
    $modeleReservation = new ModeleReservation();
    // 4 reservation par page 
     $modeleReservation ->GetAllReservationPourUnClient($idClient);
    $data['lesreservation'] =$modeleReservation->paginate(4);
    //nombre de page 
    $data['pager'] = $modeleReservation->pager;

    return view('Templates/Header')
        . view('Client/vue_affichage_historique_reservations', $data)
        . view('Templates/Footer');
}
}