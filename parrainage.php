<?php
require_once __DIR__ . '/src/storage.php';
$message = '';
$parrains = Storage::lire('parrains');
$filleuls = Storage::lire('filleuls');
$binomes = Storage::lire('binomes');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $utilises = array_column($binomes, 'parrain_id');
    foreach ($filleuls as $filleul) {
        $dejaAssocie = false;
        foreach ($binomes as $b) {
            if ($b['filleul_id'] === $filleul['id']) $dejaAssocie = true;
        }
        if ($dejaAssocie) continue;
        foreach ($parrains as $parrain) {
            if ($parrain['filiere'] === $filleul['filiere'] &&
                !in_array($parrain['id'], $utilises, true)) {
                $binomes[] = [
                    'parrain_id' => $parrain['id'], 'parrain' => $parrain['nom'],
                    'filleul_id' => $filleul['id'], 'filleul' => $filleul['nom'],
                    'filiere' => $filleul['filiere']
                ];
                $utilises[] = $parrain['id'];
                break;
            }
        }
    }
    Storage::remplacer('binomes', $binomes);
    $message = "Attribution terminée.";
}
?>
<!DOCTYPE html>
<html lang="fr">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Binômes</title>
        <link rel="stylesheet" href="/public/assets/style.css">
    </head>
    <body>
        <main>
            <h1>Binômes de parrainage</h1>
        <?php if ($message): ?>
           <p class="message"><?= htmlspecialchars($message) ?></p>
        <?php endif; ?>
        <form method="post">
            <button type="submit">Générer les binômes</button>
        </form>
        <?php if (!$binomes): ?>
            <p>Aucun binôme pour le moment.</p>
        <?php else: ?>
        <table>
            <tr>
                <th>Parrain</th>
                <th>Filleul</th>
                <th>Filière</th>
            </tr>
        <?php foreach ($binomes as $b): ?>
            <tr>
                <td><?= htmlspecialchars($b['parrain']) ?></td>
                <td><?= htmlspecialchars($b['filleul']) ?></td>
                <td><?= htmlspecialchars($b['filiere']) ?></td>
            </tr>
        <?php endforeach; ?>
       </table><?php endif; ?>
            <p>
                <a href="index.php">Retour à l'accueil</a>
            </p>
        </main>
    </body>
    </html>
