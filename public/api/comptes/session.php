
<?php

require_once __DIR__ . '/_commun.php';

if (isset($_SESSION['compte'])) {
    repondre([
        'connecte' => true,
        'utilisateur' => $_SESSION['compte']
    ]);
}

repondre([
    'connecte' => false,
    'utilisateur' => null
]);
