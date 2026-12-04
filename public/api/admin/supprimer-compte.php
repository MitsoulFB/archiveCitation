<?php
require_once __DIR__ . '/_verifier-admin.php';

$id = lireId(lireAction());

if ($id === $idAdmin) {
    repondre(['erreur' => 'Vous ne pouvez pas supprimer votre propre compte.'], 400);
}

try {
    $requete = $db->prepare('DELETE FROM archivecitation_comptes.comptes WHERE id = ?');
    $requete->bind_param('i', $id);
    $requete->execute();
} catch (mysqli_sql_exception $e) {
    // 1451 : des citations sont encore reliées à ce compte.
    if ((int) $e->getCode() === 1451) {
        repondre(['erreur' => 'Supprimez d’abord les citations de ce compte.'], 409);
    }
    throw $e;
}

if ($requete->affected_rows === 0) {
    repondre(['erreur' => 'Compte introuvable.'], 404);
}

repondre(['message' => 'Compte supprimé.']);
