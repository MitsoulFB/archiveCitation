// Affiche toutes les citations en une seule fois.
document.addEventListener('DOMContentLoaded', async () => {

    const etat = document.querySelector('#etat');
    const liste = document.querySelector('#liste');

    try {
        const reponse = await fetch('./api/citations/', { cache: 'no-store' });

        if (!reponse.ok) {
            throw new Error('Erreur API citations');
        }

        const citations = await reponse.json();

        // textContent : le texte saisi n'est jamais lu comme du HTML.
        liste.replaceChildren(...citations.map(c => {
            const element = document.createElement('li');
            const figure = document.createElement('figure');
            const texte = document.createElement('blockquote');
            const auteur = document.createElement('figcaption');

            texte.textContent = c.citation;
            auteur.textContent = c.auteur;

            figure.append(texte, auteur);
            element.append(figure);
            return element;
        }));

        etat.textContent = citations.length
            ? `${citations.length} citation${citations.length > 1 ? 's' : ''}`
            : 'Aucune citation pour le moment.';

    } catch (erreur) {
        console.error('Erreur citations :', erreur);
        etat.textContent = 'Les citations sont temporairement indisponibles.';
    }
});
