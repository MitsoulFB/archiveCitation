<?php
require_once __DIR__ . '/_verifier-admin.php';

$id = lireId(lireAction());

$requete = $db->prepare('DELETE FROM archiveCitation WHERE id = ?');
$requete->bind_param('i', $id);
$requete->execute();

if ($requete->affected_rows === 0) {
    repondre(['erreur' => 'Citation introuvable.'], 404);
}

repondre(['message' => 'Citation supprimée.']);
