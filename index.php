
<?php


require_once __DIR__ . "/init.php";
$lignes = lister_taches();


$resume = resumer_par_etat($lignes);

require __DIR__ . "/vues/en-tete.php";
require __DIR__ . "/vues/liste.php";

require __DIR__ . "/vues/pied.php";


?>