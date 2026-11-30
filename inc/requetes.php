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