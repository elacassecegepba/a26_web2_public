<?php $titreOnglet = 'Commandes'; ?>
<?php ob_start(); ?>

<div class="col-md-10 mx-auto text-center">
    <div class="position-relative">
        <h1 class="text-center"><?php echo $titreOnglet; ?></h1>
        <!-- Seuls les vendeurs peuvent ajouter des commandes. -->
        <a href="index.php?action=afficherPageAjouterCommande" class="btn btn-success position-absolute" style="right: 0px; top: 50%; transform: translateY(-50%);" title="Ajouter une commande" role="button"><i class="fa-solid fa-plus"></i></a>
    </div>
    <?php afficherErreurSession(); ?>

    <table id="tableCommandes" class="table table-striped table-bordered table-hover">
        <thead>
            <tr>
                <th>ID</th>
                <th>Titre</th>
                <th>Client</th>
                <th>Vendeur</th>
                <th>Date d'ajout</th>
                <th>Statut</th>
            </tr>
        </thead>
        <tbody style="cursor: pointer;">
            <!-- Remplacez l'affichage hardcodé par l'affichage dynamique des commandes de l'utilisateur  -->
            <tr onclick="window.location.href='index.php?action=afficherPageCommande&id=0'">
                <td>0</td>
                <td>Développement 47852</td>
                <td>Client A</td>
                <td>Vendeur X</td>
                <td>2025-11-26 17:31:57</td>
                <td>Livrée</td>
            </tr>
        </tbody>
    </table>
</div>

<link rel="stylesheet" href="public/style/commandes.css">

<?php $contenu = ob_get_clean(); ?>
<?php require 'vue/gabarit.php'; ?>