<?php
// Les 3 états possibles d'une tâche
const ETATS = ['à faire', 'en cours', 'terminée'];

// Affiche un texte sans danger
function e($texte)
{
    return htmlspecialchars((string) $texte, ENT_QUOTES, 'UTF-8');
}

// Dit si une date existe vraiment. Exemple : 2027-01-31
function date_valide($date){
    if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $date)) {
        return false;
    }
    [$annee, $mois, $jour] = explode('-', $date);

    return checkdate((int) $mois, (int) $jour, (int) $annee);
}