document.addEventListener('DOMContentLoaded', () => {

    const panneau = document.querySelector('#panneau');
    const message = document.querySelector('#message');

    function afficherMessage(texte, erreur = false) {
        message.textContent = texte;
        message.className = erreur ? 'erreur' : 'succes';
    }

    // =====================================
    // REQUÊTES API
    // =====================================

    async function appeler(url, donnees) {
        const options = { credentials: 'same-origin', cache: 'no-store' };

        if (donnees) {
            options.method = 'POST';
            options.headers = { 'Content-Type': 'application/json' };
            options.body = JSON.stringify(donnees);
        }

        const reponse = await fetch(`./api/admin/${url}`, options);
        const resultat = await reponse.json();

        if (!reponse.ok) {
            // Plus connecté ou plus administrateur : on masque tout.
            if (reponse.status === 401 || reponse.status === 403) {
                panneau.hidden = true;
            }
            throw new Error(resultat.erreur || 'Une erreur est survenue.');
        }

        return resultat;
    }

    // =====================================
    // CONSTRUCTION DES TABLEAUX
    // (textContent : le contenu saisi n'est jamais lu comme du HTML)
    // =====================================

    function creerLigne(valeurs, boutons) {
        const ligne = document.createElement('tr');

        valeurs.forEach(valeur => {
            const cellule = document.createElement('td');
            cellule.textContent = valeur;
            ligne.append(cellule);
        });

        const cellule = document.createElement('td');
        const actions = document.createElement('div');
        actions.className = 'actions';
        actions.append(...boutons);
        cellule.append(actions);
        ligne.append(cellule);

        return ligne;
    }

    function creerBouton(texte, action, danger = false) {
        const bouton = document.createElement('button');
        bouton.type = 'button';
        bouton.textContent = texte;
        if (danger) bouton.classList.add('danger');
        bouton.addEventListener('click', () => action(bouton));
        return bouton;
    }

    async function executer(bouton, url, donnees) {
        bouton.disabled = true;

        try {
            const resultat = await appeler(url, donnees);
            await charger();
            afficherMessage(resultat.message);
        } catch (erreur) {
            bouton.disabled = false;
            afficherMessage(erreur.message, true);
        }
    }

    function afficherCitations(citations) {
        document.querySelector('#liste-citations').replaceChildren(
            ...citations.map(c => creerLigne(
                [c.citation, c.auteur, c.createur ?? 'Compte inconnu'],
                [creerBouton('Supprimer', bouton => {
                    if (confirm(`Supprimer définitivement la citation de ${c.auteur} ?`)) {
                        executer(bouton, 'supprimer-citation.php', { id: Number(c.id) });
                    }
                }, true)]
            ))
        );
    }

    function afficherComptes(comptes, moi) {
        document.querySelector('#liste-comptes').replaceChildren(
            ...comptes.map(c => {
                const id = Number(c.id);
                const boutons = [];

                if (id !== Number(moi)) {
                    const nouveauRole = c.role === 'admin' ? 'utilisateur' : 'admin';

                    boutons.push(creerBouton(
                        nouveauRole === 'admin' ? 'Passer admin' : 'Retirer admin',
                        bouton => {
                            if (confirm(`Donner le rôle « ${nouveauRole} » à ${c.pseudo} ?`)) {
                                executer(bouton, 'modifier-role.php', { id, role: nouveauRole });
                            }
                        }
                    ));

                    const supprimer = creerBouton('Supprimer', bouton => {
                        if (confirm(`Supprimer définitivement le compte ${c.pseudo} ?`)) {
                            executer(bouton, 'supprimer-compte.php', { id });
                        }
                    }, true);
                    supprimer.disabled = Number(c.nb_citations) > 0;

                    boutons.push(supprimer);
                }

                return creerLigne(
                    [
                        id === Number(moi) ? `${c.pseudo} (vous)` : c.pseudo,
                        c.nom, c.prenom, c.role, c.nb_citations
                    ],
                    boutons
                );
            })
        );
    }

    async function charger() {
        const [citations, comptes] = await Promise.all([
            appeler('citations.php'),
            appeler('comptes.php')
        ]);

        afficherCitations(citations.citations);
        afficherComptes(comptes.comptes, comptes.moi);
        panneau.hidden = false;
    }

    // =====================================
    // ONGLETS
    // =====================================

    const onglets = document.querySelectorAll('[data-onglet]');

    onglets.forEach(onglet => {
        onglet.addEventListener('click', () => {
            onglets.forEach(o => {
                o.classList.toggle('actif', o === onglet);
                document.querySelector(`#vue-${o.dataset.onglet}`).hidden = o !== onglet;
            });
            afficherMessage('');
        });
    });

    charger().catch(erreur => afficherMessage(erreur.message, true));
});
