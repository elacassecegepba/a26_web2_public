document.addEventListener('DOMContentLoaded', initialiser);

function initialiser() {
	document.querySelector('#formulaireTeleversementAJAX')
		.addEventListener('submit', gererSoumissionFormulaire);
}

async function gererSoumissionFormulaire(event) {
	// Empêche la soumission par le navigateur
	event.preventDefault();
	event.stopPropagation();
	
	// Récupère le formulaire qui a été soumis
	const formulaire = event.currentTarget;

	// Si le formulaire n'est pas valide on ne fait rien
	if (!formulaire.checkValidity()) {
		return;
	}

	// On ajoute les données du formulaire dans un FormData
	// pour pouvoir les envoyer
	const formData = new FormData(formulaire);
	
	// Le navigateur va automatiquement ajouter le header
	// "Content-Type: multipart/form-data"
	try {
		const reponse = await fetch(
			'index.php?action=televerserFichiersCommandeAJAX&id=' + formulaire.dataset.commandeId, {
				method: 'POST',
				body: formData
			});
		
        // Récupération de la réponse du serveur sous forme de texte
        const donnees = await reponse.text();

        // Vérifie si le serveur indique que la requête a été effectuée avec succès
        if (reponse.ok) {
            gererSuccessServeur(donnees);
        } else {
            gererErreurServeur(donnees);
        }
    } catch (erreur) {
        // Si on arrive ici, c'est qu'il y a eu une erreur dans le fetch
        // Peut-être une erreur réseau ou une exception levée
        gererErreurClient(erreur);
    }
}

function gererSuccessServeur(htmlSuccess) {
    // Afficher le HTML de succès retourné par le serveur
    document.querySelector("#fichiers").innerHTML = htmlSuccess;
    // Réinitialiser le formulaire pour permettre de téléverser d'autres fichiers
    const formulaire = document.querySelector('#formulaireTeleversementAJAX');
    // Vide les champs du formulaire
    formulaire.reset();
    // Il faut retirer la classe "was-validated" du formulaire, sinon
    // les champs seront en erreur, car on vient de les vider.
    formulaire.classList.remove('was-validated');
}

function gererErreurServeur(htmlErreur) {
    // Afficher le HTML d'erreur retourné par le serveur
    document.querySelector("#reponseAJAX").innerHTML = `
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        ${htmlErreur}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
    `;
}

function gererErreurClient(erreur) {
    // Afficher l'erreur dans la console pour le débogage
    console.error("Erreur :", erreur);
    // Afficher un message d'erreur dans la page
    document.querySelector("#reponseAJAX").innerHTML = `
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        Une erreur est survenue. Veuillez réessayer plus tard.
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
    `;
}