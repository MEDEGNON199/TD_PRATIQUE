<?php
include "nono.php";

if(isset($_GET['id']) && !empty($_GET['id'])) {
    $id = intval($_GET['id']);
    
    // Récupérer le chemin de l'image avant suppression
    $requete_image = "SELECT image FROM course WHERE id = $id";
    $resultat = mysqli_query($connexion, $requete_image);
    
    if($resultat && mysqli_num_rows($resultat) > 0) {
        $course = mysqli_fetch_assoc($resultat);
        
        // Supprimer la course de la base de données
        $requete_delete = "DELETE FROM course WHERE id = $id";
        $execution = mysqli_query($connexion, $requete_delete);
        
        if($execution) {
            // Supprimer l'image du serveur si elle existe
            if(!empty($course['image']) && file_exists($course['image'])) {
                unlink($course['image']);
            }
            
            header("Location: index.php?deleted=1");
            exit();
        } else {
            header("Location: index.php?error=1");
            exit();
        }
    } else {
        header("Location: index.php?error=1");
        exit();
    }
} else {
    header("Location: index.php");
    exit();
}
?>
