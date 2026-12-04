
const DELAI_FOND = 10000;
const DELAI_CITATION = 15000;

// =====================================
// FONDS D'ÉCRAN
// =====================================

const fonds = [
    "images/fonds/fond1.jpg?v=2",
    "images/fonds/fond2.jpg?v=2",
    "images/fonds/fond3.jpg?v=2",
    "images/fonds/fond4.jpg?v=2"
];

let indexFond = 0;
let coucheActive = 0;
let couches = [];

function chargerFonds() {
    for (let i = fonds.length - 1; i > 0; i--) {
        const j = Math.floor(Math.random() * (i + 1));
        [fonds[i], fonds[j]] = [fonds[j], fonds[i]];
    }

    const conteneur = document.getElementById('fond-ecran');

    couches = [
        document.createElement('div'),
        document.createElement('div')
    ];

    couches.forEach(couche => {
        couche.className = 'fond-couche';
        conteneur.appendChild(couche);
    });

    changerFond();
    setInterval(changerFond, DELAI_FOND);
}

function changerFond() {
    if (!fonds.length) return;

    const prochaineCouche = 1 - coucheActive;
    const image = new Image();

    image.onload = () => {
        couches[prochaineCouche].style.backgroundImage =
            `url("${image.src}")`;

        couches[prochaineCouche].classList.add('active');
        couches[coucheActive].classList.remove('active');

        coucheActive = prochaineCouche;
        indexFond = (indexFond + 1) % fonds.length;
    };

    image.onerror = () => {
        console.error("Image introuvable :", fonds[indexFond]);
        indexFond = (indexFond + 1) % fonds.length;
    };

    image.src = fonds[indexFond];
}

// =====================================
// CITATIONS
// =====================================

let citations = [];
let indexCitation = 0;
let intervalCitation = null;

async function chargerCitations() {
    try {
        const reponse = await fetch('./api/citations/', {
            cache: 'no-store'
        });

        if (!reponse.ok) {
            throw new Error('Erreur API citations');
        }

        citations = await reponse.json();

        if (!Array.isArray(citations) || !citations.length) {
            throw new Error('Aucune citation reçue');
        }

    } catch (erreur) {
        console.error('Erreur citations :', erreur);

        if (window.citationsArchive?.length) {
            citations = [...window.citationsArchive];
        } else {
            return;
        }
    }

    // Mélange aléatoire
    for (let i = citations.length - 1; i > 0; i--) {
        const j = Math.floor(Math.random() * (i + 1));
        [citations[i], citations[j]] = [citations[j], citations[i]];
    }

    indexCitation = 0;

    afficherCitation();

    // Un seul intervalle, même après plusieurs publications
    if (intervalCitation === null) {
        intervalCitation = setInterval(
            afficherCitation,
            DELAI_CITATION
        );
    }
}

// Fonction accessible depuis authentification.js
window.rechargerCitations = chargerCitations;

function afficherCitation() {
    if (!citations.length) return;

    const conteneur = document.getElementById('citations');
    if (!conteneur) return;

    const element = citations[indexCitation];

    const auteur = element.auteur || element.AUTHOR || element.author || 'Auteur inconnu';
    const citation = element.citation || element.CITATION || '';

    conteneur.innerHTML = `
        <figure class="citation-animation">
            <blockquote>${echapperHTML(citation)}</blockquote>
            <figcaption>${echapperHTML(auteur)}</figcaption>
        </figure>
    `;

    indexCitation = (indexCitation + 1) % citations.length;
}

// =====================================
// PROTECTION HTML
// =====================================

function echapperHTML(texte) {
    return String(texte).replace(/[&<>"']/g, caractere => ({
        '&': '&amp;',
        '<': '&lt;',
        '>': '&gt;',
        '"': '&quot;',
        "'": '&#039;'
    })[caractere]);
}

// =====================================
// DÉMARRAGE
// =====================================

document.addEventListener('DOMContentLoaded', () => {
    chargerFonds();
    chargerCitations();
});
