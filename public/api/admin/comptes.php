<?php
require_once __DIR__ . '/_verifier-admin.php';

// Le mot de passe n'est jamais envoyé.
$lignes = $db->query(
    'SELECT c.id, c.pseudo, c.nom, c.prenom, c.role, COUNT(a.id) AS nb_citations
     FROM archivecitation_comptes.comptes c
     LEFT JOIN archiveCitation a ON a.id_compte = c.id
     GROUP BY c.id, c.pseudo, c.nom, c.prenom, c.role
     ORDER BY c.id'
);

repondre(['moi' => $idAdmin, 'comptes' => $lignes->fetch_all(MYSQLI_ASSOC)]);
