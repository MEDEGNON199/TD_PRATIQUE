<?php
require_once "nono.php";

// Récupérer les courses en attente
$requete_courses = "SELECT c.*, ch.nom, ch.prenoms 
                    FROM course c
                    LEFT JOIN chauffeur ch ON c.id_chauffeur = ch.chauffeur_id
                    WHERE c.statut = 'en attente'
                    ORDER BY c.date_heure ASC";
$resultat_courses = mysqli_query($connexion, $requete_courses);

// Debug : vérifier s'il y a une erreur SQL
if(!$resultat_courses) {
    die("Erreur SQL : " . mysqli_error($connexion));
}

// Récupérer tous les chauffeurs disponibles
$requete_chauffeurs = "SELECT * FROM chauffeur ORDER BY nom, prenoms";
$resultat_chauffeurs = mysqli_query($connexion, $requete_chauffeurs);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Affecter un Chauffeur</title>
    <link rel="stylesheet" href="css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="css/rapido-bw.css">
</head>
<body>
    <div class="container py-5">
        <?php include "menu.php"; ?>
        
        <div class="row justify-content-center mt-4">
            <div class="col-lg-10 col-xl-8">
                <div class="card shadow">
                    <div class="card-header bg-primary text-white">
                        <h3 class="mb-0"><i class="bi bi-person-fill-check"></i> Affecter un Chauffeur à une Course</h3>
                    </div>
                    <div class="card-body p-4">
                        <?php if(isset($_GET['success'])): ?>
                            <div class="alert alert-success alert-dismissible fade show" role="alert">
                                <i class="bi bi-check-circle-fill"></i> <strong>Succès !</strong> Chauffeur affecté avec succès. La course est maintenant en cours.
                                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                            </div>
                        <?php endif; ?>

                        <?php if(isset($_GET['error'])): ?>
                            <div class="alert alert-danger" role="alert">
                                <i class="bi bi-exclamation-triangle-fill"></i> Erreur lors de l'affectation. Veuillez réessayer.
                            </div>
                        <?php endif; ?>

                        <?php if(mysqli_num_rows($resultat_courses) > 0): ?>
                            <form action="tr_affecter_chauffeur.php" method="post">
                                <div class="mb-4">
                                    <label for="course_id" class="form-label"><i class="bi bi-list-check"></i> Sélectionner une course en attente</label>
                                    <select class="form-select" id="course_id" name="course_id" required>
                                        <option value="">-- Choisir une course --</option>
                                        <?php while($course = mysqli_fetch_assoc($resultat_courses)): ?>
                                            <option value="<?php echo $course['id']; ?>">
                                                #<?php echo $course['id']; ?> - 
                                                <?php echo htmlspecialchars($course['point_depart']); ?> → 
                                                <?php echo htmlspecialchars($course['point_arrivee']); ?> 
                                                (<?php echo date('d/m/Y H:i', strtotime($course['date_heure'])); ?>)
                                                <?php if($course['nom']): ?>
                                                    - Chauffeur actuel: <?php echo htmlspecialchars($course['nom'] . ' ' . $course['prenoms']); ?>
                                                <?php endif; ?>
                                            </option>
                                        <?php endwhile; ?>
                                    </select>
                                </div>

                                <div class="mb-4">
                                    <label for="chauffeur_id" class="form-label"><i class="bi bi-person-fill"></i> Sélectionner un chauffeur</label>
                                    <select class="form-select" id="chauffeur_id" name="chauffeur_id" required>
                                        <option value="">-- Choisir un chauffeur --</option>
                                        <?php while($chauffeur = mysqli_fetch_assoc($resultat_chauffeurs)): ?>
                                            <option value="<?php echo $chauffeur['chauffeur_id']; ?>">
                                                <?php echo htmlspecialchars($chauffeur['nom'] . ' ' . $chauffeur['prenoms']); ?>
                                            </option>
                                        <?php endwhile; ?>
                                    </select>
                                </div>

                                <div class="d-grid gap-2 mt-4">
                                    <button type="submit" name="affecter" class="btn btn-primary btn-lg">
                                        <i class="bi bi-check-circle-fill"></i> Affecter le Chauffeur
                                    </button>
                                    <a href="index.php" class="btn btn-outline-secondary">
                                        <i class="bi bi-arrow-left"></i> Retour à la liste
                                    </a>
                                </div>
                            </form>
                        <?php else: ?>
                            <div class="alert alert-info text-center" role="alert">
                                <div style="font-size: 3rem; margin-bottom: 1rem;"><i class="bi bi-info-circle"></i></div>
                                <h4 class="alert-heading">Aucune course en attente</h4>
                                <p>Il n'y a actuellement aucune course en attente d'affectation.</p>
                                <hr>
                                <div class="d-flex gap-2 justify-content-center flex-wrap">
                                    <a href="ajouter_course.php" class="btn btn-primary"><i class="bi bi-plus-circle-fill"></i> Créer une nouvelle course</a>
                                    <a href="index.php" class="btn btn-outline-secondary"><i class="bi bi-list-ul"></i> Voir toutes les courses</a>
                                </div>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="js/bootstrap.bundle.min.js"></script>
</body>
</html>
