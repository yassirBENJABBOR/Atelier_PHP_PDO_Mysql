<?php
require_once __DIR__ . '/init.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    supprimer_tache($_POST['id'] ?? 0);
    definir_message('Tâche supprimée.');

}

header('Location: index.php');
exit;

?>