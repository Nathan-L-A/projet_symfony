<?php
require_once __DIR__ . '/vendor/autoload.php';


use Classes\Client;
use Classes\Fournisseur;


$Client = new Client("Dupont Jean");
$Client->addFournisseur(new Fournisseur("Etablissements René", "Saint-Quentin"));

print $Client->fiche();