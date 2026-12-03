<?php declare(strict_types=1);
require_once __DIR__ . '/inc/demarrage.php';
exiger_connexion();

$utilisateur = utilisateur_connecte();
$liste_id = (int) ($_GET['id'] ?? 0);

$liste = trouver_liste($pdo, $liste_id, $utilisateur['id']);

if ($liste === false) {
    afficher_introuvable('Liste introuvable');
}

$erreurs = [];
$nom = $liste['nom'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nom = trim($_POST['nom'] ?? '');
    $erreurs = verifier_nom_liste($nom);

    if ($erreurs === []) {
        renommer_liste($pdo, $liste_id, $nom);
        ajouter_message('succes', 'La liste a été renommée.');
        header('Location: listes.php');
        exit;
    }
}

require __DIR__ . '/inc/entete.php';
?>
<h1>Renommer la liste</h1>

<?php foreach ($erreurs as $erreur): ?>
    <p><?= e($erreur) ?></p>
<?php endforeach; ?>

<form method="post">
    <label>
        Nom de la liste :
        <input type="text" name="nom" value="<?= e($nom) ?>" maxlength="255" required>
    </label>
    <button type="submit">Enregistrer</button>
</form>
<p><a href="listes.php">Retour à mes listes</a></p>

<?php require __DIR__ . '/inc/pied.php'; ?>
