<?php
header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store');
try {
    $motDePasseServeur = getenv('MARIADB_PASSWORD');

    if ($motDePasseServeur !== false) {
        // En ligne : le serveur fournit le mot de passe.
        $connexions = [['db', 'citation', $motDePasseServeur, 3306]];
    } else {
        // En local : réglages par défaut de XAMPP/WAMP, puis de MAMP.
        $connexions = [
            ['127.0.0.1', 'root', '', 3306],
            ['127.0.0.1', 'root', 'root', 8889],
            ['127.0.0.1', 'root', 'root', 3306],
        ];
    }

    $db = null;
    foreach ($connexions as [$hote, $utilisateur, $motDePasse, $port]) {
        try {
            $db = new mysqli($hote, $utilisateur, $motDePasse, 'archivecitation', $port);
            break;
        } catch (mysqli_sql_exception $erreur) {
            // On essaie la configuration suivante.
        }
    }

    if ($db === null) {
        throw new RuntimeException('Connexion à la base impossible');
    }

    $db->set_charset('utf8mb4');
    $rows = $db->query('SELECT AUTHOR AS auteur, CITATION AS citation FROM archiveCitation ORDER BY ID');
    echo json_encode($rows->fetch_all(MYSQLI_ASSOC), JSON_THROW_ON_ERROR);
} catch (Throwable $error) {
    http_response_code(503);
    echo '{"erreur":"Les citations sont temporairement indisponibles."}';
}
