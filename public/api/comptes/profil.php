<?php

require_once __DIR__ . '/_commun.php';

if (!isset($_SESSION['compte'])) {
    repondre(['erreur' => 'Vous devez être connecté.'], 401);
}

$id = (int) $_SESSION['compte']['id'];

function lireCompte(mysqli $db, int $id, string $colonnesDate): ?array
{
    $requete = $db->prepare(
        "SELECT nom, prenom, pseudo, $colonnesDate FROM archivecitation_comptes.comptes WHERE id = ?"
    );
    $requete->bind_param('i', $id);
    $requete->execute();

    return $requete->get_result()->fetch_assoc();
}

try {
    try {
        $compte = lireCompte($db, $id,
            "DATE_FORMAT(date_creation, '%d/%m/%Y') AS cree_le,
             TIMESTAMPDIFF(SECOND, date_creation, NOW()) AS age_secondes");
    } catch (mysqli_sql_exception $e) {
        if ((int) $e->getCode() !== 1054) {
            throw $e;
        }
        // Colonne date_creation pas encore ajoutée : date inconnue.
        $compte = lireCompte($db, $id, 'NULL AS cree_le, NULL AS age_secondes');
    }

    if (!$compte) {
        repondre(['erreur' => 'Compte introuvable.'], 404);
    }

    $requete = $db->prepare(
        'SELECT id, author AS auteur, citation
         FROM archiveCitation
         WHERE id_compte = ?
         ORDER BY id DESC'
    );
    $requete->bind_param('i', $id);
    $requete->execute();

    repondre([
        'compte' => $compte,
        'citations' => $requete->get_result()->fetch_all(MYSQLI_ASSOC)
    ]);

} catch (Throwable $e) {
    error_log($e->getMessage());
    repondre(['erreur' => 'Impossible de charger le profil.'], 500);
}
