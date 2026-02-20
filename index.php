<?php
require_once "nono.php";

/* ===== AFFICHER LES COURSES ===== */
$liste = "SELECT c.*, ch.nom, ch.prenoms 
          FROM course c
          LEFT JOIN chauffeur ch ON c.id_chauffeur = ch.chauffeur_id
          ORDER BY c.date_heure DESC";

$resultat = mysqli_query($connexion, $liste);

/* Vérification erreur SQL */
if(!$resultat){
    die("Erreur SQL : " . mysqli_error($connexion));
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>RAPIDO - Liste des Courses</title>
    <link rel="stylesheet" href="css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="css/rapido-bw.css">
</head>
<body>
    <div class="container py-4">
        <?php include "menu.php"; ?>
        
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h1 class="display-5"><i class="bi bi-taxi-front-fill"></i> Liste des Courses</h1>
            <a href="ajouter_course.php" class="btn btn-primary">
                <i class="bi bi-plus-circle-fill"></i> Nouvelle Course
            </a>
        </div>

        <?php if(isset($_GET['success'])): ?>
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <i class="bi bi-check-circle-fill"></i> <strong>Succès !</strong> Course enregistrée avec succès.
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <?php if(isset($_GET['updated'])): ?>
            <div class="alert alert-info alert-dismissible fade show" role="alert">
                <i class="bi bi-info-circle-fill"></i> <strong>Modifié !</strong> Course mise à jour avec succès.
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <?php if(isset($_GET['deleted'])): ?>
            <div class="alert alert-warning alert-dismissible fade show" role="alert">
                <i class="bi bi-exclamation-triangle-fill"></i> <strong>Supprimé !</strong> Course supprimée avec succès.
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <?php if(mysqli_num_rows($resultat) > 0): ?>
            <div class="card shadow">
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover table-striped mb-0">
                            <thead class="table-dark">
                                <tr>
                                    <th>ID</th>
                                    <th>Départ</th>
                                    <th>Arrivée</th>
                                    <th>Date/Heure</th>
                                    <th>Chauffeur</th>
                                    <th>Statut</th>
                                    <th>Image</th>
                                    <th class="text-center">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php while($row = mysqli_fetch_assoc($resultat)): ?>
                                    <tr>
                                        <td><strong>#<?php echo $row['id']; ?></strong></td>
                                        <td><?php echo htmlspecialchars($row['point_depart']); ?></td>
                                        <td><?php echo htmlspecialchars($row['point_arrivee']); ?></td>
                                        <td><?php echo date('d/m/Y H:i', strtotime($row['date_heure'])); ?></td>
                                        <td><?php echo htmlspecialchars($row['nom'] . ' ' . $row['prenoms']); ?></td>
                                        <td>
                                            <?php 
                                            $badge_class = 'secondary';
                                            if($row['statut'] == 'en attente') $badge_class = 'warning';
                                            if($row['statut'] == 'en cours') $badge_class = 'info';
                                            if($row['statut'] == 'terminée') $badge_class = 'success';
                                            ?>
                                            <span class="badge bg-<?php echo $badge_class; ?>">
                                                <?php echo htmlspecialchars($row['statut']); ?>
                                            </span>
                                        </td>
                                        <td>
                                            <?php if(!empty($row['image']) && file_exists($row['image'])): ?>
                                                <img src="<?php echo htmlspecialchars($row['image']); ?>" 
                                                     class="img-thumbnail" 
                                                     width="60" 
                                                     alt="Image véhicule"
                                                     style="cursor: pointer;"
                                                     data-bs-toggle="modal" 
                                                     data-bs-target="#imageModal<?php echo $row['id']; ?>">
                                                
                                                <!-- Modal pour agrandir l'image -->
                                                <div class="modal fade" id="imageModal<?php echo $row['id']; ?>" tabindex="-1">
                                                    <div class="modal-dialog modal-dialog-centered">
                                                        <div class="modal-content">
                                                            <div class="modal-header">
                                                                <h5 class="modal-title">Image du véhicule</h5>
                                                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                                            </div>
                                                            <div class="modal-body text-center">
                                                                <img src="<?php echo htmlspecialchars($row['image']); ?>" class="img-fluid" alt="Image véhicule">
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            <?php else: ?>
                                                <span class="text-muted">Pas d'image</span>
                                            <?php endif; ?>
                                        </td>
                                        <td class="text-center">
                                            <a href="modifier.php?id=<?php echo $row['id']; ?>" class="btn btn-sm btn-outline-primary" title="Modifier">
                                                <i class="bi bi-pencil-square"></i>
                                            </a>
                                            <a href="supprimer_course.php?id=<?php echo $row['id']; ?>" 
                                               class="btn btn-sm btn-outline-danger" 
                                               title="Supprimer"
                                               onclick="return confirm('Êtes-vous sûr de vouloir supprimer cette course ?');">
                                                <i class="bi bi-trash-fill"></i>
                                            </a>
                                        </td>
                                    </tr>
                                <?php endwhile; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        <?php else: ?>
            <div class="alert alert-info text-center" role="alert">
                <h4 class="alert-heading">Aucune course</h4>
                <p>Vous n'avez pas encore enregistré de course.</p>
                <hr>
                <a href="ajouter_course.php" class="btn btn-primary">Créer la première course</a>
            </div>
        <?php endif; ?>
    </div>

    <script src="js/bootstrap.bundle.min.js"></script>
</body>
</html>
