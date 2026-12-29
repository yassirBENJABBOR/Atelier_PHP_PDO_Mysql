<?php
require_once __DIR__ . '/init.php';

$lignes = compter_par_projet();
$max = max(1, $lignes[0]['total'] ?? 0);

require __DIR__ . '/vues/en-tete.php';
require __DIR__ . '/vues/stats.php';
require __DIR__ . '/vues/pied.php';