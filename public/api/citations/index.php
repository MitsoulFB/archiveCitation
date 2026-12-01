<?php
// En local, au premier lancement : crée la base à partir du fichier SQL.
// Une base existante n'est jamais modifiée.
function installerBaseSiAbsente(mysqli $db): void
{
    $existe = fn () => $db->query("SHOW DATABASES LIKE 'archivecitation'")->num_rows > 0;

    if ($existe()) {
        return;
    }

    // Le verrou évite deux installations en même temps.
    if ($db->query("SELECT GET_LOCK('archivecitation_installation', 20)")->fetch_row()[0] != 1) {
        throw new RuntimeException('Installation de la base déjà en cours');
    }

    try {
        if ($existe()) {
            return;
        }

        $sql = file_get_contents(dirname(__DIR__, 3) . '/database/archivecitation.sql');
        if ($sql === false) {
            throw new RuntimeException('Fichier SQL introuvable');
        }

        try {
            $db->multi_query($sql);
            do {
                if ($resultat = $db->store_result()) {
                    $resultat->free();
                }
            } while ($db->more_results() && $db->next_result());
        } catch (mysqli_sql_exception $erreur) {
            // Supprime l'installation incomplète pour pouvoir recommencer.
            $db->query('DROP DATABASE IF EXISTS archivecitation');
            throw $erreur;
        }
    } finally {
        $db->query("SELECT RELEASE_LOCK('archivecitation_installation')");
    }
}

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
            $db = new mysqli($hote, $utilisateur, $motDePasse, '', $port);
            break;
        } catch (mysqli_sql_exception $erreur) {
            // On essaie la configuration suivante.
        }
    }

    if ($db === null) {
        throw new RuntimeException('Connexion à la base impossible');
    }

    if ($motDePasseServeur === false) {
        installerBaseSiAbsente($db);
    }

    $db->select_db('archivecitation');
    $db->set_charset('utf8mb4');
    $rows = $db->query('SELECT AUTHOR AS auteur, CITATION AS citation FROM archiveCitation ORDER BY ID');
    echo json_encode($rows->fetch_all(MYSQLI_ASSOC), JSON_THROW_ON_ERROR);
} catch (Throwable $error) {
    http_response_code(503);
    echo '{"erreur":"Les citations sont temporairement indisponibles."}';
}
