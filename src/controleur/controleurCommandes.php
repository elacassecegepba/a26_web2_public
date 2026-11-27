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

    if (
        $commande['clients_utilisateurs_id'] !== $_SESSION['utilisateur']['id'] &&
        $commande['vendeurs_utilisateurs_id'] !== $_SESSION['utilisateur']['id']
    ) {
        retournerMessageErreurSession(['Vous n\'êtes pas autorisé à voir cette commande.'], 'afficherPageCommandes');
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

    if (empty($_POST['clientId'])) {
        $erreurs[] = 'Le client est requis.';
    }

    if (empty($_POST['titre'])) {
        $erreurs[] = 'Le titre de la commande est requis.';
    } elseif (strlen($_POST['titre']) < 3 || strlen($_POST['titre']) > 255) {
        $erreurs[] = 'Le titre de la commande doit contenir entre 3 et 255 caractères.';
    } elseif (!preg_match('/\d/', $_POST['titre'])) {
        $erreurs[] = 'Le titre de la commande doit contenir au moins un chiffre.';
    }

    if (empty($_POST['description'])) {
        $erreurs[] = 'La description de la commande est requise.';
    } elseif (strlen($_POST['description']) > 65535) {
        $erreurs[] = 'La description de la commande doit contenir au maximum 65535 caractères.';
    }

    return $erreurs;
}

function ajouterCommande()
{
    bloquerSiNonConnecte();

    // Juste les vendeurs peuvent ajouter des commandes
    if ($_SESSION['utilisateur']['role'] !== 'vendeur') {
        retournerMessageErreurSession(
            ['Seuls les vendeurs peuvent ajouter des commandes.'],
            'afficherPageCommandes'
        );
    }

    $erreurs = validerDonneesAjouterCommande();
    if (!empty($erreurs)) {
        retournerMessageErreurSession($erreurs, 'afficherPageAjouterCommande');
    }
    $connexion = BD::ObtenirConnexion();
    try {
        // Utilisation d'une transaction pour garantir l'intégrité des données
        $connexion->beginTransaction();
        // Tentative d'ajout de la commande dans la base de données
        $id = ModeleCommandes::ajouterCommande(
            $_POST['titre'],
            $_POST['description'],
            $_SESSION['utilisateur']['id'],
            $_POST['clientId']
        );
        // Validation finale de la transaction
        $connexion->commit();
        // Rediriger vers la page de la commande ajoutée
        header("Location: index.php?action=afficherPageCommande&id=$id");
    } catch (PDOException $e) {
        // En cas d'erreur, annulation des changements SQL
        if ($connexion->inTransaction()) {
            $connexion->rollBack();
        }
        retournerMessageErreurSession(
            ['Erreur lors de l\'ajout de la commande. Veuillez réessayer.'],
            'afficherPageAjouterCommande'
        );
    }
}

function validerDonneesTeleverserFichiersCommande()
{
    $erreurs = [];

    $fichiersTeleverses = obtenirFichiersTeleverses('fichiers');
    if (empty($fichiersTeleverses)) {
        $erreurs[] = "Aucun fichier n'a été téléversé.";
    } else {
        foreach ($fichiersTeleverses as $fichier) {
            $resultatValidation = validerFichierTeleverse($fichier, [
                'tailleMax' => 3 * 1024 * 1024, // 3MB
                'extensionsAutorisees' => ['png', 'jpg', 'jpeg', 'pdf', 'docx', 'txt'],
                'mimeTypesAutorisees' => ['image/png', 'image/jpeg', 'application/pdf', 'application/vnd.openxmlformats-officedocument.wordprocessingml.document', 'text/plain'],
            ]);

            if (!$resultatValidation['estValide']) {
                $erreurs = [...$erreurs, ...$resultatValidation['erreurs']];
            }
        }
    }

    return $erreurs;
}

function televerserFichiersCommande()
{
    bloquerSiNonConnecte();

    if (!isset($_GET['id'])) {
        retournerMessageErreurSession(['ID de commande manquant.'], 'afficherPageCommandes');
    }

    $erreurs = validerDonneesTeleverserFichiersCommande();
    if (!empty($erreurs)) {
        retournerMessageErreurSession($erreurs, 'afficherPageCommande&id=' . $_GET['id']);
    }

    $requeteCommande = ModeleCommandes::obtenirCommande($_GET['id']);
    $commande = $requeteCommande->fetch();

    if (!$commande) {
        retournerMessageErreurSession(['Commande non trouvée.'], 'afficherPageCommandes');
    }

    if ($commande['vendeurs_utilisateurs_id'] !== $_SESSION['utilisateur']['id']) {
        retournerMessageErreurSession(['Vous n\'êtes pas autorisé à téléverser des fichiers pour cette commande.'], 'afficherPageCommandes');
    }

    $connexion = BD::ObtenirConnexion();
    try {
        $connexion->beginTransaction();
        $fichiersTeleverses = obtenirFichiersTeleverses('fichiers');
        $fichiersEnregistres = enregistrerFichiers($fichiersTeleverses, 'televersements/');
        foreach ($fichiersEnregistres as $fichier) {
            ModeleFichiersCommandes::ajouterUnFichier($fichier['nomOriginal'], $fichier['chemin'], $_GET['id']);
        }
        $connexion->commit();
        header('Location: index.php?action=afficherPageCommande&id=' . $_GET['id']);
    } catch (Exception $e) {
        if ($connexion->inTransaction()) {
            $connexion->rollBack();
        }
        // Supprimer les fichiers déjà enregistrés
        foreach ($fichiersEnregistres ?? [] as $fichierEnregistre) {
            if (is_file($fichierEnregistre['chemin'])) {
                unlink($fichierEnregistre['chemin']);
            }
        }
        retournerMessageErreurSession(
            ['Une erreur est survenue lors de l\'ajout du fichier.'],
            'afficherPageCommande&id=' . $_GET['id']
        );
    }
}

function televerserFichiersCommandeAJAX()
{
    bloquerSiNonConnecteAJAX();

    if (!isset($_GET['id'])) {
        retournerMessageErreurAJAX(['ID de commande manquant.']);
    }

    $erreurs = validerDonneesTeleverserFichiersCommande();
    if (!empty($erreurs)) {
        retournerMessageErreurAJAX($erreurs);
    }

    $requeteCommande = ModeleCommandes::obtenirCommande($_GET['id']);
    $commande = $requeteCommande->fetch();

    if (!$commande) {
        retournerMessageErreurAJAX(['Commande non trouvée.'], 404);
    }

    if ($commande['vendeurs_utilisateurs_id'] !== $_SESSION['utilisateur']['id']) {
        retournerMessageErreurAJAX(['Vous n\'êtes pas autorisé à téléverser des fichiers pour cette commande.'], 403);
    }

    $connexion = BD::ObtenirConnexion();
    try {
        $connexion->beginTransaction();
        $fichiersTeleverses = obtenirFichiersTeleverses('fichiers');
        $fichiersEnregistres = enregistrerFichiers($fichiersTeleverses, 'televersements/');
        foreach ($fichiersEnregistres as $fichier) {
            ModeleFichiersCommandes::ajouterUnFichier($fichier['nomOriginal'], $fichier['chemin'], $_GET['id']);
        }
        $connexion->commit();
        // Retourner la liste mise à jour des fichiers pour la commande
        $requeteFichiers = ModeleFichiersCommandes::obtenirFichiersDUneCommande($_GET['id']);
        require 'vue/fichiersCommande.php';
    } catch (Exception $e) {
        if ($connexion->inTransaction()) {
            $connexion->rollBack();
        }
        // Supprimer les fichiers déjà enregistrés
        foreach ($fichiersEnregistres ?? [] as $fichierEnregistre) {
            if (is_file($fichierEnregistre['chemin'])) {
                unlink($fichierEnregistre['chemin']);
            }
        }
        retournerMessageErreurAJAX(
            ['Une erreur est survenue lors de l\'ajout du fichier.'],
            500
        );
    }
}

function telechargerFichierCommande()
{
    bloquerSiNonConnecte();

    if (!isset($_GET['id'])) {
        retournerMessageErreurSession(['ID de fichier manquant.'], 'afficherPageCommandes');
    }

    $requeteFichier = ModeleFichiersCommandes::obtenirFichierParId($_GET['id']);
    $fichier = $requeteFichier->fetch();

    if (!$fichier) {
        retournerMessageErreurSession(['Fichier non trouvé.'], 'afficherPageCommandes');
    }

    $requeteCommande = ModeleCommandes::obtenirCommande($fichier['commandes_id']);
    $commande = $requeteCommande->fetch();

    if (
        $commande['clients_utilisateurs_id'] !== $_SESSION['utilisateur']['id'] &&
        $commande['vendeurs_utilisateurs_id'] !== $_SESSION['utilisateur']['id']
    ) {
        retournerMessageErreurSession(['Vous n\'êtes pas autorisé à télécharger ce fichier.'], 'afficherPageCommandes');
    }

    telechargerFichier($fichier['chemin_fichier'], $fichier['nom_fichier']);
}
