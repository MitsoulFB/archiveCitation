
<?php

mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

// Réponse JSON
header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store');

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

// Connexion à MariaDB
$db = new mysqli(
    'db',
    'citation',
    getenv('MARIADB_PASSWORD'),
    'archivecitation'
);

$db->set_charset('utf8mb4');

// Envoyer une réponse JSON
function repondre(array $donnees, int $code = 200): never
{
    http_response_code($code);

    echo json_encode(
        $donnees,
        JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR
    );

    exit;
}

// Vérifier que la requête est en POST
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
