<?php declare(strict_types=1);
require_once __DIR__ . '/inc/demarrage.php';
exiger_connexion();

$utilisateur = utilisateur_connecte();
$liste_id = (int) ($_GET['liste'] ?? 0);

$liste = trouver_liste($pdo, $liste_id, $utilisateur['id']);

if ($liste === false) {
    afficher_introuvable('Liste introuvable');
}

$libelles_priorite = libelles_priorite();
$libelles_statut = libelles_statut();

$erreurs = [];
$titre = '';
$description = '';
$priorite = 'normale';
$statut = 'a_faire';
$echeance = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $titre = trim($_POST['titre'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $priorite = $_POST['priorite'] ?? '';
    $statut = $_POST['statut'] ?? '';
    $echeance = $_POST['echeance'] ?? '';

    if ($titre === '') {
        $erreurs[] = 'Le titre est obligatoire.';
    } elseif (mb_strlen($titre) > 255) {
        $erreurs[] = 'Le titre ne doit pas dépasser 255 caractères.';
    }

    if (!array_key_exists($priorite, $libelles_priorite)) {
        $erreurs[] = 'La priorité choisie n\'est pas valide.';
    }

    if (!array_key_exists($statut, $libelles_statut)) {
        $erreurs[] = 'Le statut choisi n\'est pas valide.';
    }

    if ($echeance !== '' && DateTime::createFromFormat('Y-m-d', $echeance) === false) {
        $erreurs[] = 'La date d\'échéance n\'est pas valide.';
    }

    if ($erreurs === []) {
        ajouter_tache(
            $pdo,
            $liste_id,
            $titre,
            $description === '' ? null : $description,
            $priorite,
            $statut,
            $echeance === '' ? null : $echeance
        );
        ajouter_message('succes', 'La tâche a été ajoutée.');
        header('Location: liste.php?id=' . $liste_id);
        exit;
    }
}

require __DIR__ . '/inc/entete.php';
?>
<h1>Nouvelle tâche – <?= e($liste['nom']) ?></h1>

<?php foreach ($erreurs as $erreur): ?>
    <p><?= e($erreur) ?></p>
<?php endforeach; ?>

<form method="post">
    <label>
        Titre :
        <input type="text" name="titre" value="<?= e($titre) ?>" maxlength="255" required>
    </label>
    <label>
        Description (facultative) :
        <textarea name="description"><?= e($description) ?></textarea>
    </label>
    <label>
        Priorité :
        <select name="priorite">
            <?php foreach ($libelles_priorite as $valeur => $libelle): ?>
                <option value="<?= e($valeur) ?>" <?= $valeur === $priorite ? 'selected' : '' ?>><?= e($libelle) ?></option>
            <?php endforeach; ?>
        </select>
    </label>
    <label>
        Statut :
        <select name="statut">
            <?php foreach ($libelles_statut as $valeur => $libelle): ?>
                <option value="<?= e($valeur) ?>" <?= $valeur === $statut ? 'selected' : '' ?>><?= e($libelle) ?></option>
            <?php endforeach; ?>
        </select>
    </label>
    <label>
        Échéance (facultative) :
        <input type="date" name="echeance" value="<?= e($echeance) ?>">
    </label>
    <button type="submit">Ajouter la tâche</button>
</form>
<p><a href="liste.php?id=<?= e((string) $liste_id) ?>">Retour à la liste</a></p>

<?php require __DIR__ . '/inc/pied.php'; ?>
