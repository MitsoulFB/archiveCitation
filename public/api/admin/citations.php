<?php
require_once __DIR__ . '/_verifier-admin.php';

$lignes = $db->query(
    'SELECT a.id, a.author AS auteur, a.citation, c.pseudo AS createur
     FROM archiveCitation a
     LEFT JOIN archivecitation_comptes.comptes c ON c.id = a.id_compte
     ORDER BY a.id DESC'
);

repondre(['citations' => $lignes->fetch_all(MYSQLI_ASSOC)]);
