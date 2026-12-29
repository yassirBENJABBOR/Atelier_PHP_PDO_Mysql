<?php
require_once __DIR__ . '/../init.php';

$taches = lire('SELECT * FROM tache');
$total = count($taches);

echo "Total : $total";