<?php
require_once "modele/bd.php";

class ModeleCommandes
{
    public static function obtenirCommandesDUnUtilisateur(int $utilisateurId)
    {
        $connexion = BD::ObtenirConnexion();

        $req = $connexion->prepare(
            "SELECT commandes.*, vendeur.nom AS vendeur, client.nom AS client, statuts_commandes.nom AS statut FROM commandes
                INNER JOIN utilisateurs AS vendeur ON (commandes.vendeurs_utilisateurs_id = vendeur.id)
                INNER JOIN utilisateurs AS client ON (commandes.clients_utilisateurs_id = client.id)
                INNER JOIN statuts_commandes ON (commandes.statuts_commandes_id = statuts_commandes.id)
            WHERE vendeurs_utilisateurs_id = :vendeurs_utilisateurs_id OR clients_utilisateurs_id = :clients_utilisateurs_id
            ORDER BY commandes.id"
        );

        $req->bindParam(':vendeurs_utilisateurs_id', $utilisateurId);
        $req->bindParam(':clients_utilisateurs_id', $utilisateurId);
        $req->execute();

        return $req;
    }
    
    public static function obtenirCommande(int $commandeId)
    {
        $connexion = BD::ObtenirConnexion();

        $req = $connexion->prepare(
            "SELECT commandes.*, vendeur.nom AS vendeur, client.nom AS client, statuts_commandes.nom AS statut FROM commandes
            INNER JOIN utilisateurs AS vendeur ON (commandes.vendeurs_utilisateurs_id = vendeur.id)
            INNER JOIN utilisateurs AS client ON (commandes.clients_utilisateurs_id = client.id)
            INNER JOIN statuts_commandes ON (commandes.statuts_commandes_id = statuts_commandes.id)
            WHERE commandes.id = :id"
        );

        $req->bindParam(':id', $commandeId);
        $req->execute();

        return $req;
    }
}
