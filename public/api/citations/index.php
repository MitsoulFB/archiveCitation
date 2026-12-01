<?php
header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store');
try {
    $db = new mysqli('db', 'citation', getenv('MARIADB_PASSWORD'), 'archivecitation');
    $db->set_charset('utf8mb4');
    $rows = $db->query('SELECT AUTHOR AS auteur, CITATION AS citation FROM archiveCitation ORDER BY ID');
    echo json_encode($rows->fetch_all(MYSQLI_ASSOC), JSON_THROW_ON_ERROR);
} catch (Throwable $error) {
    http_response_code(503);
    echo '{"erreur":"Les citations sont temporairement indisponibles."}';
}
