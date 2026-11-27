<?php
session_start();

require_once 'utils/utils.php';

require_once 'controleur/controleur.php';
require_once 'controleur/controleurCommandes.php';
require_once 'controleur/controleurUtilisateurs.php';
require_once 'controleur/controleurUtils.php';

try {
    if (!isset($_GET['action'])) {
        afficherPageAccueil();
        return;
    }

    switch ($_GET['action']) {
        case 'afficherPageAccueil':
            afficherPageAccueil();
            break;
        case 'afficherPageConnexion':
            afficherPageConnexion();
            break;
        case 'afficherPageInscription':
            afficherPageInscription();
            break;
        case 'afficherPageProfil':
            afficherPageProfil();
            break;
        case 'connecter':
            connecter();
            break;
        case 'inscrire':
            inscrire();
            break;
        case 'deconnecter':
            deconnecter();
            break;
        case 'modifierProfil':
            modifierProfil();
            break;
        case 'afficherPageCommande':
            afficherPageCommande();
            break;
        case 'afficherPageCommandes':
            afficherPageCommandes();
            break;
        case 'afficherPageAjouterCommande':
            afficherPageAjouterCommande();
            break;
        case 'ajouterCommande':
            ajouterCommande();
            break;
        case 'televerserFichiersCommande':
            televerserFichiersCommande();
            break;
        case 'televerserFichiersCommandeAJAX':
            televerserFichiersCommandeAJAX();
            break;
        case 'telechargerFichierCommande':
            telechargerFichierCommande();
            break;
        default:
            throw new Exception('404 : Action non supportée');
    }
} catch (PDOException $e) {
    $msgErreur = $e->getMessage();
    require 'vue/erreur.php';
} catch (Exception $ex) {
    $msgErreur = $ex->getMessage();
    require 'vue/erreur.php';
}
