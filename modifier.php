<?php
require_once __DIR__ . '/init.php';

$id = $_GET['id'] ?? 0;
$valeurs = trouver_tache($id);

if ($valeurs === null) {
    exit("Cette tâche n'existe pas.");
}

$erreurs = [];
$projets = lister_projets();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $valeurs = nettoyer_tache($_POST);
    $erreurs = valider_tache($valeurs);


    if (empty($erreurs)) {
        modifier_tach($id,$valeurs);
        definir_message('Tâche modifiée.');
        header('Location: index.php');
        exit;
    }
}

require __DIR__ . '/vues/en-tete.php';
?>
<h1 class="text-3xl font-bold">Modifier une tâche</h1>
<?php
require __DIR__ . '/vues/formulaire.php';
require __DIR__ . '/vues/pied.php';