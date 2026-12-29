<?php


function  lister_taches(){

    $lignes = lire('SELECT c.id, c.titre, p.nom ,date_limite,etat
    FROM tache c 
    JOIN projet p ON p.id = c.projet_id;');


    return $lignes ;
}


function resumer_par_etat($lignes){
    $resume=[];
    foreach($lignes as $ligne){
        $etat =$ligne['etat'];
        $resume[$etat] = ($resume[$etat] ?? 0)+1;
    }
    return $resume;
}


function nettoyer_tache($post){
    
    return [
        'titre' => trim($post['titre'] ?? ''),
        'date_limite' => trim($post['date_limite'] ?? ''),
        'etat' => trim($post['etat'] ?? ''),
        'projet_id' => trim($post['projet_id'] ?? ''),
    ];
}



function valider_tache($tache){
    $erreurs = [];

    if (mb_strlen($tache['titre']) < 2) {
        $erreurs['titre'] = 'Veuiller entre en moin 2 caractere';
    }

    if (!date_valide($tache['date_limite'])){
        $erreurs['date_limite'] = 'choisire une date valider';
    }

    if (!in_array($tache['etat'], ETATS)) {
        $erreurs['etat'] = 'Choisis un état de la liste.';
    }

    if (!ctype_digit($tache['projet_id'])) {
        $erreurs['projet_id'] = 'Choisis un projet.';
    }

    return $erreurs;

}


function ajouter_tache($tache)
{
    executer(
        'INSERT INTO tache (titre, date_limite ,etat,projet_id)
         VALUES (:titre, :date_limite , :etat , :projet_id)',
        [
            'titre' => $tache['titre'], 
            'date_limite' => $tache['date_limite'], 
            'etat' => $tache['etat'], 
            'projet_id' => $tache['projet_id'], 
            
        
        ]
    );
}

function trouver_tache($id){
    return lire_une('SELECT * FROM tache WHERE id = :id', ['id' => $id]);

}


function modifier_tach($id, $tache){
    executer(
        'UPDATE tache
         SET titre = :titre, date_limite= :date_limite,etat = :etat ,projet_id= :projet_id
         WHERE id = :id',
        ['titre' => $tache['titre'],
         'date_limite' => $tache['date_limite'],
         'etat' => $tache['etat'] ,
         'projet_id' => $tache['projet_id'] ,
         'id' => $id]
    );
}


function supprimer_tache($id){
    executer('DELETE FROM tache WHERE id = :id ;',['id' =>$id]);

}



function filtrer_taches($texte,$etat){

    $sql = 'SELECT c.id, c.titre, c.date_limite, c.etat, p.nom AS projet
            FROM tache c
            JOIN projet p ON p.id = c.projet_id
            WHERE c.titre LIKE :texte';
    $valeurs = ['texte' => "%$texte%"];

    if ($etat !== '') {
        $sql = $sql . ' AND c.etat = :etat';
        $valeurs['etat'] = $etat;
    }

    return lire($sql . ' ORDER BY c.id', $valeurs);

}


?>