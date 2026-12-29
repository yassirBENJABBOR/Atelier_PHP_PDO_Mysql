<?php
require_once __DIR__ . '/../init.php';

$pdo->beginTransaction(); // laisse cette ligne : rien ne sera gardé

// On veut terminer seulement la tâche 1
$nombre = executer("UPDATE tache SET etat = 'terminée' WHERE id=5 ");
echo "Tâches modifiées : $nombre";

$pdo->rollBack(); // laisse cette ligne : elle annule tout