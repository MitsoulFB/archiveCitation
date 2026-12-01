
<?php

header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store');

$dossier = dirname(__DIR__, 2) . '/images/fonds/';

try {
    if (!is_dir($dossier)) {
        throw new RuntimeException('Dossier introuvable');
    }

    $fichiers = scandir($dossier);
    $resultat = [];

    foreach ($fichiers as $fichier) {
        if (
            preg_match('/^fond\d+\.(jpg|jpeg|png|webp)$/i', $fichier)
            && is_file($dossier . $fichier)
        ) {
            $resultat[] = '/images/fonds/' . rawurlencode($fichier);
        }
    }

    // Tri numérique : fond1, fond2, fond10...
    usort($resultat, function ($a, $b) {
        preg_match('/fond(\d+)/i', $a, $ma);
        preg_match('/fond(\d+)/i', $b, $mb);

        return (int)$ma[1] <=> (int)$mb[1];
    });

    echo json_encode(
        $resultat,
        JSON_UNESCAPED_SLASHES | JSON_THROW_ON_ERROR
    );

} catch (Throwable $e) {
    http_response_code(503);

    echo json_encode([
        'erreur' => 'Impossible de charger les fonds d’écran.'
    ]);
}
