<?php

// Envoie une requête et ses valeurs à MySQL
function envoyer($sql, $valeurs)
{
    global $pdo;
    $requete = $pdo->prepare($sql);
    $requete->execute($valeurs);

    return $requete;
}

// SELECT : renvoie toutes les lignes
function lire($sql, $valeurs = [])
{
    return envoyer($sql, $valeurs)->fetchAll(PDO::FETCH_ASSOC);
}

// SELECT : renvoie une seule ligne, ou null
function lire_une($sql, $valeurs = [])
{
    return envoyer($sql, $valeurs)->fetch(PDO::FETCH_ASSOC) ?: null;
}

// INSERT, UPDATE, DELETE : renvoie le nombre de lignes touchées
function executer($sql, $valeurs = [])
{
    return envoyer($sql, $valeurs)->rowCount();
}

?>