<?php
require_once __DIR__ . '/../init.php';

require_once __DIR__ . '/../fonctions/taches.php';

echo count(lister_taches()) . ' tâches';