<?php
/** @var array $commande */
assert(isset($commande), 'La variable $commande doit être définie.');
assert(is_array($commande), 'La variable $commande doit être un tableau.');

/** @var PDOStatement $requeteFichiers */
assert(isset($requeteFichiers), 'La variable $requeteFichiers doit être définie.');
assert($requeteFichiers instanceof PDOStatement, 'La variable $requeteFichiers doit être une instance de PDOStatement.');
?>

<?php $titreOnglet = 'Commande ' . $commande['id']; ?>
<?php ob_start(); ?>

<div class="col-sm-10 col-md-8 col-lg-6 mx-auto">
    <?php afficherErreurSession(); ?>

    <div class="card">
        <div id="commande" class="card-body position-relative">
            <div class="position-absolute top-0 end-0 pe-2" title="Id de la commande"><?php echo $commande['id']; ?></div>
            <h2 class="card-title text-center"><?php echo htmlspecialchars($commande['titre']); ?></h2>
            <div><strong>Client&nbsp;:</strong> <?php echo htmlspecialchars($commande['client']); ?></div>
            <div><strong>Statut&nbsp;:</strong> <?php echo $commande['statut']; ?></div>
            <div><strong>Vendeur&nbsp;:</strong> <?php echo htmlspecialchars($commande['vendeur']); ?></div>
            <div><strong>Date d'ajout&nbsp;:</strong> <?php echo $commande['date_ajout']; ?></div>
            <label for="description"><strong>Description&nbsp;:</strong></label>
            <p id="description" class="card-text ms-2 mb-0"><?php echo htmlspecialchars($commande['description']); ?></p>
            <label for="fichiers"><strong>Fichiers&nbsp;:</strong></label>
            <!-- Faites la gestion de téléversement de fichiers de façon classique (formulaire) -->
            <?php if ($_SESSION['utilisateur']['role'] === 'vendeur') { ?>
                <form id="formulaireTeleversement" class="needs-validation mb-2" novalidate enctype="multipart/form-data" method="post" action="index.php?action=televerserFichiersCommande&id=<?php echo $commande['id']; ?>">
                    <div class="input-group">
                        <span class="input-group-text text-bg-info">Form</span>
                        <input class="form-control flex-fill" type="file" name="fichiers[]" multiple required accept=".png, .jpg, .jpeg, .pdf, .docx, .txt">
                        <button type="submit" class="btn btn-primary"><i class="fa-solid fa-upload"></i></button>
                    </div>
                </form>
            <?php } ?>
            <!-- Faites la gestion de téléversement de fichiers de façon asynchrone (AJAX) -->
            <form id="formulaireTeleversementAJAX">
                <div class="input-group">
                    <span class="input-group-text text-bg-info">AJAX</span>
                    <input class="form-control flex-fill" type="file">
                    <button type="submit" class="btn btn-primary"><i class="fa-solid fa-upload"></i></button>
                </div>
            </form>
            <div id="reponseAJAX"></div>
            <!-- Affichage des fichiers téléversés sous forme de liste -->
            <ul id="fichiers">
                <?php while ($fichier = $requeteFichiers->fetch()) { ?>
                    <li><a href="index.php?action=telechargerFichierCommande&id=<?php echo $fichier['id']; ?>"><?php echo htmlspecialchars($fichier['nom_fichier']); ?></a></li>
                <?php } ?>
            </ul>
        </div>
    </div>
</div>

<script src="public/js/commande.js"></script>
<link rel="stylesheet" href="public/style/commande.css">

<?php $contenu = ob_get_clean(); ?>
<?php require 'vue/gabarit.php'; ?>