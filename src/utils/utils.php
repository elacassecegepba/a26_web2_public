<?php

function out(string $text)
{
    echo htmlspecialchars($text);
}

function highlight_array(array $array, $name = 'var')
{
    highlight_string("<?php\n$name =\n" . var_export($array, true) . ";\n?>");
}

function afficherErreurSession()
{
    if (isset($_SESSION['erreurs']) && !empty($_SESSION['erreurs'])) {
        $erreurs = implode('<br>', $_SESSION['erreurs']);
        // htmlspecialchars n'est pas nécessaire ici car les erreurs sont générées en interne
        // Affiche les erreurs dans une alerte Bootstrap
        echo '<div id="erreurSession" class="alert alert-danger" role="alert">' . $erreurs . '</div>';
        // Supprime les erreurs de la session après les avoir affichées
        unset($_SESSION['erreurs']);
    } else {
        echo '<div id="erreurSession" class="alert alert-danger d-none" role="alert"></div>';
    }
}