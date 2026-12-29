<?php
function lister_projets()
{
    $projets = lire('SELECT id, nom FROM projet ORDER BY nom');

    return $projets;
}


function compter_par_projet()
{
    return lire(
        'SELECT p.nom, COUNT(c.id) AS total
         FROM projet p
         LEFT JOIN tache c ON c.projet_id = p.id
         GROUP BY p.id, p.nom
         ORDER BY total DESC, p.nom'
    );
}