<?php

$mdp = "Alice2026!";
$mdpB = "Bob2026!";

echo password_hash($mdp, PASSWORD_DEFAULT);
echo '<br>';
echo password_hash($mdpB, PASSWORD_DEFAULT);
?>