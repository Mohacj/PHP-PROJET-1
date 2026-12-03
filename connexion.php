<?php declare(strict_types=1);
require_once __DIR__ . '/inc/demarrage.php';
$erreurs = [];
$identifiant = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $identifiant = trim($_POST['identifiant'] ?? '');
    $mdp = $_POST['mdp'] ?? '';

    $utilisateur = trouver_utilisateur($pdo, $identifiant);

    if ($utilisateur === false || !password_verify($mdp, $utilisateur['mdp_hash'])) {
        $erreurs[] = 'Identifiant ou mot de passe incorrect.';
    } else {
        session_regenerate_id(true);
        $_SESSION['utilisateur'] = [
            'id' => $utilisateur['id'],
            'identifiant' => $utilisateur['identifiant'],
        ];
        ajouter_message('succes', 'Vous êtes connecté.');
        header('Location: index.php');
        exit;
    }
}


require __DIR__ . '/inc/entete.php';
?>
<h1>Connexion</h1>
<?php foreach ($erreurs as $erreur): ?>
    <p><?= e($erreur) ?></p>
<?php endforeach; ?>
<form method="post">
    <label>
        Identifiant : 
        <input type="text" name="identifiant" value="<?= e($identifiant) ?>" required>
    </label>
    <label>
        Mot de passe : 
        <input type="password" name="mdp">
    </label>
    <button type="submit">Me connecter</button>
</form>
    <?php require __DIR__ . '/inc/pied.php';?>