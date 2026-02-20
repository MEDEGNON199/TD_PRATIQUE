<?php
include "nono.php";

if (isset($_POST['submit'])) {

    $point_depart = trim(mysqli_real_escape_string($connexion, $_POST['point_depart']));
    $point_arrivee = trim(mysqli_real_escape_string($connexion, $_POST['point_arrivee']));
    $date_heure = mysqli_real_escape_string($connexion, $_POST['date_heure']);
    $statut = 'en attente'; // Toujours "en attente" lors de la création

    // Vérifier si un fichier a été uploadé
    if(isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
        $image = $_FILES['image']['name'];
        $extension = explode('.', $image);
        $vraiextension = strtolower(end($extension));
        $tablextension = ['jpg', 'jpeg', 'png', 'gif'];

        if (in_array($vraiextension, $tablextension)) {
            // Créer le dossier images s'il n'existe pas
            if (!file_exists('images')) {
                mkdir('images', 0777, true);
            }

            $nomFichier = date('Y-m-d-H-i-s') . '.' . $vraiextension;
            $chemin = 'images/' . $nomFichier;
            $fichierTemporaire = $_FILES['image']['tmp_name'];

            if(move_uploaded_file($fichierTemporaire, $chemin)) {
                $requete = "INSERT INTO course (point_depart, point_arrivee, date_heure, statut, image) 
                            VALUES ('$point_depart', '$point_arrivee', '$date_heure', '$statut', '$chemin')";

                $execution = mysqli_query($connexion, $requete);

                if($execution){
                    header("Location: ajouter_course.php?success=1");
                    exit();
                } else {
                    header("Location: ajouter_course.php?error=1");
                    exit();
                }
            } else {
                header("Location: ajouter_course.php?error=1");
                exit();
            }

        } else {
            header("Location: ajouter_course.php?error=1");
            exit();
        }
    } else {
        // Insertion sans image
        $requete = "INSERT INTO course (point_depart, point_arrivee, date_heure, statut) 
                    VALUES ('$point_depart', '$point_arrivee', '$date_heure', '$statut')";

        $execution = mysqli_query($connexion, $requete);

        if($execution){
            header("Location: ajouter_course.php?success=1");
            exit();
        } else {
            header("Location: ajouter_course.php?error=1");
            exit();
        }
    }
} else {
    header("Location: ajouter_course.php");
    exit();
}
?>
