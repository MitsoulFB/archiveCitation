<?php
require_once __DIR__ . '/../base.php';

header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store');

try {

    $db = connecterBase();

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
