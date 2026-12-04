<?php
// Contrôle commun : à inclure en premier dans chaque adresse d'administration.

require_once __DIR__ . '/../comptes/_commun.php';

if (!isset($_SESSION['compte'])) {
    repondre(['erreur' => 'Vous devez être connecté.'], 401);
}

$idAdmin = (int) $_SESSION['compte']['id'];

// Le rôle est relu dans la base à chaque demande.
try {
    $requete = $db->prepare('SELECT role FROM archivecitation_comptes.comptes WHERE id = ?');
    $requete->bind_param('i', $idAdmin);
    $requete->execute();
    $compte = $requete->get_result()->fetch_assoc();
} catch (Throwable $e) {
    error_log($e->getMessage());
    repondre(['erreur' => 'Administration indisponible : vérifiez la colonne role (database/ajout-role.sql).'], 500);
}

if (!$compte || $compte['role'] !== 'admin') {
    repondre(['erreur' => 'Accès réservé aux administrateurs.'], 403);
}

// Pour les actions : POST en JSON uniquement (refuse les formulaires d'un autre site).
function lireAction(): array
{
    $donnees = lireDonnees();

    if (stripos($_SERVER['CONTENT_TYPE'] ?? '', 'application/json') !== 0) {
        repondre(['erreur' => 'Données invalides.'], 415);
    }

    return $donnees;
}

function lireId(array $donnees): int
{
    $id = filter_var($donnees['id'] ?? null, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);

    if ($id === false) {
        repondre(['erreur' => 'Identifiant invalide.'], 400);
    }

    return $id;
}

// Les erreurs imprévues restent en JSON.
set_exception_handler(function (Throwable $e): void {
    error_log($e->getMessage());
    repondre(['erreur' => 'Une erreur est survenue.'], 500);
});
