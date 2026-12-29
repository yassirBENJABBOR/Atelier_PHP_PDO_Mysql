<?php
function definir_message($texte)
{
    $_SESSION['message'] = $texte;
}

function lire_message()
{
    $message = $_SESSION['message'] ?? null;
    unset($_SESSION['message']);

    return $message;
}