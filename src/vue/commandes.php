<?php
/** @var \PDOStatement|false $requeteCommandes */
assert(isset($requeteCommandes), 'La variable $requeteCommandes doit être définie.');
assert($requeteCommandes instanceof \PDOStatement || $requeteCommandes === false, 'La variable $requeteCommandes doit être une instance de PDOStatement ou false.');
?>

<?php $titreOnglet = 'Commandes'; ?>
<?php ob_start(); ?>

<div class="col-md-10 mx-auto text-center">
    <div class="position-relative">
        <h1 class="text-center"><?php echo $titreOnglet; ?></h1>
        <!-- Seuls les vendeurs peuvent ajouter des commandes. -->
        <?php if ($_SESSION['utilisateur']['role'] === 'vendeur') { ?>
            <a href="index.php?action=afficherPageAjouterCommande" class="btn btn-success position-absolute" style="right: 0px; top: 50%; transform: translateY(-50%);" title="Ajouter une commande" role="button"><i class="fa-solid fa-plus"></i></a>
        <?php } ?>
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
            <?php while ($commande = $requeteCommandes->fetch()) { ?>
                <tr onclick="window.location.href='index.php?action=afficherPageCommande&id=<?php echo $commande['id']; ?>'">
                    <td><?php echo $commande['id']; ?></td>
                    <td><?php echo htmlspecialchars($commande['titre']); ?></td>
                    <td><?php echo htmlspecialchars($commande['client']); ?></td>
                    <td><?php echo htmlspecialchars($commande['vendeur']); ?></td>
                    <td><?php echo htmlspecialchars($commande['date_ajout']); ?></td>
                    <td><?php echo htmlspecialchars($commande['statut']); ?></td>
                </tr>
            <?php } ?>
        </tbody>
    </table>
</div>

<link rel="stylesheet" href="public/style/commandes.css">

<?php $contenu = ob_get_clean(); ?>
<?php require 'vue/gabarit.php'; ?>