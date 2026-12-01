
<?php

mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store');

// Détection de l'environnement
$motDePasse = getenv('MARIADB_PASSWORD');

if ($motDePasse !== false && $motDePasse !== '') {
    // VPS / Docker
    $db = new mysqli(
        'db',
        'citation',
        $motDePasse,
        'archivecitation'
    );
} else {
    // WampServer
    $db = new mysqli(
        'localhost',
        'root',
        '',
        'archivecitation'
    );
}

$db->set_charset('utf8mb4');

// Configuration des sessions
$https = (
    (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
    || ($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '') === 'https'
);

session_set_cookie_params([
    'lifetime' => 0,
    'path' => '/',
    'secure' => $https,
    'httponly' => true,
    'samesite' => 'Lax'
]);

session_start();

function repondre(array $donnees, int $code = 200): never
{
    http_response_code($code);

    echo json_encode(
        $donnees,
        JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR
    );

    exit;
}

function lireDonnees(): array
{
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        repondre(['erreur' => 'Méthode non autorisée.'], 405);
    }

    $donnees = json_decode(
        file_get_contents('php://input'),
        true
    );

    if (!is_array($donnees)) {
        repondre(['erreur' => 'Données invalides.'], 400);
    }

    return $donnees;
}
