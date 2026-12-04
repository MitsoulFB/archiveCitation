<?php
require_once __DIR__ . '/_verifier-admin.php';

$donnees = lireAction();
$id = lireId($donnees);
$role = $donnees['role'] ?? '';

if (!in_array($role, ['utilisateur', 'admin'], true)) {
    repondre(['erreur' => 'Rôle invalide.'], 400);
}

if ($id === $idAdmin) {
    repondre(['erreur' => 'Vous ne pouvez pas modifier votre propre rôle.'], 400);
}

$requete = $db->prepare('SELECT id FROM archivecitation_comptes.comptes WHERE id = ?');
$requete->bind_param('i', $id);
$requete->execute();

if (!$requete->get_result()->fetch_assoc()) {
    repondre(['erreur' => 'Compte introuvable.'], 404);
}

$requete = $db->prepare('UPDATE archivecitation_comptes.comptes SET role = ? WHERE id = ?');
$requete->bind_param('si', $role, $id);
$requete->execute();

repondre(['message' => 'Rôle modifié.']);
