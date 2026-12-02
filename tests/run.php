<?php
declare(strict_types=1);

echo "Démarrage des tests...\n";

// Vérification de la présence des dossiers clés
$requiredDirs = [__DIR__ . '/../data', __DIR__ . '/../public', __DIR__ . '/../src'];
foreach ($requiredDirs as $dir) {
    if (!is_dir($dir)) {
        fwrite(STDERR, "ERREUR : Dossier manquant -> $dir\n");
        exit(1);
    }
}

echo "OK : Structure de base valide.\n";
exit(0);