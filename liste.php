<?php declare(strict_types=1);
require_once __DIR__ . '/inc/demarrage.php';
exiger_connexion();

$utilisateur = utilisateur_connecte();
$liste_id = (int) ($_GET['id'] ?? 0);

$liste = trouver_liste($pdo, $liste_id, $utilisateur['id']);

if ($liste === false) {
    http_response_code(404);
    require __DIR__.'/inc/entete.php';
    echo '<h1>Liste introuvable</h1>';
    echo '<p><a href="listes.php">Retour à mes listes</a></p>';
    require __DIR__ .'/inc/pied.php';
    exit;
}

$taches = trouver_taches($pdo, $liste_id);

$libelles_priorite = ['basse' => 'Basse', 'normale' => 'Normale', 'haute' => 'Haute'];
$libelles_statut = ['a_faire' => 'À faire', 'en_cours' => 'En cours', 'terminee' => 'Terminée'];

require __DIR__ . '/inc/entete.php';
?>
<h1><?= e($liste['nom']) ?></h1>
<p><a href="listes.php">← Retour à mes listes</a></p>

<?php if ($taches === []): ?>
    <p>Cette liste ne contient aucune tâche.</p>
<?php else: ?>
    <table>
        <tr>
            <th>Titre</th>
            <th>Priorité</th>
            <th>Statut</th>
            <th>Échéance</th>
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
                <td><?= e($libelles_statut[$tache['statut']]) ?></td>
                <td><?= $tache['echeance'] === null ? '—' : e(date('d/m/Y', strtotime($tache['echeance']))) ?></td>
            </tr>
        <?php endforeach; ?>
    </table>
<?php endif; ?>

<?php require __DIR__ . '/inc/pied.php'; ?>