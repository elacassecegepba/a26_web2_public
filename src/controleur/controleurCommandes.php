<?php
require_once 'modele/modeleCommandes.php';
require_once 'modele/modeleFichiersCommandes.php';

function afficherPageCommande()
{
    bloquerSiNonConnecte();

    if (!isset($_GET['id'])) {
        retournerMessageErreurSession(['ID de commande manquant.'], 'afficherPageCommandes');
    }

    $requeteCommandes = ModeleCommandes::obtenirCommande($_GET['id']);
    $commande = $requeteCommandes->fetch();

    if (!$commande) {
        retournerMessageErreurSession(['Commande non trouvée.'], 'afficherPageCommandes');
    }

    $requeteFichiers = ModeleFichiersCommandes::obtenirFichiersDUneCommande($_GET['id']);

    require 'vue/commande.php';
}

function afficherPageCommandes()
{
    bloquerSiNonConnecte();

    $requeteCommandes = ModeleCommandes::obtenirCommandesDUnUtilisateur($_SESSION['utilisateur']['id']);

    require 'vue/commandes.php';
}

function afficherPageAjouterCommande()
{
    bloquerSiNonConnecte();

    // Juste les vendeurs peuvent ajouter des commandes
    if ($_SESSION['utilisateur']['role'] !== 'vendeur') {
        retournerMessageErreurSession(
            ['Seuls les vendeurs peuvent ajouter des commandes.'],
            'afficherPageCommandes'
        );
    }

    // Obtenir la liste des clients pour le formulaire
    $requeteClients = ModeleUtilisateurs::obtenirUtilisateursParRole('client');

    require 'vue/ajouterCommande.php';
}

function validerDonneesAjouterCommande()
{
    $erreurs = [];

    return $erreurs;
}

function ajouterCommande()
{
    $erreurs = validerDonneesAjouterCommande();
    if (!empty($erreurs)) {
        retournerMessageErreurSession($erreurs, 'afficherPageAjouterCommande');
    }
    $id = 1; // Remplacez par l'id réel de la commande ajoutée après l'insertion dans la base de données
    // Rediriger vers la page de la commande ajoutée
    header("Location: index.php?action=afficherPageCommande&id=$id");
}

function televerserFichiersCommande()
{
    bloquerSiNonConnecte();

    echo "Pas encore implémenté.";
}

function televerserFichiersCommandeAJAX()
{
    bloquerSiNonConnecteAJAX();

    echo "Pas encore implémenté.";
}
