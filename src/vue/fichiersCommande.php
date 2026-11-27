<?php
/** @var PDOStatement $requeteFichiers */
assert(isset($requeteFichiers), 'La variable $requeteFichiers doit être définie.');
assert($requeteFichiers instanceof PDOStatement, 'La variable $requeteFichiers doit être une instance de PDOStatement.');
?>

<?php while ($fichier = $requeteFichiers->fetch()) { ?>
    <li><a href="index.php?action=telechargerFichierCommande&id=<?php echo $fichier['id']; ?>"><?php echo htmlspecialchars($fichier['nom_fichier']); ?></a></li>
<?php } ?>