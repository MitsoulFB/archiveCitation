
<?php

header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store');

try {

    // Détection de l'environnement
    $motDePasse = getenv('MARIADB_PASSWORD');

    if ($motDePasse !== false && $motDePasse !== '') {
        // Configuration VPS / Docker
        $db = new mysqli(
            'db',
            'citation',
            $motDePasse,
            'archivecitation'
        );
    } else {
        // Configuration locale WampServer
        $db = new mysqli(
            'localhost',
            'root',
            '',
            'archivecitation'
        );
    }

    $db->set_charset('utf8mb4');

    $rows = $db->query(
        'SELECT AUTHOR AS auteur, CITATION AS citation
         FROM archiveCitation
         ORDER BY ID'
    );

    echo json_encode(
        $rows->fetch_all(MYSQLI_ASSOC),
        JSON_THROW_ON_ERROR | JSON_UNESCAPED_UNICODE
    );

} catch (Throwable $error) {

    error_log($error->getMessage());

    http_response_code(503);

    echo json_encode([
        'erreur' => 'Les citations sont temporairement indisponibles.'
    ]);
}
