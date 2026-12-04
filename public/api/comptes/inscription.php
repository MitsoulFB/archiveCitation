<?php

require_once __DIR__ . '/_commun.php';

try {
    $donnees = lireDonnees();

    $nom = trim($donnees['nom'] ?? '');
    $prenom = trim($donnees['prenom'] ?? '');
    $pseudo = trim($donnees['pseudo'] ?? '');
    $motDePasse = $donnees['mot_de_passe'] ?? '';

    // Vérification des champs
    if (
        $nom === '' ||
        $prenom === '' ||
        $pseudo === '' ||
        !is_string($motDePasse)
    ) {
        repondre(['erreur' => 'Tous les champs sont obligatoires.'], 400);
    }

    if (
        mb_strlen($nom) > 100 ||
        mb_strlen($prenom) > 100 ||
        mb_strlen($pseudo) > 100
    ) {
        repondre(['erreur' => 'Un des champs est trop long.'], 400);
    }

    if (mb_strlen($pseudo) < 3) {
        repondre(['erreur' => 'Le pseudo doit contenir au moins 3 caractères.'], 400);
    }

    if (strlen($motDePasse) < 8 || strlen($motDePasse) > 72) {
        repondre(['erreur' => 'Le mot de passe doit contenir entre 8 et 72 octets.'], 400);
    }

    // Hachage sécurisé du mot de passe
    $hash = password_hash($motDePasse, PASSWORD_DEFAULT);

    // Création du compte
    $requete = $db->prepare(
        'INSERT INTO archivecitation_comptes.comptes (nom, prenom, pseudo, pwd_compte)
         VALUES (?, ?, ?, ?)'
    );

    $requete->bind_param('ssss', $nom, $prenom, $pseudo, $hash);
    $requete->execute();

    $idCompte = $db->insert_id;

    // Connexion automatique après inscription
    session_regenerate_id(true);

    $_SESSION['compte'] = [
        'id' => $idCompte,
        'pseudo' => $pseudo
    ];

    repondre([
        'succes' => true,
        'message' => 'Compte créé avec succès !',
        'utilisateur' => [
            'id' => $idCompte,
            'pseudo' => $pseudo
        ]
    ], 201);

} catch (mysqli_sql_exception $e) {

    if ((int) $e->getCode() === 1062) {
        repondre([
            'erreur' => 'Utilisateur déjà existant'
        ], 409);
    }

    error_log($e->getMessage());

    repondre([
        'erreur' => 'Impossible de créer le compte.'
    ], 500);

} catch (Throwable $e) {

    error_log($e->getMessage());

    repondre([
        'erreur' => 'Une erreur est survenue.'
    ], 500);
}
