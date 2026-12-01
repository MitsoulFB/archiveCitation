<?php
// Connexion à la base, partagée par les citations et les comptes.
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

    throw new RuntimeException('Connexion à la base impossible');
}
