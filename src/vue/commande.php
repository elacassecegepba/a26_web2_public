<?php
/** @var array $commande */
assert(isset($commande), 'La variable $commande doit être définie.');
assert(is_array($commande), 'La variable $commande doit être un tableau.');
?>

<?php $titreOnglet = 'Commande ' . $commande['id']; ?>
<?php ob_start(); ?>

<div class="col-sm-10 col-md-8 col-lg-6 mx-auto">
    <?php afficherErreurSession(); ?>

    <div class="card">
        <!-- Remplacez l'affichage hardcodé par l'affichage dynamique de la commande  -->
        <div id="commande" class="card-body position-relative">
            <div class="position-absolute top-0 end-0 pe-2" title="Id de la commande">Id de la commande</div>
            <h2 class="card-title text-center">Titre de la commande</h2>
            <div><strong>Client&nbsp;:</strong> Nom du client</div>
            <div><strong>Statut&nbsp;:</strong> Statut de la commande</div>
            <div><strong>Vendeur&nbsp;:</strong> Nom du vendeur</div>
            <div><strong>Date d'ajout&nbsp;:</strong> Date d'ajout de la commande</div>
            <label for="description"><strong>Description&nbsp;:</strong></label>
            <p id="description" class="card-text ms-2 mb-0">Description de la commande</p>
            <label for="fichiers"><strong>Fichiers&nbsp;:</strong></label>
            <!-- Faites la gestion de téléversement de fichiers de façon classique (formulaire) -->
            <form id="formulaireTeleversement" class="mb-2">
                <div class="input-group">
                    <span class="input-group-text text-bg-info">Form</span>
                    <input class="form-control flex-fill" type="file">
                    <button type="submit" class="btn btn-primary"><i class="fa-solid fa-upload"></i></button>
                </div>
            </form>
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
                <li><a href="#">fichier1.txt</a></li>
                <li><a href="#">image2.png</a></li>
                <li><a href="#">document3.pdf</a></li>
            </ul>
        </div>
    </div>
</div>

<script src="public/js/commande.js"></script>
<link rel="stylesheet" href="public/style/commande.css">

<?php $contenu = ob_get_clean(); ?>
<?php require 'vue/gabarit.php'; ?>