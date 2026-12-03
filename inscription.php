<?php declare(strict_types=1);
require_once __DIR__ . '/inc/demarrage.php';
$erreurs = [];
$identifiant = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' ) {
    $identifiant = trim($_POST["identifiant"] ?? '');
    $mdp = $_POST["mdp"] ?? '';


    if ($identifiant === '') {
        $erreurs[] = "L'identifiant est obligatoire.";
    } elseif (mb_strlen($identifiant) > 50) {
        $erreurs[] = "L'identifiant ne doit pas dépasser 50 caractères.";
    } elseif (trouver_utilisateur($pdo, $identifiant) !== false) {
        $erreurs[] = "Cet identifiant est déjà utilisé.";
    }

    if (mb_strlen($mdp) < 8) {
        $erreurs[] = "Le mot de passe doit contenir au moins 8 caractères.";
    }

    if ($erreurs === []){
        ajouter_utilisateur($pdo, $identifiant, $mdp);
        ajouter_message('succes', 'Inscription terminée');
        header('Location: connexion.php');
        exit;
    }
    }

require __DIR__ . '/inc/entete.php';


?>
<h1>Inscription</h1>
<?php foreach ($erreurs as $erreur): ?>
    <p><?= e($erreur) ?></p>
<?php endforeach; ?>
<form method="post">
    <label>
        Identifiant
        <input type="text" name="identifiant" value="<?= e($identifiant) ?>" required>
    </label>
    <label>
        Mot de passe (8 caractères minimum)
        <input type="password" name="mdp" minlength="8" required>
    </label>
    <button type="submit">Créer mon compte</button>
</form>
    <?php require __DIR__ . '/inc/pied.php';?>