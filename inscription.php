<?php
require_once __DIR__ . '/../src/Storage.php';
$message = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $role = $_POST['role'] ?? '';
    $nom = trim($_POST['nom'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $filiere = trim($_POST['filiere'] ?? '');
    $disponibilite = trim($_POST['disponibilite'] ?? '');
    if (!in_array($role, ['parrain', 'filleul'], true) || $nom === '' ||
        !filter_var($email, FILTER_VALIDATE_EMAIL) || $filiere === '') {
        $message = "Veuillez remplir correctement tous les champs.";
    } else {
        $donnee = ['id' => uniqid(), 'nom' => $nom, 'email' => $email,
            'filiere' => $filiere, 'disponibilite' => $disponibilite];
        Storage::ajouter($role === 'parrain' ? 'parrains' : 'filleuls', $donnee);
        $message = "Inscription enregistrée avec succès.";
    }
}
?>
<!DOCTYPE html>
<html lang="fr"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title>Inscription</title><link rel="stylesheet" href="assets/style.css"></head>
<body><main><h1>Inscription</h1>
<?php if ($message): ?><p class="message"><?= htmlspecialchars($message) ?></p><?php endif; ?>
<form method="post">
<label>Vous êtes</label><select name="role" required><option value="filleul">Filleul</option><option value="parrain">Parrain</option></select>
<label>Nom complet</label><input name="nom" required>
<label>Email</label><input type="email" name="email" required>
<label>Filière</label><input name="filiere" required>
<label>Disponibilité (facultatif)</label><input name="disponibilite">
<button type="submit">Valider l'inscription</button>
</form><p><a href="index.php">Retour à l'accueil</a></p></main></body></html>
