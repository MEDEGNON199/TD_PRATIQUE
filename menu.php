<!-- Menu de navigation réutilisable -->
<nav class="navbar navbar-expand-lg navbar-rapido">
    <div class="container-fluid">
        <a class="navbar-brand" href="index.php">
            <i class="bi bi-lightning-charge-fill"></i> RAPIDO
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" style="border-color: var(--border);">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item">
                    <a class="nav-link <?php echo (basename($_SERVER['PHP_SELF']) == 'index.php') ? 'active' : ''; ?>" href="index.php">
                        <i class="bi bi-house-fill"></i> Accueil
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?php echo (basename($_SERVER['PHP_SELF']) == 'ajouter_course.php') ? 'active' : ''; ?>" href="ajouter_course.php">
                        <i class="bi bi-plus-circle-fill"></i> Ajouter
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?php echo (basename($_SERVER['PHP_SELF']) == 'affecter_chauffeur.php') ? 'active' : ''; ?>" href="affecter_chauffeur.php">
                        <i class="bi bi-person-fill-check"></i> Affecter
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?php echo (basename($_SERVER['PHP_SELF']) == 'terminer_course.php') ? 'active' : ''; ?>" href="terminer_course.php">
                        <i class="bi bi-check-circle-fill"></i> Terminer
                    </a>
                </li>
            </ul>
        </div>
    </div>
</nav>
