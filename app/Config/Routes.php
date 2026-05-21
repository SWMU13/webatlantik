<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'Home::index');

//accueil
$routes->get('accueil', 'Visiteur::accueil');

//connexion
$routes->match(['get', 'post'], 'seconnecter', 'Visiteur::seconnecter');
$routes->match(['get', 'post'],'create_compte', 'Visiteur::create_compte');
$routes->get('seDeconnecter', 'Visiteur::seDeconnecter');

//liaison+tarif
$routes->get('affichage', 'Visiteur::afficherliaison');
$routes->get('visiteur/vue_affichage_tarifs/(:num)', 'Visiteur::afficherTarifs/$1');

//traverse
$routes->get('voirtraversees','Visiteur::voirhorairetraversées');
$routes->match(['get', 'post'],'voirtraversees/(:num)', 'Visiteur::voirhorairetraversées/$1');
$routes->match(['get', 'post'],'visiteur/reservationtraversees/(:num)', 'Visiteur::reservationtraverses/$1',["filter"=> "filtreclient"]);


//modife compte
$routes->match(['get', 'post'],'Modification_compte', 'Client::Modificationducompte',["filter"=> "filtreclient"]);

//historique
$routes->get('Affichagehistorique', 'Client::affichagereservation',["filter"=> "filtreclient"]);