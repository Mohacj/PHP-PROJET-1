<?php declare(strict_types=1);
require_once __DIR__ . '/inc/demarrage.php';

$_SESSION = [];
session_regenerate_id(true);
ajouter_message('succes', 'Vous etes deconnecté.');

header('Location: index.php');
exit; 