<?php declare(strict_types=1);
require_once __DIR__ . '/inc/demarrage.php';
exiger_connexion();

$utilisateur = utilisateur_connecte();
$listes = trouver_listes($pdo, $utilisateur['id']);

foreach ($listes as $i => $liste) {
    $listes[$i]['avancement'] = pourcentage((int) $liste['nb_terminees'], (int) $liste['nb_taches']);
}

require __DIR__ . '/inc/entete.php';
?>
<h1>Mes listes</h1>
<p><a href="liste-creer.php">Nouvelle liste</a></p>

<?php if ($listes === []): ?>
    <p>Vous n'avez pas encore de liste.</p>
<?php else: ?>
    <table>
        <tr>
            <th>Liste</th>
            <th>Tâches</th>
            <th>Avancement</th>
            <th>Actions</th>
        </tr>
        <?php foreach ($listes as $liste): ?>
            <tr>
                <td><a href="liste.php?id=<?= e((string) $liste['id']) ?>"><?= e($liste['nom']) ?></a></td>
                <td><?= e((string) $liste['nb_taches']) ?></td>
                <td><?= e((string) $liste['avancement']) ?> %</td>
                <td>
                    <a href="liste-renommer.php?id=<?= e((string) $liste['id']) ?>">Renommer</a>
                    <form method="post" action="liste-supprimer.php">
                        <input type="hidden" name="id" value="<?= e((string) $liste['id']) ?>">
                        <button type="submit">Supprimer</button>
                    </form>
                </td>
            </tr>
        <?php endforeach; ?>
    </table>
<?php endif; ?>

<?php require __DIR__ . '/inc/pied.php'; ?>
