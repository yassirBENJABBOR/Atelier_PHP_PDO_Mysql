<?php
require_once __DIR__ . '/../init.php';

$taches = lire('SELECT id, nom FROM projet');
$taches = lire(
    'SELECT * FROM tache WHERE etat = :etat AND projet_id = :projet_id',
    ['etat' => 'à faire' , 'projet_id'=> 3]
);

echo count($taches) . ' tâche(s)';