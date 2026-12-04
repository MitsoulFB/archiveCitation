<?php

require_once __DIR__ . '/_commun.php';

if (isset($_SESSION['compte'])) {
    $admin = false;

    try {
        $requete = $db->prepare('SELECT role FROM archivecitation_comptes.comptes WHERE id = ?');
        $requete->bind_param('i', $_SESSION['compte']['id']);
        $requete->execute();
        $admin = ($requete->get_result()->fetch_assoc()['role'] ?? '') === 'admin';
    } catch (Throwable $e) {
        // Colonne role absente : le site fonctionne sans l'administration.
        error_log($e->getMessage());
    }

    repondre([
        'connecte' => true,
        'utilisateur' => $_SESSION['compte'] + ['admin' => $admin]
    ]);
}

repondre([
    'connecte' => false,
    'utilisateur' => null
]);
