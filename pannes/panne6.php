<?php
require_once __DIR__ . '/../init.php';

while (ob_get_level()) { ob_end_flush(); } // laisse cette ligne : elle montre l'erreur


header('Location: ../index.php');
exit;