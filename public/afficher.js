
/* =========================================
   CONFIGURATION
========================================= */

const DELAI_FOND = 10000;       // 10 secondes
const DELAI_CITATION = 15000;   // 15 secondes

const DOSSIER_FONDS = "./images/fonds/";

const FONDS_ECRAN = [
    "fond1.jpg",
    "fond2.jpg",
    "fond3.jpg",
    "fond4.jpg",
    "fond5.jpg",
    "fond6.jpg",
    "fond7.jpg",
    "fond8.jpg"
];

/* =========================================
   GESTION DES FONDS D'ÉCRAN
========================================= */

let indexFond = -1;
let coucheActive = 0;
let couchesFonds = [];

function initialiserFonds() {
    const conteneur = document.getElementById("fond-ecran");

    if (!conteneur || FONDS_ECRAN.length === 0) return;

    conteneur.replaceChildren();

    // Deux couches pour assurer un fondu fluide
    for (let i = 0; i < 2; i++) {
        const couche = document.createElement("div");
        couche.className = "fond-couche";
        conteneur.appendChild(couche);
        couchesFonds.push(couche);
    }

    changerFond();

    setInterval(changerFond, DELAI_FOND);
}

function choisirFond() {
    if (FONDS_ECRAN.length === 1) return 0;

    let nouvelIndex;

    do {
        nouvelIndex = Math.floor(Math.random() * FONDS_ECRAN.length);
    } while (nouvelIndex === indexFond);

    return nouvelIndex;
}

function changerFond() {
    if (couchesFonds.length !== 2) return;

    indexFond = choisirFond();

    const prochaineCouche = 1 - coucheActive;
    const element = couchesFonds[prochaineCouche];

    // Préparation de la nouvelle image
    element.classList.remove("active");
    element.style.backgroundImage =
        `url("${DOSSIER_FONDS}${FONDS_ECRAN[indexFond]}")`;

    // Préchargement avant affichage
    const image = new Image();

    image.onload = () => {
        element.classList.add("active");
        coucheActive = prochaineCouche;
    };

    image.onerror = () => {
        console.warn("Impossible de charger le fond :", FONDS_ECRAN[indexFond]);
    };

    image.src = DOSSIER_FONDS + FONDS_ECRAN[indexFond];
}

/* =========================================
   GESTION DES CITATIONS
========================================= */

let citations = [];
let indexCitation = -1;
let minuterieCitations = null;

async function chargerCitations() {
    const liste = document.getElementById("citations");

    if (!liste) return;

    try {
        let lignes;

        if (location.protocol === "file:") {
            lignes = window.citationsArchive || [];
        } else {
            const reponse = await fetch("./api/citations/", {
                cache: "no-store"
            });

            if (!reponse.ok) {
                throw new Error("Erreur lors du chargement des citations");
            }

            lignes = await reponse.json();
        }

        if (!Array.isArray(lignes)) {
            throw new Error("Format de citations invalide");
        }

        if (lignes.length === 0) {
            liste.textContent = "Aucune citation pour le moment.";
            return;
        }

        citations = lignes.filter(
            ligne =>
                ligne &&
                typeof ligne.citation === "string" &&
                typeof ligne.auteur === "string"
        );

        if (citations.length === 0) {
            liste.textContent = "Aucune citation valide.";
            return;
        }

        afficherCitation();

        // Changement indépendant du fond d'écran
        if (minuterieCitations) {
            clearInterval(minuterieCitations);
        }

        minuterieCitations = setInterval(
            afficherCitation,
            DELAI_CITATION
        );

    } catch (erreur) {
        console.error("Erreur citations :", erreur);
        liste.textContent = "Impossible de charger les citations.";
    }
}

function afficherCitation() {
    const liste = document.getElementById("citations");

    if (!liste || citations.length === 0) return;

    // Éviter de montrer deux fois la même citation de suite
    if (citations.length === 1) {
        indexCitation = 0;
    } else {
        let nouvelIndex;

        do {
            nouvelIndex = Math.floor(Math.random() * citations.length);
        } while (nouvelIndex === indexCitation);

        indexCitation = nouvelIndex;
    }

    const ligne = citations[indexCitation];

    const figure = document.createElement("figure");
    const texte = document.createElement("blockquote");
    const auteur = document.createElement("figcaption");

    texte.textContent = ligne.citation;
    auteur.textContent = ligne.auteur;

    figure.append(texte, auteur);

    // Animation de remplacement
    figure.classList.add("citation-animation");

    liste.replaceChildren(figure);
}

/* =========================================
   DÉMARRAGE
========================================= */

document.addEventListener("DOMContentLoaded", () => {
    initialiserFonds();
    chargerCitations();
});
