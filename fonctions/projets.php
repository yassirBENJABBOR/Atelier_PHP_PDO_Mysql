<?php
function lister_projets()
{
    $projets = lire('SELECT id, nom FROM projet ORDER BY nom');

    return $projets;
}