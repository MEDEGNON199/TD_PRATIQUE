<?php
require_once "nono.php";

if(isset($_POST['terminer'])) {
    $course_id = intval($_POST['course_id']);
    
    if($course_id > 0) {
        // Vérifier que la course est bien en cours avant de terminer
        $requete_update = "UPDATE course 
                          SET statut = 'terminée' 
                          WHERE id = $course_id 
                          AND statut = 'en cours'";
        
        $execution = mysqli_query($connexion, $requete_update);
        
        if($execution) {
            // Vérifier qu'au moins une ligne a été modifiée
            if(mysqli_affected_rows($connexion) > 0) {
                header("Location: terminer_course.php?success=1");
                exit();
            } else {
                header("Location: terminer_course.php?error=1");
                exit();
            }
        } else {
            header("Location: terminer_course.php?error=1");
            exit();
        }
    } else {
        header("Location: terminer_course.php?error=1");
        exit();
    }
} else {
    header("Location: terminer_course.php");
    exit();
}
?>
