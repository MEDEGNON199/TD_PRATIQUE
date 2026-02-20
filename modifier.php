<?php
include "nono.php";

// Récupérer les informations de la course à modifier
if(isset($_GET['id']) && !empty($_GET['id'])) {
    $id = intval($_GET['id']);
    
    $requete = "SELECT * FROM course WHERE id = $id";
    $resultat = mysqli_query($connexion, $requete);
    
    if($resultat && mysqli_num_rows($resultat) > 0) {
        $course = mysqli_fetch_assoc($resultat);
    } else {
        header("Location: index.php");
        exit();
    }
} else {
    header("Location: index.php");
    exit();
}

// Récupérer la liste des chauffeurs
$requete_chauffeurs = "SELECT * FROM chauffeur";
$execution_chauffeurs = mysqli_query($connexion, $requete_chauffeurs);

// Traitement de la modification
if(isset($_POST['modifier'])) {
    $point_depart = mysqli_real_escape_string($connexion, $_POST['point_depart']);
    $point_arrivee = mysqli_real_escape_string($connexion, $_POST['point_arrivee']);
    $date_heure = mysqli_real_escape_string($connexion, $_POST['date_heure']);
    $chauffeur = intval($_POST['chauffeur']);
    $statut = mysqli_real_escape_string($connexion, $_POST['statut']);
    
    // Gestion de la nouvelle image
    if(isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
        $image = $_FILES['image']['name'];
        $extension = explode('.', $image);
        $vraiextension = strtolower(end($extension));
        $tablextension = ['jpg', 'jpeg', 'png', 'gif'];
        
        if(in_array($vraiextension, $tablextension)) {
            // Supprimer l'ancienne image
            if(!empty($course['image']) && file_exists($course['image'])) {
                unlink($course['image']);
            }
            
            $nomFichier = date('Y-m-d-H-i-s') . '.' . $vraiextension;
            $chemin = 'images/' . $nomFichier;
            $fichierTemporaire = $_FILES['image']['tmp_name'];
            
            if(move_uploaded_file($fichierTemporaire, $chemin)) {
                $requete_update = "UPDATE course SET 
                                   point_depart = '$point_depart',
                                   point_arrivee = '$point_arrivee',
                                   date_heure = '$date_heure',
                                   id_chauffeur = $chauffeur,
                                   statut = '$statut',
                                   image = '$chemin'
                                   WHERE id = $id";
            }
        }
    } else {
        // Modification sans changer l'image
        $requete_update = "UPDATE course SET 
                           point_depart = '$point_depart',
                           point_arrivee = '$point_arrivee',
                           date_heure = '$date_heure',
                           id_chauffeur = $chauffeur,
                           statut = '$statut'
                           WHERE id = $id";
    }
    
    $execution_update = mysqli_query($connexion, $requete_update);
    
    if($execution_update) {
        header("Location: index.php?updated=1");
        exit();
    } else {
        $erreur = "Erreur lors de la modification : " . mysqli_error($connexion);
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Modifier une course</title>
    <link rel="stylesheet" href="css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="css/rapido-bw.css">
</head>
<body>
    <div class="container py-5">
        <?php include "menu.php"; ?>
        
        <div class="row justify-content-center mt-4">
            <div class="col-md-10 col-lg-8">
                <div class="card shadow">
                    <div class="card-header bg-warning text-dark">
                        <h3 class="mb-0"><i class="bi bi-pencil-square"></i> Modifier une Course</h3>
                    </div>
                    <div class="card-body p-4">
                        <?php if(isset($erreur)): ?>
                            <div class="alert alert-danger" role="alert">
                                <i class="bi bi-exclamation-triangle-fill"></i> <?php echo $erreur; ?>
                            </div>
                        <?php endif; ?>
                        
                        <form action="" method="post" enctype="multipart/form-data">
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="point_depart" class="form-label"><i class="bi bi-geo-alt-fill"></i> Point de départ</label>
                                    <input type="text" class="form-control" id="point_depart" name="point_depart" value="<?php echo htmlspecialchars($course['point_depart']); ?>" required>
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label for="point_arrivee" class="form-label"><i class="bi bi-geo-fill"></i> Point d'arrivée</label>
                                    <input type="text" class="form-control" id="point_arrivee" name="point_arrivee" value="<?php echo htmlspecialchars($course['point_arrivee']); ?>" required>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="date_heure" class="form-label"><i class="bi bi-calendar-event-fill"></i> Date et heure</label>
                                    <input type="datetime-local" class="form-control" id="date_heure" name="date_heure" value="<?php echo date('Y-m-d\TH:i', strtotime($course['date_heure'])); ?>" required>
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label for="chauffeur" class="form-label"><i class="bi bi-person-fill"></i> Chauffeur</label>
                                    <select class="form-select" id="chauffeur" name="chauffeur" required>
                                        <option value="">-- Sélectionner un chauffeur --</option>
                                        <?php 
                                        while ($chauffeur = mysqli_fetch_assoc($execution_chauffeurs)) {
                                            $selected = ($chauffeur['chauffeur_id'] == $course['id_chauffeur']) ? 'selected' : '';
                                            echo "<option value='".$chauffeur['chauffeur_id']."' $selected>".$chauffeur['nom']." ".$chauffeur['prenoms']."</option>";
                                        }
                                        ?> 
                                    </select>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="statut" class="form-label"><i class="bi bi-flag-fill"></i> Statut</label>
                                    <select class="form-select" id="statut" name="statut" required>
                                        <option value="en attente" <?php echo ($course['statut'] == 'en attente') ? 'selected' : ''; ?>>En attente</option>
                                        <option value="en cours" <?php echo ($course['statut'] == 'en cours') ? 'selected' : ''; ?>>En cours</option>
                                        <option value="terminée" <?php echo ($course['statut'] == 'terminée') ? 'selected' : ''; ?>>Terminée</option>
                                    </select>
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label for="image" class="form-label"><i class="bi bi-image-fill"></i> Changer l'image (optionnel)</label>
                                    <input type="file" class="form-control" id="image" name="image" accept="image/*">
                                </div>
                            </div>

                            <?php if(!empty($course['image']) && file_exists($course['image'])): ?>
                                <div class="mb-3">
                                    <label class="form-label"><i class="bi bi-image"></i> Image actuelle</label>
                                    <div>
                                        <img src="<?php echo htmlspecialchars($course['image']); ?>" class="img-thumbnail" width="200" alt="Image actuelle">
                                    </div>
                                </div>
                            <?php endif; ?>

                            <div class="d-grid gap-2 mt-4">
                                <button type="submit" name="modifier" class="btn btn-warning btn-lg">
                                    <i class="bi bi-save-fill"></i> Enregistrer les modifications
                                </button>
                                <a href="index.php" class="btn btn-outline-secondary">
                                    <i class="bi bi-x-circle"></i> Annuler
                                </a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="js/bootstrap.bundle.min.js"></script>
</body>
</html>
