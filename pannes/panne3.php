<?php
require_once __DIR__ . '/../init.php';

foreach (lister_taches() as $ligne) {
    echo e($ligne['titre']) . '<br>';
}


