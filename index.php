<?php
require_once __DIR__ . '/src/storage.php';
$parrains = Storage::lire('parrains');
$filleuls = Storage::lire('filleuls');
$binomes = Storage::lire('binomes');
?>
<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Parrainage étudiant</title>
<link rel="stylesheet" href="/public/assets/style.css">
</head>
<body>
<header><h1>Parrainage étudiant</h1><p>Ensemble, facilitons l'intégration des nouveaux étudiants.</p></header>
<main>
<section class="stats">
<div class="carte"><strong><?= count($parrains) ?></strong><span>Parrains</span></div>
<div class="carte"><strong><?= count($filleuls) ?></strong><span>Filleuls</span></div>
<div class="carte"><strong><?= count($binomes) ?></strong><span>Binômes</span></div>
</section>
<nav><a href="inscription.php">S'inscrire</a><a href="parrainage.php">Voir les binômes</a></nav>
</main>
</body>
</html>
