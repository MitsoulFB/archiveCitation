<?php

require_once __DIR__ . '/_commun.php';

try {
    $donnees = lireDonnees();

    $pseudo = trim($donnees['pseudo'] ?? '');
    $motDePasse = $donnees['mot_de_passe'] ?? '';

    if (
        $pseudo === '' ||
        !is_string($motDePasse) ||
        $motDePasse === ''
    ) {
        repondre([
            'erreur' => 'Veuillez renseigner votre pseudo et votre mot de passe.'
        ], 400);
    }

    // Recherche du compte
    $requete = $db->prepare(
        'SELECT id, pseudo, pwd_compte
         FROM archivecitation_comptes.comptes
         WHERE pseudo = ?
         LIMIT 1'
    );

    $requete->bind_param('s', $pseudo);
    $requete->execute();

    $utilisateur = $requete->get_result()->fetch_assoc();

    // Vérification du mot de passe
    if (
        !$utilisateur ||
        !password_verify($motDePasse, $utilisateur['pwd_compte'])
    ) {
        repondre([
            'erreur' => 'Pseudo ou mot de passe incorrect.'
        ], 401);
    }

    // Renouvellement de l'identifiant de session
    session_regenerate_id(true);

    $_SESSION['compte'] = [
        'id' => (int) $utilisateur['id'],
        'pseudo' => $utilisateur['pseudo']
    ];

    repondre([
        'succes' => true,
        'message' => 'Connexion réussie !',
        'utilisateur' => [
            'id' => (int) $utilisateur['id'],
            'pseudo' => $utilisateur['pseudo']
        ]
    ]);

} catch (Throwable $e) {

    error_log($e->getMessage());

    repondre([
        'erreur' => 'Une erreur est survenue pendant la connexion.'
    ], 500);
}
