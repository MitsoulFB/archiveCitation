<?php

require_once __DIR__ . '/../comptes/_commun.php';

try {

    // Vérifier que l'utilisateur est connecté
    if (!isset($_SESSION['compte'])) {
        repondre([
            'erreur' => 'Vous devez être connecté pour publier.'
        ], 401);
    }

    // Récupérer les données
    $donnees = lireDonnees();

    $auteur = trim($donnees['auteur'] ?? '');
    $citation = trim($donnees['citation'] ?? '');

    if ($auteur === '' || $citation === '') {
        repondre([
            'erreur' => 'Veuillez remplir tous les champs.'
        ], 400);
    }

    if (strlen($auteur) > 255 || strlen($citation) > 10000) {
        repondre([
            'erreur' => 'Le texte est trop long.'
        ], 400);
    }

    $idCompte = (int) $_SESSION['compte']['id'];
    $createur = $_SESSION['compte']['pseudo'];

    // Enregistrer la citation
    $requete = $db->prepare(
        'INSERT INTO archiveCitation
         (author, creator, citation, id_compte)
         VALUES (?, ?, ?, ?)'
    );

    $requete->bind_param(
        'sssi',
        $auteur,
        $createur,
        $citation,
        $idCompte
    );

    $requete->execute();
    $idCitation = $db->insert_id;

    // Fermeture de la connexion à MySQL
    $requete->close();
    $db->close();

    repondre([
        'succes' => true,
        'message' => 'Citation publiée avec succès !',
        'id' => $idCitation
    ], 201);

} catch (Throwable $e) {

    error_log($e->getMessage());

    repondre([
        'erreur' => 'Impossible de publier la citation.'
    ], 500);
}
