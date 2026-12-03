<?php
declare(strict_types=1);

function trouver_utilisateur(PDO $pdo, string $identifiant): array|false
{
    $stmt = $pdo->prepare('SELECT id, identifiant, mdp_hash FROM utilisateur WHERE identifiant = :identifiant');
    $stmt-> execute(['identifiant' => $identifiant]);

    return $stmt->fetch();
}

function ajouter_utilisateur(PDO $pdo, string $identifiant, string $mdp): void 
    {
        
       $mdp_hash = password_hash($mdp, PASSWORD_DEFAULT);
       $sql = ('INSERT INTO utilisateur (identifiant, mdp_hash) VALUES (:identifiant, :mdp_hash)');
       $stmt = $pdo->prepare($sql);

       $stmt->execute([
        'identifiant'   => $identifiant,
        'mdp_hash' => $mdp_hash
    ]);
    }

function trouver_listes(PDO $pdo, int $utilisateur_id): array
{
    $stmt = $pdo->prepare(
        "SELECT liste.id, liste.nom,
                COUNT(tache.id) AS nb_taches,
                COUNT(CASE WHEN tache.statut = 'terminee' THEN 1 END) AS nb_terminees
         FROM liste
         LEFT JOIN tache ON tache.liste_id = liste.id
         WHERE liste.utilisateur_id = :utilisateur_id
         GROUP BY liste.id, liste.nom
         ORDER BY liste.nom"
    );
    $stmt->execute(['utilisateur_id' => $utilisateur_id]);

    return $stmt->fetchAll();
}

function trouver_liste(PDO $pdo, int $liste_id, int $utilisateur_id): array|false 
{
    $stmt = $pdo->prepare('SELECT id, nom FROM liste WHERE id = :id AND utilisateur_id = :utilisateur_id');
    $stmt->execute([
        'id' =>$liste_id,
        'utilisateur_id' => $utilisateur_id,
    ]);
    
    return $stmt->fetch();
}

function trouver_taches(PDO $pdo, int $liste_id): array{
    $stmt = $pdo->prepare('SELECT id, titre, description, priorite, statut, echeance FROM tache WHERE liste_id = :liste_id ORDER BY echeance');
    $stmt->execute(['liste_id'=> $liste_id]);

    return $stmt->fetchAll();
}

function ajouter_liste(PDO $pdo, string $nom, int $utilisateur_id): void
{
    $stmt = $pdo->prepare('INSERT INTO liste (nom, utilisateur_id) VALUES (:nom, :utilisateur_id)');
    $stmt->execute([
        'nom'            => $nom,
        'utilisateur_id' => $utilisateur_id,
    ]);
}

function renommer_liste(PDO $pdo, int $liste_id, string $nom): void
{
    $stmt = $pdo->prepare('UPDATE liste SET nom = :nom WHERE id = :liste_id');
    $stmt->execute([
        'nom'      => $nom,
        'liste_id' => $liste_id,
    ]);
}

function supprimer_liste(PDO $pdo, int $liste_id): void
{
    $stmt = $pdo->prepare('DELETE FROM liste WHERE id = :liste_id');
    $stmt->execute(['liste_id' => $liste_id]);
}

function ajouter_tache(PDO $pdo, int $liste_id, string $titre, ?string $description, string $priorite, string $statut, ?string $echeance): void
{
    $stmt = $pdo->prepare('INSERT INTO tache (liste_id, titre, description, priorite, statut, echeance) VALUES (:liste_id, :titre, :description, :priorite, :statut, :echeance)');
    $stmt->execute([
        'liste_id'    => $liste_id,
        'titre'       => $titre,
        'description' => $description,
        'priorite'    => $priorite,
        'statut'      => $statut,
        'echeance'    => $echeance,
    ]);
}

function trouver_tache(PDO $pdo, int $tache_id, int $utilisateur_id): array|false
{
    $stmt = $pdo->prepare(
        'SELECT tache.id, tache.liste_id, tache.titre, tache.description, tache.priorite, tache.statut, tache.echeance
         FROM tache
         JOIN liste ON liste.id = tache.liste_id
         WHERE tache.id = :tache_id AND liste.utilisateur_id = :utilisateur_id'
    );
    $stmt->execute([
        'tache_id'       => $tache_id,
        'utilisateur_id' => $utilisateur_id,
    ]);

    return $stmt->fetch();
}

function changer_statut_tache(PDO $pdo, int $tache_id, string $statut): void
{
    $stmt = $pdo->prepare('UPDATE tache SET statut = :statut WHERE id = :tache_id');
    $stmt->execute([
        'statut'   => $statut,
        'tache_id' => $tache_id,
    ]);
}

function supprimer_tache(PDO $pdo, int $tache_id): void
{
    $stmt = $pdo->prepare('DELETE FROM tache WHERE id = :tache_id');
    $stmt->execute(['tache_id' => $tache_id]);
}
