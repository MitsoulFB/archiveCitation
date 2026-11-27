async function afficherCitations() {
  const liste = document.getElementById("citations");
  try {
    let lignes = window.citationsArchive;
    if (location.protocol !== "file:") {
      const reponse = await fetch("./api/citations/");
      if (!reponse.ok) throw new Error();
      lignes = await reponse.json();
    }
    if (!lignes.length) {
      liste.textContent = "Aucune citation pour le moment.";
      return;
    }
    for (const ligne of lignes) {
      const figure = document.createElement("figure");
      const texte = document.createElement("blockquote");
      const auteur = document.createElement("figcaption");
      texte.textContent = ligne.citation;
      auteur.textContent = ligne.auteur;
      figure.append(texte, auteur);
      liste.append(figure);
    }
  } catch {
    liste.textContent = "Impossible de charger les citations.";
  }
}
afficherCitations();
