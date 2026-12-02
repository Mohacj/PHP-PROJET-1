<?php
declare(strict_types=1);

try {
    $pdo = new PDO( 'mysql:host=localhost;dbname=todo_list;charset=utf8mb4', 
    'root', 
    '', 
    [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC   
    ]);
} catch (PDOException $e) {
    error_log('Connexion BDD : ' . $e->getMessage());
    exit('Une erreur est survenue. Veuillez réessayer plus tard.');
}   