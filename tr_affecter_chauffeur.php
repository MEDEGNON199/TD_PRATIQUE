<?php
require_once "nono.php";

if(isset($_POST['affecter'])) {
    $course_id = intval($_POST['course_id']);
    $chauffeur_id = intval($_POST['chauffeur_id']);
    
    if($course_id > 0 && $chauffeur_id > 0) {
        // Vérifier que la course est bien en attente avant d'affecter
        $requete_update = "UPDATE course 
                          SET id_chauffeur = $chauffeur_id, 
                              statut = 'en cours' 
                          WHERE id = $course_id 
                          AND statut = 'en attente'";
        
        $execution = mysqli_query($connexion, $requete_update);
        
        if($execution) {
            // Vérifier qu'au moins une ligne a été modifiée
            if(mysqli_affected_rows($connexion) > 0) {
                header("Location: affecter_chauffeur.php?success=1");
                exit();
            } else {
                header("Location: affecter_chauffeur.php?error=1");
                exit();
            }
        } else {
            header("Location: affecter_chauffeur.php?error=1");
            exit();
        }
    } else {
        header("Location: affecter_chauffeur.php?error=1");
        exit();
    }
} else {
    header("Location: affecter_chauffeur.php");
    exit();
}
?>
