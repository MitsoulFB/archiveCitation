<?php
// Connexion à la base, partagée par les citations et les comptes.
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

        $sql = file_get_contents(dirname(__DIR__, 2) . '/database/archivecitation-demo.sql');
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

function connecterBase(): mysqli
{
    $motDePasseServeur = getenv('MARIADB_PASSWORD');

    if ($motDePasseServeur !== false && $motDePasseServeur !== '') {
        // VPS / Docker
        $connexions = [['db', 'citation', $motDePasseServeur, 3306]];
    } else {
        $connexions = [
            ['127.0.0.1', 'root', '', 3306],     // WampServer
            ['127.0.0.1', 'root', '', 3307],     // WampServer, second port fréquent
            ['127.0.0.1', 'root', 'root', 8889], // MAMP
            ['127.0.0.1', 'root', 'root', 3306], // MAMP, autre port
            ['localhost', 'root', '', 3306],
        ];
    }

    foreach ($connexions as [$hote, $utilisateur, $motDePasse, $port]) {
        try {
            $db = new mysqli($hote, $utilisateur, $motDePasse, 'archivecitation', $port);
            $db->set_charset('utf8mb4');
            return $db;
        } catch (mysqli_sql_exception $erreur) {
            // On essaie la configuration suivante.
        }
    }

    // En local seulement : si la base n'existe pas encore, on la charge.
    if ($motDePasseServeur === false || $motDePasseServeur === '') {
        foreach ($connexions as [$hote, $utilisateur, $motDePasse, $port]) {
            try {
                $db = new mysqli($hote, $utilisateur, $motDePasse, '', $port);
            } catch (mysqli_sql_exception $erreur) {
                continue;
            }

            installerBaseSiAbsente($db);
            $db->select_db('archivecitation');
            $db->set_charset('utf8mb4');
            return $db;
        }
    }

    throw new RuntimeException('Connexion à la base impossible');
}
