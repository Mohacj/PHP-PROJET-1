<?php declare(strict_types=1);
require_once __DIR__ . '/inc/demarrage.php';
exiger_connexion();

$utilisateur = utilisateur_connecte();
$erreurs = [];
$nom = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nom = trim($_POST['nom'] ?? '');
    $erreurs = verifier_nom_liste($nom);

    if ($erreurs === []) {
        ajouter_liste($pdo, $nom, $utilisateur['id']);
        ajouter_message('succes', 'La liste a été créée.');
        header('Location: listes.php');
        exit;
    }
}

require __DIR__ . '/inc/entete.php';
?>
<h1>Nouvelle liste</h1>

<?php foreach ($erreurs as $erreur): ?>
    <p><?= e($erreur) ?></p>
<?php endforeach; ?>

<form method="post">
    <label>
        Nom de la liste :
        <input type="text" name="nom" value="<?= e($nom) ?>" maxlength="255" required>
    </label>
    <button type="submit">Créer la liste</button>
</form>
<p><a href="listes.php">Retour à mes listes</a></p>

<?php require __DIR__ . '/inc/pied.php'; ?>
