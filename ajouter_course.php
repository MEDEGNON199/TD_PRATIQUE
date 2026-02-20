<?php
include "nono.php"; 

$requete = "SELECT * FROM chauffeur";
$execution = mysqli_query($connexion, $requete);

// Récupérer toutes les courses pour affichage en bas
$liste = "SELECT c.*, ch.nom, ch.prenoms 
          FROM course c
          LEFT JOIN chauffeur ch ON c.id_chauffeur = ch.chauffeur_id
          ORDER BY c.date_heure DESC";
$resultat = mysqli_query($connexion, $liste);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ajouter une Course</title>
    <link rel="stylesheet" href="css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="css/rapido-bw.css">
</head>
<body>
    <div class="container py-5">
        <?php include "menu.php"; ?>
        
        <!-- Formulaire d'ajout -->
        <div class="row justify-content-center mt-4">
            <div class="col-md-10 col-lg-8">
                <div class="card shadow">
                    <div class="card-header bg-primary text-white">
                        <h3 class="mb-0"><i class="bi bi-file-earmark-plus-fill"></i> Ajouter une Nouvelle Course</h3>
                    </div>
                    <div class="card-body p-4">
                        <?php if(isset($_GET['success'])): ?>
                            <div class="alert alert-success alert-dismissible fade show" role="alert">
                                <i class="bi bi-check-circle-fill"></i> <strong>Succès !</strong> Course ajoutée avec succès.
                                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                            </div>
                        <?php endif; ?>

                        <?php if(isset($_GET['error'])): ?>
                            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                                <i class="bi bi-exclamation-triangle-fill"></i> <strong>Erreur !</strong> Une erreur est survenue lors de l'ajout.
                                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                            </div>
                        <?php endif; ?>

                        <form action="tr_ajouter_course.php" method="post" enctype="multipart/form-data">
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="point_depart" class="form-label"><i class="bi bi-geo-alt-fill"></i> Point de départ</label>
                                    <input type="text" class="form-control" id="point_depart" name="point_depart" placeholder="Ex: Abidjan" required>
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label for="point_arrivee" class="form-label"><i class="bi bi-geo-fill"></i> Point d'arrivée</label>
                                    <input type="text" class="form-control" id="point_arrivee" name="point_arrivee" placeholder="Ex: Yamoussoukro" required>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="date_heure" class="form-label"><i class="bi bi-calendar-event-fill"></i> Date et heure</label>
                                    <input type="datetime-local" class="form-control" id="date_heure" name="date_heure" required>
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label for="image" class="form-label"><i class="bi bi-image-fill"></i> Image du véhicule (optionnel)</label>
                                    <input type="file" class="form-control" id="image" name="image" accept="image/*">
                                </div>
                            </div>

                            <div class="alert alert-info">
                                <i class="bi bi-info-circle"></i> <strong>Note :</strong> La course sera créée avec le statut "En attente". Vous pourrez affecter un chauffeur depuis la page <a href="affecter_chauffeur.php" class="alert-link">Affecter un Chauffeur</a>.
                            </div>

                            <div class="d-grid gap-2 mt-4">
                                <button type="submit" name="submit" class="btn btn-primary btn-lg">
                                    <i class="bi bi-save-fill"></i> Enregistrer
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        <!-- Liste des courses -->
        <div class="row mt-5">
            <div class="col-12">
                <h2 class="mb-4"><i class="bi bi-list-ul"></i> Liste des Courses</h2>
                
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
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <script src="js/bootstrap.bundle.min.js"></script>
</body>
</html>
