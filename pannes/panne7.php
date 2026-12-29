<?php
require_once __DIR__ . '/../init.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    echo 'Reçu : ' . e($_POST['titre']);
}
?>
<form method="post">
  <input name="titre" value="Test">
  <button >Envoyer</button>
</form>