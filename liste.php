<?php declare(strict_types=1);
require_once __DIR__ . '/inc/demarrage.php';
exiger_connexion();

$utilisateur = utilisateur_connecte();
$liste_id = (int) ($_GET['id'] ?? 0);

$liste = trouver_liste($pdo, $liste_id, $utilisateur['id']);

if ($liste === false) {
    afficher_introuvable('Liste introuvable');
}

$libelles_priorite = libelles_priorite();
$libelles_statut = libelles_statut();

$taches = trouver_taches($pdo, $liste_id);

require __DIR__ . '/inc/entete.php';
?>
<h1><?= e($liste['nom']) ?></h1>
<p>
    <a href="listes.php">← Retour à mes listes</a>
    · <a href="tache-ajouter.php?liste=<?= e((string) $liste_id) ?>">Ajouter une tâche</a>
</p>

<?php if ($taches === []): ?>
    <p>Cette liste ne contient aucune tâche.</p>
<?php else: ?>
    <table>
        <tr>
            <th>Titre</th>
            <th>Priorité</th>
            <th>Échéance</th>
            <th>Statut</th>
            <th>Actions</th>
        </tr>
        <?php foreach ($taches as $tache): ?>
            <tr>
                <td>
                    <?= e($tache['titre']) ?>
                    <?php if ($tache['description'] !== null): ?>
                        <br><small><?= e($tache['description']) ?></small>
                    <?php endif; ?>
                </td>
                <td><?= e($libelles_priorite[$tache['priorite']]) ?></td>
                <td><?= $tache['echeance'] === null ? '—' : e(date('d/m/Y', strtotime($tache['echeance']))) ?></td>
                <td>
                    <form method="post" action="tache-statut.php">
                        <input type="hidden" name="id" value="<?= e((string) $tache['id']) ?>">
                        <select name="statut">
                            <?php foreach ($libelles_statut as $valeur => $libelle): ?>
                                <option value="<?= e($valeur) ?>" <?= $valeur === $tache['statut'] ? 'selected' : '' ?>><?= e($libelle) ?></option>
                            <?php endforeach; ?>
                        </select>
                        <button type="submit">Changer</button>
                    </form>
                </td>
                <td>
                    <form method="post" action="tache-supprimer.php">
                        <input type="hidden" name="id" value="<?= e((string) $tache['id']) ?>">
                        <button type="submit">Supprimer</button>
                    </form>
                </td>
            </tr>
        <?php endforeach; ?>
    </table>
<?php endif; ?>

<?php require __DIR__ . '/inc/pied.php'; ?>
