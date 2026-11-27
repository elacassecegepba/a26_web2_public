<?php
require_once "modele/bd.php";

class ModeleFichiersCommandes
{
    public static function ajouterUnFichier(string $nomFichier, string $cheminFichier, int $commandeId)
    {
        $connexion = BD::ObtenirConnexion();

        $req = $connexion->prepare(
            "INSERT INTO fichiers_commandes (nom_fichier, chemin_fichier, commandes_id)
            VALUES (:nom_fichier, :chemin_fichier, :commandes_id)"
        );

        $req->bindParam(':nom_fichier', $nomFichier);
        $req->bindParam(':chemin_fichier', $cheminFichier);
        $req->bindParam(':commandes_id', $commandeId);
        $req->execute();

        return $connexion->lastInsertId();
    }
    
    public static function obtenirFichiersDUneCommande(int $commandeId)
    {
        $connexion = BD::ObtenirConnexion();

        $req = $connexion->prepare(
            "SELECT * FROM fichiers_commandes WHERE commandes_id = :commandes_id"
        );

        $req->bindParam(':commandes_id', $commandeId);
        $req->execute();

        return $req;
    }
    
    public static function obtenirFichierParId(int $fichierId)
    {
        $connexion = BD::ObtenirConnexion();

        $req = $connexion->prepare(
            "SELECT * FROM fichiers_commandes WHERE id = :id"
        );

        $req->bindParam(':id', $fichierId);
        $req->execute();

        return $req;
    }
}
