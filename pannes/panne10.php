<?php
require_once __DIR__ . '/../init.php';

$lignes = lire(
    'SELECT c.titre, p.nom AS projet
     FROM tache c
     JOIN projet p ON p.id = c.projet_id'
);

foreach ($lignes as $ligne) {
    echo e($ligne['titre'] . ' : ' . $ligne['projet']) . '<br>';
}
echo count($lignes) . ' tâche(s)';