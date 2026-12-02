
document.addEventListener('DOMContentLoaded', () => {

    const citations = document.querySelector('#citations');

    if (!citations) return;

    // =====================================
    // INTERFACE
    // =====================================

    const auth = document.createElement('section');
    auth.id = 'authentification';

    auth.innerHTML = `
        <div class="auth-entete">
            <button type="button" id="bouton-connexion" class="auth-onglet actif">
                Connexion
            </button>

            <button type="button" id="bouton-inscription" class="auth-onglet">
                Création de compte
            </button>
        </div>

        <div id="auth-message" role="status" aria-live="polite"></div>

        <form id="form-connexion">
            <h2>Bienvenue !</h2>

            <label for="connexion-pseudo">Pseudo</label>
            <input id="connexion-pseudo" name="pseudo"
                type="text" maxlength="100" required autocomplete="username">

            <label for="connexion-mdp">Mot de passe</label>
            <input id="connexion-mdp" name="mot_de_passe"
                type="password" required autocomplete="current-password">

            <button type="submit">Se connecter</button>
        </form>

        <form id="form-inscription" hidden>
            <h2>Créer un compte</h2>

            <label for="inscription-nom">Nom</label>
            <input id="inscription-nom" name="nom"
                type="text" maxlength="100" required autocomplete="family-name">

            <label for="inscription-prenom">Prénom</label>
            <input id="inscription-prenom" name="prenom"
                type="text" maxlength="100" required autocomplete="given-name">

            <label for="inscription-pseudo">Pseudo</label>
            <input id="inscription-pseudo" name="pseudo"
                type="text" minlength="3" maxlength="100"
                required autocomplete="username">

            <label for="inscription-mdp">Mot de passe</label>
            <input id="inscription-mdp" name="mot_de_passe"
                type="password" minlength="8" maxlength="72"
                required autocomplete="new-password">

            <button type="submit">Créer mon compte</button>
        </form>

        <div id="auth-connecte" hidden>
            <p id="auth-bienvenue"></p>

            <section id="profil" aria-label="Mon profil">
                <p id="profil-identite"></p>

                <div class="profil-chiffres">
                    <p><strong id="profil-nombre">–</strong><span>citations publiées</span></p>
                    <p><strong id="profil-anciennete">–</strong><span id="profil-date">ancienneté du compte</span></p>
                </div>

                <h3>Mes citations</h3>
                <ul id="profil-citations"></ul>
            </section>

            <p><a id="lien-admin" href="admin.html" hidden>Administration</a></p>

            <button type="button" id="bouton-publier">
                + Publier une citation
            </button>

            <form id="form-publication" hidden>
                <h2>Publier une citation</h2>

                <label for="publication-auteur">Auteur de la citation</label>
                <input
                    id="publication-auteur"
                    name="auteur"
                    type="text"
                    maxlength="255"
                    required
                    placeholder="Exemple : Victor Hugo"
                >

                <label for="publication-citation">Texte de la citation</label>
                <textarea
                    id="publication-citation"
                    name="citation"
                    rows="4"
                    maxlength="10000"
                    required
                    placeholder="Écris ta citation ici..."
                ></textarea>

                <button type="submit">Publier</button>

                <button type="button" id="bouton-annuler-publication">
                    Annuler
                </button>
            </form>

            <button type="button" id="bouton-deconnexion">
                Se déconnecter
            </button>
        </div>
    `;

    // Bouton en haut à droite et fenêtre du compte
    const boutonCompte = document.createElement('button');
    boutonCompte.type = 'button';
    boutonCompte.id = 'bouton-compte';
    boutonCompte.setAttribute('aria-haspopup', 'dialog');
    boutonCompte.textContent = 'Se connecter';

    const menu = document.createElement('dialog');
    menu.id = 'menu-compte';
    menu.setAttribute('aria-label', 'Mon compte');

    const boutonFermer = document.createElement('button');
    boutonFermer.type = 'button';
    boutonFermer.id = 'bouton-fermer';
    boutonFermer.setAttribute('aria-label', 'Fermer');
    boutonFermer.textContent = '×';

    auth.prepend(boutonFermer);
    menu.append(auth);
    document.body.append(boutonCompte, menu);

    boutonCompte.addEventListener('click', () => {
        menu.showModal();
        if (!zoneConnecte.hidden) chargerProfil();
    });

    boutonFermer.addEventListener('click', () => menu.close());

    // Un clic en dehors de la fenêtre la ferme.
    menu.addEventListener('click', event => {
        if (event.target === menu) menu.close();
    });

    menu.addEventListener('close', () => {
        message.textContent = '';
        message.className = '';
    });

    // =====================================
    // ÉLÉMENTS
    // =====================================

    const boutonConnexion = document.querySelector('#bouton-connexion');
    const boutonInscription = document.querySelector('#bouton-inscription');

    const formConnexion = document.querySelector('#form-connexion');
    const formInscription = document.querySelector('#form-inscription');
    const formPublication = document.querySelector('#form-publication');

    const message = document.querySelector('#auth-message');
    const zoneConnecte = document.querySelector('#auth-connecte');

    const boutonPublier = document.querySelector('#bouton-publier');
    const boutonAnnulerPublication =
        document.querySelector('#bouton-annuler-publication');

    // =====================================
    // MESSAGES
    // =====================================

    function afficherMessage(texte, erreur = false) {
        message.textContent = texte;
        message.className = erreur ? 'auth-erreur' : 'auth-succes';
    }

    // =====================================
    // ONGLETS
    // =====================================

    function afficherOnglet(onglet) {
        const inscription = onglet === 'inscription';

        formConnexion.hidden = inscription;
        formInscription.hidden = !inscription;

        boutonConnexion.classList.toggle('actif', !inscription);
        boutonInscription.classList.toggle('actif', inscription);

        message.textContent = '';
        message.className = '';
    }

    // =====================================
    // REQUÊTES API
    // =====================================

    async function envoyer(url, donnees) {
        const reponse = await fetch(url, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json'
            },
            credentials: 'same-origin',
            body: JSON.stringify(donnees)
        });

        const resultat = await reponse.json();

        if (!reponse.ok) {
            throw new Error(resultat.erreur || 'Une erreur est survenue.');
        }

        return resultat;
    }

    // =====================================
    // AFFICHAGE UTILISATEUR CONNECTÉ
    // =====================================

    function afficherConnecte(utilisateur) {
        formConnexion.hidden = true;
        formInscription.hidden = true;

        boutonConnexion.hidden = true;
        boutonInscription.hidden = true;

        zoneConnecte.hidden = false;
        formPublication.hidden = true;

        document.querySelector('#auth-bienvenue').textContent =
            `Bienvenue ${utilisateur.pseudo} !`;

        boutonCompte.textContent = utilisateur.pseudo;

        viderProfil();
        chargerProfil();
        afficherLienAdmin();
    }

    // =====================================
    // PROFIL
    // =====================================

    function formaterAnciennete(secondes) {
        const unites = [
            [31536000, 'an', 'ans'],
            [2592000, 'mois', 'mois'],
            [86400, 'jour', 'jours'],
            [3600, 'heure', 'heures'],
            [60, 'minute', 'minutes']
        ];

        for (const [duree, singulier, pluriel] of unites) {
            const n = Math.floor(secondes / duree);
            if (n >= 1) return `${n} ${n > 1 ? pluriel : singulier}`;
        }

        return 'à l’instant';
    }

    function viderProfil() {
        document.querySelector('#profil-identite').textContent = '';
        document.querySelector('#profil-nombre').textContent = '–';
        document.querySelector('#profil-anciennete').textContent = '–';
        document.querySelector('#profil-date').textContent = 'ancienneté du compte';
        document.querySelector('#profil-citations').replaceChildren();
    }

    async function chargerProfil() {
        try {
            const reponse = await fetch('./api/comptes/profil.php', {
                credentials: 'same-origin',
                cache: 'no-store'
            });

            const resultat = await reponse.json();

            if (!reponse.ok) {
                throw new Error(resultat.erreur || 'Impossible de charger le profil.');
            }

            // Déconnexion pendant le chargement : on n'affiche rien.
            if (zoneConnecte.hidden) return;

            const { compte, citations: liste } = resultat;

            document.querySelector('#profil-identite').textContent =
                `${compte.prenom} ${compte.nom}`;

            document.querySelector('#profil-nombre').textContent = liste.length;

            const connue = compte.age_secondes !== null;

            document.querySelector('#profil-anciennete').textContent = connue
                ? formaterAnciennete(Number(compte.age_secondes))
                : 'Inconnue';

            document.querySelector('#profil-date').textContent = connue
                ? `compte créé le ${compte.cree_le}`
                : 'compte antérieur au suivi des dates';

            const elements = liste.map(c => {
                const element = document.createElement('li');
                const texte = document.createElement('q');
                const auteur = document.createElement('span');
                texte.textContent = c.citation;
                auteur.textContent = c.auteur;
                element.append(texte, auteur);
                return element;
            });

            if (!elements.length) {
                const vide = document.createElement('li');
                vide.textContent = 'Aucune citation publiée pour le moment.';
                elements.push(vide);
            }

            document.querySelector('#profil-citations').replaceChildren(...elements);

        } catch (erreur) {
            console.error('Erreur de profil :', erreur);
            afficherMessage(erreur.message, true);
        }
    }

    // Le lien n'est qu'un raccourci : le serveur vérifie le rôle à chaque demande.
    async function afficherLienAdmin() {
        const lien = document.querySelector('#lien-admin');
        lien.hidden = true;

        try {
            const reponse = await fetch('./api/comptes/session.php', {
                credentials: 'same-origin',
                cache: 'no-store'
            });

            const resultat = await reponse.json();
            lien.hidden = !resultat.utilisateur?.admin;

        } catch (erreur) {
            console.error('Erreur de session :', erreur);
        }
    }

    // =====================================
    // VÉRIFICATION SESSION
    // =====================================

    async function verifierSession() {
        try {
            const reponse = await fetch('./api/comptes/session.php', {
                credentials: 'same-origin',
                cache: 'no-store'
            });

            const resultat = await reponse.json();

            if (resultat.connecte) {
                afficherConnecte(resultat.utilisateur);
            }

        } catch (erreur) {
            console.error('Erreur de session :', erreur);
        }
    }

    // =====================================
    // CLICS SUR LES ONGLETS
    // =====================================

    boutonConnexion.addEventListener('click', () => {
        afficherOnglet('connexion');
    });

    boutonInscription.addEventListener('click', () => {
        afficherOnglet('inscription');
    });

    // =====================================
    // CONNEXION
    // =====================================

    formConnexion.addEventListener('submit', async (event) => {
        event.preventDefault();

        const donnees = Object.fromEntries(new FormData(formConnexion));

        try {
            const resultat = await envoyer(
                './api/comptes/connexion.php',
                donnees
            );

            afficherConnecte(resultat.utilisateur);
            afficherMessage(resultat.message);

            formConnexion.reset();

        } catch (erreur) {
            afficherMessage(erreur.message, true);
        }
    });

    // =====================================
    // INSCRIPTION
    // =====================================

    formInscription.addEventListener('submit', async (event) => {
        event.preventDefault();

        const donnees = Object.fromEntries(new FormData(formInscription));

        try {
            const resultat = await envoyer(
                './api/comptes/inscription.php',
                donnees
            );

            afficherConnecte(resultat.utilisateur);
            afficherMessage(resultat.message);

            formInscription.reset();

        } catch (erreur) {
            afficherMessage(erreur.message, true);
        }
    });

    // =====================================
    // OUVRIR / FERMER PUBLICATION
    // =====================================

    boutonPublier.addEventListener('click', () => {
        formPublication.hidden = false;
        boutonPublier.hidden = true;
        document.querySelector('#publication-auteur').focus();
    });

    boutonAnnulerPublication.addEventListener('click', () => {
        formPublication.hidden = true;
        boutonPublier.hidden = false;
        formPublication.reset();
    });

    // =====================================
    // PUBLIER UNE CITATION
    // =====================================

    formPublication.addEventListener('submit', async (event) => {
        event.preventDefault();

        const donnees = Object.fromEntries(
            new FormData(formPublication)
        );

        try {
            const resultat = await envoyer(
                './api/citations/publier.php',
                donnees
            );

            formPublication.reset();
            formPublication.hidden = true;
            boutonPublier.hidden = false;

            afficherMessage(resultat.message);
            chargerProfil();

            // Actualiser les citations sans recharger la page
            if (window.rechargerCitations) {
                await window.rechargerCitations();
            }

        } catch (erreur) {
            afficherMessage(erreur.message, true);
        }
    });

    // =====================================
    // DÉCONNEXION
    // =====================================

    document.querySelector('#bouton-deconnexion')
        .addEventListener('click', async () => {

            try {
                const resultat = await envoyer(
                    './api/comptes/deconnexion.php',
                    {}
                );

                zoneConnecte.hidden = true;
                boutonCompte.textContent = 'Se connecter';
                viderProfil();
                boutonConnexion.hidden = false;
                boutonInscription.hidden = false;

                formPublication.reset();

                afficherOnglet('connexion');
                afficherMessage(resultat.message);

            } catch (erreur) {
                afficherMessage(erreur.message, true);
            }
        });

    // =====================================
    // INITIALISATION
    // =====================================

    verifierSession();
});
