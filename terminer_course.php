<?php
require_once "nono.php";

// Récupérer les courses en cours
$requete_courses = "SELECT c.*, ch.nom, ch.prenoms 
                    FROM course c
                    LEFT JOIN chauffeur ch ON c.id_chauffeur = ch.chauffeur_id
                    WHERE c.statut = 'en cours'
                    ORDER BY c.date_heure ASC";
$resultat_courses = mysqli_query($connexion, $requete_courses);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Terminer une Course</title>
    <link rel="stylesheet" href="css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="css/rapido-bw.css">
</head>
<body>
    <div class="container py-5">
        <?php include "menu.php"; ?>
        
        <div class="row justify-content-center mt-4">
            <div class="col-lg-11 col-xl-10">
                <div class="card shadow">
                    <div class="card-header bg-success text-white">
                        <h3 class="mb-0"><i class="bi bi-check-circle-fill"></i> Marquer une Course comme Terminée</h3>
                    </div>
                    <div class="card-body p-4">
                        <?php if(isset($_GET['success'])): ?>
                            <div class="alert alert-success alert-dismissible fade show" role="alert">
                                <i class="bi bi-check-circle-fill"></i> <strong>Succès !</strong> Course marquée comme terminée.
                                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                            </div>
                        <?php endif; ?>

                        <?php if(isset($_GET['error'])): ?>
                            <div class="alert alert-danger" role="alert">
                                <i class="bi bi-exclamation-triangle-fill"></i> Erreur lors de la terminaison. Veuillez réessayer.
                            </div>
                        <?php endif; ?>

                        <?php if(mysqli_num_rows($resultat_courses) > 0): ?>
                            <div class="table-responsive mb-4">
                                <table class="table table-hover">
                                    <thead class="table-dark">
                                        <tr>
                                            <th>ID</th>
                                            <th>Départ</th>
                                            <th>Arrivée</th>
                                            <th>Date/Heure</th>
                                            <th>Chauffeur</th>
                                            <th class="text-center">Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php 
                                        mysqli_data_seek($resultat_courses, 0); // Reset le pointeur
                                        while($course = mysqli_fetch_assoc($resultat_courses)): 
                                        ?>
                                            <tr>
                                                <td><strong>#<?php echo $course['id']; ?></strong></td>
                                                <td><?php echo htmlspecialchars($course['point_depart']); ?></td>
                                                <td><?php echo htmlspecialchars($course['point_arrivee']); ?></td>
                                                <td><?php echo date('d/m/Y H:i', strtotime($course['date_heure'])); ?></td>
                                                <td>
                                                    <?php 
                                                    if($course['nom']) {
                                                        echo htmlspecialchars($course['nom'] . ' ' . $course['prenoms']);
                                                    } else {
                                                        echo '<span class="text-muted">Non affecté</span>';
                                                    }
                                                    ?>
                                                </td>
                                                <td class="text-center">
                                                    <form action="tr_terminer_course.php" method="post" style="display: inline;">
                                                        <input type="hidden" name="course_id" value="<?php echo $course['id']; ?>">
                                                        <button type="submit" name="terminer" class="btn btn-success btn-sm" 
                                                                onclick="return confirm('Êtes-vous sûr de vouloir marquer cette course comme terminée ?');">
                                                            <i class="bi bi-check-circle-fill"></i> Terminer
                                                        </button>
                                                    </form>
                                                </td>
                                            </tr>
                                        <?php endwhile; ?>
                                    </tbody>
                                </table>
                            </div>
                        <?php else: ?>
                            <div class="alert alert-info text-center" role="alert">
                                <div style="font-size: 3rem; margin-bottom: 1rem;"><i class="bi bi-info-circle"></i></div>
                                <h4 class="alert-heading">Aucune course en cours</h4>
                                <p>Il n'y a actuellement aucune course en cours à terminer.</p>
                                <hr>
                                <div class="d-flex gap-2 justify-content-center flex-wrap">
                                    <a href="affecter_chauffeur.php" class="btn btn-primary"><i class="bi bi-person-fill-check"></i> Affecter un chauffeur</a>
                                    <a href="index.php" class="btn btn-outline-secondary"><i class="bi bi-list-ul"></i> Voir toutes les courses</a>
                                </div>
                            </div>
                        <?php endif; ?>

                        <div class="mt-3">
                            <a href="index.php" class="btn btn-outline-secondary">
                                <i class="bi bi-arrow-left"></i> Retour à la liste
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="js/bootstrap.bundle.min.js"></script>
</body>
</html>
